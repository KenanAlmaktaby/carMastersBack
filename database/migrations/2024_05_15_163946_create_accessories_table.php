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
        Schema::create('accessories', function (Blueprint $table) {
            $table->id();
            $table->json('Images')->nullable();
            $table->string('Name');
            $table->string('Brand');
            $table->string('Description');
            $table->string('Material')->nullable();
            $table->integer('price');
            $table->json('Features')->nullable();
            $table->string('Additional_information')->nullable();
            $table->integer('AllQuantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accessories');
    }
};
