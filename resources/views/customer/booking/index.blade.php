<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Aktivitas Saya</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Riwayat Booking Saya</h1>
            </div>
            <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-gold">
                + Booking Baru
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Daftar Pemesanan ({{ $bookings->total() }})
            </h2>
            <a href="{{ route('customer.ruangan.index') }}" class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm hover:bg-[#F7FAFA]">
                Eksplorasi Ruangan
            </a>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-8 space-y-5">
                <div class="wh-ticket-list">
                    @forelse ($bookings as $index => $booking)
                        @if ($index > 0)
                            <div class="wh-ticket-divider"></div>
                        @endif
                        @php $detail = $booking->details->first(); @endphp
                        <div class="wh-ticket-item grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <div class="sm:col-span-5">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="font-extrabold text-sm text-[#2A3E3D]">{{ $booking->kode_booking }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                        {{ in_array($booking->status, ['dikonfirmasi', 'selesai']) ? 'bg-emerald-50 text-emerald-700' : ($booking->status === 'menunggu_pembayaran' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                                        {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                    </span>
                                </div>
                                <p class="text-xs font-bold text-[#3E5857] mt-1.5">
                                    {{ $detail?->ruangan?->nama ?? 'Ruangan tidak tersedia' }}
                                </p>
                                <p class="text-[11px] text-[#6C8281] mt-0.5">
                                    Dipesan: {{ $booking->tanggal_booking }}
                                </p>
                            </div>

                            <div class="sm:col-span-4">
                                @foreach ($booking->details as $d)
                                    <p class="text-xs font-bold text-[#2A3E3D]">{{ $d->tanggal_sewa }}</p>
                                    <p class="text-[11px] font-semibold text-[#D59E34]">{{ $d->jam_mulai }} - {{ $d->jam_selesai }}</p>
                                @endforeach
                            </div>

                            <div class="sm:col-span-3 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                                <p class="text-base font-extrabold text-[#2A3E3D]">
                                    Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('customer.booking.show', $booking->id) }}" class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="wh-ticket-item text-center py-12 space-y-4">
                            <p class="text-sm font-semibold text-[#6C8281]">Kamu belum memiliki riwayat pemesanan.</p>
                            <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-gold">
                                Cari Ruangan
                            </a>
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $bookings->links() }}
                </div>
            </div>
    </div>
</x-app-layout>
