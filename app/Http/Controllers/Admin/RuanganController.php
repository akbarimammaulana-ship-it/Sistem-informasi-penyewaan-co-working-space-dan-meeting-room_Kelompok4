<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RuanganController extends Controller
{
    public function index(Request $request)
    {
        $query = Ruangan::with(['kategori', 'fasilitas'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $ruangans = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama')->get();

        return view('admin.ruangan.index', compact('ruangans', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        $fasilitas = Fasilitas::orderBy('nama')->get();

        return view('admin.ruangan.create', compact('kategoris', 'fasilitas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'harga_per_jam' => ['required', 'numeric', 'min:0'],
            'harga_per_hari' => ['nullable', 'numeric', 'min:0'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:tersedia,tidak_tersedia,pemeliharaan'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['exists:fasilitas,id'],
        ]);

        $slug = Str::slug($validated['nama']);
        $baseSlug = $slug;
        $counter = 1;
        while (Ruangan::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        $validated['slug'] = $slug;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('ruangans', 'public');
        }

        $ruangan = Ruangan::create($validated);

        if ($request->has('fasilitas')) {
            $ruangan->fasilitas()->sync($request->fasilitas);
        }

        return redirect()
            ->route('admin.ruangan.index')
            ->with('success', 'Ruangan baru berhasil ditambahkan.');
    }

    public function show(Ruangan $ruangan)
    {
        $ruangan->load(['kategori', 'fasilitas', 'roomBlocks' => fn ($q) => $q->latest()->take(5)]);

        return view('admin.ruangan.show', compact('ruangan'));
    }

    public function edit(Ruangan $ruangan)
    {
        $ruangan->load('fasilitas');
        $kategoris = Kategori::orderBy('nama')->get();
        $fasilitas = Fasilitas::orderBy('nama')->get();

        return view('admin.ruangan.edit', compact('ruangan', 'kategoris', 'fasilitas'));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'harga_per_jam' => ['required', 'numeric', 'min:0'],
            'harga_per_hari' => ['nullable', 'numeric', 'min:0'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:tersedia,tidak_tersedia,pemeliharaan'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['exists:fasilitas,id'],
        ]);

        if ($ruangan->nama !== $validated['nama']) {
            $slug = Str::slug($validated['nama']);
            $baseSlug = $slug;
            $counter = 1;
            while (Ruangan::where('slug', $slug)->where('id', '!=', $ruangan->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        if ($request->hasFile('foto')) {
            if ($ruangan->foto && Storage::disk('public')->exists($ruangan->foto)) {
                Storage::disk('public')->delete($ruangan->foto);
            }
            $validated['foto'] = $request->file('foto')->store('ruangans', 'public');
        }

        $ruangan->update($validated);
        $ruangan->fasilitas()->sync($request->input('fasilitas', []));

        return redirect()
            ->route('admin.ruangan.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Ruangan $ruangan)
    {
        if ($ruangan->bookingDetails()->exists() || $ruangan->bookings()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena sudah memiliki riwayat pemesanan. Ubah status menjadi Tidak Tersedia jika ingin menonaktifkan.');
        }

        if ($ruangan->foto && Storage::disk('public')->exists($ruangan->foto)) {
            Storage::disk('public')->delete($ruangan->foto);
        }

        $ruangan->fasilitas()->detach();
        $ruangan->delete();

        return redirect()
            ->route('admin.ruangan.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }
}