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
        Schema::create('admins', function (Blueprint $table) {
            $table->id('u_id');
            $table->foreignId('m_id')->constrained('municipal_councils','m_id')->onDelete('cascade');
            $table->String('u_name');
            $table->String('u_email');
            $table->String('u_nic');
            $table->String('u_tele');
            $table->String('u_password');
            $table->timestamps();    
            
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
