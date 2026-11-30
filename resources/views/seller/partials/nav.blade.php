@php
    $navItems = [
        'dashboard' => ['route' => 'seller.dashboard', 'icon' => 'storefront', 'label' => 'Beranda Lapak'],
        'menu' => ['route' => 'seller.menu.create', 'icon' => 'add_circle', 'label' => 'Tambah Menu Baru'],
        'layanan' => ['route' => 'seller.services.index', 'icon' => 'handyman', 'label' => 'Kelola Layanan'],
        'pesanan' => ['route' => 'seller.pesanan.index', 'icon' => 'receipt_long', 'label' => 'Riwayat Pesanan'],
        'pengaturan' => ['route' => 'seller.pengaturan.edit', 'icon' => 'settings', 'label' => 'Pengaturan'],
    ];
@endphp
<header class="md:hidden bg-[#101142] border-b border-white/10 px-margin-mobile py-4 flex items-center justify-between z-20 sticky top-0 text-white">
    <div class="text-headline-md font-headline-md font-bold flex items-center gap-2">
        <span class="material-symbols-outlined">restaurant</span>DapurWarga
    </div>
    <button class="text-on-surface" onclick="document.getElementById('mobileNav').classList.toggle('hidden')">
        <span class="material-symbols-outlined">menu</span>
    </button>
</header>
<div id="mobileNav" class="md:hidden hidden bg-[#101142] border-b border-white/10 px-margin-mobile py-4 flex flex-col gap-2">
    @foreach ($navItems as $key => $item)
        <a class="flex items-center gap-3 px-4 py-3 rounded-lg font-label-md text-label-md {{ ($active ?? 'dashboard') === $key ? 'bg-white text-[#101142]' : 'text-white/70 hover:bg-white/10 hover:text-white' }}" href="{{ route($item['route']) }}">
            <span class="material-symbols-outlined">{{ $item['icon'] }}</span> {{ $item['label'] }}
        </a>
    @endforeach

    <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-white/10 pt-2">
        @csrf
        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-lg font-label-md text-label-md text-white/70 hover:bg-white/10 hover:text-white transition-colors">
            <span class="material-symbols-outlined">logout</span> Keluar
        </button>
    </form>
</div>
