<x-layouts.app>
    {{-- Hero --}}
    <section class="relative mx-auto max-w-6xl px-4 pt-4">
        <div class="grid items-end gap-4 md:grid-cols-[1fr_minmax(0,30rem)_1fr]">
            <img src="{{ asset('images/pandas/panda-nap.webp') }}" alt="" width="550" height="400"
                class="float-slower mx-auto hidden w-64 md:block md:translate-y-4">

            {{-- Cloud badge --}}
            <div class="relative mx-auto w-full max-w-md px-6 pt-8 pb-14 text-center">
                <svg class="absolute -top-5 left-1/2 w-[112%] max-w-none -translate-x-1/2 overflow-visible drop-shadow-[0_0_22px_rgb(255_255_255/0.85)]" viewBox="-24 -10 448 310" aria-hidden="true">
                    <defs>
                        <linearGradient id="badge-green" x1="0" y1="0" x2="0" y2="300" gradientUnits="userSpaceOnUse">
                            <stop offset="0" stop-color="#b3df7a" />
                            <stop offset="1" stop-color="#8fca52" />
                        </linearGradient>
                    </defs>
                    {{-- leafy sprig --}}
                    <defs>
                        <linearGradient id="badge-leaf" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#a3cc45" /><stop offset="1" stop-color="#cde77f" /></linearGradient>
                    </defs>
                    <path d="M318 64 C 330 44 344 26 360 8" stroke="#a9cf4e" stroke-width="4" fill="none" stroke-linecap="round" />
                    <g fill="url(#badge-leaf)">
                        <path d="M0 0 C 8 -10 24 -13 40 -6 C 28 5 12 7 0 0 Z" transform="translate(358 10) rotate(-60) scale(1.4)" />
                        <path d="M0 0 C 8 -10 24 -13 40 -6 C 28 5 12 7 0 0 Z" transform="translate(346 28) rotate(-15) scale(1.4)" />
                        <path d="M0 0 C 8 -10 24 -13 40 -6 C 28 5 12 7 0 0 Z" transform="translate(334 44) rotate(-120) scale(1.25)" />
                        <path d="M0 0 C 8 -10 24 -13 40 -6 C 28 5 12 7 0 0 Z" transform="translate(326 58) rotate(5) scale(1.1)" />
                    </g>
                    <g fill="url(#badge-green)">
                        <circle cx="200" cy="72" r="70" />
                        <circle cx="108" cy="108" r="60" />
                        <circle cx="292" cy="108" r="60" />
                        <circle cx="60" cy="180" r="56" />
                        <circle cx="340" cy="180" r="56" />
                        <circle cx="118" cy="244" r="56" />
                        <circle cx="282" cy="244" r="56" />
                        <circle cx="200" cy="176" r="112" />
                    </g>
                    {{-- sparkle dashes --}}
                    <g stroke="#ffffff" stroke-width="7" stroke-linecap="round">
                        <path d="M84 20 l14 14" /><path d="M118 4 l4 18" /><path d="M60 48 l18 6" />
                    </g>
                </svg>

                <div class="relative">
                    <h1 class="font-display leading-[0.95] text-white [text-shadow:0_3px_0_#79b23c,0_6px_14px_rgb(60_100_20/0.25)]">
                        <span class="block text-7xl sm:text-[5.25rem]">Pixel</span>
                        <span class="block pl-4 text-7xl sm:text-[5.25rem]">Panda</span>
                    </h1>
                    <img src="{{ asset('images/decor/paw.svg') }}" alt="" class="absolute top-3 right-0 size-14 rotate-12 sm:right-1">
                    <x-flower class="absolute top-8 -left-1 size-9" />
                    <x-flower class="absolute right-0 bottom-10 size-8" />
                    <svg class="absolute bottom-4 left-4 size-10" viewBox="0 0 40 40" aria-hidden="true"><path d="M10 36 C 12 22 20 12 32 6 C 28 20 20 30 10 36 Z M10 34 C 4 26 4 16 8 8 C 16 16 16 26 10 34 Z" fill="#d9f0b8" /></svg>
                </div>

                <p class="absolute inset-x-0 -bottom-1 z-20 mx-auto w-fit rounded-full border-4 border-white bg-[linear-gradient(180deg,#bba5ec,#a689df)] px-5 py-1.5 text-sm font-semibold whitespace-nowrap text-white shadow-md sm:px-7 sm:text-lg">
                    Diseño Gráfico &middot; Ilustraciones &middot; Hama Beads
                </p>
            </div>

            <img src="{{ asset('images/pandas/panda-flower.webp') }}" alt="" width="437" height="344"
                class="float-slow mx-auto hidden w-60 md:block md:translate-y-4">
        </div>

        {{-- Welcome cloud --}}
        <div class="relative mx-auto -mt-3 md:h-[150px]">
            <svg class="pointer-events-none absolute top-0 left-1/2 hidden h-[150px] w-[1440px] max-w-none -translate-x-1/2 overflow-visible drop-shadow-[0_6px_10px_rgb(90_130_40/0.16)] md:block" viewBox="0 0 1440 150" aria-hidden="true">
                <defs>
                    <linearGradient id="welcome-cloud" x1="0" y1="0" x2="0" y2="150" gradientUnits="userSpaceOnUse">
                        <stop offset=".5" stop-color="#fffefa" />
                        <stop offset="1" stop-color="#f5f8ee" />
                    </linearGradient>
                </defs>
                {{-- puffy cloud on top, smooth wavy base and wing-like tips --}}
                <g fill="url(#welcome-cloud)">
                    <path d="M190 120 C 240 95 300 68 360 50 C 370 28 400 14 430 16 C 455 18 470 26 478 34 C 520 12 620 4 720 4 C 820 4 920 12 962 34 C 972 24 990 16 1012 16 C 1044 16 1070 30 1082 48 C 1140 62 1210 82 1260 110 C 1210 90 1160 78 1110 76 C 1090 76 1080 84 1076 96 C 1060 120 990 132 900 136 C 840 138 800 132 760 136 C 740 138 720 142 700 140 C 650 134 600 140 540 136 C 460 132 380 124 364 100 C 356 88 330 84 300 88 C 260 94 220 106 190 120 Z" />
                    <circle cx="420" cy="50" r="42" />
                    <circle cx="500" cy="30" r="48" />
                    <circle cx="575" cy="22" r="42" />
                    <circle cx="660" cy="16" r="44" />
                    <circle cx="750" cy="14" r="46" />
                    <circle cx="840" cy="18" r="44" />
                    <circle cx="930" cy="28" r="48" />
                    <circle cx="1012" cy="44" r="44" />
                    <circle cx="1068" cy="60" r="34" />
                </g>
            </svg>

            <div class="relative mt-6 rounded-[2.5rem] bg-[#fffef9] px-5 py-5 text-center shadow-soft md:mt-0 md:bg-transparent md:px-0 md:pt-[30px] md:pb-0 md:shadow-none">
                <div class="flex items-center justify-center gap-4">
                    <x-flower class="hidden size-9 md:block" petals="#f7b2c6" center="#ffffff" />
                    <h2 class="text-2xl font-semibold text-[#4b6b2e] md:text-[2.35rem] md:leading-tight">¡Bienvenido a Pixel Panda!</h2>
                    <x-flower class="hidden size-9 md:block" petals="#f7b2c6" center="#ffffff" />
                </div>
                <p class="text-[#4b6b2e] md:text-[1.05rem]">
                    Productos y creaciones llenas de ternura, color y creatividad
                    <span aria-hidden="true">&#9825;</span>
                </p>
                <div class="mt-1 hidden items-center justify-center gap-2 md:flex" aria-hidden="true">
                    <svg class="h-3 w-20 text-leaf-400" viewBox="0 0 80 12"><path d="M2 8 C 30 0 50 12 78 4" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" /></svg>
                    <x-flower class="size-7" petals="#a8d35a" center="#ffffff" />
                    <svg class="h-3 w-20 -scale-x-100 text-leaf-400" viewBox="0 0 80 12"><path d="M2 8 C 30 0 50 12 78 4" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" /></svg>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section aria-labelledby="categorias-titulo" class="mx-auto mt-2 max-w-[82rem] px-4 sm:px-8">
        <h2 id="categorias-titulo" class="sr-only">Categorías</h2>
        <div class="grid gap-12 md:grid-cols-3 md:gap-5">
            @foreach ($categories as $category)
                <x-category-card :category="$category" />
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <div class="mt-6 flex flex-col items-center gap-1 px-4">
        <div class="flex items-center gap-3" aria-hidden="true">
            <span class="h-1 w-5 rotate-[25deg] rounded-full bg-leaf-500"></span>
            <x-flower class="size-12 drop-shadow" petals="#a8d35a" center="#ffffff" outline="#ffffff" />
            <span class="h-1 w-5 -rotate-[25deg] rounded-full bg-leaf-500"></span>
        </div>
        <a href="{{ route('categories.index') }}"
            class="group inline-flex items-center gap-4 rounded-full border-[5px] border-white bg-[linear-gradient(180deg,#9bd15a,#7fbc3e)] px-10 py-3 text-xl font-semibold text-white shadow-soft transition hover:brightness-105 sm:text-2xl">
            <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
            Explora nuestras categorías
            <svg class="size-7 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </a>
    </div>
</x-layouts.app>
