@extends('admin.layout')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach ([['Pesanan hari ini', $todayOrderCount, 'today'], ['Menunggu diproses', $pendingOrderCount, 'schedule'], ['Menu aktif', $activeMenuCount, 'restaurant_menu'], ['Seller aktif', $activeSellerCount, 'storefront']] as [$label, $value, $icon])
            <div class="bg-white border border-[#e4e4eb] rounded-xl p-5 shadow-[0_2px_8px_rgba(16,17,66,0.03)]">
                <div class="flex items-center justify-between"><p class="text-sm text-[#686878]">{{ $label }}</p><span class="material-symbols-outlined text-[#57578d]">{{ $icon }}</span></div>
                <p class="text-3xl font-bold text-[#171746] mt-5">{{ number_format($value) }}</p>
            </div>
        @endforeach
    </div>
    <div class="mb-8 flex flex-wrap justify-end gap-3">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#101142] px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#20205d]"><span class="material-symbols-outlined text-[18px]">receipt_long</span>Pesanan</a>
        <a href="{{ route('admin.menus.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-[#dedee6] bg-white px-4 py-3 text-sm font-semibold text-[#171746] hover:bg-[#f1f1f5]"><span class="material-symbols-outlined text-[18px]">restaurant_menu</span>Menu</a>
        <a href="{{ route('admin.info-rt.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#57578d] px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#464675]"><span class="material-symbols-outlined text-[18px]">campaign</span>Buat Info RT</a>
    </div>

    <div class="grid lg:grid-cols-[1.45fr_1fr] gap-5 mb-5">
        <section class="bg-white border border-[#e4e4eb] rounded-xl p-6 shadow-[0_2px_8px_rgba(16,17,66,0.03)]">
            <div class="flex items-start justify-between mb-5"><div><h2 class="text-lg font-bold text-[#171746]">Pesanan terbaru</h2><p class="text-sm text-[#686878] mt-1">Pesanan yang perlu dipantau.</p></div><a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1 rounded-lg border border-[#57578d] px-3 py-2 text-xs font-bold text-[#57578d] transition hover:bg-[#57578d] hover:text-white">Lihat semua <span class="material-symbols-outlined text-[15px]">arrow_forward</span></a></div>
            @forelse ($recentOrders as $order)
                <div class="flex items-center justify-between gap-4 border-t border-[#eeeeF2] py-4"><div class="min-w-0"><p class="font-semibold text-[#272743]">{{ $order->kode }}</p><p class="text-sm text-[#858593] truncate mt-1">{{ $order->nama_pembeli }} · {{ $order->seller?->name ?? 'Seller dihapus' }}</p></div><span class="shrink-0 rounded-full bg-[#f0f0f7] text-[#57578d] px-3 py-1 text-xs font-semibold">{{ $order->statusLabel() }}</span></div>
            @empty <p class="py-8 text-sm text-[#858593] text-center">Belum ada pesanan.</p> @endforelse
        </section>
        <section class="bg-[#101142] text-white rounded-xl p-6">
            <div class="flex items-center gap-3 mb-5"><div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center"><span class="material-symbols-outlined">monitoring</span></div><div><h2 class="text-lg font-bold">Status pesanan</h2><p class="text-sm text-white/60 mt-1">Ringkasan seluruh pesanan</p></div></div>
            @foreach (\App\Models\Order::statuses() as $status => $label)
                <div class="flex items-center justify-between border-t border-white/10 py-3 text-sm"><span class="text-white/75">{{ $label }}</span><strong>{{ number_format($orderStatuses[$status] ?? 0) }}</strong></div>
            @endforeach
        </section>
    </div>

    <div class="grid md:grid-cols-3 gap-5">
        @foreach ([['Menu terbaru', $recentMenus, 'admin.menus.index', 'restaurant_menu', 'name', 'seller'], ['Layanan terbaru', $recentServices, 'admin.services.index', 'handyman', 'name', 'provider'], ['Seller baru', $recentSellers, 'admin.users.index', 'group', 'name', null]] as [$title, $items, $route, $icon, $name, $relation])
            <section class="bg-white border border-[#e4e4eb] rounded-xl p-5 shadow-[0_2px_8px_rgba(16,17,66,0.03)]"><div class="flex items-center justify-between mb-3"><h2 class="font-bold text-[#171746] flex items-center gap-2"><span class="material-symbols-outlined text-[19px] text-[#57578d]">{{ $icon }}</span>{{ $title }}</h2><a href="{{ route($route) }}" class="inline-flex items-center gap-1 rounded-lg border border-[#d9d9e7] px-2.5 py-1.5 text-xs font-bold text-[#57578d] transition hover:bg-[#57578d] hover:text-white">Lihat <span class="material-symbols-outlined text-[15px]">arrow_forward</span></a></div>@forelse ($items as $item)<div class="border-t border-[#eeeeF2] py-3"><p class="font-medium text-sm text-[#272743] truncate">{{ $item->{$name} }}</p>@if ($relation)<p class="text-xs text-[#858593] mt-1">{{ $item->{$relation}?->name }}</p>@endif</div>@empty<p class="text-sm text-[#858593] py-4">Belum ada data.</p>@endforelse</section>
        @endforeach
    </div>
    <section class="mt-5 bg-white border border-[#e4e4eb] rounded-xl p-5 shadow-[0_2px_8px_rgba(16,17,66,0.03)]">
        <div class="flex items-center justify-between mb-3"><div><h2 class="font-bold text-[#171746]">Info RT</h2><p class="text-sm text-[#686878] mt-1">{{ $rtPublishedCount }} terbit · {{ $rtDraftCount }} draft</p></div><a href="{{ route('admin.info-rt.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#57578d] px-3 py-2 text-sm font-semibold text-[#57578d] transition hover:bg-[#57578d] hover:text-white">Kelola <span class="material-symbols-outlined text-[17px]">arrow_forward</span></a></div>
        <div class="flex flex-wrap gap-2">@forelse ($recentRtContents as $content)<a href="{{ route('admin.info-rt.edit', $content) }}" class="inline-flex max-w-full items-center gap-1.5 rounded-lg border border-[#d9d9e7] bg-[#f8f8fb] px-3 py-2 text-left text-xs font-semibold text-[#57578d] transition hover:border-[#57578d] hover:bg-[#57578d] hover:text-white"><span class="truncate">{{ $content->title }}</span><span class="material-symbols-outlined shrink-0 text-[16px]">edit</span></a>@empty<span class="text-sm text-[#858593]">Belum ada informasi.</span>@endforelse</div>
    </section>
</div>
@endsection
