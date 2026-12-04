<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Penjadwalan Pemeliharaan</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Pemeliharaan Ruangan</h1>
            </div>
            <a href="{{ route('admin.room-blocks.create') }}" class="wh-btn-gold">+ Tambah Jadwal</a>
        </div>
    </x-slot>

    <div class="space-y-5">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">{{ session('success') }}</div>
        @endif

        <div class="wh-table-wrap">
            <div class="px-6 py-4 border-b border-[#EAF1F1]">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Daftar Jadwal Pemeliharaan ({{ $roomBlocks->total() }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th w-14 text-center">No</th>
                            <th class="wh-th">Ruangan</th>
                            <th class="wh-th">Mulai</th>
                            <th class="wh-th">Selesai</th>
                            <th class="wh-th">Alasan</th>
                            <th class="wh-th">Dibuat Oleh</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($roomBlocks as $item)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td text-center font-bold text-[#6C8281]">{{ $loop->iteration + ($roomBlocks->currentPage() - 1) * $roomBlocks->perPage() }}</td>
                                <td class="wh-td font-extrabold text-[#2A3E3D]">{{ $item->ruangan->nama ?? '-' }}</td>
                                <td class="wh-td text-[#54706F]">{{ $item->mulai->format('d-m-Y H:i') }}</td>
                                <td class="wh-td text-[#54706F]">{{ $item->selesai->format('d-m-Y H:i') }}</td>
                                <td class="wh-td">{{ $item->alasan ?? '-' }}</td>
                                <td class="wh-td text-[#6C8281]">{{ $item->creator->name ?? '-' }}</td>
                                <td class="wh-td text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.room-blocks.edit', $item->id) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">Edit</a>
                                    <form action="{{ route('admin.room-blocks.destroy', $item->id) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="wh-btn-danger !py-1.5 !px-3.5 !text-[10px]">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">Belum ada jadwal pemeliharaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $roomBlocks->links() }}</div>
    </div>
</x-app-layout>
