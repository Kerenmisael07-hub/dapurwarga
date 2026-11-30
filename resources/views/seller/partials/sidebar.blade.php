@php
    $user = auth()->user();
    $navItems = [
        'dashboard' => ['route' => 'seller.dashboard', 'icon' => 'storefront', 'label' => 'Beranda Lapak'],
        'menu' => ['route' => 'seller.menu.create', 'icon' => 'add_circle', 'label' => 'Tambah Menu Baru'],
        'layanan' => ['route' => 'seller.services.index', 'icon' => 'handyman', 'label' => 'Kelola Layanan'],
        'pesanan' => ['route' => 'seller.pesanan.index', 'icon' => 'receipt_long', 'label' => 'Riwayat Pesanan'],
        'pengaturan' => ['route' => 'seller.pengaturan.edit', 'icon' => 'settings', 'label' => 'Pengaturan'],
    ];
@endphp
<aside class="w-64 bg-[#101142] text-white flex-col hidden md:flex h-full shrink-0">
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white text-[#101142] flex items-center justify-center">
                <span class="material-symbols-outlined">restaurant</span>
            </div>
            <div>
                <div class="text-xl font-bold leading-tight">DapurWarga</div>
                <p class="text-xs text-white/60 mt-0.5">Panel Seller</p>
            </div>
        </div>
    </div>
    <nav class="flex-1 py-4 px-3 flex flex-col gap-1 overflow-y-auto">
        @foreach ($navItems as $key => $item)
            <a class="flex items-center gap-3 px-3 py-3 rounded-xl font-label-md text-label-md transition-colors {{ ($active ?? 'dashboard') === $key ? 'bg-white text-[#101142]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}" href="{{ route($item['route']) }}">
                <span class="material-symbols-outlined text-[20px]">{{ $item['icon'] }}</span>
                <span class="whitespace-nowrap">{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>
    <div class="p-5 border-t border-white/10 mt-auto">
        <div class="flex items-center gap-3">
            @include('partials.avatar', [
                'user' => $user,
                'size' => 'w-10 h-10',
                'textClass' => 'text-sm',
                'ring' => '',
                'fallback' => 'bg-white/15 text-white',
            ])
            <div class="flex-grow min-w-0">
                <p class="font-label-md text-label-md text-white truncate">{{ $user->name }}</p>
                <p class="font-caption text-caption text-white/60 truncate">{{ $user->nama_lapak ?: 'Lapak Saya' }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="w-full font-label-md text-label-md text-white/70 hover:text-white transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[18px]">logout</span> Keluar
            </button>
        </form>
    </div>
</aside>
