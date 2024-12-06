<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

            Schema::create('carsforrents', function (Blueprint $table) {
                $table->id();
                $table->json('Images')->nullable();
                $table->unsignedBigInteger('Car_Brand_Id');
                $table->string('Model');
                $table->string('Type');
                $table->string('Car_Class');
                $table->string('Color');
                $table->string('Car_Transmission');
                $table->string('Propulsion_Type');
                $table->string('Engine_Size');
                $table->string('Fuel_Type');
                $table->string('Mileage');
                $table->string('Number_Of_Seats');
                $table->string('registration_plate');
                $table->string('Number_For_Rented_Time');
                $table->string('Price');
                $table->enum('price_type', ['daily', 'monthly'])->default('daily');
                $table->timestamps();
                $table->foreign('Car_Brand_Id')->references('id')->on('car_brands')->onDelete('cascade');

            });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carsforrents');
    }
};
