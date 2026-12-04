<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Detail Workspace</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">{{ $ruangan->nama }}</h1>
            </div>
            <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-soft">
                &larr; Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <div class="wh-card p-6 sm:p-8 space-y-6">
        @if ($ruangan->foto)
            <div class="overflow-hidden rounded-[20px] bg-[#EAF1F1] border border-[#EAF1F1]">
                <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}"
                     alt="{{ $ruangan->nama }}"
                     class="w-full h-64 sm:h-80 md:h-96 object-cover">
            </div>
        @else
            <div class="w-full h-56 sm:h-72 rounded-[20px] bg-[#EAF1F1] flex flex-col items-center justify-center gap-2 text-[#6C8281]">
                <x-wh-icon name="rooms" class="w-10 h-10 text-[#D59E34]" />
                <span class="text-xs font-bold uppercase tracking-wider">Belum ada foto ruangan</span>
            </div>
        @endif

            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="px-3 py-1 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[11px] font-bold uppercase tracking-wider">
                        {{ $ruangan->kategori->nama ?? '-' }}
                    </span>
                    <h2 class="mt-3 text-2xl font-extrabold text-[#2A3E3D]">{{ $ruangan->nama }}</h2>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#6C8281]">Tarif Per Jam</p>
                    <p class="text-2xl font-extrabold text-[#D59E34]">
                        Rp{{ number_format($ruangan->harga_per_jam, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-[#6C8281] mt-0.5">
                        Harian: {{ $ruangan->harga_per_hari ? 'Rp' . number_format($ruangan->harga_per_hari, 0, ',', '.') : 'Belum tersedia' }}
                    </p>
                </div>
            </div>

            <p class="text-sm text-[#54706F] leading-relaxed">
                {{ $ruangan->deskripsi ?? 'Belum ada deskripsi.' }}
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kapasitas</p>
                    <p class="mt-1 text-base font-extrabold text-[#2A3E3D]">{{ $ruangan->kapasitas }} Orang</p>
                </div>
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Lokasi</p>
                    <p class="mt-1 text-base font-extrabold text-[#2A3E3D]">{{ $ruangan->lokasi ?? '-' }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Status</p>
                    <p class="mt-1 text-base font-extrabold text-emerald-700">{{ ucfirst($ruangan->status) }}</p>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857] mb-3">Fasilitas Termasuk</h3>
                <div class="flex flex-wrap gap-2">
                    @forelse ($ruangan->fasilitas as $fasilitas)
                        <span class="px-4 py-2 rounded-full bg-[#EAF1F1] text-[#3E5857] text-xs font-bold">
                            {{ $fasilitas->nama }}
                        </span>
                    @empty
                        <p class="text-xs text-[#6C8281]">Belum ada fasilitas.</p>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 border-t border-[#EAF1F1] flex flex-wrap gap-3">
                <a href="{{ route('customer.booking.create', $ruangan->id) }}" class="wh-btn-gold">
                    Pesan Ruangan Sekarang
                </a>
                <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-soft">
                    Kembali ke Katalog
                </a>
            </div>
    </div>
</x-app-layout>