@extends('layouts.app')

@section('title', 'Jasa Warga - DapurWarga')

@section('content')
    <div class="py-section-gap">
        <section class="mb-section-gap max-w-3xl">
            <span class="mb-stack-md inline-block rounded-full bg-secondary-container px-3 py-1 text-caption font-bold uppercase tracking-wider text-on-secondary-container">JASA WARGA</span>
            <h1 class="mb-stack-sm text-headline-lg-mobile font-headline-lg-mobile text-primary md:text-headline-lg md:font-headline-lg">Pusat Layanan &amp; Keahlian Tetangga</h1>
            <p class="text-body-lg text-on-surface-variant">Temukan jasa terpercaya dari lapak warga sekitar untuk kebutuhan harian Anda.</p>
        </section>

        @if ($services->isEmpty())
            <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest p-12 text-center">
                <span class="material-symbols-outlined text-5xl text-on-surface-variant">handyman</span>
                <h2 class="mt-4 text-xl font-bold text-primary">Belum ada layanan</h2>
                <p class="mt-2 text-on-surface-variant">Layanan warga akan tampil setelah tersedia.</p>
            </div>
        @else
            <section class="grid grid-cols-2 gap-3 md:gap-6 lg:grid-cols-3">
                @foreach ($services as $service)
                    @php($provider = $service->provider)
                    <article class="flex h-full flex-col rounded-xl border border-outline-variant bg-surface-container-lowest p-3 transition-shadow duration-300 hover:shadow-[0_4px_12px_rgba(30,27,75,0.05)] md:rounded-2xl md:p-6">
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <span class="rounded bg-surface-container-high px-2 py-1 text-caption text-on-surface-variant">{{ $service->category }}</span>
                            @if ($service->price)<span class="text-right text-label-md font-bold text-primary">{{ $service->price }}</span>@endif
                        </div>
                        <h2 class="line-clamp-2 text-sm font-bold text-primary md:text-headline-md md:font-headline-md">{{ $service->name }}</h2>
                        <p class="mt-2 flex-grow text-[11px] text-on-surface-variant md:text-body-md">{{ $service->description ?: 'Layanan warga terpercaya.' }}</p>
                        <div class="mt-4 border-t border-surface-variant pt-4">
                            <div class="mb-4 flex items-center gap-3">
                                @if ($provider->foto_profile)
                                    <img src="{{ $provider->foto_profile }}" alt="{{ $provider->name }}" class="h-8 w-8 rounded-full object-cover md:h-10 md:w-10">
                                @else
                                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-tertiary-container text-xs font-bold text-on-tertiary-container md:h-10 md:w-10 md:text-sm">{{ $provider->initials }}</div>
                                @endif
                                <div>
                                    <p class="truncate text-[11px] font-semibold text-on-surface md:text-label-md">{{ $provider->nama_lapak ?: $provider->name }}</p>
                                    <p class="truncate text-[10px] text-on-surface-variant md:text-caption">{{ $provider->name }}</p>
                                </div>
                            </div>
                            @if ($provider->no_wa)
                                <a href="{{ $provider->whatsappUrl('Halo, saya tertarik dengan layanan '.$service->name.'.') }}" target="_blank" rel="noopener" class="flex w-full items-center justify-center gap-1 rounded-lg bg-secondary px-2 py-1.5 text-[10px] font-semibold text-on-secondary transition hover:opacity-90 md:gap-2 md:px-4 md:py-2 md:text-label-md">
                                    <span class="material-symbols-outlined text-base md:text-lg">chat</span>WhatsApp
                                </a>
                            @else
                                <span class="block w-full rounded-lg bg-surface-container px-4 py-2 text-center text-label-md text-on-surface-variant">Kontak belum tersedia</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
@endsection
