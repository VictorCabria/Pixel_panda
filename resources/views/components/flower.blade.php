@props([
    'petals' => '#ffffff',
    'center' => '#f7d56b',
    'outline' => null,
])

@php
    /**
     * Five round petals, as in the mock-up. With `outline`, a thick rim is drawn
     * behind the petals so the flower reads like a sticker.
     *
     * @var list<array{0: float, 1: float}> $petalCentres
     */
    $petalCentres = collect(range(0, 4))
        ->map(fn (int $index): array => [
            round(9 * sin(deg2rad($index * 72)), 2),
            round(-9 * cos(deg2rad($index * 72)), 2),
        ])
        ->all();
@endphp

<svg viewBox="-20 -20 40 40" aria-hidden="true" {{ $attributes->merge(['class' => 'size-6']) }}>
    @if ($outline)
        <g fill="{{ $outline }}">
            @foreach ($petalCentres as [$x, $y])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="9.6" />
            @endforeach
            <circle r="9" />
        </g>
    @endif
    <g fill="{{ $petals }}">
        @foreach ($petalCentres as [$x, $y])
            <circle cx="{{ $x }}" cy="{{ $y }}" r="7" />
        @endforeach
        <circle r="7" />
    </g>
    <circle r="4.8" fill="{{ $center }}" />
</svg>
