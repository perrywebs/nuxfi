<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('upgrade_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->unsignedBigInteger('upgrade_package_id')->nullable();
            $table->foreign('upgrade_package_id')->references('id')->on('upgrade_packages')->nullOnDelete();

            // Snapshot of the package at the time of the request. The level is
            // always taken from here on approval so later edits to a package do
            // not silently change historical requests.
            $table->string('package_name');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 12)->default('USD');

            $table->unsignedBigInteger('payment_method_id')->nullable();
            $table->foreign('payment_method_id')->references('id')->on('wdmethods')->nullOnDelete();
            $table->string('payment_method_name')->nullable();
            $table->string('payment_network')->nullable();
            $table->text('wallet_address')->nullable();

            $table->string('transaction_reference')->nullable()->unique();
            $table->string('proof')->nullable();

            $table->string('status', 20)->default('pending');
            $table->text('rejection_reason')->nullable();

            $table->unsignedBigInteger('approved_by')->nullable();
            $table->string('approved_by_name')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->string('rejected_by_name')->nullable();
            $table->timestamp('rejected_at')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::dropIfExists('upgrade_requests');
    }
};
