<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Live Room Telemetry</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Monitoring &amp; Update Status Ruangan</h1>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="wh-btn-soft">
                &larr; Dashboard
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($ruangans as $ruangan)
                <div class="wh-card p-6 flex flex-col justify-between gap-4">
                    <div class="flex justify-between items-start gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            @if ($ruangan->foto)
                                <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}" alt="{{ $ruangan->nama }}"
                                     class="w-14 h-14 rounded-2xl object-cover shrink-0 border border-[#EAF1F1]">
                            @else
                                <div class="w-14 h-14 rounded-2xl bg-[#EAF1F1] text-[#3E5857] flex items-center justify-center shrink-0">
                                    <x-wh-icon name="rooms" class="w-6 h-6 text-[#D59E34]" />
                                </div>
                            @endif
                            <div class="min-w-0">
                                <h3 class="font-extrabold text-base text-[#2A3E3D] truncate">{{ $ruangan->nama }}</h3>
                                <p class="text-xs text-[#6C8281] mt-0.5 truncate">
                                    {{ $ruangan->kategori->nama ?? '-' }} &bull; Kapasitas {{ $ruangan->kapasitas }} org
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider shrink-0
                            {{ $ruangan->status === 'tersedia' ? 'bg-emerald-50 text-emerald-700' : ($ruangan->status === 'digunakan' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                            {{ ucfirst($ruangan->status) }}
                        </span>
                    </div>

                    <form action="{{ route('petugas.ruangan-status.update', $ruangan) }}" method="POST" class="flex items-center gap-2 pt-3 border-t border-[#EAF1F1]">
                        @csrf @method('PATCH')
                        <select name="status" class="flex-1 wh-input !py-2 text-xs font-semibold">
                            <option value="tersedia" @selected($ruangan->status === 'tersedia')>Tersedia</option>
                            <option value="digunakan" @selected($ruangan->status === 'digunakan')>Sedang Digunakan</option>
                            <option value="maintenance" @selected($ruangan->status === 'maintenance')>Maintenance / Pembersihan</option>
                        </select>
                        <button type="submit" class="wh-btn-gold !py-2 !px-4 !text-[10px]">Ubah</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>