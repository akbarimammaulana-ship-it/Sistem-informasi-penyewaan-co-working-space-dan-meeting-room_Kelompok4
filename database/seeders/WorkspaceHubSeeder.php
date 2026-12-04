<?php

namespace Database\Seeders;

use App\Models\BarangSewa;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\OperatingHour;
use App\Models\Promo;
use App\Models\Ruangan;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class WorkspaceHubSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Role Spatie
        $roleAdmin = Role::firstOrCreate(['name' => 'admin']);
        $rolePetugas = Role::firstOrCreate(['name' => 'petugas']);
        $roleCustomer = Role::firstOrCreate(['name' => 'customer']);

        // 2. Buat Akun Default
        $admin = User::firstOrCreate(
            ['email' => 'admin@workspacehub.test'],
            [
                'name' => 'Admin WorkspaceHub',
                'no_telepon' => '081200000001',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $admin->assignRole($roleAdmin);

        $petugas = User::firstOrCreate(
            ['email' => 'petugas@workspacehub.test'],
            [
                'name' => 'Petugas Front Desk',
                'no_telepon' => '081200000002',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $petugas->assignRole($rolePetugas);

        $customer = User::firstOrCreate(
            ['email' => 'customer@workspacehub.test'],
            [
                'name' => 'Budi Penyewa',
                'no_telepon' => '081200000003',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $customer->assignRole($roleCustomer);

        // 3. Jam Operasional
        // 3. Jam Operasional (0 = Minggu s/d 6 = Sabtu)
        $hariOperasional = [
            ['hari' => 1, 'jam_buka' => '08:00:00', 'jam_tutup' => '21:00:00', 'is_open' => true],
            ['hari' => 2, 'jam_buka' => '08:00:00', 'jam_tutup' => '21:00:00', 'is_open' => true],
            ['hari' => 3, 'jam_buka' => '08:00:00', 'jam_tutup' => '21:00:00', 'is_open' => true],
            ['hari' => 4, 'jam_buka' => '08:00:00', 'jam_tutup' => '21:00:00', 'is_open' => true],
            ['hari' => 5, 'jam_buka' => '08:00:00', 'jam_tutup' => '21:00:00', 'is_open' => true],
            ['hari' => 6, 'jam_buka' => '09:00:00', 'jam_tutup' => '18:00:00', 'is_open' => true],
            ['hari' => 0, 'jam_buka' => '09:00:00', 'jam_tutup' => '17:00:00', 'is_open' => false],
        ];
        foreach ($hariOperasional as $jam) {
            OperatingHour::updateOrCreate(['hari' => $jam['hari']], $jam);
        }

        // 4. Kategori & Fasilitas
        // 4. Kategori & Fasilitas
        $katMeeting = Kategori::firstOrCreate(
            ['nama' => 'Meeting Room'],
            ['deskripsi' => 'Ruang rapat privat untuk tim', 'is_active' => true]
        );
        $katCoworking = Kategori::firstOrCreate(
            ['nama' => 'Co-Working Desk'],
            ['deskripsi' => 'Meja kerja bersama fleksibel', 'is_active' => true]
        );

        $fasWifi = Fasilitas::firstOrCreate(['nama' => 'Wi-Fi High Speed'], ['is_active' => true]);
        $fasAc = Fasilitas::firstOrCreate(['nama' => 'AC & Ventilasi'], ['is_active' => true]);
        $fasWhiteboard = Fasilitas::firstOrCreate(['nama' => 'Smart Whiteboard'], ['is_active' => true]);

        // 5. Contoh Ruangan & Meja
        $ruangA = Ruangan::firstOrCreate(
            ['slug' => 'ruang-meeting-alpha'],
            [
                'kategori_id' => $katMeeting->id,
                'nama' => 'Ruang Meeting Alpha',
                'deskripsi' => 'Ruang rapat kapasitas 10 orang lengkap dengan smart TV.',
                'kapasitas' => 10,
                'harga_per_jam' => 100000,
                'harga_per_hari' => 650000,
                'harga_per_bulan' => 12000000,
                'lokasi' => 'Lantai 2 - Sayap Barat',
                'status' => 'tersedia',
            ]
        );
        $ruangA->fasilitas()->sync([$fasWifi->id, $fasAc->id, $fasWhiteboard->id]);

        $mejaB = Ruangan::firstOrCreate(
            ['slug' => 'dedicated-desk-01'],
            [
                'kategori_id' => $katCoworking->id,
                'nama' => 'Dedicated Desk 01',
                'deskripsi' => 'Meja kerja ergonomis dengan stopkontak pribadi.',
                'kapasitas' => 1,
                'harga_per_jam' => 25000,
                'harga_per_hari' => 150000,
                'harga_per_bulan' => 2500000,
                'lokasi' => 'Lantai 1 - Area Utama',
                'status' => 'tersedia',
            ]
        );
        $mejaB->fasilitas()->sync([$fasWifi->id, $fasAc->id]);

        // 6. Barang Sewa Tambahan
        BarangSewa::firstOrCreate(
            ['nama' => 'Proyektor HD + Layar'],
            ['deskripsi' => 'Proyektor HDMI siap pakai untuk presentasi', 'stok' => 5, 'harga_sewa' => 50000, 'is_active' => true]
        );
        BarangSewa::firstOrCreate(
            ['nama' => 'Wireless Mic & Speaker Portable'],
            ['deskripsi' => 'Paket audio untuk acara/workshop', 'stok' => 3, 'harga_sewa' => 75000, 'is_active' => true]
        );

        // 7. Promo Diskon
        Promo::firstOrCreate(
            ['kode_promo' => 'WELCOME20'],
            [
                'nama_promo' => 'Diskon Pengguna Baru 20%',
                'tipe_diskon' => 'persen',
                'nilai_diskon' => 20,
                'minimal_transaksi' => 50000,
                'kuota' => 100,
                'mulai_berlaku' => now()->subDay()->toDateString(),
                'berlaku_sampai' => now()->addMonths(3)->toDateString(),
                'is_active' => true,
            ]
        );

        // 8. Pengaturan Sistem
        $settings = [
            ['key' => 'denda_telat_per_jam', 'value' => '25000', 'label' => 'Tarif Denda Keterlambatan per Jam (Rp)', 'tipe' => 'number'],
            ['key' => 'batas_jam_pembatalan', 'value' => '24', 'label' => 'Batas Maksimal Pembatalan/Reschedule (Jam Sebelum Mulai)', 'tipe' => 'number'],
            ['key' => 'kebijakan_pembatalan', 'value' => 'Pembatalan maksimal 24 jam sebelum jadwal mulai untuk pengembalian dana penuh.', 'label' => 'Teks Kebijakan Pembatalan', 'tipe' => 'textarea'],
        ];
        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}