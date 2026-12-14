<?php

namespace Tests\Unit;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class CompoundRecurringTopUpMigrationTest extends TestCase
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

        Schema::create('compound_investments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status', 20);
            $table->decimal('starting_amount', 16, 2)->default(0);
            $table->string('recurring_frequency', 10)->default('monthly');
            $table->decimal('recurring_topup', 16, 2)->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });

        DB::table('compound_investments')->insert([
            [
                'id' => 1,
                'status' => 'active',
                'starting_amount' => 5000,
                'recurring_frequency' => 'weekly',
                'recurring_topup' => 500,
                'start_date' => '2026-11-30',
            ],
            [
                'id' => 2,
                'status' => 'pending',
                'starting_amount' => 1000,
                'recurring_frequency' => 'monthly',
                'recurring_topup' => 100,
                'start_date' => null,
            ],
        ]);
    }

    public function test_upgrade_migration_preserves_records_and_backfills_approved_contribution_schedule(): void
    {
        require_once base_path('database/migrations/2026_11_30_000001_add_recurring_topup_schedule_to_compound_investments.php');
        require_once base_path('database/migrations/2026_11_30_000002_create_compound_investment_topups_table.php');

        (new \AddRecurringTopupScheduleToCompoundInvestments())->up();
        (new \CreateCompoundInvestmentTopupsTable())->up();

        $this->assertTrue(Schema::hasTable('compound_investment_topups'));
        $this->assertTrue(Schema::hasColumn('compound_investments', 'total_contributions'));
        $this->assertTrue(Schema::hasColumn('compound_investments', 'next_topup_due_at'));
        $this->assertSame(5000.0, (float) DB::table('compound_investments')->where('id', 1)->value('total_contributions'));
        $this->assertSame('2026-12-07', DB::table('compound_investments')->where('id', 1)->value('next_topup_due_at'));
        $this->assertSame(0.0, (float) DB::table('compound_investments')->where('id', 2)->value('total_contributions'));
        $this->assertNull(DB::table('compound_investments')->where('id', 2)->value('next_topup_due_at'));
    }
}
