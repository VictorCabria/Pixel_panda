<x-layouts.app title="Galería">
    <x-page-header title="Galería" subtitle="Un vistazo a nuestras creaciones favoritas" />

    <section class="mx-auto max-w-6xl px-4">
        <ul class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Enums\Category::cases() as $category)
                @foreach ($category->items() as $item)
                    <li data-theme="{{ $category->theme() }}">
                        <a href="{{ route('categories.show', $category) }}" class="group block overflow-hidden rounded-[2.5rem] border-[6px] border-white bg-(--accent-soft) shadow-soft transition hover:-translate-y-1">
                            <img src="{{ asset($category->illustration()) }}" alt="" width="566" height="349" loading="lazy" class="w-full p-4 transition group-hover:scale-105">
                            <div class="bg-cream/90 px-5 py-3">
                                <span class="text-xs font-semibold tracking-wide text-(--accent-strong) uppercase">{{ $category->label() }}</span>
                                <h2 class="text-lg font-bold">{{ $item['title'] }}</h2>
                            </div>
                        </a>
                    </li>
                @endforeach
            @endforeach
        </ul>
    </section>
</x-layouts.app>
