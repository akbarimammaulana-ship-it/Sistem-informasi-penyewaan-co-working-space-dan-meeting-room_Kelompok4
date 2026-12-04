<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\BarangSewa;
use App\Models\Booking;
use App\Models\BookingBarang;
use App\Models\BookingDetail;
use App\Models\Promo;
use App\Models\RoomBlock;
use App\Models\Ruangan;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class BookingController extends Controller
{
    public function create(Ruangan $ruangan)
    {
        abort_unless($ruangan->status === 'tersedia', 404);

        $ruangan->load('kategori');
        $barangs = BarangSewa::where('is_active', true)
            ->where('stok', '>', 0)
            ->orderBy('nama')
            ->get();

        return view('customer.booking.create', compact('ruangan', 'barangs'));
    }

    public function store(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'tanggal_sewa' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i'],
            'kode_promo' => ['nullable', 'string', 'max:50'],
            'barang_qty' => ['nullable', 'array'],
            'barang_qty.*' => ['integer', 'min:0'],
        ]);

        $mulai = Carbon::parse($validated['tanggal_sewa'] . ' ' . $validated['jam_mulai']);
        $selesai = Carbon::parse($validated['tanggal_sewa'] . ' ' . $validated['jam_selesai']);

        if ($selesai->lessThanOrEqualTo($mulai)) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.',
            ]);
        }

        $durasiMenit = $mulai->diffInMinutes($selesai);

        $subtotalRuangan = round(
            (float) $ruangan->harga_per_jam * $durasiMenit / 60,
            2
        );

        $booking = DB::transaction(function () use (
            $ruangan,
            $validated,
            $mulai,
            $selesai,
            $subtotalRuangan
        ) {
            $ruanganTerkunci = Ruangan::whereKey($ruangan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($ruanganTerkunci->status !== 'tersedia') {
                throw ValidationException::withMessages([
                    'ruangan' => 'Ruangan ini sedang tidak tersedia.',
                ]);
            }

            $jadwalBentrok = BookingDetail::query()
                ->join('bookings', 'booking_details.booking_id', '=', 'bookings.id')
                ->where('booking_details.ruangan_id', $ruangan->id)
                ->whereDate('booking_details.tanggal_sewa', $validated['tanggal_sewa'])
                ->whereIn('bookings.status', [
                    'menunggu_pembayaran',
                    'menunggu_verifikasi',
                    'dikonfirmasi',
                ])
                ->where('booking_details.jam_mulai', '<', $validated['jam_selesai'])
                ->where('booking_details.jam_selesai', '>', $validated['jam_mulai'])
                ->exists();

            if ($jadwalBentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal ruangan sudah dipesan pada waktu tersebut.',
                ]);
            }

            $blokirBentrok = RoomBlock::where('ruangan_id', $ruangan->id)
                ->where('mulai', '<', $selesai)
                ->where('selesai', '>', $mulai)
                ->exists();

            if ($blokirBentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Ruangan tidak tersedia pada waktu tersebut.',
                ]);
            }

            $subtotalBarang = 0;
            $itemDipilih = [];

            foreach ($validated['barang_qty'] ?? [] as $barangId => $qty) {
                $qty = (int) $qty;
                if ($qty > 0) {
                    $barang = BarangSewa::whereKey($barangId)->lockForUpdate()->firstOrFail();
                    if (! $barang->is_active || $barang->stok < $qty) {
                        throw ValidationException::withMessages([
                            'barang_qty' => "Stok {$barang->nama} tidak mencukupi (tersedia: {$barang->stok}).",
                        ]);
                    }
                    $sub = round((float) $barang->harga_sewa * $qty, 2);
                    $subtotalBarang += $sub;
                    $itemDipilih[] = [
                        'barang' => $barang,
                        'qty' => $qty,
                        'subtotal' => $sub,
                    ];
                }
            }

            $totalKotor = $subtotalRuangan + $subtotalBarang;
            $diskon = 0;
            $promoId = null;

            if (! empty($validated['kode_promo'])) {
                $kode = strtoupper(trim($validated['kode_promo']));
                $today = now()->toDateString();

                $promo = Promo::where('kode_promo', $kode)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (! $promo) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Kode promo tidak ditemukan atau sudah tidak aktif.',
                    ]);
                }

                if (($promo->mulai_berlaku && $today < $promo->mulai_berlaku->toDateString()) ||
                    ($promo->berlaku_sampai && $today > $promo->berlaku_sampai->toDateString())) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Kode promo di luar masa berlaku.',
                    ]);
                }

                if ($promo->kuota !== null && $promo->digunakan >= $promo->kuota) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Kuota kode promo sudah habis.',
                    ]);
                }

                if ($totalKotor < (float) $promo->minimal_transaksi) {
                    throw ValidationException::withMessages([
                        'kode_promo' => 'Minimal transaksi untuk promo ini adalah Rp' . number_format($promo->minimal_transaksi, 0, ',', '.'),
                    ]);
                }

                $diskon = $promo->tipe_diskon === 'persen'
                    ? round($totalKotor * ((float) $promo->nilai_diskon / 100), 2)
                    : min($totalKotor, (float) $promo->nilai_diskon);

                $promoId = $promo->id;
                $promo->increment('digunakan');
            }

            $booking = Booking::create([
                'kode_booking' => 'WHB-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
                'user_id' => auth()->id(),
                'promo_id' => $promoId,
                'tanggal_booking' => now()->toDateString(),
                'total_harga' => $totalKotor,
                'diskon' => $diskon,
                'status' => 'menunggu_pembayaran',
                'tipe_booking' => 'online',
                'qr_token' => Str::uuid(),
            ]);

            BookingDetail::create([
                'booking_id' => $booking->id,
                'ruangan_id' => $ruangan->id,
                'tanggal_sewa' => $validated['tanggal_sewa'],
                'jam_mulai' => $validated['jam_mulai'],
                'jam_selesai' => $validated['jam_selesai'],
                'harga' => $ruanganTerkunci->harga_per_jam,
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

            return $booking;
        });

        return redirect()
            ->route('customer.payment.create', $booking->id)
            ->with('success', 'Pemesanan berhasil dibuat. Kode booking: ' . $booking->kode_booking . '. Silakan lakukan pembayaran.');
    }

    public function index()
    {
        $bookings = Booking::with(['details.ruangan'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.booking.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        $booking->load(['details.ruangan', 'bookingBarangs.barangSewa', 'promo', 'dendas']);

        $qrCode = null;

        if (
            $booking->status === 'dikonfirmasi' &&
            $booking->checked_in_at === null
        ) {
            $qrUrl = route('attendance.qr.show', [
                'token' => $booking->qr_token,
            ]);

            $qrCode = 'data:image/svg+xml;base64,' . base64_encode(
                QrCode::format('svg')
                    ->size(250)
                    ->margin(1)
                    ->generate($qrUrl)
            );
        }

        $batasJam = (int) (SystemSetting::where('key', 'batas_jam_pembatalan')->value('value') ?? 24);
        $detailPertama = $booking->details->first();
        $bisaUbahJadwal = false;

        if ($detailPertama && Gate::allows('cancel', $booking)) {
            $tanggalSewa = Carbon::parse($detailPertama->tanggal_sewa)->toDateString();
            $waktuMulaiSewa = Carbon::parse($tanggalSewa . ' ' . $detailPertama->jam_mulai);
            $bisaUbahJadwal = now()->diffInHours($waktuMulaiSewa, false) >= $batasJam;
        }

        return view('customer.booking.show', compact('booking', 'qrCode', 'bisaUbahJadwal', 'batasJam'));
    }

    public function reschedule(Request $request, Booking $booking)
    {
        Gate::authorize('update', $booking);

        $validated = $request->validate([
            'tanggal_sewa' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        $detail = $booking->details()->firstOrFail();
        $batasJam = (int) (SystemSetting::where('key', 'batas_jam_pembatalan')->value('value') ?? 24);
        $tanggalLama = Carbon::parse($detail->tanggal_sewa)->toDateString();
        $waktuLama = Carbon::parse($tanggalLama . ' ' . $detail->jam_mulai);

        if (now()->diffInHours($waktuLama, false) < $batasJam) {
            return back()->with('error', "Reschedule hanya dapat dilakukan maksimal {$batasJam} jam sebelum jadwal sewa dimulai.");
        }

        $mulaiBaru = Carbon::parse($validated['tanggal_sewa'] . ' ' . $validated['jam_mulai']);
        $selesaiBaru = Carbon::parse($validated['tanggal_sewa'] . ' ' . $validated['jam_selesai']);

        // Durasi baru tidak boleh melebihi durasi awal yang sudah dibayar
        $durasiLamaMenit = Carbon::parse($tanggalLama . ' ' . $detail->jam_mulai)
            ->diffInMinutes(Carbon::parse($tanggalLama . ' ' . $detail->jam_selesai));

        if ($mulaiBaru->diffInMinutes($selesaiBaru) !== $durasiLamaMenit) {
            return back()->with('error', 'Durasi jadwal baru harus sama dengan durasi pemesanan awal (' . ($durasiLamaMenit / 60) . ' jam).');
        }

        $jadwalBentrok = BookingDetail::query()
            ->join('bookings', 'booking_details.booking_id', '=', 'bookings.id')
            ->where('booking_details.ruangan_id', $detail->ruangan_id)
            ->where('bookings.id', '!=', $booking->id)
            ->whereDate('booking_details.tanggal_sewa', $validated['tanggal_sewa'])
            ->whereIn('bookings.status', ['menunggu_pembayaran', 'menunggu_verifikasi', 'dikonfirmasi'])
            ->where('booking_details.jam_mulai', '<', $validated['jam_selesai'])
            ->where('booking_details.jam_selesai', '>', $validated['jam_mulai'])
            ->exists();

        if ($jadwalBentrok) {
            return back()->with('error', 'Jadwal pengganti sudah terisi pada tanggal dan jam tersebut.');
        }

        $blokirBentrok = RoomBlock::where('ruangan_id', $detail->ruangan_id)
            ->where('mulai', '<', $selesaiBaru)
            ->where('selesai', '>', $mulaiBaru)
            ->exists();

        if ($blokirBentrok) {
            return back()->with('error', 'Ruangan sedang dalam pemeliharaan pada waktu pengganti tersebut.');
        }

        $detail->update([
            'tanggal_sewa' => $validated['tanggal_sewa'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
        ]);

        return back()->with('success', 'Jadwal pemesanan berhasil diubah (reschedule).');
    }

    public function cancel(Request $request, Booking $booking)
    {
        Gate::authorize('cancel', $booking);

        $validated = $request->validate([
            'alasan_batal' => ['required', 'string', 'max:255'],
        ]);

        $detail = $booking->details()->first();
        $batasJam = (int) (SystemSetting::where('key', 'batas_jam_pembatalan')->value('value') ?? 24);

        if ($detail) {
            $tanggalSewa = Carbon::parse($detail->tanggal_sewa)->toDateString();
            $waktuMulai = Carbon::parse($tanggalSewa . ' ' . $detail->jam_mulai);
            if (now()->diffInHours($waktuMulai, false) < $batasJam) {
                return back()->with('error', "Pembatalan hanya diizinkan maksimal {$batasJam} jam sebelum jadwal dimulai.");
            }
        }

        DB::transaction(function () use ($booking, $validated) {
            // Kembalikan stok barang sewa tambahan
            foreach ($booking->bookingBarangs as $item) {
                $item->barangSewa->increment('stok', $item->qty);
            }

            // Kembalikan kuota promo jika ada
            if ($booking->promo_id && $booking->promo) {
                $booking->promo->decrement('digunakan');
            }

            $booking->update([
                'status' => 'dibatalkan',
                'alasan_batal' => $validated['alasan_batal'],
            ]);
        });

        return back()->with('success', 'Pemesanan telah dibatalkan dan stok barang sewa telah dikembalikan.');
    }

    public function review(Request $request, Booking $booking)
    {
        Gate::authorize('review', $booking);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'ulasan' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update([
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih atas rating dan ulasan Anda!');
    }
}