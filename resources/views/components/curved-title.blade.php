@props([
    'text',
    'id',
    'size' => 44,
    'bend' => 36,
])

{{-- Decorative arched heading. Pair it with a real (sr-only) heading for screen readers. --}}
<svg viewBox="0 0 360 {{ 60 + $bend }}" aria-hidden="true" {{ $attributes->merge(['class' => 'w-full overflow-visible']) }}>
    <path id="{{ $id }}" d="M14 {{ 50 + $bend }} Q 180 {{ 50 - $bend }} 346 {{ 50 + $bend }}" fill="none" />
    <text font-family="Fredoka, sans-serif" font-weight="700" font-size="{{ $size }}" fill="currentColor" text-anchor="middle" letter-spacing="-0.5">
        <textPath href="#{{ $id }}" startOffset="50%">{{ $text }}</textPath>
    </text>
</svg>
