<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'WorkspaceHub') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#E2ECEB] text-[#2A3E3D]">
        <div x-data="whAppLayout()"
             @wh-confirm.window="askConfirm($event.detail.message, $event.detail.form, $event.detail.title || 'Konfirmasi Tindakan')"
             class="min-h-screen flex flex-col lg:flex-row">

            @include('layouts.navigation')

            <!-- Main Workspace Canvas -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Mobile Top Bar -->
                <div class="lg:hidden flex items-center justify-between px-4 py-3 bg-[#3E5857] text-white shadow-sm">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = true" type="button"
                                class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <span class="font-extrabold tracking-wider text-sm uppercase">WorkspaceHub</span>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 text-xs font-semibold text-white/90">
                        <span class="w-8 h-8 rounded-full bg-[#D59E34] text-white flex items-center justify-center font-bold uppercase">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </span>
                    </a>
                </div>

                <!-- Page Heading Bar -->
                @isset($header)
                    <header class="px-5 sm:px-8 pt-6 pb-2">
                        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                {{ $header }}
                            </div>
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 px-5 sm:px-8 pb-10 pt-3">
                    <div class="max-w-7xl mx-auto">
                        @if ($errors->any())
                            <div x-data="{ show: true }" x-show="show" x-transition
                                 class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-sm">
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold">Periksa kembali data yang dimasukkan:</span>
                                    <button @click="show = false" type="button" class="text-rose-600 hover:text-rose-900 font-extrabold text-base leading-none px-2">&times;</button>
                                </div>
                                <ul class="mt-1.5 list-disc list-inside text-xs font-medium space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{ $slot }}
                    </div>
                </main>
            </div>

            <!-- MODAL KONFIRMASI DI TENGAH LAYAR -->
            <div x-show="confirmModal.open"
                 x-transition.opacity
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A3E3D]/60 backdrop-blur-sm"
                 style="display: none;">
                <div @click.away="confirmModal.open = false"
                     x-transition.scale.95
                     style="max-width: 420px; width: 100%; border-radius: 24px;"
                     class="mx-auto bg-white p-6 sm:p-7 shadow-2xl border border-[#EAF1F1] text-center">
                    <div class="mx-auto w-14 h-14 rounded-2xl bg-[#FDF6E7] text-[#D59E34] flex items-center justify-center mb-4">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-[#2A3E3D]" x-text="confirmModal.title"></h3>
                    <p class="mt-2 text-sm text-[#54706F] leading-relaxed" x-text="confirmModal.message"></p>

                    <div class="mt-6 flex items-center justify-center gap-3">
                        <button @click="confirmModal.open = false" type="button"
                                class="wh-btn-soft flex-1 justify-center">
                            Batal
                        </button>
                        <button @click="proceedConfirm()" type="button"
                                class="wh-btn-danger flex-1 justify-center">
                            Ya, Lanjutkan
                        </button>
                    </div>
                </div>
            </div>

            <!-- MODAL NOTIFIKASI (SUKSES / ERROR / WARNING) DI TENGAH LAYAR -->
            <div x-show="alertModal.open"
                 x-transition.opacity
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#2A3E3D]/60 backdrop-blur-sm"
                 style="display: none;">
                <div @click.away="alertModal.open = false"
                     x-transition.scale.95
                     style="max-width: 420px; width: 100%; border-radius: 24px;"
                     class="mx-auto bg-white p-6 sm:p-7 shadow-2xl border border-[#EAF1F1] text-center">
                    <div class="mx-auto w-14 h-14 rounded-2xl flex items-center justify-center mb-4"
                         :class="alertModal.type === 'error'
                            ? 'bg-rose-50 text-rose-600'
                            : (alertModal.type === 'warning' ? 'bg-[#FDF6E7] text-[#D59E34]' : 'bg-emerald-50 text-emerald-600')">
                        <template x-if="alertModal.type === 'error'">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </template>
                        <template x-if="alertModal.type === 'warning'">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </template>
                        <template x-if="alertModal.type === 'success'">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </template>
                    </div>

                    <h3 class="text-lg font-extrabold text-[#2A3E3D]" x-text="alertModal.title"></h3>
                    <p class="mt-2 text-sm text-[#54706F] leading-relaxed" x-text="alertModal.message"></p>

                    <div class="mt-6">
                        <button @click="alertModal.open = false" type="button"
                                class="wh-btn-gold w-full justify-center">
                            OK, Mengerti
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @php
            $whAlertOpen = session()->has('success') || session()->has('error') || session()->has('warning');
            $whAlertType = session('error') ? 'error' : (session('warning') ? 'warning' : 'success');
            $whAlertTitle = session('error') ? 'Gagal Memproses' : (session('warning') ? 'Perhatian' : 'Berhasil');
            $whAlertMessage = session('error') ?? session('warning') ?? session('success') ?? '';
        @endphp

        <script>
            function whAppLayout() {
                return {
                    sidebarOpen: false,
                    confirmModal: {
                        open: false,
                        title: 'Konfirmasi Aksi',
                        message: '',
                        targetForm: null
                    },
                    alertModal: {
                        open: @json($whAlertOpen),
                        type: @json($whAlertType),
                        title: @json($whAlertTitle),
                        message: @json($whAlertMessage)
                    },
                    askConfirm(message, formEl, title = 'Konfirmasi Tindakan') {
                        this.confirmModal = {
                            open: true,
                            title: title,
                            message: message,
                            targetForm: formEl
                        };
                    },
                    proceedConfirm() {
                        const form = this.confirmModal.targetForm;
                        this.confirmModal.open = false;
                        if (form) form.submit();
                    }
                };
            }
        </script>
    </body>
</html>