<!DOCTYPE html>
<html lang="id">
<head>
    @include('seller.partials.head', ['title' => $title ?? 'Admin'])
</head>
<body class="bg-[#f5f6f8] text-on-surface min-h-screen">
<div class="min-h-screen md:flex">
    @php
        $isSuperadmin = auth()->user()->role === 'superadmin';
        $currentRoute = request()->route()?->getName();
        $navSections = $isSuperadmin
            ? [
                [
                    'label' => 'Manajemen Akses',
                    'items' => [
                        ['label' => 'Dashboard Sistem', 'description' => 'Ringkasan kontrol sistem', 'icon' => 'admin_panel_settings', 'route' => 'superadmin.dashboard', 'active' => $currentRoute === 'superadmin.dashboard'],
                        ['label' => 'Manajemen Pengguna', 'description' => 'Kelola seluruh akun', 'icon' => 'manage_accounts', 'route' => 'admin.users.index', 'active' => (str_starts_with($currentRoute ?? '', 'admin.users.') || str_starts_with($currentRoute ?? '', 'superadmin.users.')) && request('role') !== 'admin'],
                        ['label' => 'Manajemen Admin', 'description' => 'Kelola akun admin', 'icon' => 'supervisor_account', 'route' => 'admin.users.index', 'params' => ['role' => 'admin'], 'active' => request()->routeIs('admin.users.index') && request('role') === 'admin'],
                    ],
                ],
                [
                    'label' => 'Operasional',
                    'items' => [
                        ['label' => 'Manajemen Pesanan', 'description' => 'Pantau seluruh pesanan', 'icon' => 'receipt_long', 'route' => 'admin.orders.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.orders.')],
                        ['label' => 'Kelola Menu', 'description' => 'Moderasi menu seller', 'icon' => 'restaurant_menu', 'route' => 'admin.menus.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.menus.')],
                        ['label' => 'Kelola Layanan', 'description' => 'Moderasi layanan warga', 'icon' => 'handyman', 'route' => 'admin.services.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.services.')],
                        ['label' => 'Kelola Info RT', 'description' => 'Kelola informasi warga', 'icon' => 'campaign', 'route' => 'admin.info-rt.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.info-rt.') && ! str_starts_with($currentRoute ?? '', 'admin.info-rt.gallery.')],
                        ['label' => 'Galeri Kegiatan', 'description' => 'Kelola foto kegiatan warga', 'icon' => 'photo_library', 'route' => 'admin.info-rt.gallery.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.info-rt.gallery.')],
                    ],
                ],
            ]
            : [
                [
                    'label' => 'Operasional',
                    'items' => [
                        ['label' => 'Dashboard Operasional', 'description' => 'Ringkasan aktivitas harian', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => $currentRoute === 'admin.dashboard'],
                        ['label' => 'Manajemen Pesanan', 'description' => 'Pantau dan perbarui pesanan', 'icon' => 'receipt_long', 'route' => 'admin.orders.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.orders.')],
                        ['label' => 'Kelola Menu', 'description' => 'Moderasi menu seller', 'icon' => 'restaurant_menu', 'route' => 'admin.menus.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.menus.')],
                        ['label' => 'Kelola Layanan', 'description' => 'Moderasi layanan warga', 'icon' => 'handyman', 'route' => 'admin.services.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.services.')],
                        ['label' => 'Kelola Info RT', 'description' => 'Buat informasi warga', 'icon' => 'campaign', 'route' => 'admin.info-rt.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.info-rt.') && ! str_starts_with($currentRoute ?? '', 'admin.info-rt.gallery.')],
                        ['label' => 'Galeri Kegiatan', 'description' => 'Kelola foto kegiatan warga', 'icon' => 'photo_library', 'route' => 'admin.info-rt.gallery.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.info-rt.gallery.')],
                    ],
                ],
                [
                    'label' => 'Pengelolaan',
                    'items' => [
                        ['label' => 'Manajemen Pengguna', 'description' => 'Lihat akun pengguna', 'icon' => 'group', 'route' => 'admin.users.index', 'active' => str_starts_with($currentRoute ?? '', 'admin.users.')],
                    ],
                ],
            ];
    @endphp
    @php
        $pageMeta = match (true) {
            $currentRoute === 'admin.dashboard' => [
                'eyebrow' => 'Panel Admin',
                'title' => 'Dashboard Admin',
                'description' => 'Pantau aktivitas dan operasional DapurWarga.',
                'icon' => 'dashboard',
                'actions' => [
                    ['label' => 'Pesanan', 'icon' => 'receipt_long', 'route' => 'admin.orders.index', 'style' => 'primary'],
                    ['label' => 'Menu', 'icon' => 'restaurant_menu', 'route' => 'admin.menus.index', 'style' => 'secondary'],
                    ['label' => 'Buat Info RT', 'icon' => 'campaign', 'route' => 'admin.info-rt.create', 'style' => 'secondary'],
                ],
            ],
            $currentRoute === 'superadmin.dashboard' => [
                'eyebrow' => 'Control Center',
                'title' => 'Dashboard Sistem',
                'description' => 'Kelola pengguna, akses, dan seluruh aktivitas DapurWarga.',
                'icon' => 'admin_panel_settings',
                'actions' => [
                    ['label' => 'Tambah Pengguna', 'icon' => 'person_add', 'route' => 'superadmin.users.create', 'style' => 'primary'],
                    ['label' => 'Buat Info RT', 'icon' => 'campaign', 'route' => 'admin.info-rt.create', 'style' => 'secondary'],
                    ['label' => 'Kelola Pengguna', 'icon' => 'manage_accounts', 'route' => 'admin.users.index', 'style' => 'secondary'],
                ],
            ],
            $currentRoute === 'superadmin.users.create' => [
                'eyebrow' => 'Manajemen Akses',
                'title' => 'Tambah Pengguna',
                'description' => 'Buat akun baru untuk mengelola platform.',
                'icon' => 'person_add',
                'actions' => [],
            ],
            $currentRoute === 'admin.info-rt.create' => [
                'eyebrow' => 'Konten Warga',
                'title' => 'Buat Informasi RT',
                'description' => 'Bagikan informasi yang bermanfaat untuk warga.',
                'icon' => 'campaign',
                'actions' => [],
            ],
            $currentRoute === 'admin.info-rt.edit' => [
                'eyebrow' => 'Konten Warga',
                'title' => 'Edit Informasi RT',
                'description' => 'Perbarui informasi yang akan dibaca warga.',
                'icon' => 'edit_note',
                'actions' => [],
            ],
            $currentRoute === 'admin.info-rt.gallery.index' => [
                'eyebrow' => 'Konten Warga',
                'title' => 'Galeri Kegiatan',
                'description' => 'Kelola dokumentasi kegiatan warga yang tampil di halaman publik.',
                'icon' => 'photo_library',
                'actions' => [],
            ],
            str_starts_with($currentRoute ?? '', 'admin.users.') || str_starts_with($currentRoute ?? '', 'superadmin.users.') => [
                'eyebrow' => $isSuperadmin && request('role') === 'admin' ? 'Manajemen Admin' : 'Manajemen Akses',
                'title' => $isSuperadmin && request('role') === 'admin' ? 'Manajemen Admin' : 'Manajemen Pengguna',
                'description' => $isSuperadmin ? 'Kelola akun, role, dan hak akses seluruh sistem.' : 'Lihat akun warga dan pantau status pengguna.',
                'icon' => 'manage_accounts',
                'actions' => $isSuperadmin && $currentRoute === 'admin.users.index'
                    ? [['label' => 'Tambah Pengguna', 'icon' => 'person_add', 'route' => 'superadmin.users.create', 'style' => 'primary']]
                    : [],
            ],
            str_starts_with($currentRoute ?? '', 'admin.menus.') => [
                'eyebrow' => 'Moderasi Konten',
                'title' => 'Kelola Menu',
                'description' => 'Tinjau menu yang dipublikasikan oleh seller.',
                'icon' => 'restaurant_menu',
                'actions' => [],
            ],
            str_starts_with($currentRoute ?? '', 'admin.services.') => [
                'eyebrow' => 'Moderasi Konten',
                'title' => 'Kelola Layanan',
                'description' => 'Tinjau layanan yang tersedia di lingkungan.',
                'icon' => 'handyman',
                'actions' => [],
            ],
            str_starts_with($currentRoute ?? '', 'admin.orders.') => [
                'eyebrow' => 'Operasional',
                'title' => 'Kelola Pesanan',
                'description' => 'Pantau dan perbarui status pesanan dari semua seller.',
                'icon' => 'receipt_long',
                'actions' => [],
            ],
            str_starts_with($currentRoute ?? '', 'admin.info-rt.') => [
                'eyebrow' => 'Konten Warga',
                'title' => 'Kelola Info RT',
                'description' => 'Buat dan kelola informasi untuk warga.',
                'icon' => 'campaign',
                'actions' => $currentRoute === 'admin.info-rt.index'
                    ? [['label' => 'Buat Informasi', 'icon' => 'add', 'route' => 'admin.info-rt.create', 'style' => 'primary']]
                    : [],
            ],
            default => [
                'eyebrow' => $isSuperadmin ? 'Control Center' : 'Panel Admin',
                'title' => $isSuperadmin ? 'Superadmin' : 'Admin',
                'description' => 'Kelola aktivitas DapurWarga.',
                'icon' => $isSuperadmin ? 'admin_panel_settings' : 'dashboard',
                'actions' => [],
            ],
        };
    @endphp
    <aside class="hidden md:flex fixed inset-y-0 left-0 z-20 w-64 h-screen bg-[#101142] text-white flex-col">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white text-[#101142] flex items-center justify-center">
                    <span class="material-symbols-outlined">restaurant</span>
                </div>
                <div>
                    <div class="text-headline-md font-bold text-white leading-tight">DapurWarga</div>
                    <p class="text-xs text-white/60 mt-0.5">Panel {{ $isSuperadmin ? 'Superadmin' : 'Admin' }}</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 min-h-0 overflow-y-auto p-4 flex flex-col gap-1">
            @foreach ($navSections as $section)
                <p class="px-3 {{ $loop->first ? 'pt-2' : 'pt-6' }} pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-white/45">{{ $section['label'] }}</p>
                <div class="flex flex-col gap-1">
                @foreach ($section['items'] as $item)
                    @if (!empty($item['disabled']))
                        <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-white/35 cursor-not-allowed" title="Fitur segera hadir">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                            <span class="min-w-0 whitespace-nowrap"><span class="block text-sm font-semibold">{{ $item['label'] }}</span><span class="block text-[10px] mt-0.5 text-white/30">{{ $item['description'] }}</span></span>
                        </div>
                    @else
                        <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ $item['active'] ? 'bg-white text-[#101142]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                            <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                            <span class="min-w-0 whitespace-nowrap"><span class="block text-[15px] font-semibold">{{ $item['label'] }}</span><span class="block text-[10px] mt-0.5 {{ $item['active'] ? 'text-[#6b6b85]' : 'text-white/40' }}">{{ $item['description'] }}</span></span>
                        </a>
                    @endif
                @endforeach
                </div>
            @endforeach
            @if ($isSuperadmin)
                <p class="px-3 pt-6 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-white/45">Akses khusus</p>
                <a href="{{ route('superadmin.users.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-semibold text-white/70 hover:bg-white/10 hover:text-white">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                    <span class="min-w-0"><span class="block text-[15px]">Tambah Pengguna</span></span>
                </a>
            @endif
        </nav>
        <div class="mt-auto shrink-0 p-5 border-t border-white/10 bg-[#101142]">
            <div class="flex items-center gap-3 mb-4">
                @include('partials.avatar', ['user' => auth()->user(), 'size' => 'w-10 h-10', 'textClass' => 'text-sm', 'ring' => '', 'fallback' => 'bg-white/15 text-white'])
                <div class="min-w-0">
                    <p class="font-semibold truncate text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-white/60 capitalize">{{ $isSuperadmin ? 'Superadmin' : 'Administrator' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-sm font-semibold text-white/70 hover:bg-white/10 hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[18px]">logout</span> Keluar
                </button>
            </form>
        </div>
    </aside>
    <main class="flex-1 min-w-0 md:ml-64">
        <div class="md:hidden sticky top-0 z-10 bg-surface-container-lowest/95 backdrop-blur border-b border-outline-variant px-4 py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 font-bold text-primary"><span class="material-symbols-outlined">restaurant</span>DapurWarga</div>
                <button type="button" class="p-2 rounded-lg hover:bg-surface-container" onclick="document.getElementById('adminMobileNav').classList.toggle('hidden')" aria-label="Buka menu">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
            <nav id="adminMobileNav" class="hidden pt-3 mt-3 border-t border-outline-variant">
                @foreach ($navSections as $section)
                    <p class="px-2 {{ $loop->first ? 'pt-1' : 'pt-4' }} pb-2 text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">{{ $section['label'] }}</p>
                    @foreach ($section['items'] as $item)
                        @if (!empty($item['disabled']))
                            <div class="flex items-center gap-3 px-3 py-2.5 text-on-surface-variant/50"><span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span><span class="block text-sm">{{ $item['label'] }}</span></div>
                        @else
                            <a href="{{ route($item['route'], $item['params'] ?? []) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ $item['active'] ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant' }}"><span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span><span class="block text-sm">{{ $item['label'] }}</span></a>
                        @endif
                    @endforeach
                @endforeach
                @if ($isSuperadmin)
                    <a href="{{ route('superadmin.users.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-on-surface-variant"><span class="material-symbols-outlined text-[20px]">person_add</span><span class="block text-sm">Tambah Pengguna</span></a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="border-t border-outline-variant pt-2 mt-1">@csrf<button class="flex items-center gap-3 px-3 py-2.5 text-error"><span class="material-symbols-outlined text-[20px]">logout</span>Keluar</button></form>
            </nav>
        </div>
        <div class="p-4 md:p-10">
        <div class="max-w-7xl mx-auto">
            <header class="mb-8 rounded-2xl border {{ $isSuperadmin ? 'border-[#cbc8ee] bg-[#f7f6ff]' : 'border-[#e4e4eb] bg-white' }} px-5 py-5 shadow-[0_2px_8px_rgba(16,17,66,0.03)] md:px-7 md:py-6">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex min-w-0 items-start gap-3">
                        <div class="hidden h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $isSuperadmin ? 'bg-[#e7e5ff] text-[#3d397e]' : 'bg-[#eeedf8] text-[#57578d]' }} sm:flex">
                            <span class="material-symbols-outlined">{{ $pageMeta['icon'] }}</span>
                        </div>
                        <div class="min-w-0">
                            <div class="mb-1 flex flex-wrap items-center gap-2">
                                <span class="text-[10px] font-bold uppercase tracking-[0.18em] {{ $isSuperadmin ? 'text-[#57538f]' : 'text-[#57578d]' }}">{{ $pageMeta['eyebrow'] }}</span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider {{ $isSuperadmin ? 'bg-[#dedcff] text-[#3d397e]' : 'bg-[#eeedf8] text-[#57578d]' }}">
                                    <span class="material-symbols-outlined text-[13px]">{{ $isSuperadmin ? 'admin_panel_settings' : 'verified_user' }}</span>
                                    {{ $isSuperadmin ? 'Superadmin · Akses penuh' : 'Admin' }}
                                </span>
                            </div>
                            <h1 class="truncate text-2xl font-bold tracking-tight text-[#171746] md:text-3xl">{{ $pageMeta['title'] }}</h1>
                            <p class="mt-1 text-sm text-[#686878]">{{ $pageMeta['description'] }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 lg:justify-end">
                        <div class="hidden items-center gap-2 border-l border-[#dedee6] pl-3 sm:flex">
                            @include('partials.avatar', ['user' => auth()->user(), 'size' => 'w-9 h-9', 'textClass' => 'text-xs', 'ring' => '', 'fallback' => 'bg-[#eeedf8] text-[#57578d]'])
                            <div class="max-w-[130px]">
                                <p class="truncate text-sm font-bold text-[#171746]">{{ auth()->user()->name }}</p>
                                <p class="truncate text-xs capitalize text-[#686878]">{{ $isSuperadmin ? 'Superadmin' : 'Administrator' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 bg-secondary-container text-on-secondary-container rounded-xl px-4 py-3 text-sm font-medium"><span class="material-symbols-outlined">check_circle</span>{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-6 bg-error-container text-on-error-container rounded-xl px-4 py-3 text-sm">
                    <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
        </div>
    </main>
</div>
</body>
</html>
