<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Denda;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    public function index()
    {
        $dendas = Denda::with(['booking.user', 'pencatat'])->latest()->paginate(15);
        $bookings = Booking::with('user')
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->latest()
            ->take(50)
            ->get();
        $tarifPerJam = (int) (SystemSetting::where('key', 'denda_telat_per_jam')->value('value') ?? 25000);

        return view('petugas.denda.index', compact('dendas', 'bookings', 'tarifPerJam'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id'],
            'jenis' => ['required', 'in:keterlambatan,kerusakan,kehilangan'],
            'jumlah' => ['required', 'numeric', 'min:1000'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'status_bayar' => ['required', 'in:belum_lunas,lunas'],
        ]);

        $validated['dicatat_oleh'] = auth()->id();

        Denda::create($validated);

        return back()->with('success', 'Data denda berhasil dicatat.');
    }

    public function markPaid(Denda $denda)
    {
        $denda->update(['status_bayar' => 'lunas']);
        return back()->with('success', 'Denda ditandai telah lunas.');
    }
}