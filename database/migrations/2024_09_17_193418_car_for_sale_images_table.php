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
        Schema::create('car_for_sale_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('car_color_id');
            $table->string('url');
            $table->foreign('car_color_id')->references('id')->on('car_colors')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_for_sale_images');

    }
};
