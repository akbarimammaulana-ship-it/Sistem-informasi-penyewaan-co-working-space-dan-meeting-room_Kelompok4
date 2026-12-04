<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\BookingBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangHandoverController extends Controller
{
    public function index()
    {
        $items = BookingBarang::with(['booking.user', 'barangSewa'])
            ->latest()
            ->paginate(15);

        return view('petugas.barang-handover.index', compact('items'));
    }

    public function update(Request $request, BookingBarang $bookingBarang)
    {
        $validated = $request->validate([
            'kondisi_kembali' => ['required', 'in:belum_kembali,baik,rusak,hilang'],
            'catatan_petugas' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($bookingBarang, $validated) {
            $statusSebelumnya = $bookingBarang->kondisi_kembali;
            $statusBaru = $validated['kondisi_kembali'];

            // Kembalikan stok jika barang baru saja dikembalikan dalam kondisi baik/rusak (tidak hilang)
            if ($statusSebelumnya === 'belum_kembali' && in_array($statusBaru, ['baik', 'rusak'])) {
                $bookingBarang->barangSewa->increment('stok', $bookingBarang->qty);
            }

            $bookingBarang->update([
                'kondisi_kembali' => $statusBaru,
                'catatan_petugas' => $validated['catatan_petugas'] ?? null,
            ]);
        });

        return back()->with('success', 'Status serah terima / pengembalian barang diperbarui.');
    }
}