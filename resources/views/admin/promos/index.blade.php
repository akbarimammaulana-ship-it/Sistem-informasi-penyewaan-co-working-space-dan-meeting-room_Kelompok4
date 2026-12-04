<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Kampanye &amp; Voucher</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Kelola Promo &amp; Voucher Diskon</h1>
            </div>
            <a href="{{ route('admin.promos.create') }}" class="wh-btn-gold">+ Tambah Promo Baru</a>
        </div>
    </x-slot>

    <div class="space-y-5">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-semibold">{{ session('error') }}</div>
        @endif

        <div class="wh-table-wrap">
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th">Kode Promo</th>
                            <th class="wh-th">Nama Promo</th>
                            <th class="wh-th">Nilai Diskon</th>
                            <th class="wh-th">Min. Transaksi</th>
                            <th class="wh-th">Kuota</th>
                            <th class="wh-th">Masa Berlaku</th>
                            <th class="wh-th">Status</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($promos as $promo)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td font-extrabold text-[#D59E34] tracking-wider">{{ $promo->kode_promo }}</td>
                                <td class="wh-td font-bold text-[#2A3E3D]">{{ $promo->nama_promo }}</td>
                                <td class="wh-td font-extrabold text-[#3E5857]">
                                    @if ($promo->tipe_diskon === 'persen')
                                        {{ (int) $promo->nilai_diskon }}%
                                    @else
                                        Rp {{ number_format($promo->nilai_diskon, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="wh-td text-[#54706F]">Rp {{ number_format($promo->min_transaksi, 0, ',', '.') }}</td>
                                <td class="wh-td text-[#54706F]">{{ $promo->kuota !== null ? $promo->kuota . 'x' : 'Tak terbatas' }}</td>
                                <td class="wh-td text-xs text-[#6C8281]">
                                    {{ $promo->mulai_berlaku ? $promo->mulai_berlaku->format('d/m/Y') : 'Sekarang' }} -
                                    {{ $promo->berakhir_pada ? $promo->berakhir_pada->format('d/m/Y') : 'Seterusnya' }}
                                </td>
                                <td class="wh-td">
                                    <span class="px-3 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider {{ $promo->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="wh-td text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.promos.edit', $promo) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">Edit</a>
                                    <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus promo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="wh-btn-danger !py-1.5 !px-3.5 !text-[10px]">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">Belum ada kode promo yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $promos->links() }}</div>
    </div>
</x-app-layout>
