@extends('layouts.app')

@section('title', 'Info RT - DapurWarga')

@section('content')
    @php
        $featuredContent = $contents->first();
        $latestContents = $contents->getCollection()->skip(1);
        $latestContent = $contents->first();
    @endphp

    <div class="bg-[#f4f5f7] dark:bg-slate-900">
        <div class="mx-auto max-w-container-max px-gutter">
            @if ($latestContent)
                <div class="my-5 flex min-h-11 items-center gap-3 overflow-hidden rounded-lg bg-[#252a34] px-4 py-2 text-white">
                    <span class="shrink-0 rounded bg-[#c8202b] px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider">Info Terbaru</span>
                    <a href="{{ route('info-rt.show', ['rtContent' => $latestContent->slug]) }}" class="truncate text-sm font-semibold hover:underline">
                        {{ $latestContent->title }}
                    </a>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 pb-10 lg:grid-cols-12">
                <div class="min-w-0 space-y-8 lg:col-span-12">
                    @if ($featuredContent)
                        <section id="berita-utama" aria-labelledby="headline-section">
                            <div class="mb-3 flex items-center gap-2 border-b-2 border-[#c8202b] pb-2">
                                <span class="h-5 w-1 rounded bg-[#c8202b]"></span>
                                <h1 id="headline-section" class="text-lg font-extrabold text-[#171746] dark:text-slate-100">Berita Utama</h1>
                            </div>
                            <article class="overflow-hidden rounded-xl border border-[#e1e3e8] bg-white shadow-sm dark:border-slate-700">
                                <a href="{{ route('info-rt.show', ['rtContent' => $featuredContent->slug]) }}" class="group relative block aspect-[16/9] overflow-hidden bg-[#e7e9ed] dark:bg-slate-700">
                                    @if ($featuredContent->image_url)
                                        <img src="{{ $featuredContent->image_url }}" alt="{{ $featuredContent->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                                    @else
                                        <div class="flex h-full items-center justify-center text-[#8b929e] dark:text-slate-400">
                                            <span class="material-symbols-outlined text-6xl">article</span>
                                        </div>
                                    @endif
                                    @if ($featuredContent->is_pinned)
                                        <span class="absolute left-4 top-4 rounded bg-[#c8202b] px-3 py-1 text-xs font-bold text-white">PENTING</span>
                                    @endif
                                </a>
                                <div class="p-5 md:p-6">
                                    <div class="flex flex-wrap items-center gap-2 text-xs">
                                        <span class="font-bold uppercase tracking-wide text-[#c8202b] dark:text-red-400">{{ $featuredContent->category }}</span>
                                        <span class="text-[#a0a5ae] dark:text-slate-500">|</span>
                                        <span class="text-[#707783] dark:text-slate-300">{{ ($featuredContent->published_at ?? $featuredContent->created_at)->format('d/m/Y') }}</span>
                                    </div>
                                    <h2 class="mt-2 text-2xl font-extrabold leading-tight text-[#171746] dark:text-slate-100 md:text-3xl">
                                        <a href="{{ route('info-rt.show', ['rtContent' => $featuredContent->slug]) }}" class="hover:text-[#c8202b] dark:hover:text-red-300">
                                            {{ $featuredContent->title }}
                                        </a>
                                    </h2>
                                    <p class="mt-3 text-sm leading-6 text-[#555d69] dark:text-slate-200 line-clamp-3">{{ $featuredContent->excerpt ?: $featuredContent->content }}</p>
                                    <a href="{{ route('info-rt.show', ['rtContent' => $featuredContent->slug]) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-bold text-[#c8202b] dark:text-red-400 hover:underline">
                                        Baca selengkapnya <span class="material-symbols-outlined text-base">arrow_forward</span>
                                    </a>
                                </div>
                            </article>
                        </section>
                    @endif

                    @if ($contents->isNotEmpty())
                    <section id="berita-terbaru" aria-labelledby="latest-section">
                        <div class="mb-3 flex items-center justify-between border-b-2 border-[#c8202b] pb-2">
                            <div class="flex items-center gap-2">
                                <span class="h-5 w-1 rounded bg-[#c8202b]"></span>
                                <h2 id="latest-section" class="text-lg font-extrabold text-[#171746] dark:text-slate-100">Berita Terbaru</h2>
                            </div>
                            <span class="text-xs text-[#707783] dark:text-slate-300">{{ $contents->total() }} berita</span>
                        </div>

                        <div class="divide-y divide-[#e7e8eb] rounded-xl border border-[#e1e3e8] bg-white px-4 sm:px-5 dark:divide-slate-700 dark:border-slate-700">
                            @forelse ($latestContents as $content)
                                <article class="flex gap-4 py-4">
                                    <a href="{{ route('info-rt.show', ['rtContent' => $content->slug]) }}" class="h-24 w-28 shrink-0 overflow-hidden rounded-lg bg-[#e7e9ed] dark:bg-slate-700 sm:h-28 sm:w-40">
                                        @if ($content->image_url)
                                            <img src="{{ $content->image_url }}" alt="{{ $content->title }}" loading="lazy" class="h-full w-full object-cover">
                                        @else
                                            <span class="flex h-full items-center justify-center text-[#8b929e] dark:text-slate-400">
                                                <span class="material-symbols-outlined text-3xl">article</span>
                                            </span>
                                        @endif
                                    </a>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2 text-[11px]">
                                            <span class="font-bold uppercase tracking-wide text-[#c8202b] dark:text-red-400">{{ $content->category }}</span>
                                            <span class="text-[#a0a5ae] dark:text-slate-500">|</span>
                                            <span class="text-[#707783] dark:text-slate-300">{{ ($content->published_at ?? $content->created_at)->format('d/m/Y') }}</span>
                                            @if ($content->is_pinned)
                                                <span class="font-bold text-[#c8202b] dark:text-red-400">Penting</span>
                                            @endif
                                        </div>
                                        <h3 class="mt-1 text-base font-bold leading-snug text-[#171746] dark:text-slate-100 sm:text-lg">
                                            <a href="{{ route('info-rt.show', ['rtContent' => $content->slug]) }}" class="hover:text-[#c8202b] dark:hover:text-red-300">{{ $content->title }}</a>
                                        </h3>
                                        <p class="mt-1 text-sm leading-5 text-[#626a76] dark:text-slate-200 line-clamp-2">{{ $content->excerpt ?: $content->content }}</p>
                                    </div>
                                </article>
                            @empty
                                <p class="py-8 text-center text-sm text-[#707783] dark:text-slate-300">Belum ada berita lainnya.</p>
                            @endforelse
                        </div>

                        @if ($contents->hasPages())
                            <div class="mt-5">{{ $contents->links() }}</div>
                        @endif
                    </section>
                    @endif

                    @if ($gallery->isNotEmpty())
                        <section id="galeri-kegiatan">
                            <div class="mb-3 flex items-center gap-2 border-b-2 border-[#c8202b] pb-2">
                                <span class="h-5 w-1 rounded bg-[#c8202b]"></span>
                                <h2 class="text-lg font-extrabold text-[#171746] dark:text-slate-100">Galeri Kegiatan</h2>
                            </div>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                                @foreach ($gallery as $item)
                                    <div class="aspect-square overflow-hidden rounded-lg bg-[#e7e9ed] dark:bg-slate-700">
                                        <img src="{{ $item->image }}" alt="Dokumentasi kegiatan warga" loading="lazy" class="h-full w-full object-cover transition duration-300 hover:scale-105">
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

            </div>
        </div>

        <footer class="border-t border-[#e1e3e8] bg-white px-gutter py-6 dark:border-slate-700">
            <div class="mx-auto flex max-w-container-max flex-col items-center justify-between gap-2 text-center sm:flex-row sm:text-left">
                <span class="font-extrabold text-[#171746] dark:text-slate-100">DapurWarga <span class="font-normal text-[#707783] dark:text-slate-300">| Info RT</span></span>
                <span class="text-xs text-[#707783] dark:text-slate-300">Informasi lingkungan untuk warga.</span>
            </div>
        </footer>
    </div>
@endsection
