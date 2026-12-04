<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganStatusController extends Controller
{
    public function index()
    {
        $ruangans = Ruangan::with('kategori')->orderBy('nama')->get();
        return view('petugas.ruangan-status.index', compact('ruangans'));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:tersedia,digunakan,maintenance'],
        ]);

        $ruangan->update(['status' => $validated['status']]);

        return back()->with('success', "Status {$ruangan->nama} diperbarui menjadi " . ucfirst($validated['status']) . '.');
    }
}