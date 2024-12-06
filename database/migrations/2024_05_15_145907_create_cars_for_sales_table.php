<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars_for_sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('Car_Brand_Id');
            $table->string('Model');
            $table->string('Type');
            $table->string('Car_Class');
            $table->string('Car_Transmission');
            $table->string('Propulsion_Type');
            $table->string('Engine_Type');
            $table->string('Engine_Size');
            $table->string('Fuel_Tank_Capacity');
            $table->string('Fuel_Type');
            $table->string('Fuel_Economy');
            $table->string('Number_Of_Seats');
            $table->string('Agency_Warranty');
            $table->string('Number_Of_Cars')->nullable();
            $table->string('Deposit_Amount');
            $table->string('Price');
            $table->timestamps();
            $table->foreign('Car_Brand_Id')->references('id')->on('car_brands')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

            Schema::dropIfExists('cars_for_sales');

    }
};
