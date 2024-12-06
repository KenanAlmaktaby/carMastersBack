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
        Schema::create('payment', function (Blueprint $table) {
            $table->id();
            $table->integer('Price_Card');
            $table->string('Price_Type')->default('SR');;
          //  $table->unsignedBigInteger('book_car_for_rent_id');
          $table->unsignedBigInteger('book_id')->nullable();
          $table->foreign('book_id')->references('id')->on('book_car_for_rent')->onDelete('cascade'); // Add this line to create the column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
