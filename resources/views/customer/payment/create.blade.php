<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Konfirmasi Transfer</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Pembayaran Booking</h1>
            </div>
            <a href="{{ route('customer.booking.show', $booking->id) }}" class="wh-btn-soft">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    @php
        $booking->loadMissing(['details.ruangan', 'bookingBarangs.barangSewa', 'promo']);
        $subtotalRuangan = (float) $booking->details->sum('subtotal');
        $subtotalBarang = (float) $booking->bookingBarangs->sum('subtotal');
        $subtotalKeseluruhan = $subtotalRuangan + $subtotalBarang;
        $totalTagihan = max(0, (float) $booking->total_harga - (float) ($booking->diskon ?? 0));
        $rekeningPengelola = [
            'bank' => 'Bank BCA',
            'no_rekening' => '8720451920',
            'atas_nama' => 'PT WorkspaceHub Indonesia',
        ];
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-8 wh-card p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kode Booking</p>
                    <p class="mt-1 font-extrabold text-sm text-[#2A3E3D]">{{ $booking->kode_booking }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-[#FDF6E7]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#B47D18]">Total Pembayaran</p>
                    <p class="mt-1 font-extrabold text-base text-[#2A3E3D]">
                        Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                    </p>
                    @if (($booking->diskon ?? 0) > 0)
                        <p class="text-[11px] font-semibold text-emerald-700">
                            Hemat Rp{{ number_format($booking->diskon, 0, ',', '.') }}
                        </p>
                    @endif
                </div>
                <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Metode Pembayaran</p>
                    <p class="mt-1 font-extrabold text-sm text-[#2A3E3D]">Transfer Bank Manual</p>
                </div>
            </div>

            {{-- Rincian Perhitungan Pembayaran (Ruangan + Sewa Peralatan) --}}
            <div class="p-5 rounded-2xl bg-[#F4F8F8] border border-[#DCE7E6] space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857]">Rincian Perhitungan Pembayaran</h3>

                <div class="space-y-2 text-xs">
                    @foreach ($booking->details as $detail)
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-bold text-[#2A3E3D]">{{ $detail->ruangan->nama ?? 'Ruangan' }}</p>
                                <p class="text-[11px] text-[#6C8281]">
                                    {{ \Carbon\Carbon::parse($detail->tanggal_sewa)->translatedFormat('d M Y') }}
                                    &bull; {{ \Carbon\Carbon::parse($detail->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($detail->jam_selesai)->format('H:i') }}
                                </p>
                            </div>
                            <span class="font-extrabold text-[#2A3E3D] shrink-0">
                                Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach

                    @if ($booking->bookingBarangs->isNotEmpty())
                        <div class="pt-2 border-t border-[#DCE7E6] space-y-2">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Sewa Peralatan</p>
                            @foreach ($booking->bookingBarangs as $item)
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-[#2A3E3D]">{{ $item->barangSewa->nama ?? 'Peralatan' }}</p>
                                        <p class="text-[11px] text-[#6C8281]">
                                            {{ $item->qty }} unit &times; Rp{{ number_format((float) ($item->barangSewa->harga_sewa ?? ($item->subtotal / max(1, $item->qty))), 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <span class="font-extrabold text-[#2A3E3D] shrink-0">
                                        Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pt-3 border-t border-[#DCE7E6] space-y-1.5 text-xs">
                    <div class="flex justify-between text-[#54706F]">
                        <span>Subtotal Ruangan</span>
                        <span class="font-bold text-[#2A3E3D]">Rp{{ number_format($subtotalRuangan, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#54706F]">
                        <span>Subtotal Sewa Peralatan</span>
                        <span class="font-bold text-[#2A3E3D]">Rp{{ number_format($subtotalBarang, 0, ',', '.') }}</span>
                    </div>
                    @if (($booking->diskon ?? 0) > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon ({{ $booking->promo?->kode_promo ?? 'Promo' }})</span>
                            <span class="font-bold">-Rp{{ number_format((float) $booking->diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between pt-2 border-t border-[#DCE7E6] text-sm font-extrabold text-[#2A3E3D]">
                        <span>Total Tagihan</span>
                        <span class="text-[#D59E34]">Rp{{ number_format($totalTagihan, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Kartu Informasi Rekening Pengelola --}}
            <div x-data="{ copiedRek: false, copiedNom: false }"
                 class="p-5 sm:p-6 rounded-2xl bg-[#3E5857] text-white space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34]">Tujuan Transfer Resmi</p>
                        <h3 class="text-base font-extrabold text-white mt-0.5">Informasi Rekening Pengelola</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-white/10 text-xs font-bold text-[#F3C86A]">
                        {{ $rekeningPengelola['bank'] }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div class="p-3.5 rounded-xl bg-[#2A3E3D]/70 border border-white/10">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/65">Nomor Rekening</p>
                        <div class="mt-1 flex items-center justify-between gap-2">
                            <span class="text-lg font-extrabold tracking-wider text-[#F3C86A]">
                                {{ $rekeningPengelola['no_rekening'] }}
                            </span>
                            <button type="button"
                                    @click="navigator.clipboard.writeText('{{ $rekeningPengelola['no_rekening'] }}'); copiedRek = true; setTimeout(() => copiedRek = false, 2000)"
                                    class="px-2.5 py-1 rounded-lg bg-[#D59E34] text-[#2A3E3D] text-[11px] font-extrabold hover:opacity-90 transition">
                                <span x-text="copiedRek ? 'Tersalin!' : 'Salin'"></span>
                            </button>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl bg-[#2A3E3D]/70 border border-white/10">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/65">Atas Nama Pemilik Rekening</p>
                        <p class="mt-1.5 text-sm font-extrabold text-white">
                            {{ $rekeningPengelola['atas_nama'] }}
                        </p>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-[#2A3E3D]/70 border border-white/10 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-white/65">Nominal Transfer Tepat</p>
                        <p class="text-base font-extrabold text-white">
                            Rp{{ number_format($totalTagihan, 0, ',', '.') }}
                        </p>
                    </div>
                    <button type="button"
                            @click="navigator.clipboard.writeText('{{ (int) $totalTagihan }}'); copiedNom = true; setTimeout(() => copiedNom = false, 2000)"
                            class="px-3 py-1.5 rounded-lg bg-white/15 text-white text-xs font-bold hover:bg-white/25 transition">
                        <span x-text="copiedNom ? 'Nominal Tersalin!' : 'Salin Nominal'"></span>
                    </button>
                </div>

                <p class="text-xs text-white/75">
                    Transfer sesuai nominal di atas agar verifikasi oleh petugas berjalan cepat, lalu unggah bukti transfer di bawah ini.
                </p>
            </div>

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="text-xs font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('customer.payment.store', $booking->id) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-5">
                @csrf

                <div>
                    <label class="wh-label">Upload Bukti Transfer</label>
                    <input type="file" name="bukti_transfer" accept=".jpg,.jpeg,.png,.pdf" required
                           class="wh-input file:mr-4 file:py-1.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#3E5857] file:text-white hover:file:bg-[#334A49]">
                    <p class="text-xs text-[#6C8281] mt-2">Format JPG, JPEG, PNG, atau PDF. Maksimal 5 MB.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="wh-btn-gold">
                        Kirim Bukti Pembayaran
                    </button>
                    <a href="{{ route('customer.booking.show', $booking->id) }}" class="wh-btn-soft">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>