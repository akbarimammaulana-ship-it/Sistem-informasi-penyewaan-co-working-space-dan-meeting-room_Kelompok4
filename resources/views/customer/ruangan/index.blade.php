<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Eksplorasi Ruang</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Katalog Ruangan WorkspaceHub</h1>
            </div>
            <a href="{{ route('customer.booking.index') }}" class="wh-btn-soft">
                Riwayat Booking Saya
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Top Search Card (Exact visual parallel of the reference search bar) --}}
        <form method="GET" class="wh-card p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                <div class="md:col-span-5 flex items-center gap-2.5 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="category" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Kategori</span>
                        <select name="kategori_id" class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] focus:ring-0">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="md:col-span-4 flex items-center gap-2.5 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="users" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Kapasitas Minimal</span>
                        <input type="number" name="kapasitas" min="1" value="{{ request('kapasitas') }}"
                               placeholder="Jumlah orang"
                               class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] placeholder-[#708786] focus:ring-0">
                    </div>
                </div>

                <div class="md:col-span-3 flex items-center gap-2">
                    <button type="submit" class="wh-btn-gold flex-1">
                        Cari Ruangan
                    </button>
                    @if (request()->hasAny(['kategori_id', 'kapasitas']))
                        <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-soft !px-4">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Result Subheader --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Result ({{ $ruangans->total() }})
            </h2>
            <div class="flex items-center gap-2">
                <span class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm">
                    Status: Tersedia
                </span>
            </div>
        </div>

        {{-- Ticket-Style Room List --}}
        <div class="space-y-5">
                <div class="wh-ticket-list">
                    @forelse ($ruangans as $index => $ruangan)
                        @if ($index > 0)
                            <div class="wh-ticket-divider"></div>
                        @endif
                        <div class="wh-ticket-item grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <div class="sm:col-span-5 flex items-center gap-4">
                                @if ($ruangan->foto)
                                    <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}"
                                         class="w-16 h-16 rounded-2xl object-cover shrink-0 border border-[#EAF1F1]"
                                         alt="{{ $ruangan->nama }}">
                                @else
                                    <div class="w-16 h-16 rounded-2xl bg-[#EAF1F1] flex items-center justify-center shrink-0">
                                        <x-wh-icon name="rooms" class="w-6 h-6 text-[#D59E34]" />
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-extrabold text-base text-[#2A3E3D] truncate">{{ $ruangan->nama }}</h3>
                                    <p class="text-xs font-semibold text-[#6C8281]">{{ $ruangan->kategori->nama ?? '-' }}</p>
                                    @if ($ruangan->fasilitas->isNotEmpty())
                                        <p class="text-[11px] text-[#708786] mt-1 truncate">
                                            {{ $ruangan->fasilitas->pluck('nama')->take(3)->implode(' • ') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="sm:col-span-3 flex sm:flex-col items-center justify-between sm:justify-center gap-1 text-center">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#D59E34]">
                                    {{ $ruangan->kapasitas }} Orang
                                </span>
                                <span class="text-xs font-bold text-[#3E5857]">
                                    {{ $ruangan->lokasi ?? 'WorkspaceHub' }}
                                </span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                                    Ready
                                </span>
                            </div>

                            <div class="sm:col-span-4 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                                <p class="text-lg font-extrabold text-[#2A3E3D]">
                                    Rp{{ number_format($ruangan->harga_per_jam, 0, ',', '.') }}<span class="text-xs font-semibold text-[#6C8281]">/jam</span>
                                </p>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('customer.ruangan.show', $ruangan->id) }}"
                                       class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">
                                        Detail
                                    </a>
                                    <a href="{{ route('customer.booking.create', $ruangan->id) }}"
                                       class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">
                                        Pesan Ruangan
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="wh-ticket-item text-center py-12">
                            <p class="text-sm font-semibold text-[#6C8281]">Belum ada ruangan yang tersedia.</p>
                        </div>
                    @endforelse
                </div>

            <div>
                {{ $ruangans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>