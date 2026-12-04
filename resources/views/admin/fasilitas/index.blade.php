<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Master Data</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Data Fasilitas</h1>
            </div>
            <a href="{{ route('admin.fasilitas.create') }}" class="wh-btn-gold">+ Tambah Fasilitas</a>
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
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Daftar Fasilitas ({{ $fasilitas->total() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th w-16 text-center">No</th>
                            <th class="wh-th">Nama</th>
                            <th class="wh-th">Deskripsi</th>
                            <th class="wh-th text-center">Icon</th>
                            <th class="wh-th text-center">Status</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($fasilitas as $item)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td text-center font-bold text-[#6C8281]">{{ $loop->iteration + ($fasilitas->currentPage() - 1) * $fasilitas->perPage() }}</td>
                                <td class="wh-td font-extrabold text-[#2A3E3D]">{{ $item->nama }}</td>
                                <td class="wh-td text-[#54706F]">{{ $item->deskripsi ?? '-' }}</td>
                                <td class="wh-td text-center font-mono text-xs text-[#3E5857]">{{ $item->icon ?? '-' }}</td>
                                <td class="wh-td text-center">
                                    <span class="px-3 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $item->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td class="wh-td text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.fasilitas.edit', $item->id) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">Edit</a>
                                    <form action="{{ route('admin.fasilitas.destroy', $item->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="wh-btn-danger !py-1.5 !px-3.5 !text-[10px]">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">Belum ada data fasilitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $fasilitas->links() }}</div>
    </div>
</x-app-layout>
