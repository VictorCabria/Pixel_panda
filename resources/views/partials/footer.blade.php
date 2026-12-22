<footer class="relative mt-10">
    <div class="pointer-events-none absolute bottom-full left-0 hidden md:block" aria-hidden="true">
        <img src="{{ asset('images/decor/tulip.svg') }}" alt="" class="absolute bottom-0 left-2 w-28">
        <img src="{{ asset('images/decor/tulip.svg') }}" alt="" class="relative left-20 w-24 -scale-x-100 translate-y-4">
    </div>
    <div class="pointer-events-none absolute right-0 bottom-full hidden md:block" aria-hidden="true">
        <img src="{{ asset('images/decor/tulip.svg') }}" alt="" class="absolute right-2 bottom-0 w-28 -scale-x-100">
        <img src="{{ asset('images/decor/tulip.svg') }}" alt="" class="relative right-20 w-24 translate-y-4">
    </div>

    <svg class="block h-16 w-full text-[#f5f9ee]" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path fill="currentColor" d="M0 50 C 200 10 420 70 720 34 C 1020 0 1240 60 1440 30 L 1440 80 L 0 80 Z"/>
    </svg>

    <div class="bg-[#f5f9ee] px-4 pb-8">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-left">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <x-flower class="size-8" petals="#a8d35a" center="#ffffff" />
                <span class="font-display text-xl">Pixel Panda</span>
            </a>
            <p class="text-sm text-ink-soft">
                Hecho con ternura &middot; &copy; {{ now()->year }} {{ config('app.name') }}
            </p>
        </div>
    </div>
</footer>
