{{--
    Gambar utama beranda.
    Jika ada foto asli di public/images/ (hero.jpg / hero.jpeg / hero.png / hero.webp), foto itu yang dipakai.
    Jika tidak ada, tampilkan ilustrasi SVG bawaan.
--}}
@php
    $foto = collect(['hero.jpg', 'hero.jpeg', 'hero.png', 'hero.webp'])
        ->first(fn ($f) => file_exists(public_path('images/'.$f)));
@endphp
<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-box bg-base-200']) }}>
    @if ($foto)
        <img src="{{ asset('images/'.$foto) }}" alt="Layanan air bersih PDAM Desa Pulau Aro" class="h-full w-full object-cover">
    @else
        <x-ilustrasi-pdam />
    @endif
</div>
