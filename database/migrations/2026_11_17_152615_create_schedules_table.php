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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id('she_id');
            $table->date('she_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('Status')->default('Scheduled');
            $table->foreignId('v_id')->constrained('vehicles','v_id')->onDelete('cascade');
            $table->foreignId('a_id')->constrained('areas','a_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
