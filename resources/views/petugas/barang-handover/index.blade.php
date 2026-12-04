<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Inventaris Sewa</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Serah Terima &amp; Pengembalian Barang</h1>
            </div>
            <a href="{{ route('petugas.dashboard') }}" class="wh-btn-soft">
                &larr; Dashboard
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <div class="wh-table-wrap">
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th">Kode Booking</th>
                            <th class="wh-th">Penyewa</th>
                            <th class="wh-th">Barang &amp; Qty</th>
                            <th class="wh-th">Status Kembali</th>
                            <th class="wh-th">Update Kondisi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($items as $item)
                            <tr class="hover:bg-[#F7FAFA] transition">
                                <td class="wh-td font-mono font-bold text-[#3E5857]">{{ $item->booking->kode_booking }}</td>
                                <td class="wh-td font-semibold">{{ $item->booking->nama_tamu_walkin ?? $item->booking->user?->name }}</td>
                                <td class="wh-td">{{ $item->barangSewa->nama }} <span class="text-xs font-bold text-[#6C8281]">({{ $item->qty }} unit)</span></td>
                                <td class="wh-td">
                                    <span class="px-3 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full
                                        {{ $item->kondisi_kembali === 'baik' ? 'bg-emerald-50 text-emerald-700' : ($item->kondisi_kembali === 'belum_kembali' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                                        {{ str_replace('_', ' ', ucfirst($item->kondisi_kembali)) }}
                                    </span>
                                </td>
                                <td class="wh-td">
                                    <form action="{{ route('petugas.barang-handover.update', $item) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf @method('PATCH')
                                        <select name="kondisi_kembali" class="wh-input !w-auto !py-1.5 !px-3 text-xs font-semibold">
                                            <option value="belum_kembali" @selected($item->kondisi_kembali === 'belum_kembali')>Belum Kembali</option>
                                            <option value="baik" @selected($item->kondisi_kembali === 'baik')>Kembali - Baik</option>
                                            <option value="rusak" @selected($item->kondisi_kembali === 'rusak')>Kembali - Rusak</option>
                                            <option value="hilang" @selected($item->kondisi_kembali === 'hilang')>Hilang</option>
                                        </select>
                                        <input type="text" name="catatan_petugas" value="{{ $item->catatan_petugas }}"
                                               placeholder="Catatan..." class="wh-input !w-40 !py-1.5 !px-3 text-xs">
                                        <button type="submit" class="wh-btn-gold !py-1.5 !px-4 !text-[10px]">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">
                                    Belum ada transaksi penyewaan barang tambahan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $items->links() }}
        </div>
    </div>
</x-app-layout>
