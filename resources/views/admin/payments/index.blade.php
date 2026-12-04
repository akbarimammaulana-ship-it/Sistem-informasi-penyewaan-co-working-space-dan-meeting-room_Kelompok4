<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Konfirmasi Transaksi</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Verifikasi Pembayaran</h1>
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

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">
                Daftar Pembayaran Masuk ({{ $payments->total() }})
            </h2>
            <span class="px-4 py-1.5 rounded-full bg-white text-[11px] font-bold uppercase tracking-wider text-[#3E5857] shadow-sm">
                Menunggu &amp; Riwayat
            </span>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-12 space-y-5">
                <div class="wh-ticket-list">
                    @forelse ($payments as $index => $payment)
                        @if ($index > 0)
                            <div class="wh-ticket-divider"></div>
                        @endif
                        <div class="wh-ticket-item grid grid-cols-1 sm:grid-cols-12 items-center gap-4">
                            <div class="sm:col-span-5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Kode Pembayaran</p>
                                <p class="font-extrabold text-sm text-[#2A3E3D] mt-0.5">{{ $payment->kode_pembayaran }}</p>
                                <p class="text-xs text-[#6C8281] mt-1">
                                    Kode Booking: <span class="font-bold text-[#3E5857]">{{ $payment->booking->kode_booking ?? '-' }}</span>
                                </p>
                                <p class="text-xs text-[#6C8281] mt-0.5">
                                    Customer: <span class="font-bold text-[#2A3E3D]">{{ $payment->booking->user->name ?? $payment->booking->nama_tamu_walkin ?? '-' }}</span>
                                </p>
                            </div>

                            <div class="sm:col-span-3 flex sm:flex-col items-center sm:items-start justify-between gap-1">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    {{ $payment->status === 'berhasil' ? 'bg-emerald-50 text-emerald-700' : ($payment->status === 'diproses' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                                <span class="text-[11px] text-[#6C8281]">{{ str_replace('_', ' ', ucfirst($payment->metode)) }}</span>
                            </div>

                            <div class="sm:col-span-4 flex sm:flex-col items-center sm:items-end justify-between gap-2">
                                <p class="text-base font-extrabold text-[#2A3E3D]">
                                    Rp{{ number_format($payment->jumlah, 0, ',', '.') }}
                                </p>
                                <a href="{{ route('petugas.payments.show', $payment->id) }}"
                                   class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">
                                    Periksa Pembayaran
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="wh-ticket-item text-center py-12">
                            <p class="text-sm font-semibold text-[#6C8281]">Belum ada pembayaran yang menunggu verifikasi.</p>
                        </div>
                    @endforelse
                </div>

                <div>
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>