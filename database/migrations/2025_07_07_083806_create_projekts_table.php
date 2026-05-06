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
        Schema::create('projekts', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('titel');
            $table->integer('start');
            $table->integer('ende');
            $table->integer('dauer');
            $table->foreignId('standort_id')->constrained('id')->on('standorts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projekts');
    }
};
