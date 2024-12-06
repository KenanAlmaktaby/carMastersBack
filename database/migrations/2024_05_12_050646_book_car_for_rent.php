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
        Schema::create('book_car_for_rent', function (Blueprint $table) {
            $table->id();
            $table->json('Driving_certificate')->nullable();  
            $table->json('National_identity')->nullable();
            $table->integer('Price_After_Modification');
            $table->date('start_date_rent')->nullable();
            $table->date('end_date_rent')->nullable();
            $table->boolean('order_Status')->default(FALSE) ;
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('car_id');
            $table->foreign('car_id')->references('id')->on('carsforrents')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('book_car_for_rent', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->dropForeign(['car_id']);
            $table->dropColumn('car_id');
        });
    }
};
