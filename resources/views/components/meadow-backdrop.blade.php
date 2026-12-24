@php
    /** @var list<array{0: int, 1: int, 2: int, 3: int, 4: string}> $petals [top px, size px, duration s, delay s, colour] */
    $petals = [
        [70, 14, 17, -2, '#ffffff'], [150, 11, 21, -9, '#fbd3df'], [240, 15, 19, -14, '#fff3c4'],
        [330, 12, 23, -5, '#ffffff'], [420, 14, 18, -11, '#fbd3df'], [560, 12, 22, -17, '#ffffff'],
        [720, 14, 20, -7, '#fff3c4'], [880, 12, 24, -20, '#fbd3df'],
    ];

    /** @var list<array{0: int, 1: int, 2: int, 3: float}> $windLines [left %, top %, width %, delay s] */
    $windLines = [[18, 42, 14, 0], [44, 13, 12, 2.5], [10, 58, 13, 5]];
@endphp

{{-- Decorative scene: the sky with the meadow over it, moved by a breeze. --}}
<div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
    {{-- colour bands that continue the sky and the meadow beyond the illustrations --}}
    <div class="absolute inset-0 bg-[linear-gradient(180deg,#c7dffd_0px,#c7dffd_620px,#a9cd52_620px,#b4d566_1300px,#cfe59c_100%)]"></div>

    {{-- the minimum width keeps the sky behind the lowest edge of the hills --}}
    <x-scene-layer name="sky" image="images/decor/sky.webp" class="absolute top-0 left-1/2 aspect-[2172/724] w-[max(100vw,1620px)] -translate-x-1/2">
        {{-- small separate strokes: a single full-size SVG would repaint the whole sky --}}
        @foreach ($windLines as [$left, $top, $width, $delay])
            <svg class="wind absolute" viewBox="0 0 300 40" fill="none" stroke="#ffffff" stroke-width="4" stroke-linecap="round"
                style="left: {{ $left }}%; top: {{ $top }}%; width: {{ $width }}%; animation-delay: {{ $delay }}s">
                <path d="M4 24 C 70 4 130 36 200 20 S 270 8 296 16" />
            </svg>
        @endforeach
    </x-scene-layer>

    {{-- the top offset keeps the dip between both hills at 430px whatever the width --}}
    <x-scene-layer name="meadow" image="images/decor/meadow.webp" class="absolute top-[calc(430px-0.103*max(100vw,1440px))] left-1/2 aspect-[2/1] w-[max(100vw,1440px)] -translate-x-1/2" />

    @foreach ($petals as [$top, $size, $duration, $delay, $colour])
        <span class="wind-petal" style="top: {{ $top }}px; width: {{ $size }}px; height: {{ $size * 0.7 }}px; background: {{ $colour }}; animation-duration: {{ $duration }}s; animation-delay: {{ $delay }}s"></span>
    @endforeach
</div>
