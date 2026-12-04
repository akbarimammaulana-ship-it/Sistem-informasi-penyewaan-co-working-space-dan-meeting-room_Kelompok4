<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Manajemen Akses</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Kelola Akun &amp; Petugas</h1>
            </div>
            <a href="{{ route('admin.users.create') }}" class="wh-btn-gold">+ Tambah Akun Baru</a>
        </div>
    </x-slot>

    <div class="space-y-5">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-semibold">{{ session('error') }}</div>
        @endif

        {{-- Top Pill Filter Bar --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="wh-card p-5 flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama atau email..."
                   class="wh-pill-input flex-1 min-w-[220px]">

            <select name="role" class="wh-pill-input !w-auto min-w-[160px] font-semibold">
                <option value="">Semua Role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>

            <button type="submit" class="wh-btn-gold">Filter</button>

            @if (request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="wh-btn-soft">Reset</a>
            @endif
        </form>

        <div class="wh-table-wrap">
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th">Nama</th>
                            <th class="wh-th">Email</th>
                            <th class="wh-th">Role</th>
                            <th class="wh-th">Status Akun</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($users as $user)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td font-extrabold text-[#2A3E3D]">{{ $user->name }}</td>
                                <td class="wh-td text-[#54706F]">{{ $user->email }}</td>
                                <td class="wh-td">
                                    @foreach ($user->roles as $r)
                                        <span class="px-3 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider bg-[#EAF1F1] text-[#3E5857]">
                                            {{ ucfirst($r->name) }}
                                        </span>
                                    @endforeach
                                </td>
                                <td class="wh-td">
                                    <span class="px-3 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider {{ $user->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="wh-td text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]">Edit</a>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="{{ $user->is_active ? 'wh-btn-danger' : 'wh-btn-gold' }} !py-1.5 !px-3.5 !text-[10px]">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">Data pengguna tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
</x-app-layout>
