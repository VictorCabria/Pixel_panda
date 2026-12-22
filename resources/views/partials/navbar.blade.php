@php
    $navLinkClasses = fn (bool $isActive): string => $isActive
        ? 'rounded-full bg-lilac-500 px-5 py-1.5 text-white shadow-sm'
        : 'rounded-full px-4 py-1.5 text-ink hover:bg-leaf-100';
@endphp

<header class="relative z-30 px-4 pt-4">
    <nav aria-label="Principal" class="mx-auto flex max-w-6xl items-center gap-3 rounded-full border-4 border-white/80 bg-white/70 px-4 py-2 shadow-soft backdrop-blur">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
            <x-flower class="size-10" petals="#a8d35a" center="#ffffff" />
            <span class="font-display text-2xl text-ink">Pixel Panda</span>
            <svg class="-ml-1 size-5 -translate-y-2" viewBox="0 0 20 20" aria-hidden="true"><g stroke="#f2c534" stroke-width="2.4" stroke-linecap="round"><path d="M4 12 l5 -3"/><path d="M8 4 l1 5"/><path d="M14 8 l-4 2"/></g></svg>
        </a>

        <span class="mx-2 hidden h-8 w-0.5 rounded bg-lilac-300 lg:block" aria-hidden="true"></span>

        {{-- Desktop links --}}
        <ul class="hidden flex-1 items-center gap-2 font-semibold lg:flex">
            <li>
                <a href="{{ route('home') }}" @class([$navLinkClasses(request()->routeIs('home'))]) @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
            </li>
            <li class="relative" data-toggle-panel>
                <button type="button" data-toggle="#menu-categorias" aria-expanded="false" aria-controls="menu-categorias"
                    @class(['flex items-center gap-1', $navLinkClasses(request()->routeIs('categories.*'))])>
                    Categorías
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.2 7.2a.75.75 0 0 1 1.06 0L10 10.94l3.74-3.74a.75.75 0 1 1 1.06 1.06l-4.27 4.27a.75.75 0 0 1-1.06 0L5.2 8.26a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </button>
                <ul id="menu-categorias" class="absolute top-full left-0 mt-3 hidden w-60 rounded-3xl border-4 border-white bg-cream p-2 shadow-soft">
                    @foreach (\App\Enums\Category::cases() as $category)
                        <li data-theme="{{ $category->theme() }}">
                            <a href="{{ route('categories.show', $category) }}" class="flex items-center gap-3 rounded-2xl px-3 py-2 hover:bg-(--accent-soft)">
                                <span class="size-3 rounded-full bg-(--accent)" aria-hidden="true"></span>
                                {{ $category->label() }}
                            </a>
                        </li>
                    @endforeach
                    <li class="mt-1 border-t-2 border-dashed border-leaf-100 pt-1">
                        <a href="{{ route('categories.index') }}" class="block rounded-2xl px-3 py-2 text-ink-soft hover:bg-leaf-100">Ver todas</a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{ route('gallery') }}" @class([$navLinkClasses(request()->routeIs('gallery'))]) @if (request()->routeIs('gallery')) aria-current="page" @endif>Galería</a>
            </li>
            <li>
                <a href="{{ route('contact') }}" @class([$navLinkClasses(request()->routeIs('contact'))]) @if (request()->routeIs('contact')) aria-current="page" @endif>Contacto</a>
            </li>
        </ul>

        <span class="mx-2 hidden h-8 w-0.5 rounded bg-lilac-300 lg:block" aria-hidden="true"></span>

        <div class="ml-auto flex items-center gap-2 lg:ml-0">
            <x-flower class="hidden size-8 sm:block" outline="#f1ede2" />
            <a href="https://instagram.com" target="_blank" rel="noopener" class="hidden size-10 place-items-center rounded-xl text-lilac-600 hover:bg-lilac-100 sm:grid" aria-label="Instagram">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
            </a>
            <a href="{{ route('categories.index') }}" class="grid size-10 place-items-center rounded-xl bg-lilac-500 text-white hover:bg-lilac-600" aria-label="Tienda">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.4 11.2a1 1 0 0 0 1 .8h9.2a1 1 0 0 0 1-.8L20 8H6.2"/><circle cx="9" cy="20" r="1.4"/><circle cx="17" cy="20" r="1.4"/></svg>
            </a>
            <a href="{{ route('gallery') }}" class="grid size-10 place-items-center rounded-full bg-leaf-400 text-white hover:bg-leaf-500" aria-label="Buscar en la galería">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
            </a>

            {{-- Mobile toggle --}}
            <div class="lg:hidden" data-toggle-panel>
                <button type="button" data-toggle="#menu-movil" aria-expanded="false" aria-controls="menu-movil" class="grid size-10 place-items-center rounded-xl text-ink hover:bg-leaf-100" aria-label="Abrir menú">
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
    </nav>

    <div id="menu-movil" data-toggle-panel class="absolute inset-x-4 top-full mt-2 hidden rounded-3xl border-4 border-white bg-cream p-3 font-semibold shadow-soft lg:hidden">
        <ul class="grid gap-1">
            <li><a href="{{ route('home') }}" class="block rounded-2xl px-4 py-2 hover:bg-leaf-100">Inicio</a></li>
            @foreach (\App\Enums\Category::cases() as $category)
                <li><a href="{{ route('categories.show', $category) }}" class="block rounded-2xl px-4 py-2 hover:bg-leaf-100">{{ $category->label() }}</a></li>
            @endforeach
            <li><a href="{{ route('gallery') }}" class="block rounded-2xl px-4 py-2 hover:bg-leaf-100">Galería</a></li>
            <li><a href="{{ route('contact') }}" class="block rounded-2xl px-4 py-2 hover:bg-leaf-100">Contacto</a></li>
        </ul>
    </div>
</header>
