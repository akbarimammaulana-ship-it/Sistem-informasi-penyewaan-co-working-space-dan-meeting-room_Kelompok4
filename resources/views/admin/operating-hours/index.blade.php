<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Jadwal Layanan</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Jam Operasional WorkspaceHub</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="wh-btn-soft">&larr; Dashboard</a>
        </div>
    </x-slot>

    <div class="space-y-5">
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.operating-hours.update') }}" method="POST" class="wh-table-wrap">
            @csrf
            @method('PUT')

            <div class="px-6 py-4 border-b border-[#EAF1F1] flex items-center justify-between">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#3E5857]">Pengaturan Jam Buka &amp; Tutup Harian</h3>
                <button type="submit" class="wh-btn-gold">Simpan Jam Operasional</button>
            </div>

            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th">Hari</th>
                            <th class="wh-th">Jam Buka</th>
                            <th class="wh-th">Jam Tutup</th>
                            <th class="wh-th text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAF1F1]">
                        @foreach ($operatingHours as $item)
                            <tr class="hover:bg-[#F7FAFA]">
                                <td class="wh-td font-extrabold text-[#2A3E3D]">{{ $days[$item->hari] }}</td>
                                <td class="wh-td">
                                    <input type="time"
                                           name="hours[{{ $item->hari }}][jam_buka]"
                                           value="{{ old('hours.' . $item->hari . '.jam_buka', $item->jam_buka ? substr($item->jam_buka, 0, 5) : '') }}"
                                           class="wh-input">
                                    @error('hours.' . $item->hari . '.jam_buka')
                                        <p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="wh-td">
                                    <input type="time"
                                           name="hours[{{ $item->hari }}][jam_tutup]"
                                           value="{{ old('hours.' . $item->hari . '.jam_tutup', $item->jam_tutup ? substr($item->jam_tutup, 0, 5) : '') }}"
                                           class="wh-input">
                                    @error('hours.' . $item->hari . '.jam_tutup')
                                        <p class="text-rose-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                                    @enderror
                                </td>
                                <td class="wh-td text-center">
                                    <select name="hours[{{ $item->hari }}][is_open]" class="wh-input !w-auto font-bold">
                                        <option value="1" {{ old('hours.' . $item->hari . '.is_open', $item->is_open ? '1' : '0') == '1' ? 'selected' : '' }}>Buka</option>
                                        <option value="0" {{ old('hours.' . $item->hari . '.is_open', $item->is_open ? '1' : '0') == '0' ? 'selected' : '' }}>Tutup</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-[#EAF1F1] flex justify-end">
                <button type="submit" class="wh-btn-gold">Simpan Jam Operasional</button>
            </div>
        </form>
    </div>
</x-app-layout>
