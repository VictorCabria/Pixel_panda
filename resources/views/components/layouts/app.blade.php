@props([
    'title' => null,
    'description' => 'Pixel Panda: diseño gráfico, ilustraciones y Hama Beads llenos de ternura, color y creatividad.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <meta name="theme-color" content="#9bd15a">

    <title>{{ $title ? "{$title} · " : '' }}{{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('images/decor/paw.svg') }}" type="image/svg+xml">

    {{-- before the first paint, so a paused breeze never starts moving --}}
    <script>
        try {
            document.documentElement.toggleAttribute('data-breeze-paused', localStorage.getItem('breeze') === 'paused');
        } catch {}
    </script>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative isolate flex min-h-screen flex-col overflow-x-hidden">
    <x-meadow-backdrop />
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-full focus:bg-white focus:px-4 focus:py-2">
        Saltar al contenido
    </a>

    @include('partials.navbar')

    <main id="contenido" class="flex-1">
        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
