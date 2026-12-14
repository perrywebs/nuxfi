<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompoundInvestmentTopupsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('compound_investment_topups')) {
            return;
        }

        Schema::create('compound_investment_topups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('investment_id');
            $table->unsignedBigInteger('user_id')->index();
            $table->decimal('amount', 16, 2);
            $table->string('frequency', 10);
            $table->date('scheduled_for');
            $table->unsignedInteger('attempt_number')->default(1);
            $table->string('status', 20)->default('pending')->index();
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

            $table->unique(
                ['investment_id', 'scheduled_for', 'attempt_number'],
                'compound_topups_investment_period_attempt_unique'
            );
            $table->index(['status', 'submitted_at'], 'compound_topups_status_submitted_index');
            $table->foreign('investment_id')
                ->references('id')
                ->on('compound_investments')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('compound_investment_topups');
    }
}
