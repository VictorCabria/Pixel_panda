@props([
    'category',
])

@php
    /** @var \App\Enums\Category $category */
    $flowerColors = [
        'lilac' => '#bba3ee',
        'rose' => '#f6a9bd',
        'butter' => '#fcd34d',
    ];

    $titleWords = explode(' ', $category->label());
    $isTwoLineTitle = mb_strlen($category->label()) > 12 && count($titleWords) > 1;
@endphp

<article data-theme="{{ $category->theme() }}" {{ $attributes->class('group relative') }}>
    {{-- wavy blob background with a thick white rim --}}
    <svg class="absolute inset-0 size-full overflow-visible drop-shadow-[0_0_18px_rgb(255_255_255/0.9)] transition duration-300 group-hover:-translate-y-1.5" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="card-fill-{{ $category->value }}" x1="0" y1="0" x2="0.3" y2="1">
                <stop offset="0" style="stop-color: var(--card-from)" />
                <stop offset="1" style="stop-color: var(--card-to)" />
            </linearGradient>
        </defs>
        <path d="M14 4 C 24 1 32 5 42 3 C 52 1 60 4 70 2.5 C 80 1 90 3 95 9 C 99 16 97 26 98.5 36 C 100 48 97 58 98.5 70 C 100 82 99 92 92 96.5 C 84 100 74 97 64 98.5 C 54 100 44 97 34 98.5 C 24 100 12 99 6.5 94 C 1 88 3 78 1.5 66 C 0 54 3 44 1.5 32 C 0 20 3 8 14 4 Z"
            fill="url(#card-fill-{{ $category->value }})" stroke="#ffffff" stroke-width="9" vector-effect="non-scaling-stroke" stroke-linejoin="round" />
    </svg>

    <x-flower class="breeze-flower absolute -top-6 -left-4 z-10 size-[4.75rem] drop-shadow-[0_3px_6px_rgb(80_110_40/0.25)] transition duration-500 group-hover:rotate-[72deg]"
        :petals="$flowerColors[$category->theme()]" center="#ffffff" outline="#ffffff" />

    <div class="relative flex h-full flex-col items-center px-6 pt-3 pb-5 text-center transition duration-300 group-hover:-translate-y-1.5">
        <h3 class="sr-only">{{ $category->label() }}</h3>

        <div class="relative w-full max-w-xs text-ink" aria-hidden="true">
            @if ($isTwoLineTitle)
                <p class="-rotate-3 pt-3 text-[2.6rem] leading-[0.95] font-bold tracking-tight">
                    <span class="block pr-6">{{ $titleWords[0] }}</span>
                    <span class="block pl-4">{{ implode(' ', array_slice($titleWords, 1)) }}</span>
                </p>
            @else
                <x-curved-title :text="$category->label()" :id="'arc-'.$category->value" :size="mb_strlen($category->label()) > 11 ? 44 : 48" :bend="18" />
            @endif
            <span class="absolute top-[52%] left-1 h-1 w-4 -rotate-45 rounded-full bg-leaf-500"></span>
            <span class="absolute top-[34%] left-4 h-1 w-3 -rotate-[70deg] rounded-full bg-leaf-500"></span>
            <span class="absolute top-[52%] right-1 h-1 w-4 rotate-45 rounded-full bg-leaf-500"></span>
        </div>

        <img src="{{ asset($category->illustration()) }}" alt="" width="566" height="349" loading="lazy" class="float-slow -mt-3 w-full max-w-[17.5rem]">

        <p class="flex-1 leading-snug text-(--accent-ink)">{{ $category->description() }}</p>

        <a href="{{ route('categories.show', $category) }}"
            class="mt-3 inline-flex items-center gap-5 rounded-full border-4 border-white bg-[linear-gradient(180deg,var(--accent),var(--accent-strong))] px-9 py-2 text-lg font-semibold text-white shadow-md transition hover:brightness-105">
            Ver {{ $category->label() }}
            <svg class="size-5 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</article>
