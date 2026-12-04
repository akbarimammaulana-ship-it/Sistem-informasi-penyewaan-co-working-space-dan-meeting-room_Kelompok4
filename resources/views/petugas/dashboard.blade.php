<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Operasional Harian</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Dashboard Petugas</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.attendance.index') }}" class="wh-btn-soft">
                    Check-in / QR ({{ $stats['siapCheckIn'] }})
                </a>
                <a href="{{ route('petugas.walk-in.create') }}" class="wh-btn-gold">
                    + Walk-in Booking
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Operational Alert Banners (Muncul otomatis jika ada tugas mendesak) --}}
        @if ($stats['pendingPayments'] > 0 || $stats['siapCheckIn'] > 0 || $stats['dendaBelumLunas'] > 0)
            <div class="space-y-3">
                @if ($stats['pendingPayments'] > 0)
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-[#FDF6E7] border border-[#F3C86A] text-[#2A3E3D] shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-[#D59E34] text-white flex items-center justify-center shrink-0">
                                <x-wh-icon name="wallet" class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#B47D18]">Perlu Verifikasi Pembayaran</p>
                                <p class="text-xs text-[#54706F] mt-0.5">
                                    Terdapat <strong class="text-[#2A3E3D]">{{ $stats['pendingPayments'] }} bukti pembayaran</strong> menunggu konfirmasi Anda.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('petugas.payments.index') }}" class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">Verifikasi Sekarang</a>
                            <button @click="show = false" type="button" class="text-[#B47D18] hover:text-[#2A3E3D] font-bold text-sm px-2">&times;</button>
                        </div>
                    </div>
                @endif

                @if ($stats['siapCheckIn'] > 0)
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                                <x-wh-icon name="qr" class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-800">Tamu Siap Check-In</p>
                                <p class="text-xs text-emerald-700 mt-0.5">
                                    Ada <strong>{{ $stats['siapCheckIn'] }} jadwal booking</strong> hari ini yang siap diproses check-in.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('petugas.attendance.index') }}" class="px-4 py-1.5 rounded-full bg-emerald-700 hover:bg-emerald-800 text-white text-[10px] font-extrabold uppercase tracking-wider transition">Proses Check-In</a>
                            <button @click="show = false" type="button" class="text-emerald-700 hover:text-emerald-950 font-bold text-sm px-2">&times;</button>
                        </div>
                    </div>
                @endif

                @if ($stats['dendaBelumLunas'] > 0)
                    <div x-data="{ show: true }" x-show="show" x-transition
                         class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0">
                                <x-wh-icon name="fine" class="w-4 h-4" />
                            </span>
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-rose-800">Tagihan Denda Belum Lunas</p>
                                <p class="text-xs text-rose-700 mt-0.5">
                                    Terdapat <strong>{{ $stats['dendaBelumLunas'] }} tagihan denda</strong> yang belum diselesaikan.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('petugas.denda.index') }}" class="wh-btn-danger !py-1.5 !px-4 !text-[10px]">Lihat Denda</a>
                            <button @click="show = false" type="button" class="text-rose-700 hover:text-rose-950 font-bold text-sm px-2">&times;</button>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Top Quick Operational Pill Bar --}}
        <div class="wh-card p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                <div class="md:col-span-3 bg-[#EAF1F1] rounded-full px-4 py-2.5 flex items-center gap-3">
                    <x-wh-icon name="qr" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div>
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Siap Check-In</span>
                        <span class="text-sm font-extrabold text-[#2A3E3D]">{{ $stats['siapCheckIn'] }} Tamu</span>
                    </div>
                </div>

                <div class="md:col-span-3 bg-[#EAF1F1] rounded-full px-4 py-2.5 flex items-center gap-3">
                    <x-wh-icon name="wallet" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div>
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Menunggu Verifikasi</span>
                        <span class="text-sm font-extrabold text-[#2A3E3D]">{{ $stats['pendingPayments'] }} Bukti</span>
                    </div>
                </div>

                <div class="md:col-span-3 bg-[#EAF1F1] rounded-full px-4 py-2.5 flex items-center gap-3">
                    <x-wh-icon name="fine" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div>
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Denda Belum Lunas</span>
                        <span class="text-sm font-extrabold text-[#2A3E3D]">{{ $stats['dendaBelumLunas'] }} Tagihan</span>
                    </div>
                </div>

                <div class="md:col-span-3 flex justify-end">
                    <a href="{{ route('petugas.walk-in.create') }}" class="wh-btn-gold w-full text-center">
                        + Input Walk-In
                    </a>
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-[#EAF1F1] flex flex-wrap items-center gap-2">
                <a href="{{ route('petugas.attendance.index') }}" class="px-4 py-1.5 rounded-full bg-[#3E5857] text-white text-[11px] font-bold uppercase tracking-wider">
                    Sedang Berlangsung: {{ $stats['sedangBerlangsung'] }}
                </a>
                <a href="{{ route('petugas.ruangan-status.index') }}" class="px-4 py-1.5 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[11px] font-bold uppercase tracking-wider hover:bg-[#DCE7E6]">
                    Ruangan Tersedia: {{ $stats['ruanganTersedia'] }}/{{ $stats['totalRuangan'] }}
                </a>
                <a href="{{ route('petugas.barang-handover.index') }}" class="px-4 py-1.5 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[11px] font-bold uppercase tracking-wider hover:bg-[#DCE7E6]">
                    Serah Terima Barang
                </a>
            </div>
        </div>

        {{-- Section Subheader --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Antrian Operasional ({{ $stats['activeBookings']->count() }})
            </h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('petugas.payments.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                    Pembayaran
                </a>
                <a href="{{ route('petugas.denda.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                    Kalkulator Denda
                </a>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="space-y-6">
            {{-- Ticket-Notched Active Bookings --}}
            <div class="wh-ticket-list">
                @forelse ($stats['activeBookings'] as $index => $booking)
                    @if ($index > 0)
                        <div class="wh-ticket-divider"></div>
                    @endif
                    @php $detail = $booking->details->first(); @endphp
                    <div class="wh-ticket-item flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-[#EAF1F1] text-[#3E5857] flex items-center justify-center font-extrabold text-xs shrink-0">
                                {{ strtoupper(substr($booking->kode_booking, -4)) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-extrabold text-sm text-[#2A3E3D]">{{ $booking->kode_booking }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ $booking->status === 'dikonfirmasi' ? 'bg-emerald-50 text-emerald-700' : 'bg-[#FDF6E7] text-[#B47D18]' }}">
                                        {{ str_replace('_', ' ', $booking->status) }}
                                    </span>
                                </div>
                                <p class="text-xs text-[#6C8281] mt-1">
                                    {{ $booking->nama_tamu_walkin ? $booking->nama_tamu_walkin . ' (Walk-in)' : ($booking->user->name ?? 'Customer') }}
                                    &bull; {{ $detail?->ruangan?->nama ?? '-' }}
                                    @if ($detail)
                                        ({{ $detail->jam_mulai }} - {{ $detail->jam_selesai }})
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2">
                            <span class="text-xs font-bold text-[#6C8281]">
                                {{ $booking->checked_in_at ? 'Sudah Check-in' : 'Belum Check-in' }}
                            </span>
                            <a href="{{ route('petugas.attendance.index') }}" class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">
                                Proses
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="wh-ticket-item text-center py-8">
                        <p class="text-sm font-semibold text-[#6C8281]">Belum ada antrian booking aktif saat ini.</p>
                    </div>
                @endforelse
            </div>

            {{-- Petugas Quick Action Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @php
                    $petugasCards = [
                        ['title' => 'Walk-in Booking', 'desc' => 'Input tamu yang datang langsung.', 'route' => 'petugas.walk-in.create', 'icon' => 'walkin'],
                        ['title' => 'Check-in / Out & QR', 'desc' => 'Verifikasi kehadiran tamu.', 'route' => 'petugas.attendance.index', 'icon' => 'qr'],
                        ['title' => 'Verifikasi Pembayaran', 'desc' => 'Konfirmasi bukti transfer.', 'route' => 'petugas.payments.index', 'icon' => 'wallet'],
                        ['title' => 'Serah Terima Barang', 'desc' => 'Cek kondisi proyektor & alat.', 'route' => 'petugas.barang-handover.index', 'icon' => 'box'],
                        ['title' => 'Kalkulator & Denda', 'desc' => 'Hitung keterlambatan & rusak.', 'route' => 'petugas.denda.index', 'icon' => 'fine'],
                        ['title' => 'Status Ruangan', 'desc' => 'Update status ruang real-time.', 'route' => 'petugas.ruangan-status.index', 'icon' => 'status'],
                    ];
                @endphp
                @foreach ($petugasCards as $card)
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
</x-app-layout>