<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'no_telepon')) {
                $table->string('no_telepon', 20)->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('password');
            }
        });

        Schema::table('ruangans', function (Blueprint $table) {
            if (! Schema::hasColumn('ruangans', 'harga_per_bulan')) {
                $table->decimal('harga_per_bulan', 12, 2)->nullable()->after('harga_per_hari');
            }
        });

        if (! Schema::hasTable('barang_sewas')) {
            Schema::create('barang_sewas', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 150);
                $table->text('deskripsi')->nullable();
                $table->unsignedInteger('stok')->default(0);
                $table->decimal('harga_sewa', 12, 2)->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('booking_barangs')) {
            Schema::create('booking_barangs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('barang_sewa_id')->constrained('barang_sewas')->restrictOnDelete();
                $table->unsignedInteger('qty')->default(1);
                $table->decimal('harga_satuan', 12, 2);
                $table->decimal('subtotal', 12, 2);
                $table->enum('kondisi_keluar', ['baik', 'rusak_ringan'])->default('baik');
                $table->enum('kondisi_kembali', ['belum_kembali', 'baik', 'rusak', 'hilang'])->default('belum_kembali');
                $table->text('catatan_petugas')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('promos')) {
            Schema::create('promos', function (Blueprint $table) {
                $table->id();
                $table->string('kode_promo', 50)->unique();
                $table->string('nama_promo', 150);
                $table->enum('tipe_diskon', ['persen', 'nominal'])->default('persen');
                $table->decimal('nilai_diskon', 12, 2);
                $table->decimal('minimal_transaksi', 12, 2)->default(0);
                $table->unsignedInteger('kuota')->nullable();
                $table->unsignedInteger('digunakan')->default(0);
                $table->date('mulai_berlaku')->nullable();
                $table->date('berlaku_sampai')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'promo_id')) {
                $table->foreignId('promo_id')->nullable()->after('user_id')->constrained('promos')->nullOnDelete();
            }
            if (! Schema::hasColumn('bookings', 'diskon')) {
                $table->decimal('diskon', 12, 2)->default(0)->after('total_harga');
            }
            if (! Schema::hasColumn('bookings', 'tipe_booking')) {
                $table->enum('tipe_booking', ['online', 'walk_in'])->default('online')->after('status');
            }
            if (! Schema::hasColumn('bookings', 'nama_tamu_walkin')) {
                $table->string('nama_tamu_walkin', 150)->nullable()->after('tipe_booking');
            }
        });

        if (! Schema::hasTable('dendas')) {
            Schema::create('dendas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->enum('jenis', ['keterlambatan', 'kerusakan', 'kehilangan']);
                $table->decimal('jumlah', 12, 2);
                $table->text('keterangan')->nullable();
                $table->enum('status_bayar', ['belum_lunas', 'lunas'])->default('belum_lunas');
                $table->foreignId('dicatat_oleh')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->string('label', 150);
                $table->string('tipe', 30)->default('text');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('dendas');
        Schema::dropIfExists('booking_barangs');
        Schema::dropIfExists('barang_sewas');
    }
};