<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WorkspaceHub — Smart Co-Working & Meeting Space</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#162322] text-white antialiased selection:bg-[#D59E34] selection:text-[#162322]">

    {{-- Navbar --}}
    <header class="border-b border-white/10 bg-[#162322]/90 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl bg-[#D59E34] text-[#162322] font-black text-sm flex items-center justify-center shadow-lg shadow-[#D59E34]/20">
                    WH
                </span>
                <div>
                    <span class="block font-extrabold text-base tracking-tight text-white">WorkspaceHub</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-widest text-[#94ADAC]">Smart Co-Working Space</span>
                </div>
            </a>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-5 py-2.5 rounded-xl bg-[#D59E34] hover:bg-[#c38e29] text-[#162322] text-xs font-extrabold uppercase tracking-wider transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 rounded-xl text-xs font-bold text-[#D4E2E1] hover:text-white transition">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-xl bg-[#D59E34] hover:bg-[#c38e29] text-[#162322] text-xs font-extrabold uppercase tracking-wider shadow-lg shadow-[#D59E34]/20 transition">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero Section (2 Kolom seperti referensi) --}}
    <section class="relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Kiri: Headline & CTA --}}
                <div class="lg:col-span-6 space-y-6">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-[#2A3E3D] border border-[#3E5857] text-[11px] font-bold uppercase tracking-widest text-[#F3C669]">
                        Smart Co-Working &amp; Meeting Space
                    </span>

                    <h1 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight text-white">
                        Pesan Ruang Kerja &amp; Ruang Rapat Secara Instan
                    </h1>

                    <p class="text-base text-[#B6C8C7] leading-relaxed max-w-xl">
                        Sistem reservasi Co-Working Space terpadu. Cek ketersediaan ruangan secara real-time, lakukan pemesanan online, dan check-in cepat dengan QR Code tanpa antre.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ route('login') }}"
                           class="px-6 py-3.5 rounded-xl bg-[#D59E34] hover:bg-[#c38e29] text-[#162322] text-sm font-extrabold shadow-lg shadow-[#D59E34]/25 transition">
                            Mulai Pesan Ruangan
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-6 py-3.5 rounded-xl bg-[#203130] hover:bg-[#2A3E3D] border border-white/15 text-white text-sm font-bold transition">
                            Daftar Akun Baru
                        </a>
                    </div>
                </div>

                {{-- Kanan: Kartu Fasilitas Layanan Utama --}}
                <div class="lg:col-span-6">
                    <div class="p-6 sm:p-8 rounded-3xl bg-[#1E2F2E] border border-white/10 shadow-2xl space-y-5">
                        <h2 class="text-lg font-extrabold text-white">Fasilitas Layanan Utama</h2>

                        <div class="space-y-3.5">
                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-[#162322]/80 border border-white/10">
                                <div class="w-10 h-10 rounded-xl bg-[#D59E34]/15 text-[#F3C669] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-white">Katalog &amp; Cek Jadwal Real-Time</h3>
                                    <p class="text-xs text-[#94ADAC] mt-1">Pilih Hot Desk, Private Office, hingga Meeting Room sesuai kapasitas dan budget.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-[#162322]/80 border border-white/10">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-white">Booking &amp; Check-In QR Otomatis</h3>
                                    <p class="text-xs text-[#94ADAC] mt-1">Unggah bukti pembayaran, dapatkan tiket QR Code, dan langsung masuk saat tiba.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Ruangan Pilihan untuk Menarik Konsumen --}}
    <section class="border-t border-white/10 bg-[#1A2928]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-[#F3C669]">Pilihan Ruang Terbaik</p>
                    <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Temukan Ruang yang Sesuai Kebutuhanmu</h2>
                </div>
                <a href="{{ route('login') }}" class="text-xs font-extrabold uppercase tracking-wider text-[#F3C669] hover:underline">
                    Lihat Semua Ruangan &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($ruangans as $ruangan)
                    <div class="rounded-3xl bg-[#1E2F2E] border border-white/10 overflow-hidden flex flex-col justify-between hover:border-[#D59E34]/60 transition">
                        <div>
                            <div class="h-48 bg-[#2A3E3D] relative overflow-hidden">
                                @if ($ruangan->foto)
                                    <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}"
                                         alt="{{ $ruangan->nama }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs font-bold uppercase tracking-widest text-[#94ADAC]">
                                        WorkspaceHub Space
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#162322]/85 text-[#F3C669] text-[10px] font-bold uppercase tracking-wider">
                                    {{ $ruangan->kategori->nama ?? 'Workspace' }}
                                </span>
                            </div>

                            <div class="p-6 space-y-2">
                                <h3 class="text-lg font-extrabold text-white">{{ $ruangan->nama }}</h3>
                                <p class="text-xs text-[#94ADAC] line-clamp-2">
                                    {{ $ruangan->deskripsi ?: 'Ruangan nyaman dengan Wi-Fi berkecepatan tinggi, AC, dan fasilitas kerja lengkap.' }}
                                </p>
                                <div class="pt-2 flex items-center gap-4 text-xs font-semibold text-[#D4E2E1]">
                                    <span>Kapasitas: {{ $ruangan->kapasitas }} org</span>
                                    <span>&bull;</span>
                                    <span>{{ $ruangan->lokasi ?: 'Area Utama' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-white/10 flex items-center justify-between gap-3">
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#94ADAC]">Mulai dari</span>
                                <span class="text-base font-black text-[#F3C669]">
                                    Rp{{ number_format((float) $ruangan->harga_per_jam, 0, ',', '.') }}<span class="text-xs font-semibold text-[#94ADAC]">/jam</span>
                                </span>
                            </div>
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 rounded-xl bg-[#D59E34] hover:bg-[#c38e29] text-[#162322] text-xs font-extrabold transition">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @empty
                    {{-- Contoh Ruangan Bawaan jika database belum ada data --}}
                    @foreach ([
                        ['nama' => 'Meeting Room Executive', 'kategori' => 'Meeting Room', 'kapasitas' => 12, 'lokasi' => 'Lantai 2', 'harga' => 90000, 'desc' => 'Dilengkapi Smart TV, papan tulis kaca, dan Wi-Fi dedicated untuk rapat tim maupun klien.'],
                        ['nama' => 'Focus & Podcast Pod', 'kategori' => 'Focus / Podcast Room', 'kapasitas' => 4, 'lokasi' => 'Lantai 1', 'harga' => 45000, 'desc' => 'Ruangan kedap suara ideal untuk meeting online penting, kerja fokus, atau rekaman audio.'],
                        ['nama' => 'Dedicated Work Desk', 'kategori' => 'Co-Working Desk', 'kapasitas' => 1, 'lokasi' => 'Area Utama', 'harga' => 25000, 'desc' => 'Meja kerja ergonomis dengan stopkontak pribadi, pencahayaan nyaman, dan akses pantry.'],
                    ] as $contoh)
                        <div class="rounded-3xl bg-[#1E2F2E] border border-white/10 overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="h-48 bg-[#2A3E3D] relative flex items-center justify-center">
                                    <span class="text-xs font-bold uppercase tracking-widest text-[#94ADAC]">WorkspaceHub Space</span>
                                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#162322]/85 text-[#F3C669] text-[10px] font-bold uppercase tracking-wider">
                                        {{ $contoh['kategori'] }}
                                    </span>
                                </div>
                                <div class="p-6 space-y-2">
                                    <h3 class="text-lg font-extrabold text-white">{{ $contoh['nama'] }}</h3>
                                    <p class="text-xs text-[#94ADAC]">{{ $contoh['desc'] }}</p>
                                    <div class="pt-2 flex items-center gap-4 text-xs font-semibold text-[#D4E2E1]">
                                        <span>Kapasitas: {{ $contoh['kapasitas'] }} org</span>
                                        <span>&bull;</span>
                                        <span>{{ $contoh['lokasi'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-white/10 flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#94ADAC]">Mulai dari</span>
                                    <span class="text-base font-black text-[#F3C669]">
                                        Rp{{ number_format($contoh['harga'], 0, ',', '.') }}<span class="text-xs font-semibold text-[#94ADAC]">/jam</span>
                                    </span>
                                </div>
                                <a href="{{ route('login') }}"
                                   class="px-4 py-2 rounded-xl bg-[#D59E34] hover:bg-[#c38e29] text-[#162322] text-xs font-extrabold transition">
                                    Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-white/10 bg-[#162322] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-[#94ADAC]">
            &copy; {{ date('Y') }} WorkspaceHub — Sistem Informasi Penyewaan Co-Working Space. All rights reserved.
        </div>
    </footer>

</body>
</html>