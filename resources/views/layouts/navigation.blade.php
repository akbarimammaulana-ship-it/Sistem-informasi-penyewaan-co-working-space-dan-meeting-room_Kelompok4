@php
    $user = Auth::user();
    $roleLabel = $user->hasRole('admin')
        ? 'Administrator'
        : ($user->hasRole('petugas') ? 'Petugas Operasional' : 'Customer');

    if ($user->hasRole('admin')) {
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Ruangan', 'route' => 'admin.ruangan.index', 'active' => ['admin.ruangan.*', 'admin.room-blocks.*'], 'icon' => 'rooms'],
            ['label' => 'Kategori', 'route' => 'admin.kategori.index', 'active' => 'admin.kategori.*', 'icon' => 'category'],
            ['label' => 'Jam Operasional', 'route' => 'admin.operating-hours.index', 'active' => 'admin.operating-hours.*', 'icon' => 'clock'],
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users'],
            ['label' => 'Promo', 'route' => 'admin.promos.index', 'active' => 'admin.promos.*', 'icon' => 'tag'],
            ['label' => 'Laporan', 'route' => 'admin.laporan.index', 'active' => 'admin.laporan.*', 'icon' => 'chart'],
            ['label' => 'Settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'icon' => 'settings'],
        ];
    } elseif ($user->hasRole('petugas')) {
        // 1. Check-in / Out: hitung semua booking terkonfirmasi/berlangsung yang belum check-out
        $badgeCheckInOut = \App\Models\Booking::whereIn('status', ['dikonfirmasi', 'sedang_digunakan', 'berlangsung'])
            ->whereNull('checked_out_at')
            ->count();

        // 2. Pembayaran: deteksi kolom status di tabel payments secara otomatis + fallback booking
        $badgePembayaran = 0;
        if (class_exists(\App\Models\Payment::class)) {
            $payTable = (new \App\Models\Payment)->getTable();
            $payCol = collect(['status', 'status_pembayaran', 'status_verifikasi'])
                ->first(fn ($c) => \Illuminate\Support\Facades\Schema::hasColumn($payTable, $c));

            if ($payCol) {
                $badgePembayaran = \App\Models\Payment::whereNotIn($payCol, ['berhasil', 'ditolak', 'dikonfirmasi', 'valid', 'lunas', 'rejected', 'approved'])->count();
            } else {
                $badgePembayaran = \App\Models\Payment::whereNull('verified_at')->count();
            }
        }
        if ($badgePembayaran === 0) {
            $badgePembayaran = \App\Models\Booking::whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi'])->count();
        }

        // 3. Denda: hitung denda yang belum lunas
        $badgeDenda = 0;
        if (class_exists(\App\Models\Denda::class)) {
            if (\Illuminate\Support\Facades\Schema::hasColumn('dendas', 'status_pembayaran')) {
                $badgeDenda = \App\Models\Denda::where('status_pembayaran', '!=', 'lunas')->count();
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('dendas', 'is_lunas')) {
                $badgeDenda = \App\Models\Denda::where('is_lunas', false)->count();
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('dendas', 'status')) {
                $badgeDenda = \App\Models\Denda::where('status', 'belum_lunas')->count();
            }
        }

        $navItems = [
            ['label' => 'Dashboard', 'route' => 'petugas.dashboard', 'active' => 'petugas.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Walk-in Booking', 'route' => 'petugas.walk-in.create', 'active' => 'petugas.walk-in.*', 'icon' => 'walkin'],
            ['label' => 'Check-in / Out', 'route' => 'petugas.attendance.index', 'active' => ['petugas.attendance.*', 'attendance.qr.*'], 'icon' => 'qr', 'badge' => $badgeCheckInOut],
            ['label' => 'Pembayaran', 'route' => 'petugas.payments.index', 'active' => 'petugas.payments.*', 'icon' => 'wallet', 'badge' => $badgePembayaran],
            ['label' => 'Barang Sewa', 'route' => 'petugas.barang-handover.index', 'active' => 'petugas.barang-handover.*', 'icon' => 'box'],
            ['label' => 'Catat Denda', 'route' => 'petugas.denda.index', 'active' => 'petugas.denda.*', 'icon' => 'fine', 'badge' => $badgeDenda],
            ['label' => 'Status Ruangan', 'route' => 'petugas.ruangan-status.index', 'active' => 'petugas.ruangan-status.*', 'icon' => 'status'],
            ['label' => 'Settings', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'settings'],
        ];
    } else {
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'customer.dashboard', 'active' => 'customer.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Cari Ruangan', 'route' => 'customer.ruangan.index', 'active' => ['customer.ruangan.*', 'customer.booking.create'], 'icon' => 'rooms'],
            ['label' => 'Booking Saya', 'route' => 'customer.booking.index', 'active' => ['customer.booking.index', 'customer.booking.show', 'customer.payment.*'], 'icon' => 'booking'],
            ['label' => 'Settings', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'settings'],
        ];
    }

    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<!-- Mobile Backdrop -->
