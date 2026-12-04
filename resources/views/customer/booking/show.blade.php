<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Tiket &amp; Status Reservasi</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Detail Pemesanan</h1>
            </div>
            <a href="{{ route('customer.booking.index') }}" class="wh-btn-soft">
                &larr; Kembali ke Riwayat
            </a>
        </div>
    </x-slot>

    @php
        $payment = \App\Models\Payment::where('booking_id', $booking->id)->latest()->first();
        $subtotalRuangan = (float) $booking->details->sum('subtotal');
        $subtotalBarang = (float) $booking->bookingBarangs->sum('subtotal');
        $subtotalKeseluruhan = $subtotalRuangan + $subtotalBarang;
        $totalBayar = max(0, (float) $booking->total_harga - (float) ($booking->diskon ?? 0));

        $rekeningPengelola = [
            'bank' => 'Bank BCA',
            'no_rekening' => '8720451920',
            'atas_nama' => 'PT WorkspaceHub Indonesia',
        ];
    @endphp

    <div class="space-y-6">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-8 space-y-6">
                {{-- Ticket-Style Booking & Payment Details --}}
                <div class="wh-ticket-list">
                    <div class="wh-ticket-item space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kode Booking</p>
                                <p class="text-xl font-extrabold text-[#2A3E3D] mt-0.5">{{ $booking->kode_booking }}</p>
                                <p class="text-xs text-[#6C8281] mt-1">
                                    Tanggal Pemesanan: {{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d M Y, H:i') }}
                                </p>
                            </div>
                            <div class="flex flex-col items-start sm:items-end gap-1.5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                    {{ in_array($booking->status, ['dikonfirmasi', 'selesai']) ? 'bg-emerald-50 text-emerald-700' : ($booking->status === 'menunggu_pembayaran' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                                    {{ str_replace('_', ' ', ucfirst($booking->status)) }}
                                </span>
                                @if ($booking->alasan_batal)
                                    <p class="text-xs text-rose-600 font-semibold">Alasan batal: {{ $booking->alasan_batal }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                            <div class="p-3.5 rounded-2xl bg-[#F4F8F8]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Status Pembayaran</p>
                                <p class="mt-1 text-sm font-extrabold text-[#2A3E3D]">
                                    {{ $payment ? ucfirst($payment->status) : 'Belum dibayar' }}
                                </p>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-[#F4F8F8]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Subtotal Keseluruhan</p>
                                <p class="mt-1 text-sm font-extrabold text-[#2A3E3D]">
                                    Rp{{ number_format($subtotalKeseluruhan, 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-[#FDF6E7]">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#B47D18]">Total Akhir</p>
                                <p class="mt-1 text-base font-extrabold text-[#2A3E3D]">
                                    Rp{{ number_format($totalBayar, 0, ',', '.') }}
                                </p>
                                @if (($booking->diskon ?? 0) > 0)
                                    <p class="text-[11px] font-semibold text-emerald-700">
                                        Diskon ({{ $booking->promo?->kode_promo ?? 'Promo' }}): -Rp{{ number_format($booking->diskon, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="wh-ticket-divider"></div>

                    <div class="wh-ticket-item space-y-5">
                        {{-- Rincian Harga & Subtotal Keseluruhan (Sudah Termasuk Jadwal Ruangan & Peralatan) --}}
                        <div class="p-5 rounded-2xl bg-[#F8FAFA] border border-[#DCE7E6] space-y-3">
                            <div class="flex items-center justify-between border-b border-[#EAF1F1] pb-2.5">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#2A3E3D]">
                                    Rincian Harga &amp; Total Pembayaran
                                </h3>
                                <span class="text-[11px] font-semibold text-[#6C8281]">Mata Uang: IDR (Rp)</span>
                            </div>

                            <div class="space-y-3 text-sm">
                                {{-- Rincian Item Ruangan + Tanggal & Jam Sewa --}}
                                @foreach ($booking->details as $detail)
                                    @php
                                        $durasiItem = \Carbon\Carbon::parse($detail->jam_mulai)->diffInMinutes(\Carbon\Carbon::parse($detail->jam_selesai)) / 60;
                                        $durasiText = rtrim(rtrim(number_format($durasiItem, 2, ',', '.'), '0'), ',');
                                    @endphp
                                    <div class="flex items-start justify-between gap-3 text-[#2A3E3D]">
                                        <div>
                                            <p class="font-bold text-sm text-[#2A3E3D]">
                                                {{ $detail->ruangan->nama ?? 'Ruangan tidak tersedia' }}
                                                <span class="font-normal text-xs text-[#6C8281]">
                                                    ({{ $durasiText }} jam &times; Rp{{ number_format($detail->harga, 0, ',', '.') }}/jam)
                                                </span>
                                            </p>
                                            <p class="text-xs text-[#6C8281] mt-0.5">
                                                Tanggal Sewa: {{ \Carbon\Carbon::parse($detail->tanggal_sewa)->format('d M Y') }}
                                                &bull; {{ substr($detail->jam_mulai, 0, 5) }} - {{ substr($detail->jam_selesai, 0, 5) }} ({{ $durasiText }} jam)
                                            </p>
                                        </div>
                                        <span class="font-bold shrink-0">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach

                                {{-- Rincian Item Peralatan --}}
                                @foreach ($booking->bookingBarangs as $item)
                                    <div class="flex items-center justify-between gap-3 text-[#2A3E3D]">
                                        <span class="text-xs sm:text-sm text-[#6C8281]">
                                            <strong class="font-semibold text-[#2A3E3D]">{{ $item->barangSewa->nama }}</strong>
                                            ({{ $item->qty }} unit &times; Rp{{ number_format($item->barangSewa->harga_sewa ?? ($item->subtotal / max(1, $item->qty)), 0, ',', '.') }})
                                        </span>
                                        <span class="font-bold shrink-0">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                    </div>
                                @endforeach

                                {{-- Subtotal per Kategori --}}
                                <div class="pt-2.5 mt-2 border-t border-dashed border-[#DCE7E6] space-y-1.5 text-xs">
                                    <div class="flex justify-between text-[#6C8281]">
                                        <span>Subtotal Sewa Ruangan</span>
                                        <span class="font-bold text-[#2A3E3D]">Rp{{ number_format($subtotalRuangan, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between text-[#6C8281]">
                                        <span>Subtotal Peralatan Tambahan</span>
                                        <span class="font-bold text-[#2A3E3D]">Rp{{ number_format($subtotalBarang, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                {{-- Subtotal Keseluruhan & Diskon --}}
                                <div class="pt-2.5 border-t border-[#DCE7E6] space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#2A3E3D]">Subtotal Keseluruhan</span>
                                        <span class="font-extrabold text-[#2A3E3D]">Rp{{ number_format($subtotalKeseluruhan, 0, ',', '.') }}</span>
                                    </div>

                                    @if (($booking->diskon ?? 0) > 0)
                                        <div class="flex items-center justify-between text-emerald-700">
                                            <span class="text-xs sm:text-sm font-semibold">
                                                Potongan Promo ({{ $booking->promo?->kode_promo ?? 'Voucher' }})
                                            </span>
                                            <span class="font-extrabold">-Rp{{ number_format($booking->diskon, 0, ',', '.') }}</span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Total Akhir yang Harus Dibayarkan --}}
                                <div class="p-3.5 rounded-xl bg-[#FDF6E7] border border-[#D59E34]/30 flex items-center justify-between mt-2">
                                    <div>
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-[#B47D18]">
                                            Total yang Harus Dibayarkan
                                        </span>
                                        <span class="text-[11px] text-[#6C8281]">
                                            {{ $payment && $payment->status === 'berhasil' ? 'Lunas terverifikasi' : 'Transfer sesuai nominal akhir' }}
                                        </span>
                                    </div>
                                    <span class="text-lg sm:text-xl font-extrabold text-[#2A3E3D]">
                                        Rp{{ number_format($totalBayar, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Informasi Rekening Pengelola --}}
                        <div x-data="{ copied: false }" class="p-4 rounded-2xl bg-[#EAF1F1] border border-[#D4E2E1] space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#6C8281]">Tujuan Transfer Resmi</p>
                                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#2A3E3D]">
                                        Informasi Rekening Pengelola ({{ $rekeningPengelola['bank'] }})
                                    </h4>
                                </div>
                                @if ($payment)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold
                                        {{ $payment->status === 'berhasil' ? 'bg-emerald-100 text-emerald-800' : ($payment->status === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                        Bukti Transfer: {{ ucfirst($payment->status) }}
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                                <div class="p-3 rounded-xl bg-white">
                                    <span class="block text-[10px] font-bold uppercase text-[#6C8281]">Nomor Rekening</span>
                                    <div class="mt-1 flex items-center justify-between gap-2">
                                        <span class="font-extrabold text-sm text-[#2A3E3D]">{{ $rekeningPengelola['no_rekening'] }}</span>
                                        <button type="button"
                                                @click="navigator.clipboard.writeText('{{ $rekeningPengelola['no_rekening'] }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="px-2 py-0.5 rounded bg-[#3E5857] text-white text-[10px] font-bold hover:opacity-90">
                                            <span x-text="copied ? 'Tersalin' : 'Salin'"></span>
                                        </button>
                                    </div>
                                </div>

                                <div class="p-3 rounded-xl bg-white">
                                    <span class="block text-[10px] font-bold uppercase text-[#6C8281]">Atas Nama Pengelola</span>
                                    <span class="mt-1 block font-extrabold text-sm text-[#2A3E3D]">{{ $rekeningPengelola['atas_nama'] }}</span>
                                </div>

                                <div class="p-3 rounded-xl bg-white">
                                    <span class="block text-[10px] font-bold uppercase text-[#6C8281]">Nominal Transfer</span>
                                    <span class="mt-1 block font-extrabold text-sm text-[#C28C24]">Rp{{ number_format($totalBayar, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            @if ($payment && $payment->catatan_verifikasi)
                                <p class="text-xs text-rose-700 font-semibold">
                                    Catatan Verifikasi: {{ $payment->catatan_verifikasi }}
                                </p>
                            @endif
                        </div>

                        {{-- Catatan Denda --}}
                        @if ($booking->dendas->isNotEmpty())
                            <div class="space-y-3">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-rose-700">Catatan Denda</h3>
                                <div class="rounded-2xl border border-rose-200 bg-rose-50 divide-y divide-rose-200/70">
                                    @foreach ($booking->dendas as $denda)
                                        <div class="p-3.5 flex justify-between text-sm">
                                            <span class="text-rose-900">{{ ucfirst($denda->jenis) }} — {{ $denda->keterangan }}</span>
                                            <span class="font-bold text-rose-900">
                                                Rp{{ number_format($denda->jumlah, 0, ',', '.') }} ({{ str_replace('_', ' ', $denda->status_bayar) }})
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Tombol Aksi --}}
                        <div class="pt-2 flex flex-wrap gap-3">
                            @if ($booking->status === 'menunggu_pembayaran' && (!$payment || in_array($payment->status, ['menunggu', 'ditolak'])))
                                <a href="{{ route('customer.payment.create', $booking->id) }}" class="wh-btn-gold">
                                    Lakukan Pembayaran
                                </a>
                            @endif

                            @if ($payment && $payment->status === 'berhasil')
                                <a href="{{ route('customer.booking.invoice', $booking->id) }}" class="wh-btn-forest">
                                    Unduh Invoice PDF
                                </a>
                            @endif

                            <a href="{{ route('customer.booking.index') }}" class="wh-btn-soft">
                                Kembali ke Riwayat
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Reschedule & Cancel --}}
                @if ($bisaUbahJadwal)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <form action="{{ route('customer.booking.reschedule', $booking->id) }}" method="POST" class="wh-card p-6 space-y-4">
                            @csrf @method('PATCH')
                            <div>
                                <h4 class="font-extrabold text-sm text-[#2A3E3D]">Ubah Jadwal (Reschedule)</h4>
                                <p class="text-xs text-[#6C8281] mt-0.5">Durasi baru harus sama dengan durasi awal (min. H-{{ $batasJam }} jam).</p>
                            </div>
                            <div>
                                <label class="wh-label">Tanggal Baru</label>
                                <input type="date" name="tanggal_sewa" min="{{ date('Y-m-d') }}" required class="wh-input">
                            </div>
                            <div class="grid grid-cols-2 gap-2.5">
                                <div>
                                    <label class="wh-label">Jam Mulai</label>
                                    <input type="time" name="jam_mulai" required class="wh-input">
                                </div>
                                <div>
                                    <label class="wh-label">Jam Selesai</label>
                                    <input type="time" name="jam_selesai" required class="wh-input">
                                </div>
                            </div>
                            <button type="submit" class="wh-btn-forest w-full">
                                Ajukan Reschedule
                            </button>
                        </form>

                        <form action="{{ route('customer.booking.cancel', $booking->id) }}" method="POST"
                              onsubmit="event.preventDefault(); window.dispatchEvent(new CustomEvent('wh-confirm', { detail: { title: 'Batalkan Pemesanan', message: 'Yakin ingin membatalkan pemesanan ini?', form: this } }))"
                              class="wh-card p-6 space-y-4 border border-rose-200/70">
                            @csrf @method('PATCH')
                            <div>
                                <h4 class="font-extrabold text-sm text-rose-700">Batalkan Pemesanan</h4>
                                <p class="text-xs text-[#6C8281] mt-0.5">Pembatalan berlaku maksimal {{ $batasJam }} jam sebelum jadwal dimulai.</p>
                            </div>
                            <div>
                                <label class="wh-label">Alasan Pembatalan</label>
                                <input type="text" name="alasan_batal" required placeholder="Contoh: Perubahan agenda rapat" class="wh-input">
                            </div>
                            <button type="submit" class="wh-btn-danger w-full">
                                Batalkan Booking
                            </button>
                        </form>
                    </div>
                @endif

                {{-- Rating & Ulasan --}}
                @can('review', $booking)
                    <form action="{{ route('customer.booking.review', $booking->id) }}" method="POST" class="wh-card p-6 space-y-4">
                        @csrf
                        <h4 class="font-extrabold text-sm text-[#2A3E3D]">Beri Rating &amp; Ulasan</h4>
                        <div>
                            <label class="wh-label">Rating (1 - 5 Bintang)</label>
                            <select name="rating" required class="wh-input md:w-1/2">
                                <option value="5">★★★★★ (5 - Sangat Memuaskan)</option>
                                <option value="4">★★★★☆ (4 - Baik)</option>
                                <option value="3">★★★☆☆ (3 - Cukup)</option>
                                <option value="2">★★☆☆☆ (2 - Kurang)</option>
                                <option value="1">★☆☆☆☆ (1 - Buruk)</option>
                            </select>
                        </div>
                        <div>
                            <label class="wh-label">Ulasan Anda</label>
                            <textarea name="ulasan" rows="2" placeholder="Bagikan pengalaman menggunakan ruangan ini..." class="wh-input"></textarea>
                        </div>
                        <button type="submit" class="wh-btn-gold">
                            Kirim Ulasan
                        </button>
                    </form>
                @endcan

                @if ($booking->rating)
                    <div class="wh-card p-5 bg-[#FDF6E7] border border-[#D59E34]/30">
                        <p class="font-extrabold text-sm text-[#B47D18]">
                            Ulasan Anda: {{ str_repeat('★', $booking->rating) }}{{ str_repeat('☆', 5 - $booking->rating) }}
                        </p>
                        @if ($booking->ulasan)
                            <p class="text-sm text-[#2A3E3D] mt-1">{{ $booking->ulasan }}</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Right QR Pass --}}
            <div class="xl:col-span-4 space-y-6">
                @if ($booking->status === 'dikonfirmasi')
                    <div class="wh-dark-card p-6 text-center space-y-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34]">Digital Boarding Pass</p>
                        <h3 class="text-lg font-extrabold text-white">QR Code Booking</h3>

                        @if ($booking->checked_in_at === null)
                            <p class="text-xs text-white/75">
                                Tunjukkan QR Code ini kepada petugas untuk melakukan check-in.
                            </p>
                            <div class="bg-white p-4 rounded-2xl inline-block mx-auto shadow">
                                <img src="{{ $qrCode }}" alt="QR Code Booking" class="w-52 h-52 mx-auto">
                            </div>
                            <p class="text-xs font-bold tracking-wider text-white/80">
                                {{ $booking->kode_booking }}
                            </p>
                        @else
                            <div class="p-4 rounded-2xl bg-emerald-500/20 border border-emerald-400/30">
                                <p class="text-emerald-200 font-bold text-sm">Booking sudah melakukan check-in.</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>