<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Member WorkspaceHub</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">
                    Selamat Datang, {{ auth()->user()->name }}
                </h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.booking.index') }}" class="wh-btn-soft">
                    Booking Saya ({{ $stats['totalBooking'] }})
                </a>
                <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-gold">
                    Cari Ruangan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Top Search Card (Directly inspired by reference top bar) --}}
        <form method="GET" action="{{ route('customer.ruangan.index') }}" class="wh-card p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                <div class="md:col-span-5 flex items-center gap-2.5 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="category" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Kategori Ruangan</span>
                        <select name="kategori_id" class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] focus:ring-0">
                            <option value="">Semua Kategori Workspace</option>
                            @foreach ($stats['kategoris'] as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="md:col-span-4 flex items-center gap-2.5 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="users" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Kapasitas Minimal</span>
                        <input type="number" name="kapasitas" min="1" placeholder="Contoh: 4 Orang"
                               class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] placeholder-[#708786] focus:ring-0">
                    </div>
                </div>

                <div class="md:col-span-3 flex justify-end">
                    <button type="submit" class="wh-btn-gold w-full">
                        Search Ruangan
                    </button>
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-[#EAF1F1] flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('customer.ruangan.index') }}" class="px-4 py-1.5 rounded-full bg-[#3E5857] text-white text-[11px] font-bold uppercase tracking-wider">
                        {{ $stats['ruanganTersedia'] }} Ruangan Tersedia
                    </a>
                    <a href="{{ route('customer.booking.index') }}" class="px-4 py-1.5 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[11px] font-bold uppercase tracking-wider hover:bg-[#DCE7E6]">
                        Booking Aktif: {{ $stats['bookingAktif'] }}
                    </a>
                    @if ($stats['menungguBayar'] > 0)
                        <a href="{{ route('customer.booking.index') }}" class="px-4 py-1.5 rounded-full bg-[#FDF6E7] text-[#B47D18] text-[11px] font-bold uppercase tracking-wider">
                            Menunggu Bayar: {{ $stats['menungguBayar'] }}
                        </a>
                    @endif
                </div>
                <span class="text-xs font-semibold text-[#6C8281]">Pilih ruangan, atur jadwal, dan scan QR saat tiba.</span>
            </div>
        </form>

        {{-- Section Subheader --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Rekomendasi Ruangan ({{ $stats['featuredRooms']->count() }})
            </h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.ruangan.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                    Semua Katalog
                </a>
                <a href="{{ route('customer.booking.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                    Riwayat Booking
                </a>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="space-y-6">
                {{-- Ticket-Notched Rooms List --}}
                <div class="wh-ticket-list">
                    @forelse ($stats['featuredRooms'] as $index => $ruangan)
                        @if ($index > 0)
                            <div class="wh-ticket-divider"></div>
                        @endif
                        <div class="wh-ticket-item grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <div class="sm:col-span-4 flex items-center gap-3.5">
                                @if ($ruangan->foto)
                                    <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}" alt="{{ $ruangan->nama }}"
                                         class="w-14 h-14 rounded-2xl object-cover shrink-0 border border-[#EAF1F1]">
                                @else
                                    <div class="w-14 h-14 rounded-2xl bg-[#EAF1F1] text-[#3E5857] flex items-center justify-center shrink-0">
                                        <x-wh-icon name="rooms" class="w-6 h-6 text-[#D59E34]" />
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <h3 class="font-extrabold text-sm text-[#2A3E3D] truncate">{{ $ruangan->nama }}</h3>
                                    <p class="text-xs text-[#6C8281] truncate">{{ $ruangan->kategori->nama ?? 'Workspace' }}</p>
                                </div>
                            </div>

                            <div class="sm:col-span-4 flex items-center justify-between sm:justify-center gap-4 text-center">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kapasitas</p>
                                    <p class="text-sm font-extrabold text-[#2A3E3D]">{{ $ruangan->kapasitas }} Org</p>
                                </div>
                                <div class="text-center">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#D59E34]">Tersedia</span>
                                    <span class="text-[11px] font-semibold text-[#6C8281]">{{ $ruangan->lokasi ?? 'Area Utama' }}</span>
                                </div>
                            </div>

                            <div class="sm:col-span-4 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                                <p class="text-base font-extrabold text-[#2A3E3D]">
                                    Rp{{ number_format($ruangan->harga_per_jam, 0, ',', '.') }}<span class="text-[11px] font-semibold text-[#6C8281]">/jam</span>
                                </p>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('customer.ruangan.show', $ruangan->id) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">
                                        Detail
                                    </a>
                                    <a href="{{ route('customer.booking.create', $ruangan->id) }}" class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="wh-ticket-item text-center py-8">
                            <p class="text-sm font-semibold text-[#6C8281]">Belum ada ruangan tersedia saat ini.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Recent My Bookings Preview --}}
                @if ($stats['myBookings']->isNotEmpty())
                    <div class="wh-card p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Booking Terbaru Anda</h3>
                            <a href="{{ route('customer.booking.index') }}" class="text-xs font-bold text-[#D59E34] hover:underline">Lihat Semua &rarr;</a>
                        </div>
                        <div class="space-y-3">
                            @foreach ($stats['myBookings'] as $b)
                                <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-2xl bg-[#F4F8F8]">
                                    <div>
                                        <p class="font-extrabold text-sm text-[#2A3E3D]">{{ $b->kode_booking }}</p>
                                        <p class="text-xs text-[#6C8281]">
                                            {{ $b->details->first()?->ruangan?->nama ?? 'Ruangan Workspace' }} &bull; {{ $b->tanggal_booking?->format('d M Y') }}
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white text-[#3E5857]">
                                            {{ str_replace('_', ' ', $b->status) }}
                                        </span>
                                        <a href="{{ route('customer.booking.show', $b->id) }}" class="wh-btn-forest !py-1.5 !px-4 !text-[10px]">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>