<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Audit Bukti Transfer</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Detail Verifikasi Pembayaran</h1>
            </div>
            <a href="{{ route('petugas.payments.index') }}" class="wh-btn-soft">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="wh-card p-6 sm:p-8 space-y-6">
        @if ($errors->any())
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="text-xs font-semibold">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kode Pembayaran</p>
                <p class="mt-1 font-extrabold text-sm text-[#2A3E3D]">{{ $payment->kode_pembayaran }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kode Booking</p>
                <p class="mt-1 font-extrabold text-sm text-[#2A3E3D]">{{ $payment->booking->kode_booking ?? '-' }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#F4F8F8]">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Nama Customer</p>
                <p class="mt-1 font-extrabold text-sm text-[#2A3E3D]">{{ $payment->booking->user->name ?? $payment->booking->nama_tamu_walkin ?? '-' }}</p>
            </div>
            <div class="p-4 rounded-2xl bg-[#FDF6E7]">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#B47D18]">Jumlah Pembayaran</p>
                <p class="mt-1 font-extrabold text-base text-[#2A3E3D]">Rp{{ number_format($payment->jumlah, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-[#54706F]">
            <span>Metode: <strong class="text-[#2A3E3D]">{{ str_replace('_', ' ', ucfirst($payment->metode)) }}</strong></span>
            <span>&bull;</span>
            <span>Status: <strong class="text-[#D59E34]">{{ ucfirst($payment->status) }}</strong></span>
        </div>

        <div class="pt-4 border-t border-[#EAF1F1]">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857] mb-3">Bukti Transfer</h3>

            @if ($payment->bukti_transfer)
                @php
                    $fileUrl = str_starts_with($payment->bukti_transfer, 'http') ? $payment->bukti_transfer : asset('storage/' . $payment->bukti_transfer);
                    $extension = strtolower(pathinfo(parse_url($payment->bukti_transfer, PHP_URL_PATH) ?: $payment->bukti_transfer, PATHINFO_EXTENSION));
                @endphp

                @if (in_array($extension, ['jpg', 'jpeg', 'png']))
                    <div class="p-3 bg-[#F4F8F8] rounded-2xl border border-[#DCE7E6] inline-block">
                        <img src="{{ $fileUrl }}" alt="Bukti Transfer" class="max-w-full max-h-96 object-contain rounded-xl">
                    </div>
                @elseif ($extension === 'pdf')
                    <a href="{{ $fileUrl }}" target="_blank" class="wh-btn-forest">
                        Lihat Bukti Transfer PDF
                    </a>
                @else
                    <p class="text-rose-600 text-sm font-semibold">Format bukti transfer tidak dikenali.</p>
                @endif
            @else
                <p class="text-sm text-[#6C8281]">Bukti transfer belum tersedia.</p>
            @endif
        </div>

        <div class="pt-4 border-t border-[#EAF1F1]">
            @if ($payment->status === 'diproses')
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857] mb-4">Keputusan Verifikasi</h3>

                <form action="{{ route('petugas.payments.approve', $payment->id) }}"
                      method="POST" class="mb-6"
                      x-data
                      @submit.prevent="$dispatch('wh-confirm', { message: 'Apakah kamu yakin ingin menerima pembayaran ini?', form: $el })">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="wh-btn-gold">
                        Terima Pembayaran
                    </button>
                </form>

                <form action="{{ route('petugas.payments.reject', $payment->id) }}"
                      method="POST" class="p-5 rounded-2xl bg-rose-50/60 border border-rose-200/70 space-y-3"
                      x-data
                      @submit.prevent="$dispatch('wh-confirm', { message: 'Apakah kamu yakin ingin menolak pembayaran ini?', form: $el })">
                    @csrf
                    @method('PATCH')
                    <label class="wh-label text-rose-800">Alasan Penolakan</label>
                    <textarea name="catatan" rows="3" required class="wh-input"
                              placeholder="Tuliskan alasan penolakan pembayaran...">{{ old('catatan') }}</textarea>
                    <button type="submit" class="wh-btn-danger">
                        Tolak Pembayaran
                    </button>
                </form>
            @else
                <div class="p-4 bg-[#F4F8F8] border border-[#DCE7E6] text-[#54706F] rounded-2xl text-sm font-semibold flex flex-wrap items-center justify-between gap-3">
                    <span>Pembayaran ini sudah diproses dan tidak dapat diverifikasi kembali.</span>
                    @if ($payment->booking && in_array($payment->booking->status, ['dikonfirmasi', 'sedang_digunakan']))
                        <a href="{{ route('petugas.attendance.index') }}" class="wh-btn-gold !py-2 !px-4 !text-xs">
                            Proses Check-in / Out &rarr;
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-app-layout>