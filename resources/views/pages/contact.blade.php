<x-layouts.app title="Contacto">
    <x-page-header title="Contacto" subtitle="¿Tienes una idea? ¡Hagámosla realidad juntos!" />

    <section class="mx-auto grid max-w-4xl gap-6 px-4 sm:grid-cols-2">
        <a href="https://instagram.com" target="_blank" rel="noopener" data-theme="lilac"
            class="flex flex-col items-center gap-3 rounded-[2.5rem] border-[6px] border-white bg-(--accent-soft) p-8 text-center shadow-soft transition hover:-translate-y-1">
            <span class="grid size-16 place-items-center rounded-2xl bg-(--accent) text-white">
                <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>
            </span>
            <h2 class="text-2xl font-bold">Instagram</h2>
            <p class="text-ink-soft">Escríbenos por mensaje directo y mira nuestras novedades.</p>
        </a>

        <div data-theme="rose" class="flex flex-col items-center gap-3 rounded-[2.5rem] border-[6px] border-white bg-(--accent-soft) p-8 text-center shadow-soft">
            <img src="{{ asset('images/pandas/panda-peek.webp') }}" alt="" width="544" height="352" loading="lazy" class="w-48">
            <h2 class="text-2xl font-bold">Pedidos personalizados</h2>
            <p class="text-ink-soft">Cuéntanos qué te gustaría: diseño, ilustración o Hama Beads. Respondemos con mucho cariño.</p>
        </div>
    </section>
</x-layouts.app>
