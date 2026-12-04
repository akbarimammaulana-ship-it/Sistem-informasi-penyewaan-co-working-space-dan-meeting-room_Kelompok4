<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Master Data</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Tambah Fasilitas</h1>
            </div>
            <a href="{{ route('admin.fasilitas.index') }}" class="wh-btn-soft">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form action="{{ route('admin.fasilitas.store') }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
            @csrf

            <div>
                <label class="wh-label">Nama Fasilitas</label>
                <input type="text" name="nama" value="{{ old('nama') }}" class="wh-input" placeholder="Contoh: Wi-Fi" required>
                @error('nama')
                    <p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="wh-label">Deskripsi</label>
                <textarea name="deskripsi" class="wh-input" rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="wh-label">Icon</label>
                <input type="text" name="icon" value="{{ old('icon') }}" class="wh-input" placeholder="Contoh: wifi">
                @error('icon')
                    <p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="wh-label">Status</label>
                <select name="is_active" class="wh-input" required>
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                <a href="{{ route('admin.fasilitas.index') }}" class="wh-btn-soft">Kembali</a>
                <button type="submit" class="wh-btn-gold">Simpan</button>
            </div>
        </form>
    </div>
</x-app-layout>
