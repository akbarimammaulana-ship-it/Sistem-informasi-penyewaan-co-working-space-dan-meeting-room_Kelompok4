<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Detail Fasilitas</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">{{ $ruangan->nama }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.ruangan.edit', $ruangan->id) }}" class="wh-btn-gold">Edit Ruangan</a>
                <a href="{{ route('admin.ruangan.index') }}" class="wh-btn-soft">&larr; Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl wh-card overflow-hidden">
        @if ($ruangan->foto)
            <div class="h-64 bg-[#EAF1F1]">
                <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}" alt="{{ $ruangan->nama }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#EAF1F1] pb-4">
                <div>
                    <span class="px-3 py-1 rounded-full bg-[#EAF1F1] text-[#3E5857] text-xs font-bold">
                        {{ $ruangan->kategori->nama ?? '-' }}
                    </span>
                    <h2 class="text-xl font-extrabold text-[#2A3E3D] mt-2">{{ $ruangan->nama }}</h2>
                    <p class="text-xs text-[#6C8281]">Slug: {{ $ruangan->slug }}</p>
                </div>
                <span class="px-3.5 py-1.5 rounded-full text-xs font-extrabold uppercase tracking-wider
                    {{ $ruangan->status === 'tersedia' ? 'bg-emerald-50 text-emerald-700' : ($ruangan->status === 'pemeliharaan' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                    {{ str_replace('_', ' ', $ruangan->status) }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <span class="block text-[10px] font-bold uppercase text-[#6C8281]">Kapasitas</span>
                    <span class="mt-1 block text-base font-extrabold text-[#2A3E3D]">{{ $ruangan->kapasitas }} Orang</span>
                </div>
                <div class="p-4 rounded-2xl bg-[#FDF6E7]">
                    <span class="block text-[10px] font-bold uppercase text-[#B47D18]">Tarif Per Jam</span>
                    <span class="mt-1 block text-base font-extrabold text-[#2A3E3D]">Rp{{ number_format($ruangan->harga_per_jam, 0, ',', '.') }}</span>
                </div>
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <span class="block text-[10px] font-bold uppercase text-[#6C8281]">Lokasi</span>
                    <span class="mt-1 block text-sm font-extrabold text-[#2A3E3D]">{{ $ruangan->lokasi ?: '-' }}</span>
                </div>
            </div>

            @if ($ruangan->deskripsi)
                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857]">Deskripsi</h3>
                    <p class="text-sm text-[#2A3E3D] mt-1.5 leading-relaxed">{{ $ruangan->deskripsi }}</p>
                </div>
            @endif

            <div>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857]">Fasilitas</h3>
                @if ($ruangan->fasilitas->isNotEmpty())
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($ruangan->fasilitas as $fas)
                            <span class="px-3 py-1.5 rounded-full bg-[#EAF1F1] text-[#3E5857] text-xs font-bold">
                                {{ $fas->nama }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-[#6C8281] mt-1">Belum ada fasilitas terpasang.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>