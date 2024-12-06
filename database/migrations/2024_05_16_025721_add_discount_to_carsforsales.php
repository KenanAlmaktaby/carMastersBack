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
        Schema::table('cars_for_sales', function (Blueprint $table) {
            $table->decimal('Discount', 8, 2)->default(0.00);
            $table->boolean('offer_Status')->default(FALSE);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carsforsales', function (Blueprint $table) {
            //
        });
    }
};
