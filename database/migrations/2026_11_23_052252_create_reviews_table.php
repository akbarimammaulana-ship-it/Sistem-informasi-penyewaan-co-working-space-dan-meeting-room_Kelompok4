<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('ruangan_id')
                ->constrained('ruangans')
                ->restrictOnDelete();

            $table->unsignedTinyInteger('rating');

            $table->text('komentar')->nullable();

            $table->boolean('is_visible')->default(true);

            $table->timestamps();

            $table->unique(['booking_id', 'ruangan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};