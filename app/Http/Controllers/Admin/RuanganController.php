<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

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
            $validated['foto'] = $this->uploadFoto($request->file('foto'));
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
            $this->deleteFoto($ruangan->foto);
            $validated['foto'] = $this->uploadFoto($request->file('foto'));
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

        $this->deleteFoto($ruangan->foto);

        $ruangan->fasilitas()->detach();
        $ruangan->delete();

        return redirect()
            ->route('admin.ruangan.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }

    private function getSupabaseConfig(): array
    {
        $url = env('SUPABASE_URL') ?: ($_SERVER['SUPABASE_URL'] ?? $_ENV['SUPABASE_URL'] ?? getenv('SUPABASE_URL') ?: '');
        $key = env('SUPABASE_SERVICE_ROLE_KEY') ?: ($_SERVER['SUPABASE_SERVICE_ROLE_KEY'] ?? $_ENV['SUPABASE_SERVICE_ROLE_KEY'] ?? getenv('SUPABASE_SERVICE_ROLE_KEY') ?: '');
        $bucket = env('SUPABASE_STORAGE_BUCKET') ?: ($_SERVER['SUPABASE_STORAGE_BUCKET'] ?? $_ENV['SUPABASE_STORAGE_BUCKET'] ?? getenv('SUPABASE_STORAGE_BUCKET') ?: 'uploads');

        return [
            rtrim((string) $url, '/'),
            (string) $key,
            (string) $bucket,
        ];
    }

    private function uploadFoto(UploadedFile $file): string
    {
        [$supabaseUrl, $supabaseKey, $bucket] = $this->getSupabaseConfig();

        if ($supabaseUrl !== '' && $supabaseKey !== '') {
            $extension = $file->getClientOriginalExtension() ?: 'jpg';
            $path = 'ruangans/' . Str::uuid() . '.' . $extension;

            $response = Http::withHeaders([
                'apikey' => $supabaseKey,
                'Authorization' => 'Bearer ' . $supabaseKey,
                'x-upsert' => 'true',
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $file->getMimeType() ?: 'application/octet-stream'
            )->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$path}");

            if (! $response->successful()) {
                throw new RuntimeException('Gagal upload foto ke Supabase Storage: ' . $response->body());
            }

            return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$path}";
        }

        if (! app()->isLocal()) {
            $missing = [];
            if ($supabaseUrl === '') {
                $missing[] = 'SUPABASE_URL';
            }
            if ($supabaseKey === '') {
                $missing[] = 'SUPABASE_SERVICE_ROLE_KEY';
            }

            throw new RuntimeException(
                'Variabel belum terbaca di Vercel: ' . implode(', ', $missing) . '. Pastikan sudah diisi di Vercel Environment Variables lalu Redeploy.'
            );
        }

        return $file->store('ruangans', 'public');
    }

    private function deleteFoto(?string $foto): void
    {
        if (! $foto) {
            return;
        }

        if (str_starts_with($foto, 'http')) {
            [$supabaseUrl, $supabaseKey, $bucket] = $this->getSupabaseConfig();
            $prefix = "{$supabaseUrl}/storage/v1/object/public/{$bucket}/";

            if ($supabaseUrl !== '' && $supabaseKey !== '' && str_starts_with($foto, $prefix)) {
                $objectPath = substr($foto, strlen($prefix));
                Http::withHeaders([
                    'apikey' => $supabaseKey,
                    'Authorization' => 'Bearer ' . $supabaseKey,
                ])->delete("{$supabaseUrl}/storage/v1/object/{$bucket}/{$objectPath}");
            }

            return;
        }

        if (Storage::disk('public')->exists($foto)) {
            Storage::disk('public')->delete($foto);
        }
    }
}