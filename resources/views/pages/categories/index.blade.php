<x-layouts.app title="Categorías">
    <x-page-header title="Categorías" subtitle="Elige tu rincón favorito del bosque de bambú" />

    <section class="mx-auto mt-6 max-w-6xl px-4">
        <div class="grid gap-10 md:grid-cols-3 md:gap-6">
            @foreach ($categories as $category)
                <x-category-card :category="$category" />
            @endforeach
        </div>
    </section>
</x-layouts.app>
