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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id('co_id');
            $table->foreignId('c_id')->constrained('citizens','c_id')->onDelete('cascade');
            $table->foreignId('cat_id')->constrained('categories','cat_id')->onDelete('cascade');
            $table->text('co_description');
            $table->decimal('co_latitude', 10, 8);
            $table->decimal('co_longitude', 11, 8);
            $table->enum('status', ['Pending', 'In Progress', 'Resolved'])->default('Pending');
            $table->string('co_image')->nullable();
            $table->foreignId('a_id')->constrained('areas','a_id')->onDelete('cascade');
            $table->timestamps();   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
