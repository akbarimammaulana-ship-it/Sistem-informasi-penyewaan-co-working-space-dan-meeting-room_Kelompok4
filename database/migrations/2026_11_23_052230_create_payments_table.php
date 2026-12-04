<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->string('kode_pembayaran')->unique();

            $table->enum('metode', [
                'transfer_manual',
                'midtrans',
                'xendit',
            ]);

            $table->decimal('jumlah', 12, 2);

            $table->enum('status', [
                'menunggu',
                'diproses',
                'berhasil',
                'ditolak',
                'kedaluwarsa',
                'dikembalikan',
            ])->default('menunggu');

            $table->string('bukti_transfer')->nullable();

            $table->string('gateway_reference')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamp('dibayar_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};