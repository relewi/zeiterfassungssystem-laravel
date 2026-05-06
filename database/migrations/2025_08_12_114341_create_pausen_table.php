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
    Schema::create('pausen', function (Blueprint $table) {
        $table->id();
        $table->foreignId('zeit_id')->constrained('zeit')->onDelete('cascade');
        $table->timestamp('start')->nullable();
        $table->timestamp('ende')->nullable();
        $table->integer('dauer')->nullable(); 
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pausen');
    }
};