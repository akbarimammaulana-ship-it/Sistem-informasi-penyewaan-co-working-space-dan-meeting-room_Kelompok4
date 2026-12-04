<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Penagihan &amp; Sanksi</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Kalkulator &amp; Pencatatan Denda</h1>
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

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            {{-- Kalkulator Denda --}}
            <div class="xl:col-span-5 wh-card p-6 sm:p-7 space-y-5">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34]">Simulasi Otomatis</p>
                    <h3 class="text-lg font-extrabold text-[#2A3E3D] mt-1">Kalkulator Denda Keterlambatan</h3>
                    <p class="text-xs text-[#6C8281] mt-1">
                        Tarif aktif sistem: <strong class="text-[#2A3E3D]">Rp {{ number_format($tarifPerJam, 0, ',', '.') }} / jam</strong>
                    </p>
                </div>

                <div>
                    <label class="wh-label">
                        Jumlah Jam Keterlambatan
                    </label>
                    <input type="number" id="jamTelat" min="1" value="1" oninput="hitungDenda()"
                           class="wh-input font-bold text-base">
                </div>

                <div class="p-5 rounded-2xl bg-[#EAF1F1] border border-[#D59E34]/40">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34]">Estimasi Total Denda</p>
                    <p id="hasilDenda" class="text-3xl font-extrabold text-[#2A3E3D] mt-1">
                        Rp {{ number_format($tarifPerJam, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Form Catat Denda --}}
            <form action="{{ route('petugas.denda.store') }}" method="POST" class="xl:col-span-7 wh-card p-6 sm:p-7 space-y-4">
                @csrf
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Catat Denda Baru</h3>

                <div>
                    <label class="wh-label">Pilih Booking</label>
                    <select name="booking_id" required class="wh-input">
                        @foreach ($bookings as $b)
                            <option value="{{ $b->id }}">{{ $b->kode_booking }} - {{ $b->nama_tamu_walkin ?? $b->user?->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="wh-label">Jenis Denda</label>
                        <select name="jenis" class="wh-input">
                            <option value="keterlambatan">Keterlambatan</option>
                            <option value="kerusakan">Kerusakan Barang/Ruang</option>
                            <option value="kehilangan">Kehilangan Barang</option>
                        </select>
                    </div>
                    <div>
                        <label class="wh-label">Nominal (Rp)</label>
                        <input type="number" id="inputNominalDenda" name="jumlah" value="{{ $tarifPerJam }}" min="1000" required class="wh-input font-bold">
                    </div>
                </div>

                <div>
                    <label class="wh-label">Keterangan</label>
                    <input type="text" name="keterangan" placeholder="Contoh: Telat checkout 1 jam" class="wh-input">
                </div>

                <div>
                    <label class="wh-label">Status Pembayaran</label>
                    <select name="status_bayar" class="wh-input">
                        <option value="belum_lunas">Belum Lunas</option>
                        <option value="lunas">Lunas (Dibayar di Tempat)</option>
                    </select>
                </div>

                <button type="submit" class="wh-btn-gold w-full">
                    Simpan Tagihan Denda
                </button>
            </form>
        </div>

        {{-- Riwayat Denda --}}
        <div class="wh-table-wrap">
            <div class="px-6 py-4 border-b border-[#EAF1F1] flex items-center justify-between">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Riwayat Denda</h3>
                <span class="text-xs font-semibold text-[#6C8281]">{{ $dendas->count() }} catatan</span>
            </div>
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th">Kode Booking</th>
                            <th class="wh-th">Jenis &amp; Keterangan</th>
                            <th class="wh-th">Jumlah</th>
                            <th class="wh-th">Status</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($dendas as $d)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td font-mono font-bold text-[#3E5857]">{{ $d->booking->kode_booking }}</td>
                                <td class="wh-td">
                                    <span class="font-bold">{{ ucfirst($d->jenis) }}</span>
                                    @if ($d->keterangan)
                                        <p class="text-xs text-[#6C8281]">{{ $d->keterangan }}</p>
                                    @endif
                                </td>
                                <td class="wh-td font-extrabold text-[#2A3E3D]">Rp {{ number_format($d->jumlah, 0, ',', '.') }}</td>
                                <td class="wh-td">
                                    <span class="px-3 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full {{ $d->status_bayar === 'lunas' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $d->status_bayar === 'lunas' ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
                                </td>
                                <td class="wh-td text-right">
                                    @if ($d->status_bayar === 'belum_lunas')
                                        <form action="{{ route('petugas.denda.mark-paid', $d) }}" method="POST" class="inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">Tandai Lunas</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">
                                    Belum ada catatan denda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function hitungDenda() {
            const tarif = {{ $tarifPerJam }};
            const jam = parseInt(document.getElementById('jamTelat').value) || 0;
            const total = tarif * jam;
            document.getElementById('hasilDenda').innerText = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('inputNominalDenda').value = total;
        }
    </script>
</x-app-layout>
