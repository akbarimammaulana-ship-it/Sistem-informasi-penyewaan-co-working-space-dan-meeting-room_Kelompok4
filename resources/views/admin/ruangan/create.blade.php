<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Master Data</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Tambah Ruangan</h1>
            </div>
            <a href="{{ route('admin.ruangan.index') }}" class="wh-btn-soft">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form action="{{ route('admin.ruangan.store') }}" method="POST" enctype="multipart/form-data" class="wh-card p-6 sm:p-8 space-y-5">
            @csrf

            <div>
                <label class="wh-label">Nama Ruangan</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="wh-input" placeholder="Contoh: Meeting Room A" required>
                @error('nama')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="wh-label">Kategori</label>
                <select name="kategori_id" class="wh-input" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_id')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="wh-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="wh-input">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Kapasitas (orang)</label>
                    <input type="number" name="kapasitas" value="{{ old('kapasitas') }}" min="1" class="wh-input" required>
                    @error('kapasitas')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="wh-label">Lokasi</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" class="wh-input" placeholder="Contoh: Lantai 2">
                    @error('lokasi')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Harga Per Jam (Rp)</label>
                    <input type="number" name="harga_per_jam" value="{{ old('harga_per_jam') }}" min="0" step="0.01" class="wh-input" required>
                    @error('harga_per_jam')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="wh-label">Harga Per Hari (Rp)</label>
                    <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari') }}" min="0" step="0.01" class="wh-input">
                    @error('harga_per_hari')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="wh-label">Foto Ruangan</label>
                <input type="file" name="foto" accept="image/*" class="wh-input file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#3E5857] file:text-white">
                <p class="text-xs text-[#6C8281] mt-1">Format gambar dan ukuran maksimal 2 MB.</p>
                @error('foto')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="wh-label">Fasilitas</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-1">
                    @forelse ($fasilitas as $item)
                        <label class="flex items-center gap-2.5 p-3 rounded-2xl bg-[#F4F8F8] text-sm font-semibold text-[#2A3E3D] cursor-pointer">
                            <input type="checkbox" name="fasilitas[]" value="{{ $item->id }}"
                                   class="rounded border-[#D4E2E1] text-[#D59E34] focus:ring-[#D59E34]"
                                   {{ in_array($item->id, old('fasilitas', [])) ? 'checked' : '' }}>
                            {{ $item->nama }}
                        </label>
                    @empty
                        <p class="text-[#6C8281] text-xs">Belum ada fasilitas aktif. Tambahkan fasilitas terlebih dahulu.</p>
                    @endforelse
                </div>
                @error('fasilitas')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                @error('fasilitas.*')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="wh-label">Status</label>
                <select name="status" class="wh-input" required>
                    <option value="tersedia" {{ old('status', 'tersedia') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                <a href="{{ route('admin.ruangan.index') }}" class="wh-btn-soft">Kembali</a>
                <button type="submit" class="wh-btn-gold">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
