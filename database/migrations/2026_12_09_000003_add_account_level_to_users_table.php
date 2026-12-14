<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // The displayed level name is stored alongside the id so the user
            // keeps a readable level even if the package is later archived.
            $table->unsignedBigInteger('account_level_id')->nullable()->after('account_verify');
            $table->string('account_level')->nullable()->after('account_level_id');

            $table->foreign('account_level_id')->references('id')->on('upgrade_packages')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['account_level_id']);
            $table->dropColumn(['account_level_id', 'account_level']);
        });
    }
};
