<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Manajemen Akses</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Tambah Akun &amp; Petugas Baru</h1>
            </div>
            <a href="{{ route('admin.users.index') }}" class="wh-btn-soft">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <form action="{{ route('admin.users.store') }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
            @csrf

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="text-rose-700 text-xs font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div>
                <label class="wh-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="wh-input">
            </div>

            <div>
                <label class="wh-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="wh-input">
            </div>

            <div>
                <label class="wh-label">Role Pengguna</label>
                <select name="role" required class="wh-input">
                    @foreach ($roles as $role)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Password</label>
                    <input type="password" name="password" required class="wh-input">
                </div>
                <div>
                    <label class="wh-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="wh-input">
                </div>
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input type="checkbox" id="is_active" name="is_active" value="1" checked class="rounded border-[#D4E2E1] text-[#D59E34] focus:ring-[#D59E34]">
                <label for="is_active" class="text-sm font-semibold text-[#2A3E3D]">Akun langsung aktif</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                <a href="{{ route('admin.users.index') }}" class="wh-btn-soft">Batal</a>
                <button type="submit" class="wh-btn-gold">Simpan Akun</button>
            </div>
        </form>
    </div>
</x-app-layout>
