<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Panel Administrator</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Dashboard WorkspaceHub</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.kategori.index') }}" class="wh-btn-soft">
                    Kelola Kategori
                </a>
                <a href="{{ route('admin.laporan.index') }}" class="wh-btn-gold">
                    Laporan Operasional
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Top Search / Report Quick Bar (Reference Top White Pill Bar) --}}
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="wh-card p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                <div class="md:col-span-4 flex items-center gap-2 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="clock" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Dari Tanggal</span>
                        <input type="date" name="dari" value="{{ now()->startOfMonth()->toDateString() }}"
                               class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] focus:ring-0">
                    </div>
                </div>

                <div class="md:col-span-4 flex items-center gap-2 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="booking" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Sampai Tanggal</span>
                        <input type="date" name="sampai" value="{{ now()->toDateString() }}"
                               class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] focus:ring-0">
                    </div>
                </div>

                <div class="md:col-span-4 flex items-center justify-end gap-2.5">
                    <a href="{{ route('admin.users.index') }}" class="wh-btn-soft flex-1 md:flex-none text-center">
                        {{ $stats['totalUsers'] }} Akun
                    </a>
                    <button type="submit" class="wh-btn-gold flex-1 md:flex-none">
                        Lihat Laporan
                    </button>
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-[#EAF1F1] flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-4 py-1.5 rounded-full bg-[#3E5857] text-white text-[11px] font-bold uppercase tracking-wider">
                        {{ $stats['ruanganTersedia'] }}/{{ $stats['totalRuangan'] }} Ruangan Ready
                    </span>
                    <span class="px-4 py-1.5 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[11px] font-bold uppercase tracking-wider">
                        Booking Hari Ini: {{ $stats['bookingHariIni'] }}
                    </span>
                    <a href="{{ route('admin.promos.index') }}" class="px-4 py-1.5 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[11px] font-bold uppercase tracking-wider hover:bg-[#DCE7E6]">
                        Promo &amp; Diskon
                    </a>
                </div>
                <span class="text-xs font-bold text-[#3E5857]">
                    Omzet Bulan Ini: <span class="text-[#C28C24]">Rp {{ number_format($stats['pendapatanBulanIni'], 0, ',', '.') }}</span>
                </span>
            </div>
        </form>

        {{-- Section Subheader --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Monitoring Aktivitas &amp; Modul ({{ $stats['recentBookings']->count() }} Terbaru)
            </h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.operating-hours.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                    Jam Operasional
                </a>
                <a href="{{ route('admin.settings.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                    Settings
                </a>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-12 space-y-6">
                {{-- Ticket-Style Recent Bookings Card (Read-Only Monitoring untuk Admin) --}}
                <div class="wh-ticket-list">
                    @forelse ($stats['recentBookings'] as $index => $booking)
                        @if ($index > 0)
                            <div class="wh-ticket-divider"></div>
                        @endif
                        @php
                            $firstDetail = $booking->details->first();
                            $totalNet = max(0, (float) $booking->total_harga - (float) ($booking->diskon ?? 0));
                        @endphp
                        <div class="wh-ticket-item flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-[#EAF1F1] text-[#3E5857] flex items-center justify-center font-extrabold text-xs shrink-0">
                                    {{ strtoupper(substr($booking->kode_booking, -4)) }}
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-extrabold text-sm text-[#2A3E3D]">{{ $booking->kode_booking }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                            {{ $booking->status === 'dikonfirmasi' || $booking->status === 'selesai' ? 'bg-emerald-50 text-emerald-700' : ($booking->status === 'menunggu_pembayaran' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-[#6C8281] mt-1">
                                        {{ $booking->nama_tamu_walkin ?: ($booking->user->name ?? 'Customer') }}
                                        &bull; {{ $firstDetail?->ruangan?->nama ?? 'Ruangan Workspace' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1">
                                <p class="text-sm font-extrabold text-[#2A3E3D]">
                                    Rp {{ number_format($totalNet, 0, ',', '.') }}
                                </p>
                                @if ($firstDetail)
                                    <span class="text-[11px] font-semibold text-[#6C8281]">
                                        {{ \Carbon\Carbon::parse($firstDetail->tanggal_sewa)->format('d M Y') }}
                                        ({{ substr($firstDetail->jam_mulai, 0, 5) }} - {{ substr($firstDetail->jam_selesai, 0, 5) }})
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="wh-ticket-item text-center py-8">
                            <p class="text-sm font-semibold text-[#6C8281]">Belum ada aktivitas booking terbaru.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Admin Management Module Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    @php
                        $adminCards = [
                            ['title' => 'Ruangan', 'desc' => 'Kelola daftar, tarif & status ruangan.', 'route' => 'admin.ruangan.index', 'icon' => 'rooms'],
                            ['title' => 'Jam Operasional', 'desc' => 'Jadwal buka dan tutup.', 'route' => 'admin.operating-hours.index', 'icon' => 'clock'],
                            ['title' => 'Kelola Pengguna', 'desc' => 'Atur akun, role & status.', 'route' => 'admin.users.index', 'icon' => 'users'],
                            ['title' => 'Promo & Diskon', 'desc' => 'Kode voucher & kuota.', 'route' => 'admin.promos.index', 'icon' => 'tag'],
                            ['title' => 'Pengaturan Sistem', 'desc' => 'Tarif denda & kebijakan.', 'route' => 'admin.settings.index', 'icon' => 'settings'],
                        ];
                    @endphp
                    @foreach ($adminCards as $card)
                        <a href="{{ route($card['route']) }}" class="wh-card p-5 hover:-translate-y-0.5 hover:shadow-md transition group">
                            <div class="flex items-center justify-between">
                                <span class="w-10 h-10 rounded-2xl bg-[#EAF1F1] text-[#D59E34] flex items-center justify-center group-hover:bg-[#3E5857] transition">
                                    <x-wh-icon :name="$card['icon']" class="w-5 h-5" />
                                </span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#6C8281] group-hover:text-[#D59E34]">Buka &rarr;</span>
                            </div>
                            <h3 class="mt-4 font-extrabold text-sm text-[#2A3E3D]">{{ $card['title'] }}</h3>
                            <p class="mt-1 text-xs text-[#6C8281]">{{ $card['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>