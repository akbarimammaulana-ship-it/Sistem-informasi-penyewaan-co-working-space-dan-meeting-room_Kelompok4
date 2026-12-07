<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Analitik Keuangan &amp; Okupansi</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Laporan &amp; Statistik Operasional</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="wh-btn-soft">
                &larr; Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $totalSemua = ($totalPendapatanSewa ?? 0) + ($totalDendaLunas ?? 0);
        $dariAktif = request('dari', $dari ?? now()->startOfMonth()->toDateString());
        $sampaiAktif = request('sampai', $sampai ?? now()->toDateString());
    @endphp

    <div class="space-y-6">
        {{-- Top Pill Filter Bar --}}
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="wh-card p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3.5 items-center">
                <div class="md:col-span-4 flex items-center gap-2.5 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="clock" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Dari Tanggal</span>
                        <input type="date" name="dari" value="{{ $dariAktif }}"
                               class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] focus:ring-0">
                    </div>
                </div>

                <div class="md:col-span-4 flex items-center gap-2.5 bg-[#EAF1F1] rounded-full px-4 py-2">
                    <x-wh-icon name="booking" class="w-4 h-4 text-[#3E5857] shrink-0" />
                    <div class="flex-1">
                        <span class="block text-[9px] font-bold uppercase tracking-wider text-[#6C8281]">Sampai Tanggal</span>
                        <input type="date" name="sampai" value="{{ $sampaiAktif }}"
                               class="w-full bg-transparent border-0 p-0 text-xs font-bold text-[#2A3E3D] focus:ring-0">
                    </div>
                </div>

                <div class="md:col-span-4 flex items-center gap-2">
                    <button type="submit" class="wh-btn-gold flex-1">
                        Tampilkan Laporan
                    </button>
                    <a href="{{ route('admin.laporan.cetak-pdf', ['dari' => $dariAktif, 'sampai' => $sampaiAktif]) }}"
                       target="_blank"
                       class="wh-btn-forest shrink-0">
                        Cetak PDF
                    </a>
                </div>
            </div>
        </form>

        {{-- KPI Cards + Dark Telemetry Card --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <div class="xl:col-span-12 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="wh-card p-5 border-b-4 border-[#3E5857]">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Pendapatan Sewa Ruangan</p>
                        <p class="mt-2 text-xl font-extrabold text-[#2A3E3D]">
                            Rp {{ number_format($totalPendapatanSewa ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="wh-card p-5 border-b-4 border-emerald-600">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Pendapatan Denda Lunas</p>
                        <p class="mt-2 text-xl font-extrabold text-[#2A3E3D]">
                            Rp {{ number_format($totalDendaLunas ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="wh-card p-5 border-b-4 border-[#D59E34]">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#B47D18]">Total Pemasukan</p>
                        <p class="mt-2 text-xl font-extrabold text-[#2A3E3D]">
                            Rp {{ number_format($totalSemua, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                {{-- Ruangan Terpopuler --}}
                <div class="wh-table-wrap">
                    <div class="px-6 py-4 border-b border-[#EAF1F1] flex items-center justify-between">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">5 Ruangan Paling Sering Disewa</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="wh-table">
                            <thead class="wh-thead">
                                <tr>
                                    <th class="wh-th">Nama Ruangan</th>
                                    <th class="wh-th">Kategori</th>
                                    <th class="wh-th">Harga / Jam</th>
                                    <th class="wh-th text-right">Total Disewa</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EAF1F1]">
                                @forelse ($ruanganPopuler as $ruangan)
                                    <tr class="hover:bg-[#F7FAFA]">
                                        <td class="wh-td font-bold text-[#2A3E3D]">{{ $ruangan->nama }}</td>
                                        <td class="wh-td text-[#6C8281]">{{ $ruangan->kategori->nama ?? '-' }}</td>
                                        <td class="wh-td">Rp {{ number_format($ruangan->harga_per_jam, 0, ',', '.') }}</td>
                                        <td class="wh-td text-right font-extrabold text-[#D59E34]">{{ $ruangan->total_disewa }} kali</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-8 text-center text-sm font-semibold text-[#6C8281]">
                                            Belum ada data penyewaan pada rentang tanggal ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Rincian Mutasi Pemasukan --}}
                <div class="wh-table-wrap">
                    <div class="px-6 py-4 border-b border-[#EAF1F1] flex items-center justify-between">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Rincian Mutasi Pemasukan</h3>
                        <span class="px-3 py-1 rounded-full bg-[#EAF1F1] text-[11px] font-bold text-[#3E5857]">
                            {{ ($mutasiPemasukan ?? collect())->count() }} transaksi masuk
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="wh-table">
                            <thead class="wh-thead">
                                <tr>
                                    <th class="wh-th">Waktu</th>
                                    <th class="wh-th">Kode Booking</th>
                                    <th class="wh-th">Kategori</th>
                                    <th class="wh-th">Keterangan</th>
                                    <th class="wh-th text-right">Nominal Masuk</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EAF1F1]">
                                @forelse ($mutasiPemasukan ?? [] as $item)
                                    <tr class="hover:bg-[#F7FAFA]">
                                        <td class="wh-td text-[#6C8281] whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="wh-td font-bold text-[#2A3E3D] whitespace-nowrap">{{ $item['kode'] }}</td>
                                        <td class="wh-td whitespace-nowrap">
                                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ str_starts_with($item['kategori'], 'Denda') ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-[#EAF1F1] text-[#3E5857]' }}">
                                                {{ $item['kategori'] }}
                                            </span>
                                        </td>
                                        <td class="wh-td text-[#54706F]">{{ $item['keterangan'] }}</td>
                                        <td class="wh-td text-right font-extrabold text-emerald-700 whitespace-nowrap">
                                            + Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-8 text-center text-sm font-semibold text-[#6C8281]">
                                            Belum ada mutasi pemasukan pada rentang tanggal ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>