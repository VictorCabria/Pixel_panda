<footer class="relative mt-10">
    <x-scene-layer name="footer" image="images/decor/footer-meadow.webp" class="pointer-events-none relative aspect-[2172/328]" aria-hidden="true" />

    <div class="-mt-px bg-[#faf5ed] px-4 pt-2 pb-6 lg:absolute lg:inset-x-0 lg:bottom-0 lg:mt-0 lg:bg-transparent lg:pt-0">
        <div class="mx-auto flex max-w-2xl flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-left xl:max-w-4xl">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <x-flower class="size-8" petals="#a8d35a" center="#ffffff" />
                <span class="font-display text-xl">Pixel Panda</span>
            </a>
            {{-- shown by app.js, as it does nothing without JavaScript --}}
            <button type="button" data-breeze-toggle hidden
                class="breeze-toggle items-center gap-2 rounded-full border-2 border-leaf-300 bg-white/80 px-3 py-1 text-sm font-medium text-ink hover:bg-leaf-100">
                <svg class="size-4" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                    <path class="breeze-toggle-pause" d="M4 3h3v10H4zM9 3h3v10H9z" />
                    <path class="breeze-toggle-play" d="M4.5 2.5v11l9-5.5z" />
                </svg>
                <span data-breeze-label>Pausar animaciones</span>
            </button>
            <p class="text-sm text-ink-soft">
                Hecho con ternura &middot; &copy; {{ now()->year }} {{ config('app.name') }}
            </p>
        </div>
    </div>
</footer>
