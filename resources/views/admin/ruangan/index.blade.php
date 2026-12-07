<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Master Data</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Data Ruangan</h1>
            </div>
            <a href="{{ route('admin.ruangan.create') }}" class="wh-btn-gold">+ Tambah Ruangan</a>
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
            <div class="px-6 py-4 border-b border-[#EAF1F1]">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Daftar Ruangan ({{ $ruangans->total() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th w-14 text-center">No</th>
                            <th class="wh-th">Foto</th>
                            <th class="wh-th">Nama Ruangan</th>
                            <th class="wh-th">Kategori</th>
                            <th class="wh-th text-center">Kapasitas</th>
                            <th class="wh-th">Harga/Jam</th>
                            <th class="wh-th text-center">Status</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($ruangans as $item)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td text-center font-bold text-[#6C8281]">{{ $loop->iteration + ($ruangans->currentPage() - 1) * $ruangans->perPage() }}</td>
                                <td class="wh-td">
                                    @if ($item->foto)
                                        <img src="{{ str_starts_with($item->foto, 'http') ? $item->foto : asset('storage/' . $item->foto) }}" class="w-16 h-12 object-cover rounded-xl" alt="Foto {{ $item->nama }}">
                                    @else
                                        <div class="w-16 h-12 rounded-xl bg-[#EAF1F1] flex items-center justify-center text-xs font-bold text-[#6C8281]">-</div>
                                    @endif
                                </td>
                                <td class="wh-td font-extrabold text-[#2A3E3D]">{{ $item->nama }}</td>
                                <td class="wh-td text-[#54706F]">{{ $item->kategori->nama ?? '-' }}</td>
                                <td class="wh-td text-center font-semibold">{{ $item->kapasitas }} org</td>
                                <td class="wh-td font-bold text-[#3E5857]">Rp{{ number_format((float) $item->harga_per_jam, 0, ',', '.') }}</td>
                                <td class="wh-td text-center">
                                    <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full
                                        {{ $item->status === 'tersedia' ? 'bg-emerald-50 text-emerald-700' : ($item->status === 'digunakan' ? 'bg-[#FDF6E7] text-[#B47D18]' : 'bg-rose-50 text-rose-700') }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="wh-td text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.ruangan.edit', $item->id) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">Edit</a>
                                    <form action="{{ route('admin.ruangan.destroy', $item->id) }}" method="POST" class="inline"
                                          x-data
                                          @submit.prevent="$dispatch('wh-confirm', { message: 'Yakin ingin menghapus ruangan ini?', form: $el })">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="wh-btn-danger !py-1.5 !px-3.5 !text-[10px]">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">Belum ada data ruangan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $ruangans->links() }}</div>
    </div>
</x-app-layout>