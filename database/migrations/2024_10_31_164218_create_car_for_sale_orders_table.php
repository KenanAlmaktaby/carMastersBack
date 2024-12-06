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
        Schema::create('car_for_sale_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('car_color_id');
            $table->string('deposit_amount');
            $table->string('remaining_amount');
            $table->string('total_price')->nullable();
            $table->string('front_face_of_id_image');
            $table->string('back_face_of_id_image');
            $table->string('father_name');
            $table->string('mother_name');
            $table->string('place_of_birth');
            $table->date('date_of_birth');
            $table->string('national_number');
            $table->string('registration');
            $table->string('registration_number');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('car_color_id')->references('id')->on('car_colors')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_for_sale_orders');
    }
};
