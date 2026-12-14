<?php

namespace Tests\Unit;

use App\Models\CompoundInvestment;
use App\Models\CompoundInvestmentTopUp;
use App\Models\User;
use App\Services\CompoundInvestmentTopUpProcessor;
use App\Services\CompoundTopUpSchedule;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class CompoundInvestmentTopUpProcessorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.foreign_key_constraints' => true,
        ]);
        DB::purge('sqlite');
        DB::setDefaultConnection('sqlite');
        Carbon::setTestNow('2026-11-30 10:00:00');

        $this->createTestSchema();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_schedule_uses_daily_weekly_and_monthly_intervals(): void
    {
        $start = Carbon::parse('2026-11-30');

        $this->assertSame('2026-12-01', CompoundTopUpSchedule::firstDueDate($start, 'daily')->toDateString());
        $this->assertSame('2026-12-07', CompoundTopUpSchedule::firstDueDate($start, 'weekly')->toDateString());
        $this->assertSame('2026-12-30', CompoundTopUpSchedule::firstDueDate($start, 'monthly')->toDateString());
        $this->assertSame('2027-01-30', CompoundTopUpSchedule::nextDueDate(Carbon::parse('2026-12-30'), 'monthly')->toDateString());
    }

    public function test_scenario_return_is_read_only_while_recurring_amount_is_editable(): void
    {
        $view = file_get_contents(resource_path('views/user/compound-investments/create.blade.php'));

        $this->assertMatchesRegularExpression('/id="ci-rate"[^>]*\sreadonly(?:\s|>)/', $view);
        $this->assertDoesNotMatchRegularExpression('/id="ci-topup"[^>]*\sreadonly(?:\s|>)/', $view);
    }

    public function test_user_balance_is_reserved_once_and_approved_amount_updates_contributions_not_profit(): void
    {
        $user = $this->makeUser(250);
        $investment = $this->makeInvestment($user, 100, 'daily');
        $processor = new CompoundInvestmentTopUpProcessor();

        $topup = $processor->submit($investment, $user->id, [
            'type' => 'account_balance',
            'method' => 'Account Balance',
        ], '12000000-0000-4000-8000-000000000001');

        $this->assertSame('pending', $topup->status);
        $this->assertSame(100.0, (float) $topup->amount);
        $this->assertSame('daily', $topup->frequency);
        $this->assertSame(150.0, (float) $user->fresh()->account_bal);
        $this->assertSame(5000.0, (float) $investment->fresh()->total_contributions);
        $this->assertSame(0.0, (float) $investment->fresh()->total_interest_credited);

        try {
            $processor->submit($investment, $user->id, [
                'type' => 'account_balance',
                'method' => 'Account Balance',
            ], '12000000-0000-4000-8000-000000000002');
            $this->fail('A second submission for the same pending period should be rejected.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('already awaiting review', $e->getMessage());
        }
        $this->assertSame(1, CompoundInvestmentTopUp::count());
        $this->assertSame(1, DB::table('tp__transactions')->where('type', 'Compound Top-up Reservation')->count());

        $processor->approve($topup, (object) ['id' => 7, 'firstName' => 'Test', 'lastName' => 'Admin']);

        $investment->refresh();
        $this->assertSame(5100.0, (float) $investment->total_contributions);
        $this->assertSame(0.0, (float) $investment->total_interest_credited);
        $this->assertSame('2026-12-02', $investment->next_topup_due_at->toDateString());
        $this->assertSame(150.0, (float) $user->fresh()->account_bal);
    }

    public function test_rejection_refunds_reserved_balance_and_allows_a_new_attempt_for_the_same_period(): void
    {
        $user = $this->makeUser(600);
        $investment = $this->makeInvestment($user, 500, 'weekly');
        $processor = new CompoundInvestmentTopUpProcessor();
        $payment = ['type' => 'account_balance', 'method' => 'Account Balance'];
        $admin = (object) ['id' => 8, 'firstName' => 'Test', 'lastName' => 'Admin'];

        $first = $processor->submit($investment, $user->id, $payment, '22000000-0000-4000-8000-000000000001');
        $this->assertSame(500.0, (float) $first->amount);
        $this->assertSame('weekly', $first->frequency);
        $this->assertSame(100.0, (float) $user->fresh()->account_bal);
        $processor->reject($first, $admin, 'Payment could not be verified.');

        $this->assertSame(600.0, (float) $user->fresh()->account_bal);
        $this->assertSame(1, DB::table('tp__transactions')->where('type', 'Compound Top-up Refund')->count());
        $this->assertSame('rejected', $first->fresh()->status);

        $retry = $processor->submit($investment, $user->id, $payment, '22000000-0000-4000-8000-000000000002');
        $this->assertSame(2, $retry->attempt_number);
        $this->assertSame(100.0, (float) $user->fresh()->account_bal);
        $this->assertSame(2, CompoundInvestmentTopUp::count());
    }

    public function test_manual_deposit_submission_does_not_deduct_balance_and_exact_configured_amount_is_used(): void
    {
        $user = $this->makeUser(0);
        $investment = $this->makeInvestment($user, 1000, 'monthly');
        $topup = (new CompoundInvestmentTopUpProcessor())->submit(
            $investment,
            $user->id,
            [
                'type' => 'manual_deposit',
                'method' => 'USDT',
                'currency' => 'USDT',
                'network' => 'TRC20',
                'reference' => 'tx-reference',
                'proof' => 'uploads/proof.png',
                'wallet_address' => 'test-wallet',
            ],
            '32000000-0000-4000-8000-000000000001'
        );

        $this->assertSame(1000.0, (float) $topup->amount);
        $this->assertSame('monthly', $topup->frequency);
        $this->assertSame('USDT', $topup->payment_method);
        $this->assertSame('TRC20', $topup->payment_network);
        $this->assertSame('uploads/proof.png', $topup->proof);
        $this->assertFalse($topup->balance_deducted);
        $this->assertSame(0.0, (float) $user->fresh()->account_bal);
        $this->assertSame(0, DB::table('tp__transactions')->count());
    }

    private function makeUser(float $balance): User
    {
        $id = DB::table('users')->insertGetId([
            'name' => 'Recurring Top-Up User',
            'account_bal' => $balance,
        ]);

        return User::findOrFail($id);
    }

    private function makeInvestment(User $user, float $amount, string $frequency): CompoundInvestment
    {
        return CompoundInvestment::create([
            'reference' => 'CI-TEST-' . strtoupper(bin2hex(random_bytes(3))),
            'submission_key' => (string) \Illuminate\Support\Str::uuid(),
            'user' => $user->id,
            'status' => CompoundInvestment::STATUS_ACTIVE,
            'starting_amount' => 5000,
            'period_return_rate' => 27.8,
            'duration_value' => 12,
            'duration_unit' => $frequency,
            'recurring_topup' => $amount,
            'recurring_frequency' => $frequency,
            'total_interest_credited' => 0,
            'total_contributions' => 5000,
            'start_date' => '2026-11-30',
            'end_date' => '2027-12-30',
            'next_topup_due_at' => CompoundTopUpSchedule::firstDueDate(Carbon::parse('2026-11-30'), $frequency)->toDateString(),
        ]);
    }

    private function createTestSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->float('account_bal')->nullable();
            $table->timestamps();
        });

        Schema::create('compound_investments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('reference')->unique();
            $table->string('submission_key')->unique();
            $table->unsignedBigInteger('user');
            $table->string('status');
            $table->decimal('starting_amount', 16, 2)->default(0);
            $table->decimal('period_return_rate', 8, 2)->default(0);
            $table->decimal('duration_value', 8, 2)->default(1);
            $table->string('duration_unit', 10)->default('monthly');
            $table->decimal('recurring_topup', 16, 2)->default(0);
            $table->string('recurring_frequency', 10)->default('monthly');
            $table->decimal('total_interest_credited', 18, 2)->default(0);
            $table->decimal('total_contributions', 18, 2)->default(0);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('next_topup_due_at')->nullable();
            $table->timestamps();
        });

        Schema::create('compound_investment_activities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('investment_id');
            $table->string('action', 40);
            $table->string('actor_type', 20)->default('system');
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_name')->nullable();
            $table->text('description')->nullable();
            $table->text('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('compound_investment_topups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('investment_id');
            $table->unsignedBigInteger('user_id');
            $table->decimal('amount', 16, 2);
            $table->string('frequency', 10);
            $table->date('scheduled_for');
            $table->unsignedInteger('attempt_number')->default(1);
            $table->string('status', 20)->default('pending');
            $table->string('submission_key', 36)->unique();
            $table->string('payment_method', 100);
            $table->string('payment_currency', 100)->nullable();
            $table->string('payment_network', 80)->nullable();
            $table->string('payment_reference', 191)->nullable();
            $table->string('wallet_address', 191)->nullable();
            $table->string('proof', 191)->nullable();
            $table->boolean('balance_deducted')->default(false);
            $table->timestamp('balance_refunded_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->string('reviewed_by_name', 191)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
            $table->unique(['investment_id', 'scheduled_for', 'attempt_number']);
        });

        Schema::create('tp__transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('plan')->nullable();
            $table->integer('user')->nullable();
            $table->string('amount')->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
        });
    }
}
