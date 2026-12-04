<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Reservasi Baru</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Form Pemesanan Ruangan</h1>
            </div>
            <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-soft">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    @php
        $promoList = \App\Models\Promo::where('is_active', true)
            ->get()
            ->mapWithKeys(fn ($p) => [
                strtoupper($p->kode_promo) => [
                    'tipe' => $p->tipe_diskon,
                    'nilai' => (float) $p->nilai_diskon,
                    'min' => (float) ($p->minimal_transaksi ?? 0),
                ]
            ]);

        $barangPrices = $barangs->mapWithKeys(fn ($b) => [
            $b->id => [
                'nama' => $b->nama,
                'harga' => (float) $b->harga_sewa,
            ]
        ]);
    @endphp

    <div x-data="{
            hargaPerJam: {{ (float) $ruangan->harga_per_jam }},
            tanggalSewa: @js(old('tanggal_sewa', '')),
            jamMulai: @js(old('jam_mulai', '')),
            jamSelesai: @js(old('jam_selesai', '')),
            kodePromo: @js(old('kode_promo', '')),
            barangPrices: @js($barangPrices),
            barangQty: {
                @foreach ($barangs as $b)
                    '{{ $b->id }}': {{ (int) old('barang_qty.' . $b->id, 0) }},
                @endforeach
            },
            promos: @js($promoList),

            get durasiMenit() {
                if (!this.jamMulai || !this.jamSelesai) return 0;
                const [h1, m1] = this.jamMulai.split(':').map(Number);
                const [h2, m2] = this.jamSelesai.split(':').map(Number);
                const diff = (h2 * 60 + m2) - (h1 * 60 + m1);
                return diff > 0 ? diff : 0;
            },
            get durasiLabel() {
                if (this.durasiMenit <= 0) return '0 jam';
                const jam = Math.floor(this.durasiMenit / 60);
                const menit = this.durasiMenit % 60;
                if (jam > 0 && menit > 0) return `${jam} jam ${menit} menit`;
                if (jam > 0) return `${jam} jam`;
                return `${menit} menit`;
            },
            get subtotalRuangan() {
                return Math.round((this.hargaPerJam * this.durasiMenit) / 60);
            },
            get selectedBarangs() {
                const items = [];
                for (const [id, qty] of Object.entries(this.barangQty)) {
                    const q = parseInt(qty) || 0;
                    if (q > 0 && this.barangPrices[id]) {
                        const harga = this.barangPrices[id].harga;
                        items.push({
                            id,
                            nama: this.barangPrices[id].nama,
                            qty: q,
                            harga,
                            subtotal: Math.round(harga * q),
                        });
                    }
                }
                return items;
            },
            get subtotalBarang() {
                let total = 0;
                for (const [id, qty] of Object.entries(this.barangQty)) {
                    const q = parseInt(qty) || 0;
                    if (q > 0 && this.barangPrices[id]) {
                        total += this.barangPrices[id].harga * q;
                    }
                }
                return Math.round(total);
            },
            get totalKotor() {
                return this.subtotalRuangan + this.subtotalBarang;
            },
            get promoMatch() {
                const kode = (this.kodePromo || '').trim().toUpperCase();
                return kode && this.promos[kode] ? this.promos[kode] : null;
            },
            get diskon() {
                if (!this.promoMatch || this.totalKotor < this.promoMatch.min) return 0;
                if (this.promoMatch.tipe === 'persen') {
                    return Math.round(this.totalKotor * (this.promoMatch.nilai / 100));
                }
                return Math.min(this.totalKotor, Math.round(this.promoMatch.nilai));
            },
            get totalKeseluruhan() {
                return Math.max(0, this.totalKotor - this.diskon);
            },
            formatRupiah(angka) {
                return 'Rp' + (angka || 0).toLocaleString('id-ID');
            }
         }"
         class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        {{-- Kolom Kiri: Form Pemesanan --}}
        <div class="xl:col-span-8 wh-card p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-4 pb-5 mb-6 border-b border-[#EAF1F1]">
                <div>
                    <span class="px-3 py-1 rounded-full bg-[#EAF1F1] text-[#3E5857] text-[10px] font-bold uppercase tracking-wider">
                        {{ $ruangan->kategori->nama ?? '-' }}
                    </span>
                    <h2 class="mt-2 text-xl font-extrabold text-[#2A3E3D]">{{ $ruangan->nama }}</h2>
                    <p class="text-xs text-[#6C8281] mt-0.5">Kapasitas {{ $ruangan->kapasitas }} orang</p>
                </div>
                <div class="text-left sm:text-right">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Tarif</span>
                    <span class="text-xl font-extrabold text-[#D59E34]">
                        Rp{{ number_format($ruangan->harga_per_jam, 0, ',', '.') }}<span class="text-xs text-[#6C8281]">/jam</span>
                    </span>
                </div>
            </div>

            <form id="bookingForm" action="{{ route('customer.booking.store', $ruangan->id) }}" method="POST" class="space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <p class="text-rose-700 text-xs font-semibold">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div>
                    <label class="wh-label">Tanggal Sewa</label>
                    <input type="date" name="tanggal_sewa" x-model="tanggalSewa" min="{{ date('Y-m-d') }}" required class="wh-input">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="wh-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" x-model="jamMulai" required class="wh-input">
                    </div>
                    <div>
                        <label class="wh-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" x-model="jamSelesai" required class="wh-input">
                    </div>
                </div>

                @if ($barangs->isNotEmpty())
                    <div class="pt-2">
                        <label class="wh-label mb-3">Sewa Peralatan Tambahan (Opsional)</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($barangs as $barang)
                                <div class="flex items-center justify-between bg-[#F4F8F8] border border-[#DCE7E6] rounded-2xl p-3.5">
                                    <div>
                                        <p class="font-bold text-sm text-[#2A3E3D]">{{ $barang->nama }}</p>
                                        <p class="text-xs text-[#6C8281]">
                                            Rp{{ number_format($barang->harga_sewa, 0, ',', '.') }} (Stok: {{ $barang->stok }})
                                        </p>
                                    </div>
                                    <input type="number"
                                           name="barang_qty[{{ $barang->id }}]"
                                           x-model.number="barangQty['{{ $barang->id }}']"
                                           min="0"
                                           max="{{ $barang->stok }}"
                                           class="w-20 wh-input !py-1.5 text-center font-bold">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label class="wh-label">Kode Promo / Voucher (Opsional)</label>
                    <input type="text" name="kode_promo" x-model="kodePromo"
                           placeholder="Masukkan kode promo jika ada"
                           class="wh-input md:w-1/2 uppercase font-bold tracking-wider">
                    <template x-if="kodePromo && promoMatch && totalKotor >= promoMatch.min">
                        <p class="text-xs font-semibold text-emerald-700 mt-1.5">
                            Promo valid! Potongan <span x-text="promoMatch.tipe === 'persen' ? promoMatch.nilai + '%' : formatRupiah(promoMatch.nilai)"></span> diterapkan.
                        </p>
                    </template>
                    <template x-if="kodePromo && promoMatch && totalKotor < promoMatch.min">
                        <p class="text-xs font-semibold text-amber-700 mt-1.5">
                            Minimal transaksi untuk kode ini adalah <span x-text="formatRupiah(promoMatch.min)"></span>.
                        </p>
                    </template>
                </div>

                <div class="pt-4 flex flex-wrap items-center gap-3">
                    <button type="submit" class="wh-btn-gold">
                        Buat Pemesanan
                    </button>
                    <a href="{{ route('customer.ruangan.index') }}" class="wh-btn-soft">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

        {{-- Kolom Kanan: Ringkasan & Perhitungan Keseluruhan Pembayaran --}}
        <div class="xl:col-span-4 wh-card p-6 space-y-5 sticky top-6">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34]">Ringkasan Biaya</p>
                <h3 class="text-lg font-extrabold text-[#2A3E3D] mt-0.5">Perhitungan Pembayaran</h3>
            </div>

            <div class="p-4 rounded-2xl bg-[#F4F8F8] space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-[#6C8281]">Ruangan</span>
                    <span class="font-bold text-[#2A3E3D]">{{ $ruangan->nama }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#6C8281]">Tanggal</span>
                    <span class="font-bold text-[#2A3E3D]" x-text="tanggalSewa || '-'"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#6C8281]">Waktu &amp; Durasi</span>
                    <span class="font-bold text-[#2A3E3D]"
                          x-text="durasiMenit > 0 ? `${jamMulai} - ${jamSelesai} (${durasiLabel})` : 'Pilih jam mulai & selesai'"></span>
                </div>
            </div>

            <div class="space-y-2.5 text-sm border-t border-b border-[#EAF1F1] py-4">
                <div class="flex items-center justify-between">
                    <span class="text-[#6C8281]">
                        Sewa Ruangan (<span x-text="durasiLabel"></span>)
                    </span>
                    <span class="font-bold text-[#2A3E3D]" x-text="formatRupiah(subtotalRuangan)"></span>
                </div>

                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="text-[#6C8281]">Peralatan Tambahan</span>
                        <span class="font-bold text-[#2A3E3D]" x-text="formatRupiah(subtotalBarang)"></span>
                    </div>
                    <template x-if="selectedBarangs.length > 0">
                        <div class="pl-2.5 space-y-1 border-l-2 border-[#DCE7E6]">
                            <template x-for="item in selectedBarangs" :key="item.id">
                                <div class="flex items-center justify-between text-[11px] text-[#54706F] gap-2">
                                    <span class="truncate" x-text="`${item.nama} (${item.qty} × ${formatRupiah(item.harga)})`"></span>
                                    <span class="font-semibold text-[#2A3E3D] shrink-0" x-text="formatRupiah(item.subtotal)"></span>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <div class="flex items-center justify-between pt-1 border-t border-dashed border-[#DCE7E6]">
                    <span class="text-[#6C8281]">Subtotal</span>
                    <span class="font-bold text-[#2A3E3D]" x-text="formatRupiah(totalKotor)"></span>
                </div>

                <div class="flex items-center justify-between text-emerald-700" x-show="diskon > 0">
                    <span>Diskon Promo</span>
                    <span class="font-bold" x-text="'-' + formatRupiah(diskon)"></span>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-[#FDF6E7] border border-[#D59E34]/30 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#B47D18]">Total Keseluruhan</p>
                    <p class="text-[11px] text-[#6C8281]">Sudah termasuk peralatan &amp; promo</p>
                </div>
                <p class="text-xl font-extrabold text-[#2A3E3D]" x-text="formatRupiah(totalKeseluruhan)"></p>
            </div>
        </div>
    </div>
</x-app-layout>