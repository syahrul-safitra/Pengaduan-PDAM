{{-- Layout halaman publik: beranda, cek status, login --}}
@props(['title' => null])
<x-layouts.base :title="$title" class="bg-base-100">
    <header class="sticky top-0 z-30 border-b border-base-300/70 bg-base-100/85 backdrop-blur">
        <div class="navbar mx-auto max-w-6xl px-4">
            <div class="flex-1">
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                    <x-logo />
                    <span class="leading-tight">
                        <span class="block text-sm font-bold">PDAM Desa Pulau Aro</span>
                        <span class="block text-xs text-base-content/60">Layanan Pengaduan Pelanggan</span>
                    </span>
                </a>
            </div>
            <nav class="flex items-center gap-1">
                <a href="{{ route('beranda') }}#alur" class="btn btn-ghost btn-sm hidden sm:inline-flex">Alur Pengaduan</a>
                <a href="{{ route('cek-status') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex">Cek Status</a>
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn btn-primary btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>{{ $slot }}</main>

    <footer class="border-t border-base-300 bg-base-200">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:grid-cols-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <x-logo class="size-8" />
                    <span class="font-bold">PDAM Desa Pulau Aro</span>
                </div>
                <p class="mt-3 text-sm text-base-content/60">Melayani kebutuhan air bersih masyarakat Desa Pulau Aro, Kecamatan Palawan, Kabupaten Sarolangun.</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold">Kantor Pelayanan</p>
                <p class="mt-3 flex gap-2 text-base-content/70"><x-icon name="map-pin" class="size-4 shrink-0 mt-0.5" /> Desa Pulau Aro, Kec. Palawan, Kab. Sarolangun, Jambi</p>
                <p class="mt-2 flex gap-2 text-base-content/70"><x-icon name="clock" class="size-4 shrink-0 mt-0.5" /> Senin – Jumat, 08.00 – 15.00 WIB</p>
            </div>
            <div class="text-sm">
                <p class="font-semibold">Kontak</p>
                <p class="mt-3 flex gap-2 text-base-content/70"><x-icon name="phone" class="size-4 shrink-0 mt-0.5" /> 0812-0000-0000</p>
                <p class="mt-2 flex gap-2 text-base-content/70"><x-icon name="envelope" class="size-4 shrink-0 mt-0.5" /> pdam.pulauaro@email.com</p>
            </div>
        </div>
        <p class="border-t border-base-300 py-4 text-center text-xs text-base-content/50">© {{ date('Y') }} PDAM Desa Pulau Aro · Sistem Informasi Pengaduan Pelanggan</p>
    </footer>
</x-layouts.base>
