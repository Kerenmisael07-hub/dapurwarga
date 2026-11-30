@extends('layouts.app')

@section('title', 'Info RT - DapurWarga')

@section('content')
<div class="py-10 md:py-14">
    @if ($contents->isEmpty())
        <div class="mt-8 rounded-xl border border-dashed border-outline-variant bg-surface-container-lowest p-12 text-center">
            <span class="material-symbols-outlined text-5xl text-on-surface-variant">draft</span>
            <h2 class="mt-4 text-xl font-bold text-primary">Belum ada informasi</h2>
            <p class="mt-2 text-on-surface-variant">Informasi warga akan tampil setelah dipublikasikan.</p>
        </div>
    @else
        @php($pinned = $contents->firstWhere('is_pinned', true))
        @if ($pinned)
            <section class="mt-10">
                <div class="mb-5 flex items-center justify-between border-b border-outline-variant pb-3"><h2 class="text-xl font-bold text-primary">Sorotan warga</h2><span class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Paling penting</span></div>
                <article class="group grid overflow-hidden border-b border-outline-variant pb-7 md:grid-cols-[1.25fr_1fr] md:gap-8">
                    @if ($pinned->image_url)<img src="{{ $pinned->image_url }}" alt="{{ $pinned->title }}" class="h-60 w-full object-cover md:h-72">@else<div class="flex h-48 w-full items-center justify-center bg-primary md:h-72"><span class="material-symbols-outlined text-7xl text-white/70">campaign</span></div>@endif
                    <div class="flex flex-col justify-center pt-5 md:pt-0"><div class="flex items-center gap-3 text-xs"><span class="font-bold uppercase tracking-wider text-secondary">{{ $pinned->category }}</span><span class="text-on-surface-variant">{{ $pinned->published_at?->translatedFormat('d M Y') }}</span></div><h3 class="mt-3 text-3xl font-extrabold leading-tight text-primary md:text-4xl">{{ $pinned->title }}</h3><p class="mt-4 line-clamp-3 text-base leading-7 text-on-surface-variant">{{ $pinned->excerpt ?: $pinned->content }}</p><a href="{{ route('info-rt.show', $pinned) }}" class="mt-5 inline-flex w-fit items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-bold text-on-primary transition hover:bg-primary/90">Baca selengkapnya <span class="material-symbols-outlined text-[18px]">arrow_forward</span></a></div>
                </article>
            </section>
        @endif
        <section class="mt-10"><div class="mb-5 flex items-end justify-between border-b border-outline-variant pb-3"><div><p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant">Arsip informasi</p><h2 class="mt-1 text-2xl font-bold text-primary">Berita terbaru</h2></div><span class="text-sm text-on-surface-variant">{{ $contents->total() }} berita</span></div><div class="grid grid-cols-1 gap-x-6 gap-y-8 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($contents->filter(fn ($item) => ! $pinned || $item->id !== $pinned->id) as $content)
                <article class="group">
                    <div class="relative overflow-hidden bg-surface-container"><div class="absolute left-3 top-3 z-10 flex h-8 w-8 items-center justify-center bg-primary text-sm font-bold text-white">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>@if ($content->image_url)<img src="{{ $content->image_url }}" alt="{{ $content->title }}" class="h-44 w-full object-cover transition duration-300 group-hover:scale-105">@else<div class="flex h-44 items-center justify-center bg-surface-container-high"><span class="material-symbols-outlined text-5xl text-on-surface-variant/60">article</span></div>@endif</div>
                    <div class="pt-4"><div class="flex items-center gap-3 text-xs"><span class="font-bold uppercase tracking-wider text-secondary">{{ $content->category }}</span><span class="text-on-surface-variant">{{ $content->published_at?->translatedFormat('d M Y') }}</span></div><h3 class="mt-2 line-clamp-2 text-xl font-bold leading-7 text-primary group-hover:underline">{{ $content->title }}</h3><p class="mt-2 line-clamp-2 text-sm leading-6 text-on-surface-variant">{{ $content->excerpt ?: $content->content }}</p><a href="{{ route('info-rt.show', $content) }}" class="mt-3 inline-flex w-fit items-center gap-1 rounded-lg border border-primary px-3.5 py-2 text-sm font-bold text-primary transition hover:bg-primary hover:text-on-primary">Baca berita <span class="material-symbols-outlined text-[17px]">arrow_forward</span></a></div>
                </article>
            @endforeach
        </div><div class="mt-8">{{ $contents->links() }}</div></section>
    @endif
</div>
@endsection
