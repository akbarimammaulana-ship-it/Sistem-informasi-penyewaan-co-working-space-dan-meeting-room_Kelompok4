<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Kampanye &amp; Voucher</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Tambah Kode Promo Baru</h1>
            </div>
            <a href="{{ route('admin.promos.index') }}" class="wh-btn-soft">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.promos.store') }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="text-rose-700 text-xs font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Kode Promo / Voucher</label>
                    <input type="text" name="kode_promo" value="{{ old('kode_promo') }}" required placeholder="Contoh: HEMAT25" class="wh-input uppercase font-bold">
                </div>
                <div>
                    <label class="wh-label">Nama Promo</label>
                    <input type="text" name="nama_promo" value="{{ old('nama_promo') }}" required placeholder="Contoh: Diskon Pengguna Baru" class="wh-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Tipe Diskon</label>
                    <select name="tipe_diskon" required class="wh-input">
                        <option value="persen" @selected(old('tipe_diskon') === 'persen')>Persentase (%)</option>
                        <option value="nominal" @selected(old('tipe_diskon') === 'nominal')>Potongan Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="wh-label">Nilai Diskon</label>
                    <input type="number" name="nilai_diskon" value="{{ old('nilai_diskon') }}" min="1" required placeholder="Contoh: 20 atau 50000" class="wh-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Minimal Transaksi (Rp)</label>
                    <input type="number" name="min_transaksi" value="{{ old('min_transaksi', 0) }}" min="0" required class="wh-input">
                </div>
                <div>
                    <label class="wh-label">Kuota Penggunaan (Opsional)</label>
                    <input type="number" name="kuota" value="{{ old('kuota') }}" min="1" class="wh-input">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Mulai Berlaku (Opsional)</label>
                    <input type="date" name="mulai_berlaku" value="{{ old('mulai_berlaku') }}" class="wh-input">
                </div>
                <div>
                    <label class="wh-label">Berakhir Pada (Opsional)</label>
                    <input type="date" name="berakhir_pada" value="{{ old('berakhir_pada') }}" class="wh-input">
                </div>
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" id="is_active" name="is_active" value="1" checked class="rounded border-[#D4E2E1] text-[#D59E34] focus:ring-[#D59E34]">
                <label for="is_active" class="text-sm font-semibold text-[#2A3E3D]">Aktifkan kode promo ini</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                <a href="{{ route('admin.promos.index') }}" class="wh-btn-soft">Batal</a>
                <button type="submit" class="wh-btn-gold">Simpan Promo</button>
            </div>
        </form>
    </div>
</x-app-layout>
