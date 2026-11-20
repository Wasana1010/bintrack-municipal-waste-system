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
       Schema::create('areas', function (Blueprint $table) {
    $table->id('a_id');
    $table->foreignId('m_id')->constrained('municipal_councils', 'm_id')->onDelete('cascade');
    $table->string('area_name');
    
    // Area Center Coordinates
    $table->decimal('latitude', 10, 8)->nullable();
    $table->decimal('longitude', 11, 8)->nullable();
    
    $table->timestamps();
});
    }

    /**
     * Reverse themigrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};
