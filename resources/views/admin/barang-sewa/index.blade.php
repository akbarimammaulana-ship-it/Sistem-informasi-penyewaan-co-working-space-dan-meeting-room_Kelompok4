<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Inventaris Tambahan</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Kelola Barang Sewa Tambahan</h1>
            </div>
            <a href="{{ route('admin.barang-sewa.create') }}" class="wh-btn-gold">+ Tambah Barang Sewa</a>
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
                            <th class="wh-th">Nama Barang</th>
                            <th class="wh-th">Deskripsi</th>
                            <th class="wh-th">Harga Sewa</th>
                            <th class="wh-th">Stok</th>
                            <th class="wh-th">Status</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($barangs as $barang)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td font-extrabold text-[#2A3E3D]">{{ $barang->nama }}</td>
                                <td class="wh-td text-[#54706F]">{{ $barang->deskripsi ?? '-' }}</td>
                                <td class="wh-td font-bold text-[#3E5857]">Rp {{ number_format($barang->harga_sewa, 0, ',', '.') }}</td>
                                <td class="wh-td font-semibold">{{ $barang->stok }} unit</td>
                                <td class="wh-td">
                                    <span class="px-3 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider {{ $barang->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $barang->is_active ? 'Tersedia' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="wh-td text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.barang-sewa.edit', $barang) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">Edit</a>
                                    <form action="{{ route('admin.barang-sewa.destroy', $barang) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="wh-btn-danger !py-1.5 !px-3.5 !text-[10px]">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">Belum ada data barang sewa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $barangs->links() }}</div>
    </div>
</x-app-layout>
