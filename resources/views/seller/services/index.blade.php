<!DOCTYPE html>
<html lang="id">
<head>
    @include('seller.partials.head', ['title' => 'Kelola Layanan'])
</head>
<body class="bg-surface text-on-surface h-screen flex overflow-hidden">
@include('seller.partials.sidebar', ['active' => 'layanan'])
<main class="flex-1 flex flex-col h-full overflow-hidden bg-background">
    @include('seller.partials.nav', ['active' => 'layanan'])
    <div class="flex-1 overflow-y-auto p-margin-mobile md:p-gutter">
        <div class="max-w-container-max mx-auto space-y-stack-lg pb-section-gap">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <a href="{{ route('seller.dashboard') }}" class="font-label-md text-label-md text-on-surface-variant hover:text-primary flex items-center gap-1 mb-4">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span> Kembali ke Dasbor
                    </a>
                    <h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">Layanan Saya</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Tambahkan jasa atau keahlian yang ingin ditawarkan kepada warga.</p>
                </div>
                <a href="{{ route('seller.services.create') }}" class="bg-primary text-on-primary px-5 py-3 rounded-lg font-label-md text-label-md flex items-center gap-2">
                    <span class="material-symbols-outlined">add</span> Tambah Layanan
                </a>
            </div>

            @if (session('success'))
                <div class="bg-secondary-container text-on-secondary-container font-label-md text-label-md px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif

            @if ($services->isEmpty())
                <div class="bg-surface-container-lowest border border-dashed border-outline-variant rounded-xl p-stack-lg text-center">
                    <span class="material-symbols-outlined text-5xl text-on-surface-variant">handyman</span>
                    <h2 class="font-headline-md text-headline-md text-on-surface mt-3">Belum ada layanan</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Tambahkan layanan pertama Anda agar siap dikelola dari satu dashboard.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-stack-md">
                    @foreach ($services as $service)
                        <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-4">
                            <div class="flex items-start justify-between gap-3">
                                <span class="bg-surface-container-high text-on-surface-variant text-caption px-2 py-1 rounded">{{ $service->category }}</span>
                                <span class="text-caption {{ $service->status === 'tersedia' ? 'text-secondary' : 'text-error' }}">{{ $service->status === 'tersedia' ? 'Aktif' : 'Tidak aktif' }}</span>
                            </div>
                            <div>
                                <h2 class="font-headline-md text-headline-md text-primary">{{ $service->name }}</h2>
                                <p class="font-body-md text-body-md text-on-surface-variant mt-2">{{ $service->description ?: 'Tidak ada deskripsi.' }}</p>
                            </div>
                            <p class="font-label-md text-label-md text-primary">
                                {{ $service->price > 0 ? 'Rp '.number_format($service->price, 0, ',', '.') : 'Tarif Negosiasi' }}
                            </p>
                            <div class="flex gap-2 mt-auto pt-3 border-t border-outline-variant">
                                <a href="{{ route('seller.services.edit', $service) }}" class="flex-1 text-center border border-outline-variant rounded-lg px-3 py-2 font-label-md text-label-md">Edit</a>
                                <form method="POST" action="{{ route('seller.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="border border-error text-error rounded-lg px-3 py-2 font-label-md text-label-md">Hapus</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</main>
</body>
</html>
