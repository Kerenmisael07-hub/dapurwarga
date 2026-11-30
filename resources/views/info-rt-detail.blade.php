@extends('layouts.app')

@section('title', $content->title.' - Info RT')

@section('content')
<div class="py-10 md:py-14">
    <a href="{{ route('info-rt') }}" class="mb-7 inline-flex items-center gap-2 rounded-lg border border-primary px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-primary hover:text-on-primary dark:border-slate-400 dark:hover:bg-slate-700 dark:hover:text-slate-100"><span class="material-symbols-outlined text-[18px]">arrow_back</span>Kembali ke Info RT</a>
    <article class="mx-auto max-w-5xl">
        <header class="border-y-2 border-primary py-7 md:py-9 dark:border-slate-600"><div class="flex flex-wrap items-center gap-3 text-xs"><span class="font-bold uppercase tracking-wider text-secondary dark:text-red-400">{{ $content->category }}</span>@if ($content->is_pinned)<span class="font-bold text-primary">• Penting</span>@endif<span class="text-on-surface-variant">{{ $content->published_at?->translatedFormat('d M Y') }}</span></div><h1 class="mt-4 max-w-4xl text-4xl font-extrabold leading-tight tracking-tight text-primary md:text-6xl">{{ $content->title }}</h1></header>
        @if ($content->image_url)<img src="{{ $content->image_url }}" alt="{{ $content->title }}" class="mt-8 max-h-[480px] w-full object-cover">@endif
        <div class="mt-8 max-w-3xl whitespace-pre-line border-t border-outline-variant pt-8 text-base leading-8 text-on-surface md:text-lg">{{ $content->content }}</div>
    </article>
</div>
@endsection
