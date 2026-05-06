<?php 

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Wichtig für DB::insert

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kategorien', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Standard'); // Optional: Spalte für Name
            $table->timestamps();
        });

        // Standard-Einträge einfügen
        DB::table('kategorien')->insert([
            ['id' => 1, 'name' => 'projekt 1'],
            ['id' => 2, 'name' => 'projekt 2'],
            ['id' => 3, 'name' => 'Home office'],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategorien');
    }
};
