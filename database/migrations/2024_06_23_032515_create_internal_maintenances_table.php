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
        Schema::create('internal_maintenances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->integer('phone_number');
            $table->string('type_of_car');
            $table->date('date');
            $table->enum('periods', ['Pm', 'Am']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop any foreign key constraints if exist
        Schema::table('internal_maintenances', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    
        // Drop the external_maintenances table
        Schema::dropIfExists('internal_maintenances');
    }
};
