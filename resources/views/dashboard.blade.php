<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">WorkspaceHub</p>
            <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">{{ __('Dashboard') }}</h1>
        </div>
    </x-slot>

    <div class="wh-card p-6">
        <p class="text-sm font-semibold text-[#2A3E3D]">{{ __("You're logged in!") }}</p>
    </div>
</x-app-layout>
