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
        Schema::create('external_maintenances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->integer('phone_number');
            $table->string('type_of_car');
            $table->string('color_of_car');
            $table->string('plate_number', 7)->nullable()->unique()->max(7);
            $table->string('model');
            $table->integer('year_of_manufacture');
            $table->string('location');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop any foreign key constraints if exist
        Schema::table('external_maintenances', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    
        // Drop the external_maintenances table
        Schema::dropIfExists('external_maintenances');
    }
};
