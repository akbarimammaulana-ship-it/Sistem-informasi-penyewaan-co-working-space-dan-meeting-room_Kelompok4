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
        <div class="min-h-screen flex items-center justify-center p-4 sm:p-8">
            <div class="w-full max-w-4xl grid grid-cols-1 md:grid-cols-12 rounded-[28px] overflow-hidden shadow-[0_24px_48px_-16px_rgba(42,62,61,0.22)] bg-white">
                <!-- Left Forest-Teal Brand Panel -->
                <div class="md:col-span-5 bg-[#3E5857] text-white p-8 flex flex-col justify-between relative overflow-hidden">
                    <div>
                        <a href="/" class="inline-flex items-center gap-3">
                            <span class="w-10 h-10 rounded-full bg-[#D59E34] flex items-center justify-center text-white font-extrabold text-sm shadow">
                                WH
                            </span>
                            <span class="font-extrabold tracking-wider uppercase text-sm">WorkspaceHub</span>
                        </a>
                        <h1 class="mt-8 text-2xl font-extrabold leading-snug">
                            Smart Co-Working &amp; Meeting Space
                        </h1>
                        <p class="mt-3 text-xs text-white/75 leading-relaxed">
                            <span class="block font-semibold text-white">Siap Kerja? Ruangmu Sudah Menunggu</span>
                            Pesan sekarang, scan QR saat tiba, dan mulai produktif tanpa antre.
                        </p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/10">
                        <svg viewBox="0 0 220 75" class="w-full h-16 opacity-90">
                            <defs>
                                <pattern id="whGuestDots" x="0" y="0" width="6" height="6" patternUnits="userSpaceOnUse">
                                    <circle cx="1.5" cy="1.5" r="1" fill="rgba(255,255,255,0.22)" />
                                </pattern>
                            </defs>
                            <path d="M12,18 Q36,8 58,22 T82,42 Q64,54 40,48 T14,34 Z" fill="url(#whGuestDots)" />
                            <path d="M96,14 Q142,6 184,18 T212,38 Q200,62 170,66 T124,56 Q104,44 96,14 Z" fill="url(#whGuestDots)" />
                            <path d="M44,36 Q96,10 156,34" fill="none" stroke="#D59E34" stroke-width="1.6" />
                            <circle cx="44" cy="36" r="2.5" fill="#D59E34" />
                            <circle cx="156" cy="34" r="2.5" fill="#D59E34" />
                        </svg>
                    </div>
                </div>

                <!-- Right White Form Panel -->
                <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>