<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-[#2A3E3D]/60 backdrop-blur-sm z-40 lg:hidden"
     style="display: none;"></div>

<!-- Left Forest-Teal Sidebar -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed lg:sticky top-0 left-0 z-50 lg:z-20 w-64 shrink-0 h-screen bg-[#3E5857] text-white flex flex-col justify-between transition-transform duration-200 ease-in-out select-none">

    <!-- Top Profile Header -->
    <div class="pt-7 pb-4 px-5 flex flex-col items-center text-center relative bg-[#354C4B]/70">
        <!-- Mobile Close -->
        <button @click="sidebarOpen = false" type="button"
                class="lg:hidden absolute top-4 right-4 p-1.5 rounded-lg text-white/70 hover:text-white hover:bg-white/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Avatar with Signature Golden Partial Ring -->
        <a href="{{ route('profile.edit') }}" class="group relative w-20 h-20 flex items-center justify-center">
            <svg class="absolute inset-0 w-full h-full -rotate-45" viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="45" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="3" />
                <circle cx="50" cy="50" r="45" fill="none" stroke="#D59E34" stroke-width="3.5"
                        stroke-linecap="round" stroke-dasharray="210 285" />
            </svg>
            <div class="w-16 h-16 rounded-full bg-[#2A3E3D] border-2 border-[#3E5857] flex items-center justify-center text-lg font-extrabold tracking-wider text-white group-hover:scale-105 transition">
                {{ $initials ?: 'WH' }}
            </div>
        </a>

        <h2 class="mt-3 text-sm font-extrabold uppercase tracking-wider text-white truncate max-w-full">
            {{ $user->name }}
        </h2>
        <p class="text-[11px] text-white/65 truncate max-w-full mt-0.5">
            {{ $user->email }}
        </p>

        <div class="mt-2.5 flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-[#D59E34]/20 border border-[#D59E34]/40 text-[#F3C86A] text-[10px] font-bold uppercase tracking-wider">
                {{ $roleLabel }}
            </span>
        </div>
    </div>

    <!-- Navigation Links with Signature Concave Active Cutout -->
    <nav class="flex-1 overflow-y-auto overflow-x-hidden wh-sidebar-scroll py-5 pl-4 space-y-1">
        @foreach ($navItems as $item)
            @php
                $isActive = is_array($item['active'])
                    ? collect($item['active'])->contains(fn ($pattern) => request()->routeIs($pattern))
                    : request()->routeIs($item['active']);
                $badgeCount = (int) ($item['badge'] ?? 0);
            @endphp

            <a href="{{ route($item['route']) }}"
               class="{{ $isActive ? 'wh-sidebar-link-active pr-6' : 'wh-sidebar-link-inactive pr-5' }} justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <x-wh-icon :name="$item['icon']" class="w-[18px] h-[18px] shrink-0 text-[#D59E34]" />
                    <span class="truncate">{{ $item['label'] }}</span>
                </div>

                @if ($badgeCount > 0)
                    <span style="background-color: #ef4444; color: #ffffff;"
                          class="ml-2 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-extrabold leading-none shadow-sm shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                        <span>{{ $badgeCount > 99 ? '99+' : $badgeCount }}</span>
                    </span>
                @endif
            </a>
        @endforeach

        @if ($user->hasRole('admin'))
            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'wh-sidebar-link-active' : 'wh-sidebar-link-inactive' }}">
                <x-wh-icon name="profile" class="w-[18px] h-[18px] shrink-0 text-[#D59E34]" />
                <span class="truncate">Profil Akun</span>
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" class="pt-1">
            @csrf
            <button type="submit" class="w-full wh-sidebar-link-inactive text-left">
                <x-wh-icon name="logout" class="w-[18px] h-[18px] shrink-0 text-[#D59E34]" />
                <span class="truncate">Keluar</span>
            </button>
        </form>
    </nav>

    <!-- Bottom Active Users & Dotted Map Illustration -->
    <div class="px-5 pt-3 pb-4 bg-[#354C4B]/80 border-t border-white/10">
        <p class="text-[10px] font-bold uppercase tracking-widest text-[#D59E34] mb-2.5">
            Active Users
        </p>

        <div class="flex items-center">
            <div class="flex -space-x-2">
                @foreach(($sidebarUsers ?? collect())->take(4) as $idx => $sUser)
                    @php
                        $sInit = strtoupper(substr($sUser->name ?? 'U', 0, 2));
                        $bgColors = ['bg-[#2A3E3D]', 'bg-[#54706F]', 'bg-[#466362]', 'bg-[#334A49]'];
                    @endphp
                    <span title="{{ $sUser->name }}"
                          class="w-7 h-7 rounded-full {{ $bgColors[$idx % 4] }} border-2 border-[#3E5857] flex items-center justify-center text-[10px] font-bold text-white shadow-sm">
                        {{ $sInit }}
                    </span>
                @endforeach
            </div>
            <span class="ml-1.5 px-2.5 h-7 rounded-full bg-[#D59E34] text-white text-[11px] font-extrabold inline-flex items-center justify-center shadow-sm">
                +{{ $sidebarExtraUsersCount ?? 0 }}
            </span>
        </div>

        <!-- Subtle Dotted Network Map with Gold Arcs -->
        <div class="mt-3 opacity-85">
            <svg viewBox="0 0 220 75" class="w-full h-14">
                <defs>
                    <pattern id="whSidebarDots" x="0" y="0" width="6" height="6" patternUnits="userSpaceOnUse">
                        <circle cx="1.5" cy="1.5" r="1" fill="rgba(255,255,255,0.22)" />
                    </pattern>
                </defs>
                <path d="M12,18 Q36,8 58,22 T82,42 Q64,54 40,48 T14,34 Z" fill="url(#whSidebarDots)" />
                <path d="M96,14 Q142,6 184,18 T212,38 Q200,62 170,66 T124,56 Q104,44 96,14 Z" fill="url(#whSidebarDots)" />
                <path d="M44,36 Q96,10 156,34" fill="none" stroke="#D59E34" stroke-width="1.3" />
                <path d="M88,48 Q138,18 192,42" fill="none" stroke="#D59E34" stroke-width="1.1" stroke-dasharray="2 2" />
                <circle cx="44" cy="36" r="2.2" fill="#D59E34" />
                <circle cx="156" cy="34" r="2.2" fill="#D59E34" />
                <circle cx="192" cy="42" r="2" fill="#D59E34" />
            </svg>
        </div>
    </div>
</aside>