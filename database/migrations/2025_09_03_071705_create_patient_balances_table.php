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
        Schema::create('patient_balances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_order_id');
            $table->integer('balance');
            $table->string('service');
            $table->timestamps();
            
            $table->foreign('patient_order_id')->references('id')->on('patient_orders')->onDelete('cascade');
            $table->index(['patient_order_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('patient_balances');
    }
};
