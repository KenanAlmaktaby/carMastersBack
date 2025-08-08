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
            $table->unsignedBigInteger('car_brand_id');
            $table->string('model');
            $table->string('type');
            $table->string('car_class');
            $table->string('car_transmission');
            $table->string('propulsion_type');
            $table->string('engine_type');
            $table->string('engine_size');
            $table->string('fuel_tank_capacity');
            $table->string('fuel_type');
            $table->string('fuel_economy');
            $table->string('color');
            $table->string('number_of_seats');
            $table->string('agency_warranty');
            $table->string('number_of_cars')->nullable();
            $table->string('deposit_amount');
            $table->string('price');
            $table->boolean('status');
            $table->timestamps();
            $table->foreign('car_brand_id')->references('id')->on('car_brands')->onDelete('cascade');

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
