@php
    /**
     * Decorative scene drawn on a fixed 1440px-wide canvas centred on the page,
     * so it lines up with the max-w-6xl content column at every viewport width.
     *
     * @var list<array{0: int, 1: int, 2: float}> $daisies  [x, y, scale]
     * @var list<array{0: int, 1: int, 2: float}> $skyFlowers [x, y, scale]
     * @var list<array{0: int, 1: int, 2: float}> $crestTufts [x, y, scale]
     * @var list<array{0: int, 1: int, 2: float}> $tufts [x, y, scale]
     */
    $skyFlowers = [[290, 185, 1.1], [228, 248, 0.9], [1000, 185, 1], [1390, 322, 1.1], [44, 372, 1.3]];

    $daisies = [
        [212, 398, 0.9], [140, 462, 1], [64, 520, 1.1], [44, 612, 0.9], [100, 690, 0.8], [40, 742, 1],
        [20, 905, 0.9], [92, 930, 1.1], [32, 1040, 1], [470, 352, 0.8], [416, 437, 0.8],
        [1000, 345, 0.9], [1236, 410, 0.9], [1325, 462, 1.1], [1366, 492, 0.9], [1258, 512, 0.9],
        [1410, 600, 1], [1410, 722, 0.9], [1390, 800, 0.8], [1350, 905, 1], [1420, 960, 0.9], [1300, 1040, 1],
        [520, 912, 0.9], [940, 928, 0.9], [326, 958, 0.8], [1218, 956, 0.8], [366, 994, 0.7],
    ];

    $crestTufts = [
        [120, 354, 1], [196, 338, 1.1], [262, 330, 0.9], [338, 332, 1.2], [404, 342, 1], [470, 364, 0.8],
        [236, 384, 1.1], [424, 380, 0.9], [960, 362, 0.8], [1030, 338, 1], [1100, 326, 1.1], [1184, 324, 1.2],
        [1252, 328, 1], [1330, 338, 0.9], [1402, 352, 1], [1060, 378, 1], [1256, 376, 0.9],
    ];

    $tufts = [
        [250, 352, 1.2], [300, 338, 1], [420, 360, 0.9], [196, 370, 0.8], [1056, 352, 1], [1160, 336, 1.1],
        [1240, 362, 0.9], [990, 368, 0.8], [40, 470, 1.2], [1400, 440, 1.1], [60, 860, 1.4], [1380, 860, 1.3],
        [30, 1000, 1.2], [1410, 1000, 1.2], [272, 960, 1], [1160, 960, 1], [440, 1000, 0.8], [1010, 1000, 0.8],
        [130, 560, 1], [1310, 560, 1], [30, 700, 1], [1420, 680, 1], [160, 420, 0.8], [1290, 420, 0.8],
    ];
@endphp

