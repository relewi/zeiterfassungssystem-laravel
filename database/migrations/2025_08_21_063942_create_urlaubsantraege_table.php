<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('urlaubsantraege', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('start_datum');
            $table->date('end_datum');
            $table->text('kommentar')->nullable();
            $table->enum('status', ['beantragt', 'genehmigt', 'abgelehnt'])->default('beantragt');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('urlaubsantraege');
    }
};

