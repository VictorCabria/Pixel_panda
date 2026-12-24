{{-- Decorative scene: illustrated sky at the top of the page with the meadow over it. --}}
<div class="pointer-events-none absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
    {{-- colour bands that continue the sky and the meadow beyond the illustrations --}}
    <div class="absolute inset-0 bg-[linear-gradient(180deg,#c7dffd_0px,#c7dffd_620px,#a9cd52_620px,#b4d566_1300px,#cfe59c_100%)]"></div>

    {{-- the minimum height keeps the sky behind the lowest edge of the hills --}}
    <img src="{{ asset('images/decor/sky.webp') }}" alt="" width="2172" height="724"
        class="absolute top-0 left-1/2 h-[max(33.34vw,540px)] w-[max(100vw,1440px)] max-w-none -translate-x-1/2 object-cover object-top">

    {{-- the top offset keeps the dip between both hills at 430px whatever the width --}}
    <img src="{{ asset('images/decor/meadow.webp') }}" alt="" width="2560" height="1280"
        class="absolute top-[calc(430px-0.103*max(100vw,1440px))] left-1/2 h-auto w-[max(100vw,1440px)] max-w-none -translate-x-1/2">
</div>