<div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
    {{-- sky + meadow colour bands --}}
    <div class="absolute inset-0 bg-[linear-gradient(180deg,#c9ddf8_0px,#dde9fb_220px,#e6eefc_380px,#a8d86a_440px,#a8d86a_1100px,#c4e597_1500px,#eaf4da_100%)]"></div>

    <svg class="absolute top-0 left-1/2 h-[1100px] w-[1440px] -translate-x-1/2 overflow-visible" viewBox="0 0 1440 1100">
        <defs>
            <g id="bd-daisy">
                <g fill="#000000" opacity=".07" transform="translate(0 1.5)">
                    <circle cx="0" cy="-8.4" r="6"/><circle cx="8" cy="-2.6" r="6"/><circle cx="4.9" cy="6.8" r="6"/><circle cx="-4.9" cy="6.8" r="6"/><circle cx="-8" cy="-2.6" r="6"/>
                </g>
                <g fill="#ffffff">
                    <circle cx="0" cy="-8.4" r="6"/><circle cx="8" cy="-2.6" r="6"/><circle cx="4.9" cy="6.8" r="6"/><circle cx="-4.9" cy="6.8" r="6"/><circle cx="-8" cy="-2.6" r="6"/>
                    <circle r="6"/>
                </g>
                                <circle r="4.2" fill="#f6d46a"/>
            </g>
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
            <g id="bd-tuft">
                <path d="M-10 0 C -13 -8 -18 -16 -25 -22 C -15 -19 -9 -11 -6 0 Z" fill="#74b752"/>
                <path d="M-3 0 C -5 -12 -5 -25 -1 -35 C 3 -25 3 -12 1 0 Z" fill="#5fa95a"/>
                <path d="M5 0 C 5 -10 9 -21 15 -29 C 13 -19 11 -9 9 0 Z" fill="#6cb253"/>
                <path d="M13 0 C 15 -6 19 -12 25 -16 C 21 -10 19 -4 17 0 Z" fill="#84c25a"/>
            </g>
            <g id="bd-crest" fill="#c2e586">
                <path d="M-22 2 C -26 -8 -31 -17 -39 -23 C -27 -21 -19 -11 -14 2 Z"/>
                <path d="M-12 2 C -14 -12 -12 -27 -6 -37 C -2 -25 -2 -11 -4 2 Z" fill="#b6df78"/>
                <path d="M0 2 C 2 -10 8 -22 16 -31 C 14 -19 10 -7 8 2 Z"/>
                <path d="M10 2 C 14 -6 22 -13 32 -17 C 26 -9 20 -3 18 2 Z" fill="#b6df78"/>
            </g>
            <filter id="bd-grain-dark" x="0" y="0" width="100%" height="100%">
                <feTurbulence type="fractalNoise" baseFrequency="0.014 0.035" numOctaves="4" seed="9" result="t"/>
                <feColorMatrix in="t" type="matrix" values="0 0 0 0 0.52  0 0 0 0 0.74  0 0 0 0 0.30  0 0 0 0.75 -0.33"/>
                <feComposite in2="SourceGraphic" operator="in"/>
            </filter>
            <filter id="bd-grain-light" x="0" y="0" width="100%" height="100%">
                <feTurbulence type="fractalNoise" baseFrequency="0.05" numOctaves="3" seed="3" result="t"/>
                <feColorMatrix in="t" type="matrix" values="0 0 0 0 0.86  0 0 0 0 0.95  0 0 0 0 0.62  0 0 0 0.9 -0.42"/>
                <feComposite in2="SourceGraphic" operator="in"/>
            </filter>
            <radialGradient id="bd-mound">
                <stop offset=".55" stop-color="#b9e07c"/>
                <stop offset="1" stop-color="#b9e07c" stop-opacity="0"/>
            </radialGradient>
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

        {{-- hills with a soft watercolour grain --}}
        <path id="bd-hill" d="M-400 420 C -120 380 80 320 280 326 C 440 332 540 410 720 436 C 900 410 1000 330 1160 320 C 1330 310 1560 380 1840 420 L 1840 1100 L -400 1100 Z" fill="#a8d86a"/>
        <use href="#bd-hill" fill="#000" filter="url(#bd-grain-dark)"/>
        <use href="#bd-hill" fill="#000" filter="url(#bd-grain-light)"/>
        <path d="M-400 420 C -120 380 80 320 280 326 C 440 332 540 410 720 436 C 900 410 1000 330 1160 320 C 1330 310 1560 380 1840 420" fill="none" stroke="#c4e98c" stroke-width="6" opacity=".8"/>
        <linearGradient id="bd-hill-fade" x1="0" y1="480" x2="0" y2="1100" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="#9bcf58" stop-opacity=".55"/><stop offset="1" stop-color="#9bcf58" stop-opacity="0"/></linearGradient>
        <path d="M-400 560 C 120 470 460 520 720 548 C 980 520 1320 470 1840 560 L 1840 1100 L -400 1100 Z" fill="url(#bd-hill-fade)"/>

        @foreach ($crestTufts as [$x, $y, $scale])
            <use href="#bd-crest" transform="translate({{ $x }} {{ $y }}) scale({{ $scale }})"/>
        @endforeach

        @foreach ($tufts as [$x, $y, $scale])
            <use href="#bd-tuft" transform="translate({{ $x }} {{ $y }}) scale({{ $scale }})"/>
        @endforeach

        @foreach ($daisies as [$x, $y, $scale])
            <use href="#bd-daisy" transform="translate({{ $x }} {{ $y }}) scale({{ $scale * 1.4 }})"/>
        @endforeach
    </svg>
</div>
