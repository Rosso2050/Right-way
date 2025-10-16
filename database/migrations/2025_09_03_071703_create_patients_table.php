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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('mobile_1');
            $table->string('mobile_2')->nullable();
            $table->string('national_id')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->text('address')->nullable();
            $table->json('chronic_diseases')->nullable();
            $table->json('allergies')->nullable();
            $table->json('surgeries')->nullable();
            $table->text('notes')->nullable();
            $table->enum('referral_source', ['doctor', 'patient', 'other'])->default('other');
            $table->unsignedBigInteger('referral_doctor_id')->nullable();
            $table->unsignedBigInteger('referral_patient_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            
            $table->foreign('referral_doctor_id')->references('id')->on('referral_doctors')->onDelete('set null');
            $table->foreign('referral_patient_id')->references('id')->on('patients')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index(['mobile_1', 'mobile_2']);
            $table->index(['national_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patients');
    }
};
