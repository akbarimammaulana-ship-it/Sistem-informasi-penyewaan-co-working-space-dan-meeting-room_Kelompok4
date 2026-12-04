<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Front Desk Walk-In</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Buat Walk-in Booking</h1>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="wh-btn-soft">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-8 space-y-4">
            @if (session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('petugas.walk-in.store') }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="wh-label">Pilih Akun Customer (Jika Terdaftar)</label>
                        <select name="user_id" class="wh-input">
                            <option value="">-- Tamu Tanpa Akun (Isi Nama di Samping) --</option>
                            @foreach ($customers as $cust)
                                <option value="{{ $cust->id }}">{{ $cust->name }} ({{ $cust->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="wh-label">Nama Tamu Walk-in</label>
                        <input type="text" name="nama_tamu_walkin" placeholder="Contoh: Andi Wijaya" class="wh-input">
                    </div>
                </div>

                <div>
                    <label class="wh-label">Pilih Ruangan / Meja</label>
                    <select name="ruangan_id" required class="wh-input">
                        @foreach ($ruangans as $r)
                            <option value="{{ $r->id }}">{{ $r->nama }} — Rp {{ number_format($r->harga_per_jam, 0, ',', '.') }}/jam (Kapasitas {{ $r->kapasitas }} org)</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="wh-label">Tanggal</label>
                        <input type="date" name="tanggal_booking" value="{{ now()->toDateString() }}" required class="wh-input">
                    </div>
                    <div>
                        <label class="wh-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" value="09:00" required class="wh-input">
                    </div>
                    <div>
                        <label class="wh-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" value="11:00" required class="wh-input">
                    </div>
                </div>

                <div>
                    <h3 class="wh-label mb-3">Sewa Peralatan Tambahan (Opsional)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach ($barangs as $b)
                            <div class="flex items-center justify-between bg-[#F4F8F8] border border-[#DCE7E6] p-3.5 rounded-2xl">
                                <div>
                                    <p class="text-sm font-bold text-[#2A3E3D]">{{ $b->nama }}</p>
                                    <p class="text-xs text-[#6C8281]">Rp {{ number_format($b->harga_sewa, 0, ',', '.') }} (Stok: {{ $b->stok }})</p>
                                </div>
                                <input type="number" name="barang_qty[{{ $b->id }}]" min="0" max="{{ $b->stok }}" value="0"
                                       class="w-20 wh-input !py-1.5 text-center font-bold">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="wh-label">Kode Promo (Opsional)</label>
                    <input type="text" name="kode_promo" placeholder="WELCOME20" class="wh-input md:w-1/2 uppercase font-bold tracking-wider">
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                    <a href="{{ route('petugas.dashboard') }}" class="wh-btn-soft">Batal</a>
                    <button type="submit" class="wh-btn-gold">Simpan &amp; Konfirmasi Booking</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
