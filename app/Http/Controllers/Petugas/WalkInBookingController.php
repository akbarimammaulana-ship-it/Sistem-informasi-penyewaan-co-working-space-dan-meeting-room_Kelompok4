<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\BarangSewa;
use App\Models\Booking;
use App\Models\BookingBarang;
use App\Models\BookingDetail;
use App\Models\Promo;
use App\Models\Ruangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalkInBookingController extends Controller
{
    public function create()
    {
        $ruangans = Ruangan::where('status', 'tersedia')->get();
        $barangs = BarangSewa::where('is_active', true)->where('stok', '>', 0)->get();
        $customers = User::role('customer')->where('is_active', true)->get();

        return view('petugas.walk-in.create', compact('ruangans', 'barangs', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nama_tamu_walkin' => ['required_without:user_id', 'nullable', 'string', 'max:150'],
            'ruangan_id' => ['required', 'exists:ruangans,id'],
            'tanggal_booking' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kode_promo' => ['nullable', 'string', 'max:50'],
            'barang_qty' => ['nullable', 'array'],
            'barang_qty.*' => ['integer', 'min:0'],
        ]);

        $ruangan = Ruangan::findOrFail($validated['ruangan_id']);
        $mulai = Carbon::parse($validated['tanggal_booking'] . ' ' . $validated['jam_mulai']);
        $selesai = Carbon::parse($validated['tanggal_booking'] . ' ' . $validated['jam_selesai']);
        $durasiJam = max(1, ceil($mulai->diffInMinutes($selesai) / 60));

        // Cek bentrok jadwal ruangan langsung di tabel booking_details
        $bentrok = BookingDetail::where('ruangan_id', $ruangan->id)
            ->where('tanggal_sewa', $validated['tanggal_booking'])
            ->where('jam_mulai', '<', $selesai->format('H:i:s'))
            ->where('jam_selesai', '>', $mulai->format('H:i:s'))
            ->whereHas('booking', function ($q) {
                $q->whereNotIn('status', ['cancelled', 'rejected', 'dibatalkan', 'ditolak']);
            })->exists();

        if ($bentrok) {
            return back()->withInput()->with('error', 'Ruangan sudah terpesan pada rentang jam tersebut.');
        }

        return DB::transaction(function () use ($validated, $ruangan, $durasiJam) {
            $subtotalRuangan = $ruangan->harga_per_jam * $durasiJam;
            $subtotalBarang = 0;
            $itemDipilih = [];

            foreach ($validated['barang_qty'] ?? [] as $barangId => $qty) {
                if ((int) $qty > 0) {
                    $barang = BarangSewa::lockForUpdate()->findOrFail($barangId);
                    if ($barang->stok < $qty) {
                        abort(422, "Stok {$barang->nama} tidak mencukupi.");
                    }
                    $sub = $barang->harga_sewa * $qty;
                    $subtotalBarang += $sub;
                    $itemDipilih[] = ['barang' => $barang, 'qty' => (int) $qty, 'subtotal' => $sub];
                }
            }

            $totalKotor = $subtotalRuangan + $subtotalBarang;
            $diskon = 0;
            $promoId = null;

            if (! empty($validated['kode_promo'])) {
                $promo = Promo::where('kode_promo', strtoupper(trim($validated['kode_promo'])))
                    ->where('is_active', true)
                    ->first();

                $minTransaksi = $promo->min_transaksi ?? $promo->minimal_transaksi ?? 0;

                if ($promo && $totalKotor >= $minTransaksi && ($promo->kuota === null || $promo->digunakan < $promo->kuota)) {
                    $diskon = $promo->tipe_diskon === 'persen'
                        ? ($totalKotor * ($promo->nilai_diskon / 100))
                        : min($totalKotor, $promo->nilai_diskon);
                    $promoId = $promo->id;
                    $promo->increment('digunakan');
                }
            }

            $totalAkhir = max(0, $totalKotor - $diskon);

            $booking = Booking::create([
                'kode_booking' => 'WLK-' . strtoupper(Str::random(6)),
                'user_id' => $validated['user_id'] ?? auth()->id(),
                'promo_id' => $promoId,
                'tanggal_booking' => $validated['tanggal_booking'],
                'total_harga' => $totalAkhir,
                'diskon' => $diskon,
                'status' => 'dikonfirmasi',
                'tipe_booking' => 'walk_in',
                'nama_tamu_walkin' => $validated['nama_tamu_walkin'] ?? null,
                'qr_token' => (string) Str::uuid(),
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'ruangan_id' => $ruangan->id,
                'tanggal_sewa' => $validated['tanggal_booking'],
                'jam_mulai' => $validated['jam_mulai'],
                'jam_selesai' => $validated['jam_selesai'],
                'harga' => $ruangan->harga_per_jam,
                'subtotal' => $subtotalRuangan,
            ]);

            foreach ($itemDipilih as $item) {
                BookingBarang::create([
                    'booking_id' => $booking->id,
                    'barang_sewa_id' => $item['barang']->id,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['barang']->harga_sewa,
                    'subtotal' => $item['subtotal'],
                    'kondisi_keluar' => 'baik',
                    'kondisi_kembali' => 'belum_kembali',
                ]);
                $item['barang']->decrement('stok', $item['qty']);
            }

            return redirect()->route('petugas.attendance.index')
                ->with('success', "Walk-in booking {$booking->kode_booking} berhasil dibuat.");
        });
    }
}