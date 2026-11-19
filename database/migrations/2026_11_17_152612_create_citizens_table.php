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
        Schema::create('citizens', function (Blueprint $table) {
            $table->id('c_id');
            $table->foreignId('a_id')->constrained('areas','a_id')->onDelete('cascade');
            $table->String('c_name');
            $table->String('c_nic');
            $table->String('c_tele');
            $table->String('c_passward');
            $table->String('c_address');
            $table->String('c_email');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citizens');
    }
};
