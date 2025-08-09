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
        Schema::create('car_order_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cart_item_id');
            $table->date('birth_date');
            $table->string('place_of_birth');
            $table->string('national_id');
            $table->string('id_front_face')->nullable();
            $table->string('id_back_face')->nullable();
            $table->string('driving_license')->nullable();
            $table->timestamps();

            $table->foreign('cart_item_id')->references('id')->on('cart_items')->onDelete('cascade');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('car_order_details');
    }
};
