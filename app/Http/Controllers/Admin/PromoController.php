<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->paginate(10);
        return view('admin.promos.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_promo' => ['required', 'string', 'max:50', 'unique:promos,kode_promo'],
            'nama_promo' => ['required', 'string', 'max:150'],
            'tipe_diskon' => ['required', 'in:persen,nominal'],
            'nilai_diskon' => ['required', 'numeric', 'min:1'],
            'minimal_transaksi' => ['nullable', 'numeric', 'min:0'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'mulai_berlaku' => ['nullable', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:mulai_berlaku'],
            'is_active' => ['boolean'],
        ]);

        $validated['kode_promo'] = strtoupper(trim($validated['kode_promo']));
        $validated['minimal_transaksi'] = $validated['minimal_transaksi'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active', true);

        Promo::create($validated);

        return redirect()->route('admin.promos.index')->with('success', 'Kode promo berhasil dibuat.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'kode_promo' => ['required', 'string', 'max:50', Rule::unique('promos', 'kode_promo')->ignore($promo->id)],
            'nama_promo' => ['required', 'string', 'max:150'],
            'tipe_diskon' => ['required', 'in:persen,nominal'],
            'nilai_diskon' => ['required', 'numeric', 'min:1'],
            'minimal_transaksi' => ['nullable', 'numeric', 'min:0'],
            'kuota' => ['nullable', 'integer', 'min:1'],
            'mulai_berlaku' => ['nullable', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:mulai_berlaku'],
            'is_active' => ['boolean'],
        ]);

        $validated['kode_promo'] = strtoupper(trim($validated['kode_promo']));
        $validated['minimal_transaksi'] = $validated['minimal_transaksi'] ?? 0;
        $validated['is_active'] = $request->boolean('is_active');

        $promo->update($validated);

        return redirect()->route('admin.promos.index')->with('success', 'Kode promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        $promo->delete();
        return back()->with('success', 'Kode promo berhasil dihapus.');
    }
}