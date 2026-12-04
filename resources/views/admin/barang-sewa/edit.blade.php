<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Inventaris Tambahan</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Edit Barang Sewa: {{ $barangSewa->nama }}</h1>
            </div>
            <a href="{{ route('admin.barang-sewa.index') }}" class="wh-btn-soft">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.barang-sewa.update', $barangSewa) }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="text-rose-700 text-xs font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="wh-label">Nama Barang</label>
                <input type="text" name="nama" value="{{ old('nama', $barangSewa->nama) }}" required class="wh-input">
            </div>

            <div>
                <label class="wh-label">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" rows="3" class="wh-input">{{ old('deskripsi', $barangSewa->deskripsi) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Harga Sewa (Rp)</label>
                    <input type="number" name="harga_sewa" value="{{ old('harga_sewa', (int) $barangSewa->harga_sewa) }}" min="0" required class="wh-input">
                </div>
                <div>
                    <label class="wh-label">Jumlah Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $barangSewa->stok) }}" min="0" required class="wh-input">
                </div>
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $barangSewa->is_active)) class="rounded border-[#D4E2E1] text-[#D59E34] focus:ring-[#D59E34]">
                <label for="is_active" class="text-sm font-semibold text-[#2A3E3D]">Aktifkan untuk dapat disewa customer</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                <a href="{{ route('admin.barang-sewa.index') }}" class="wh-btn-soft">Batal</a>
                <button type="submit" class="wh-btn-gold">Perbarui Barang</button>
            </div>
        </form>
    </div>
</x-app-layout>
