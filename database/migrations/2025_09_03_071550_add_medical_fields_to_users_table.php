<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile_1')->nullable();
            $table->string('mobile_2')->nullable();
            $table->string('national_id')->nullable();
            $table->decimal('referral_commission_percent', 5, 2)->nullable();
            $table->decimal('session_percent', 5, 2)->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->enum('user_type', ['superadmin', 'employee', 'doctor'])->default('employee');
            $table->json('related_service_types')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'mobile_1', 'mobile_2', 'national_id', 'referral_commission_percent',
                'session_percent', 'salary', 'user_type', 'related_service_types'
            ]);
        });
    }
};
