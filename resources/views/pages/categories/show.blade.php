<x-layouts.app :title="$category->label()" :description="$category->description()">
    <div data-theme="{{ $category->theme() }}">
        <x-page-header :title="$category->label()" :subtitle="$category->description()" />

        <section class="mx-auto grid max-w-6xl items-center gap-10 px-4 md:grid-cols-2">
            <div class="rounded-[3rem] border-[6px] border-white bg-(--accent-soft) p-8 shadow-soft">
                <img src="{{ asset($category->illustration()) }}" alt="Ilustración de {{ $category->label() }}" width="566" height="349" class="mx-auto w-full max-w-md">
            </div>

            <ul class="grid gap-5">
                @foreach ($category->items() as $item)
                    <li class="flex items-start gap-4 rounded-[2rem] border-4 border-white bg-cream/95 p-5 shadow-soft">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-(--accent) text-xl font-bold text-white">{{ $loop->iteration }}</span>
                        <div>
                            <h2 class="text-xl font-bold">{{ $item['title'] }}</h2>
                            <p class="text-ink-soft">{{ $item['description'] }}</p>
                        </div>
                    </li>
                @endforeach

                <li>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 rounded-full border-4 border-white bg-(--accent) px-7 py-2.5 font-semibold text-white shadow-md transition hover:bg-(--accent-strong)">
                        Pedir el mío
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
                    </a>
                </li>
            </ul>
        </section>
    </div>
</x-layouts.app>
