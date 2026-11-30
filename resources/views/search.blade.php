@extends('layouts.app')

@section('title', 'Pencarian - DapurWarga')

@section('content')
<div class="py-10 md:py-14">
    <header class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-secondary">Pencarian publik</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-primary md:text-4xl">Cari di DapurWarga</h1>
        <p class="mt-2 text-on-surface-variant">Temukan menu, layanan, dan informasi warga dengan cepat.</p>
    </header>

    <form method="GET" action="{{ route('search') }}" class="flex flex-col gap-3 sm:flex-row">
        <label for="public-search" class="sr-only">Cari menu, layanan, atau informasi</label>
        <input id="public-search" name="q" type="search" value="{{ $query }}" autofocus placeholder="Cari menu, layanan, atau informasi..." class="min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-3 text-on-surface shadow-sm outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-5 py-3 font-semibold text-on-primary transition hover:opacity-90">
            <span class="material-symbols-outlined text-[19px]">search</span>Cari
        </button>
    </form>

    @if ($query === '')
        <div class="mt-10 rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest px-6 py-14 text-center">
            <span class="material-symbols-outlined text-5xl text-on-surface-variant">manage_search</span>
            <h2 class="mt-4 text-lg font-bold text-on-surface">Mulai pencarian</h2>
            <p class="mt-2 text-sm text-on-surface-variant">Masukkan kata kunci untuk mencari konten publik DapurWarga.</p>
        </div>
    @else
        @php($totalResults = $menus->count() + $services->count() + $contents->count())
        <p class="mt-8 text-sm text-on-surface-variant">Menampilkan {{ $totalResults }} hasil untuk <strong class="text-on-surface">“{{ $query }}”</strong>.</p>

        @if ($totalResults === 0)
            <div class="mt-4 rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest px-6 py-14 text-center">
                <span class="material-symbols-outlined text-5xl text-on-surface-variant">search_off</span>
                <h2 class="mt-4 text-lg font-bold text-on-surface">Tidak ada hasil</h2>
                <p class="mt-2 text-sm text-on-surface-variant">Coba gunakan kata kunci lain.</p>
            </div>
        @else
            <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($menus as $menu)
                    <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-wider text-secondary">Menu</span>
                        <h2 class="mt-2 text-lg font-bold text-primary">{{ $menu->name }}</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">{{ $menu->description ?: $menu->category }}</p>
                        <a href="{{ route('jadwal-kuliner') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-primary hover:underline">Lihat menu <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                    </article>
                @endforeach
                @foreach ($services as $service)
                    <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-wider text-secondary">Layanan</span>
                        <h2 class="mt-2 text-lg font-bold text-primary">{{ $service->name }}</h2>
                        <p class="mt-1 text-sm text-on-surface-variant">{{ $service->description ?: $service->category }}</p>
                        <a href="{{ route('layanan') }}" class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-primary hover:underline">Lihat layanan <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                    </article>
                @endforeach
                @foreach ($contents as $content)
                    <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 shadow-sm">
                        <span class="text-xs font-bold uppercase tracking-wider text-secondary">Info RT</span>
                        <h2 class="mt-2 text-lg font-bold text-primary">{{ $content->title }}</h2>
                        <p class="mt-1 line-clamp-2 text-sm text-on-surface-variant">{{ $content->excerpt ?: $content->content }}</p>
                        <a href="{{ route('info-rt.show', $content) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-primary hover:underline">Baca informasi <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                    </article>
                @endforeach
            </div>
        @endif
    @endif
</div>
@endsection
