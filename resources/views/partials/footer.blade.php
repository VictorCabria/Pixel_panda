<footer class="relative mt-10">
    <img src="{{ asset('images/decor/footer-meadow.webp') }}" alt="" width="2172" height="328"
        class="pointer-events-none block h-auto w-full">

    <div class="-mt-px bg-[#faf5ed] px-4 pt-2 pb-6 lg:absolute lg:inset-x-0 lg:bottom-0 lg:mt-0 lg:bg-transparent lg:pt-0">
        <div class="mx-auto flex max-w-2xl flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-left xl:max-w-4xl">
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
