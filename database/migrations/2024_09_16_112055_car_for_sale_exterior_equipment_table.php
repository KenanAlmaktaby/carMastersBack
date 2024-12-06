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
        Schema::create('car_for_sale_exterior_equipment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('car_sale_id');
            $table->unsignedBigInteger('exterior_equipment_id');
            $table->foreign('car_sale_id')->references('id')->on('cars_for_sales')->onDelete('cascade');
            $table->foreign('exterior_equipment_id')->references('id')->on('exterior_equipment')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_for_sale_exterior_equipment');
    }
};
