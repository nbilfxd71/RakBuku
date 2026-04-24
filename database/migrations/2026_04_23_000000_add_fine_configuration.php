<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('fine_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Konfigurasi Denda');
            $table->integer('fine_per_day')->default(5000); // Rp 5.000 per hari
            $table->integer('max_fine')->default(100000); // Max denda Rp 100.000
            $table->timestamps();
        });

        // Insert default configuration
        DB::table('fine_settings')->insert([
            'name' => 'Konfigurasi Denda',
            'fine_per_day' => 5000,
            'max_fine' => 100000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fine_settings');
    }
};
