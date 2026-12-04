<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable()->after('nama_tamu_walkin');
            }
            if (! Schema::hasColumn('bookings', 'ulasan')) {
                $table->text('ulasan')->nullable()->after('rating');
            }
            if (! Schema::hasColumn('bookings', 'alasan_batal')) {
                $table->string('alasan_batal', 255)->nullable()->after('ulasan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['rating', 'ulasan', 'alasan_batal']);
        });
    }
};