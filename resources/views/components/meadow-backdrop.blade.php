@php
    /**
     * Decorative scene: the sky is drawn on a fixed 1440px-wide canvas centred on
     * the page, and the illustrated meadow covers the full width below it.
     *
     * @var list<array{0: int, 1: int, 2: float}> $skyFlowers [x, y, scale]
     */
    $skyFlowers = [[290, 185, 1.1], [228, 248, 0.9], [1000, 185, 1], [1390, 322, 1.1], [44, 372, 1.3]];
@endphp

<div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
    {{-- sky + meadow colour bands --}}
    <div class="absolute inset-0 bg-[linear-gradient(180deg,#c9ddf8_0px,#dde9fb_220px,#e6eefc_620px,#a9cd52_620px,#b4d566_1300px,#cfe59c_100%)]"></div>

    <svg class="absolute top-0 left-1/2 h-[1100px] w-[1440px] -translate-x-1/2 overflow-visible" viewBox="0 0 1440 1100">
        <defs>
            <mask id="bd-sky-mask" maskUnits="userSpaceOnUse" x="-20" y="-20" width="40" height="40">
                <g fill="#ffffff">
                    <circle cx="0" cy="-8.4" r="7.4"/><circle cx="8" cy="-2.6" r="7.4"/><circle cx="4.9" cy="6.8" r="7.4"/><circle cx="-4.9" cy="6.8" r="7.4"/><circle cx="-8" cy="-2.6" r="7.4"/><circle r="7"/>
                </g>
                <g fill="#000000">
                    <circle cx="0" cy="-8.4" r="5"/><circle cx="8" cy="-2.6" r="5"/><circle cx="4.9" cy="6.8" r="5"/><circle cx="-4.9" cy="6.8" r="5"/><circle cx="-8" cy="-2.6" r="5"/><circle r="6"/>
                </g>
            </mask>
            <g id="bd-sky-flower">
                <rect x="-20" y="-20" width="40" height="40" fill="#ffffff" opacity=".9" mask="url(#bd-sky-mask)"/>
            </g>
        </defs>

        {{-- white decorative swirls --}}
        <g fill="#ffffff" opacity=".5">
            <path d="M44 310 C -6 228 24 140 124 104 C 116 196 92 262 44 310 Z"/>
            <path d="M64 312 C 92 226 164 184 258 196 C 214 260 140 300 64 312 Z"/>
            <path d="M30 290 C -46 238 -66 158 -34 96 C 10 160 30 222 30 290 Z"/>
            <path d="M112 128 C 160 80 230 70 300 92 C 240 126 176 136 112 128 Z"/>
        </g>
        <path d="M176 392 C 118 340 150 266 214 282 C 262 294 250 352 210 346" fill="none" stroke="#ffffff" stroke-width="16" stroke-linecap="round" opacity=".5"/>

        <g fill="#ffffff" opacity=".5" transform="translate(1440 0) scale(-1 1)">
            <path d="M40 262 C -2 196 26 130 112 104 C 104 176 86 226 40 262 Z"/>
            <path d="M58 264 C 82 196 146 162 226 172 C 190 224 126 256 58 264 Z"/>
            <path d="M100 120 C 150 76 210 66 270 90 C 220 120 160 128 100 120 Z"/>
        </g>
        <path d="M1330 338 C 1380 300 1360 246 1316 254 C 1282 262 1290 300 1314 296" fill="none" stroke="#ffffff" stroke-width="12" stroke-linecap="round" opacity=".5"/>

        {{-- clouds --}}
        <g fill="#ffffff" opacity=".6">
            <path d="M286 214 C 270 214 262 196 280 188 C 284 168 312 166 320 180 C 336 170 358 180 354 198 C 370 200 370 214 356 214 Z"/>
            <path d="M1180 168 C 1160 168 1152 146 1174 138 C 1180 112 1216 110 1226 128 C 1246 114 1276 128 1270 150 C 1290 152 1290 168 1272 168 Z"/>
            <path d="M560 120 C 548 120 544 108 556 104 C 560 92 578 92 582 100 C 594 94 606 102 602 112 C 612 112 612 120 602 120 Z"/>
        </g>

        @foreach ($skyFlowers as [$x, $y, $scale])
            <use href="#bd-sky-flower" transform="translate({{ $x }} {{ $y }}) scale({{ $scale * 1.35 }})"/>
        @endforeach
    </svg>

    {{-- the top offset keeps the dip between both hills at 430px whatever the width --}}
    <img src="{{ asset('images/decor/meadow.webp') }}" alt="" width="2560" height="1280"
        class="absolute top-[calc(430px-0.103*max(100vw,1440px))] left-1/2 h-auto w-[max(100vw,1440px)] max-w-none -translate-x-1/2">
</div>
