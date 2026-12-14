<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddRecurringTopupScheduleToCompoundInvestments extends Migration
{
    public function up()
    {
        Schema::table('compound_investments', function (Blueprint $table) {
            if (!Schema::hasColumn('compound_investments', 'total_contributions')) {
                $table->decimal('total_contributions', 18, 2)->default(0)->after('total_interest_credited');
            }
            if (!Schema::hasColumn('compound_investments', 'next_topup_due_at')) {
                $table->date('next_topup_due_at')->nullable()->after('end_date');
            }
        });

        DB::table('compound_investments')->orderBy('id')->chunk(100, function ($investments) {
            foreach ($investments as $investment) {
                $updates = [];

                if (
                    in_array($investment->status, ['approved', 'active', 'completed'], true)
                    && (float) $investment->total_contributions <= 0
                    && (float) $investment->starting_amount > 0
                ) {
                    $updates['total_contributions'] = $investment->starting_amount;
                }

                $startDate = $investment->start_date
                    ?: ($investment->activated_at ?: ($investment->approved_at ?: $investment->created_at));
                if (
                    empty($investment->next_topup_due_at)
                    && $investment->status === 'active'
                    && (float) $investment->recurring_topup > 0
                    && !empty($startDate)
                ) {
                    $start = \Carbon\Carbon::parse($startDate);
                    switch ($investment->recurring_frequency) {
                        case 'daily':
                            $due = $start->addDay();
                            break;
                        case 'weekly':
                            $due = $start->addWeek();
                            break;
                        case 'monthly':
                        default:
                            $due = $start->addMonthNoOverflow();
                            break;
                    }
                    $updates['next_topup_due_at'] = $due->toDateString();
                }

                if ($updates) {
                    DB::table('compound_investments')->where('id', $investment->id)->update($updates);
                }
            }
        });
    }

    public function down()
    {
        Schema::table('compound_investments', function (Blueprint $table) {
            $columns = [];
            foreach (['total_contributions', 'next_topup_due_at'] as $column) {
                if (Schema::hasColumn('compound_investments', $column)) {
                    $columns[] = $column;
                }
            }
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
}
