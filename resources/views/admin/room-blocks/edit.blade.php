<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Penjadwalan Pemeliharaan</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Edit Jadwal Pemeliharaan</h1>
            </div>
            <a href="{{ route('admin.room-blocks.index') }}" class="wh-btn-soft">&larr; Kembali</a>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form action="{{ route('admin.room-blocks.update', $roomBlock->id) }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="wh-label">Pilih Ruangan</label>
                <select name="ruangan_id" class="wh-input" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach ($ruangans as $ruangan)
                        <option value="{{ $ruangan->id }}" {{ old('ruangan_id', $roomBlock->ruangan_id) == $ruangan->id ? 'selected' : '' }}>{{ $ruangan->nama }}</option>
                    @endforeach
                </select>
                @error('ruangan_id')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="wh-label">Waktu Mulai</label>
                    <input type="datetime-local" name="mulai" value="{{ old('mulai', $roomBlock->mulai->format('Y-m-d\TH:i')) }}" class="wh-input" required>
                    @error('mulai')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="wh-label">Waktu Selesai</label>
                    <input type="datetime-local" name="selesai" value="{{ old('selesai', $roomBlock->selesai->format('Y-m-d\TH:i')) }}" class="wh-input" required>
                    @error('selesai')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="wh-label">Alasan Pemeliharaan</label>
                <textarea name="alasan" rows="4" class="wh-input">{{ old('alasan', $roomBlock->alasan) }}</textarea>
                @error('alasan')<p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>@enderror
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-[#EAF1F1]">
                <a href="{{ route('admin.room-blocks.index') }}" class="wh-btn-soft">Kembali</a>
                <button type="submit" class="wh-btn-gold">Perbarui</button>
            </div>
        </form>
    </div>
</x-app-layout>
