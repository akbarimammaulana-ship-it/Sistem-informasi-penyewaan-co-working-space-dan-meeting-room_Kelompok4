resources/views/admin/attendance/index.blade.php:


<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Kontrol Kehadiran Tamu</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Check-in dan Check-out Ruangan</h1>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="wh-btn-soft">
                &larr; Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $firstPendingCheckIn = $bookings->first(fn ($b) => $b->status === 'dikonfirmasi' && !$b->checked_in_at);
        $defaultQrUrl = $firstPendingCheckIn
            ? route('customer.qr.check-in', $firstPendingCheckIn->qr_token ?: $firstPendingCheckIn->kode_booking)
            : '';
        $defaultQrCode = $firstPendingCheckIn->kode_booking ?? '';
        $defaultGuestName = $firstPendingCheckIn
            ? ($firstPendingCheckIn->nama_tamu_walkin ? $firstPendingCheckIn->nama_tamu_walkin . ' (Walk-in)' : ($firstPendingCheckIn->user->name ?? '-'))
            : '';
    @endphp

    <div x-data="whAttendancePage()"
         @keydown.escape.window="qrModal = false"
         class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Daftar Booking Terkonfirmasi ({{ $bookings->total() }})
            </h2>

            <button type="button"
                    data-url="{{ $defaultQrUrl }}"
                    data-kode="{{ $defaultQrCode }}"
                    data-tamu="{{ $defaultGuestName }}"
                    @click="openQrModal($el.dataset.url, $el.dataset.kode, $el.dataset.tamu)"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#3E5857] hover:bg-[#2A3E3D] text-white text-[11px] font-bold uppercase tracking-wider shadow-sm transition cursor-pointer">
                <x-wh-icon name="qr" class="w-4 h-4 text-[#D59E34]" />
                <span>Tampilkan QR &amp; Manual</span>
            </button>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-12 space-y-5">
                <div class="wh-ticket-list">
                    @forelse ($bookings as $index => $booking)
                        @if ($index > 0)
                            <div class="wh-ticket-divider"></div>
                        @endif
                        @php
                            $guestName = $booking->nama_tamu_walkin
                                ? $booking->nama_tamu_walkin . ' (Walk-in)'
                                : ($booking->user->name ?? '-');
                            $qrCheckInUrl = route('customer.qr.check-in', $booking->qr_token ?: $booking->kode_booking);
                        @endphp
                        <div class="wh-ticket-item space-y-4">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-extrabold text-base text-[#2A3E3D]">{{ $booking->kode_booking }}</span>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                            {{ $booking->status === 'selesai' ? 'bg-[#EAF1F1] text-[#3E5857]' : 'bg-emerald-50 text-emerald-700' }}">
                                            {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                        </span>
                                    </div>
                                    <p class="text-sm font-semibold text-[#54706F] mt-1">
                                        {{ $guestName }}
                                    </p>
                                    <div class="mt-2 flex flex-wrap gap-4 text-xs text-[#6C8281]">
                                        <span>Check-in: <strong class="text-[#2A3E3D]">{{ $booking->checked_in_at ? $booking->checked_in_at->format('d-m-Y H:i') : 'Belum check-in' }}</strong></span>
                                        <span>Check-out: <strong class="text-[#2A3E3D]">{{ $booking->checked_out_at ? $booking->checked_out_at->format('d-m-Y H:i') : 'Belum check-out' }}</strong></span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($booking->status === 'dikonfirmasi' && !$booking->checked_in_at)
                                        <button type="button"
                                                data-url="{{ $qrCheckInUrl }}"
                                                data-kode="{{ $booking->kode_booking }}"
                                                data-tamu="{{ $guestName }}"
                                                @click="openQrModal($el.dataset.url, $el.dataset.kode, $el.dataset.tamu)"
                                                class="wh-btn-soft">
                                            Tampilkan QR
                                        </button>

                                        <form action="{{ route('petugas.attendance.check-in', $booking->id) }}"
                                              method="POST"
                                              onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('wh-confirm', { detail: { title: 'Konfirmasi Check-in', message: 'Catat check-in Customer ini secara manual?', form: this } }))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="wh-btn-gold">
                                                Check-in Manual
                                            </button>
                                        </form>
                                    @endif

                                    @if ($booking->status === 'dikonfirmasi' && $booking->checked_in_at && !$booking->checked_out_at)
                                        <form action="{{ route('petugas.attendance.check-out', $booking->id) }}"
                                              method="POST"
                                              onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('wh-confirm', { detail: { title: 'Konfirmasi Check-out', message: 'Catat check-out Customer ini?', form: this } }))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="wh-btn-forest">
                                                Check-out
                                            </button>
                                        </form>
                                    @endif

                                    @if ($booking->status === 'selesai')
                                        <span class="px-4 py-2 rounded-full bg-[#EAF1F1] text-[#3E5857] text-xs font-bold uppercase tracking-wider">
                                            Booking Selesai
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="pt-3 border-t border-[#EAF1F1] flex flex-wrap gap-2">
                                @foreach ($booking->details as $detail)
                                    <span class="px-3.5 py-1.5 rounded-full bg-[#F4F8F8] text-xs font-semibold text-[#3E5857]">
                                        {{ $detail->ruangan->nama ?? 'Ruangan tidak tersedia' }}
                                        &bull; {{ $detail->tanggal_sewa ? \Carbon\Carbon::parse($detail->tanggal_sewa)->format('d-m-Y') : '-' }}
                                        ({{ $detail->jam_mulai }} - {{ $detail->jam_selesai }})
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="wh-ticket-item text-center py-12">
                            <p class="text-sm font-semibold text-[#6C8281]">Belum ada booking yang dikonfirmasi.</p>
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $bookings->links() }}
                </div>
            </div>
        </div>

        <!-- MODAL TAMPILKAN QR UNTUK DI-SCAN CUSTOMER & INPUT MANUAL -->
        <div x-show="qrModal"
             x-transition.opacity
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A3E3D]/60 backdrop-blur-sm"
             style="display: none;">
            <div @click.away="qrModal = false"
                 x-transition.scale.95
                 style="max-width: 360px;"
                 class="w-full rounded-3xl bg-white p-5 sm:p-6 shadow-2xl border border-[#EAF1F1] space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34]">Check-in Mandiri Customer</p>
                        <h3 class="text-lg font-extrabold text-[#2A3E3D]">Scan QR Code Check-in</h3>
                    </div>
                    <button type="button" @click="qrModal = false"
                            class="w-8 h-8 rounded-full bg-[#F4F8F8] hover:bg-[#E2ECEB] text-[#2A3E3D] font-extrabold flex items-center justify-center">
                        &times;
                    </button>
                </div>

                <!-- Tampilan QR Code untuk di-scan oleh HP Customer -->
                <template x-if="qrImageUrl">
                    <div class="rounded-2xl bg-[#F4F8F8] border border-[#DCE7E6] p-5 text-center space-y-3">
                        <div class="inline-block p-3 bg-white rounded-2xl shadow-sm">
                            <img :src="qrImageUrl"
                                 alt="QR Check-in Customer"
                                 style="width: 160px; height: 160px;"
                                 class="mx-auto rounded-lg">
                        </div>

                        <div>
                            <p class="text-sm font-extrabold tracking-wider text-[#2A3E3D]" x-text="activeKode"></p>
                            <p class="text-xs font-semibold text-[#54706F]" x-text="activeTamu"></p>
                        </div>

                        <p class="text-[11px] leading-relaxed text-[#6C8281]">
                            Arahkan Customer untuk memindai QR Code ini dengan kamera HP, lalu <strong>Login</strong> menggunakan akun pemesan ruangan untuk menyelesaikan check-in.
                        </p>
                    </div>
                </template>

                <template x-if="!qrImageUrl">
                    <div class="rounded-2xl bg-[#F4F8F8] border border-[#DCE7E6] p-5 text-center">
                        <p class="text-xs font-semibold text-[#6C8281]">
                            Tidak ada jadwal booking yang menunggu check-in saat ini.
                        </p>
                    </div>
                </template>

                <!-- Opsi Input Manual oleh Petugas -->
                <form action="{{ route('petugas.attendance.manual') }}"
                      method="POST"
                      class="pt-3 border-t border-[#EAF1F1] space-y-3">
                    @csrf
                    <div>
                        <label class="wh-label">Atau Input Kode Booking Manual</label>
                        <input type="text"
                               name="kode_booking"
                               required
                               placeholder="Contoh: WHB-20261126161750-FQUB5"
                               class="wh-input uppercase">
                    </div>

                    <div class="flex items-center gap-2.5 pt-1">
                        <button type="button" @click="qrModal = false" class="wh-btn-soft flex-1 justify-center">
                            Tutup
                        </button>
                        <button type="submit" class="wh-btn-gold flex-1 justify-center">
                            Check-in / Out Manual
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function whAttendancePage() {
            return {
                qrModal: false,
                qrImageUrl: '',
                activeKode: '',
                activeTamu: '',
                openQrModal(url, kode, tamu) {
                    this.activeKode = kode || '';
                    this.activeTamu = tamu || '';
                    this.qrImageUrl = url
                        ? 'https://api.qrserver.com/v1/create-qr-code/?size=240x240&data=' + encodeURIComponent(url)
                        : '';
                    this.qrModal = true;
                }
            };
        }
    </script>
</x-app-layout>