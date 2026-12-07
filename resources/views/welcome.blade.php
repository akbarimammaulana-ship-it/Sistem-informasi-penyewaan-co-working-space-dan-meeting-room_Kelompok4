<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WorkspaceHub — Smart Co-Working & Meeting Space</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#E2ECEB] text-[#2A3E3D] antialiased selection:bg-[#D59E34] selection:text-white">

    {{-- Navbar --}}
    <header class="border-b border-[#D4E2E1] bg-white/90 backdrop-blur sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-full bg-[#D59E34] text-white font-black text-sm flex items-center justify-center shadow-sm">
                    WH
                </span>
                <div>
                    <span class="block font-extrabold text-base tracking-tight text-[#2A3E3D]">WorkspaceHub</span>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-[#6C8281]">Smart Co-Working Space</span>
                </div>
            </a>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-5 py-2.5 rounded-full bg-[#D59E34] hover:bg-[#c38e29] text-white text-xs font-extrabold uppercase tracking-wider shadow-sm transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-full bg-[#EAF1F1] hover:bg-[#DCE7E6] text-[#2A3E3D] text-xs font-extrabold uppercase tracking-wider transition">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-full bg-[#D59E34] hover:bg-[#c38e29] text-white text-xs font-extrabold uppercase tracking-wider shadow-sm transition">
                        Register
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero Section (Tema Terang + Kartu Forest seperti Halaman Login) --}}
    <section>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Kiri: Headline & CTA --}}
                <div class="lg:col-span-6 space-y-6">
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-white border border-[#D4E2E1] text-[11px] font-extrabold uppercase tracking-widest text-[#3E5857] shadow-sm">
                        Smart Co-Working &amp; Meeting Space
                    </span>

                    <h1 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight text-[#2A3E3D]">
                        Pesan Ruang Kerja &amp; Ruang Rapat Secara Instan
                    </h1>

                    <p class="text-base text-[#54706F] leading-relaxed max-w-xl">
                        Sistem reservasi Co-Working Space terpadu. Cek ketersediaan ruangan secara real-time, lakukan pemesanan online, dan check-in cepat dengan QR Code tanpa antre.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ route('login') }}"
                           class="px-6 py-3.5 rounded-full bg-[#D59E34] hover:bg-[#c38e29] text-white text-xs font-extrabold uppercase tracking-wider shadow-md transition">
                            Mulai Pesan Ruangan
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-6 py-3.5 rounded-full bg-white hover:bg-[#F4F8F8] border border-[#D4E2E1] text-[#2A3E3D] text-xs font-extrabold uppercase tracking-wider shadow-sm transition">
                            Daftar Akun Baru
                        </a>
                    </div>
                </div>

                {{-- Kanan: Kartu Fasilitas Layanan Utama (Hijau Forest khas Login/Sidebar) --}}
                <div class="lg:col-span-6">
                    <div class="p-6 sm:p-8 rounded-3xl bg-[#2A3E3D] text-white shadow-xl space-y-5">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#F3C669]">Keunggulan Platform</p>
                            <h2 class="text-xl font-extrabold text-white mt-1">Fasilitas Layanan Utama</h2>
                        </div>

                        <div class="space-y-3.5">
                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 border border-white/10">
                                <div class="w-10 h-10 rounded-xl bg-[#D59E34] text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-white">Katalog &amp; Cek Jadwal Real-Time</h3>
                                    <p class="text-xs text-[#D4E2E1] mt-1">Pilih Hot Desk, Private Office, hingga Meeting Room sesuai kapasitas dan budget.</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 border border-white/10">
                                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-extrabold text-white">Booking &amp; Check-In QR Otomatis</h3>
                                    <p class="text-xs text-[#D4E2E1] mt-1">Unggah bukti pembayaran, dapatkan tiket QR Code, dan langsung masuk saat tiba.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Ruangan Pilihan (Kartu Putih Bersih seperti Dashboard Customer) --}}
    <section class="border-t border-[#D4E2E1] bg-[#F4F8F8]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-[#D59E34]">Pilihan Ruang Terbaik</p>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#2A3E3D] mt-1">Temukan Ruang yang Sesuai Kebutuhanmu</h2>
                </div>
                <a href="{{ route('login') }}" class="text-xs font-extrabold uppercase tracking-wider text-[#3E5857] hover:text-[#D59E34] transition">
                    Lihat Semua Ruangan &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($ruangans as $ruangan)
                    <div class="rounded-3xl bg-white border border-[#DCE7E6] shadow-sm overflow-hidden flex flex-col justify-between hover:shadow-md hover:border-[#D59E34] transition">
                        <div>
                            <div class="h-48 bg-[#EAF1F1] relative overflow-hidden">
                                @if ($ruangan->foto)
                                    <img src="{{ str_starts_with($ruangan->foto, 'http') ? $ruangan->foto : asset('storage/' . $ruangan->foto) }}"
                                         alt="{{ $ruangan->nama }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs font-bold uppercase tracking-widest text-[#6C8281]">
                                        WorkspaceHub Space
                                    </div>
                                @endif
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#2A3E3D]/90 text-white text-[10px] font-bold uppercase tracking-wider">
                                    {{ $ruangan->kategori->nama ?? 'Workspace' }}
                                </span>
                            </div>

                            <div class="p-6 space-y-2">
                                <h3 class="text-lg font-extrabold text-[#2A3E3D]">{{ $ruangan->nama }}</h3>
                                <p class="text-xs text-[#54706F] line-clamp-2">
                                    {{ $ruangan->deskripsi ?: 'Ruangan nyaman dengan Wi-Fi berkecepatan tinggi, AC, dan fasilitas kerja lengkap.' }}
                                </p>
                                <div class="pt-2 flex items-center gap-4 text-xs font-bold text-[#3E5857]">
                                    <span>Kapasitas: {{ $ruangan->kapasitas }} Org</span>
                                    <span>&bull;</span>
                                    <span>{{ $ruangan->lokasi ?: 'Area Utama' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 border-t border-[#EAF1F1] flex items-center justify-between gap-3">
                            <div>
                                <span class="block text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Mulai dari</span>
                                <span class="text-base font-black text-[#2A3E3D]">
                                    Rp{{ number_format((float) $ruangan->harga_per_jam, 0, ',', '.') }}<span class="text-xs font-semibold text-[#6C8281]">/jam</span>
                                </span>
                            </div>
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 rounded-full bg-[#D59E34] hover:bg-[#c38e29] text-white text-[11px] font-extrabold uppercase tracking-wider transition">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                @empty
                    @foreach ([
                        ['nama' => 'Meeting Room Executive', 'kategori' => 'Meeting Room', 'kapasitas' => 12, 'lokasi' => 'Lantai 2', 'harga' => 90000, 'desc' => 'Dilengkapi Smart TV, papan tulis kaca, dan Wi-Fi dedicated untuk rapat tim maupun klien.'],
                        ['nama' => 'Focus & Podcast Pod', 'kategori' => 'Focus / Podcast Room', 'kapasitas' => 4, 'lokasi' => 'Lantai 1', 'harga' => 45000, 'desc' => 'Ruangan kedap suara ideal untuk meeting online penting, kerja fokus, atau rekaman audio.'],
                        ['nama' => 'Dedicated Work Desk', 'kategori' => 'Co-Working Desk', 'kapasitas' => 1, 'lokasi' => 'Area Utama', 'harga' => 25000, 'desc' => 'Meja kerja ergonomis dengan stopkontak pribadi, pencahayaan nyaman, dan akses pantry.'],
                    ] as $contoh)
                        <div class="rounded-3xl bg-white border border-[#DCE7E6] shadow-sm overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="h-48 bg-[#EAF1F1] relative flex items-center justify-center">
                                    <span class="text-xs font-bold uppercase tracking-widest text-[#6C8281]">WorkspaceHub Space</span>
                                    <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#2A3E3D]/90 text-white text-[10px] font-bold uppercase tracking-wider">
                                        {{ $contoh['kategori'] }}
                                    </span>
                                </div>
                                <div class="p-6 space-y-2">
                                    <h3 class="text-lg font-extrabold text-[#2A3E3D]">{{ $contoh['nama'] }}</h3>
                                    <p class="text-xs text-[#54706F]">{{ $contoh['desc'] }}</p>
                                    <div class="pt-2 flex items-center gap-4 text-xs font-bold text-[#3E5857]">
                                        <span>Kapasitas: {{ $contoh['kapasitas'] }} Org</span>
                                        <span>&bull;</span>
                                        <span>{{ $contoh['lokasi'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="px-6 py-4 border-t border-[#EAF1F1] flex items-center justify-between gap-3">
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-[#6C8281]">Mulai dari</span>
                                    <span class="text-base font-black text-[#2A3E3D]">
                                        Rp{{ number_format($contoh['harga'], 0, ',', '.') }}<span class="text-xs font-semibold text-[#6C8281]">/jam</span>
                                    </span>
                                </div>
                                <a href="{{ route('login') }}"
                                   class="px-4 py-2 rounded-full bg-[#D59E34] hover:bg-[#c38e29] text-white text-[11px] font-extrabold uppercase tracking-wider transition">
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
    <footer class="border-t border-[#DCE7E6] bg-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs font-semibold text-[#6C8281]">
            &copy; {{ date('Y') }} WorkspaceHub — Sistem Informasi Penyewaan Co-Working Space. All rights reserved.
        </div>
    </footer>

</body>
</html>