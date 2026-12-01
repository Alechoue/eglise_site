@props(['announcement'])

<x-card class="flex flex-col gap-3">
    <div class="flex flex-col gap-2 sm:flex-row sm:items-baseline sm:justify-between">
        <h3 class="text-xl font-semibold text-brand-900">{{ $announcement->title }}</h3>
        @if ($announcement->published_at)
            <time class="shrink-0 text-sm text-slate-500" datetime="{{ $announcement->published_at->toIso8601String() }}">
                {{ $announcement->published_at->translatedFormat('j F Y') }}
            </time>
        @endif
    </div>
    <div class="leading-relaxed text-slate-700">
        {{ app(\App\Services\SiteSettings::class)->renderMarkdown($announcement->body) }}
    </div>
</x-card>
