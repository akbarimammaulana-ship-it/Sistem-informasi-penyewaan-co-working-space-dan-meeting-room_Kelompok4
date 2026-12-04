<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">Konfigurasi Kebijakan</p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">Pengaturan Sistem WorkspaceHub</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="wh-btn-soft">&larr; Dashboard</a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-12 space-y-4">
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="text-xs font-semibold">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" class="wh-card p-6 sm:p-8 space-y-5">
                @csrf
                @method('PUT')

                @forelse ($settings as $setting)
                    <div class="pb-5 border-b border-[#EAF1F1] last:border-b-0 last:pb-0">
                        <label for="setting_{{ $setting->id }}" class="wh-label">
                            {{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                        </label>
                        @if (!empty($setting->description))
                            <p class="text-xs text-[#6C8281] mb-2">{{ $setting->description }}</p>
                        @endif
                        <input type="text"
                               id="setting_{{ $setting->id }}"
                               name="settings[{{ $setting->key }}]"
                               value="{{ old('settings.' . $setting->key, $setting->value) }}"
                               required
                               class="wh-input font-semibold">
                    </div>
                @empty
                    <p class="text-sm text-[#6C8281] text-center py-6">
                        Belum ada data pengaturan sistem di database. Pastikan seeder sudah dijalankan.
                    </p>
                @endforelse

                @if ($settings->isNotEmpty())
                    <div class="flex justify-end pt-2">
                        <button type="submit" class="wh-btn-gold">Simpan Pengaturan</button>
                    </div>
                @endif
            </form>
        </div>
    </div>
</x-app-layout>
