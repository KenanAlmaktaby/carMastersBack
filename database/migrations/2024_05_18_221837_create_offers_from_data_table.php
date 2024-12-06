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
        Schema::create('offers_from_data', function (Blueprint $table) {
            $table->id();
           $table->unsignedBigInteger('car_for_sale_id');
           $table->foreign('car_for_sale_id')->references('id')->on('cars_for_sales')->onDelete('cascade');
           $table->boolean('offer_Status')->default(FALSE) ;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers_from_data');
    }
};
