<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $ruangans = Ruangan::with(['kategori', 'fasilitas'])
            ->where('status', 'tersedia')
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->when($request->filled('kapasitas'), function ($query) use ($request) {
                $query->where('kapasitas', '>=', $request->kapasitas);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $kategoris = \App\Models\Kategori::where('is_active', true)
            ->orderBy('nama')
            ->get();

        return view('customer.ruangan.index', compact(
            'ruangans',
            'kategoris'
        ));
    }

    public function show(Ruangan $ruangan)
    {
        abort_unless($ruangan->status === 'tersedia', 404);

        $ruangan->load(['kategori', 'fasilitas']);

        return view('customer.ruangan.show', compact('ruangan'));
    }
}
