@props([
    'title',
    'subtitle' => null,
])

<section class="relative mx-auto max-w-4xl px-4 pt-12 pb-8 text-center">
    <x-flower class="absolute top-8 left-6 size-10 float-slow" />
    <x-flower class="absolute top-16 right-8 size-8 float-slower" petals="#f4a3bd" />

    <h1 class="title-outline font-display text-5xl leading-tight sm:text-6xl">{{ $title }}</h1>

    @if ($subtitle)
        <p class="mx-auto mt-4 inline-block rounded-full border-4 border-white bg-white/70 px-6 py-2 text-lg text-ink-soft">{{ $subtitle }}</p>
    @endif

    {{ $slot }}
</section>
