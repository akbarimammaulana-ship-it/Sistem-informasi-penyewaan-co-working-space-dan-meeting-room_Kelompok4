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
        Schema::create('ruangans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kategori_id')
                ->constrained('kategoris')
                ->restrictOnDelete();

            $table->string('nama', 150);
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();

            $table->unsignedInteger('kapasitas');

            $table->decimal('harga_per_jam', 12, 2);
            $table->decimal('harga_per_hari', 12, 2)->nullable();

            $table->string('lokasi')->nullable();
            $table->string('foto')->nullable();

            $table->enum('status', [
                'tersedia',
                'maintenance',
                'nonaktif'
            ])->default('tersedia');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruangans');
    }
};
