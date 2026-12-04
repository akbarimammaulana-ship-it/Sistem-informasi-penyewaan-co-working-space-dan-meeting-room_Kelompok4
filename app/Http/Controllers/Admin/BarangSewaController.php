<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangSewa;
use Illuminate\Http\Request;

class BarangSewaController extends Controller
{
    public function index()
    {
        $barangs = BarangSewa::latest()->paginate(10);
        return view('admin.barang-sewa.index', compact('barangs'));
    }

    public function create()
    {
        return view('admin.barang-sewa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        BarangSewa::create($validated);

        return redirect()->route('admin.barang-sewa.index')->with('success', 'Barang sewa berhasil ditambahkan.');
    }

    public function edit(BarangSewa $barangSewa)
    {
        return view('admin.barang-sewa.edit', compact('barangSewa'));
    }

    public function update(Request $request, BarangSewa $barangSewa)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $barangSewa->update($validated);

        return redirect()->route('admin.barang-sewa.index')->with('success', 'Barang sewa berhasil diperbarui.');
    }

    public function destroy(BarangSewa $barangSewa)
    {
        if ($barangSewa->bookingBarangs()->exists()) {
            $barangSewa->update(['is_active' => false]);
            return back()->with('success', 'Barang memiliki riwayat sewa sehingga statusnya dinonaktifkan.');
        }

        $barangSewa->delete();
        return back()->with('success', 'Barang sewa berhasil dihapus.');
    }
}