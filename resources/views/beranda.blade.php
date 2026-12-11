<x-layouts.guest title="Beranda">
    {{-- Hero --}}
    <section class="bg-water">
        <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 py-16 lg:grid-cols-2 lg:py-24">
            <div>
                <span class="badge badge-soft badge-primary gap-1.5"><x-icon name="shield-check" class="size-3.5" /> Layanan resmi PDAM Desa Pulau Aro</span>
                <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                    Sampaikan keluhan air <span class="text-primary">tanpa harus ke kantor.</span>
                </h1>
                <p class="mt-5 max-w-xl text-lg text-base-content/70">
                    Laporkan gangguan aliran air, kebocoran pipa, atau masalah tagihan secara online. Lampirkan foto, lalu pantau perkembangan penanganannya kapan saja.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <x-icon name="document-plus" /> Buat Pengaduan
                    </a>
                    <a href="{{ route('cek-status') }}" class="btn btn-outline btn-lg">
                        <x-icon name="magnifying-glass" /> Cek Status
                    </a>
                </div>
                <p class="mt-4 text-sm text-base-content/60">Belum punya akun? Akun pelanggan dibuatkan oleh petugas di kantor PDAM.</p>
            </div>

            {{-- Gambar utama (foto/ilustrasi) --}}
            <div class="relative">
                <x-hero-visual class="aspect-[4/3] w-full shadow-xl shadow-primary/10 ring-1 ring-base-300" />
                <div class="absolute -bottom-5 left-4 flex items-center gap-3 rounded-box border border-base-300 bg-base-100 px-4 py-3 shadow-lg sm:-left-6">
                    <span class="grid size-10 place-items-center rounded-full bg-success/10 text-success"><x-icon name="check-circle" /></span>
                    <div class="leading-tight">
                        <p class="text-lg font-bold">{{ number_format($selesai, 0, ',', '.') }} pengaduan</p>
                        <p class="text-xs text-base-content/60">sudah selesai ditangani</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Lacak pengaduan & statistik --}}
    <section class="mx-auto max-w-6xl px-4 pt-12">
        <div class="card border border-base-300 bg-base-100 shadow-sm">
            <div class="card-body gap-6 p-6 sm:p-8 lg:flex-row lg:items-center">
                <div class="lg:w-1/2">
                    <h2 class="text-lg font-bold">Lacak pengaduan Anda</h2>
                    <p class="text-sm text-base-content/60">Masukkan kode pengaduan yang Anda terima setelah mengirim laporan.</p>
                    <form action="{{ route('cek-status') }}" method="GET" class="join mt-4 w-full">
                        <label class="input join-item w-full">
                            <x-icon name="magnifying-glass" class="size-4 opacity-50" />
                            <input type="text" name="kode" placeholder="Contoh: ADU-20261206-001" required>
                        </label>
                        <button class="btn btn-primary join-item">Lacak</button>
                    </form>
                </div>
                <div class="grid flex-1 grid-cols-3 gap-3 text-center">
                    <div class="rounded-box bg-base-200 p-4">
                        <p class="text-2xl font-bold">{{ number_format($total, 0, ',', '.') }}</p>
                        <p class="text-xs text-base-content/60">Total pengaduan</p>
                    </div>
                    <div class="rounded-box bg-success/10 p-4">
                        <p class="text-2xl font-bold text-success">{{ number_format($selesai, 0, ',', '.') }}</p>
                        <p class="text-xs text-base-content/60">Selesai</p>
                    </div>
                    <div class="rounded-box bg-primary/10 p-4">
                        <p class="text-2xl font-bold text-primary">{{ $rataHari !== null ? number_format($rataHari, 1, ',', '.') : '–' }}</p>
                        <p class="text-xs text-base-content/60">Hari rata-rata selesai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur pengaduan --}}
    <section id="alur" class="mx-auto max-w-6xl scroll-mt-20 px-4 py-16">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-bold tracking-tight">Alur pengaduan</h2>
            <p class="mt-2 text-base-content/60">Empat langkah sederhana dari laporan hingga masalah selesai ditangani.</p>
        </div>
        <ol class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['user-circle', 'Masuk ke akun', 'Gunakan nomor pelanggan dan kata sandi dari petugas PDAM.'],
                ['document-plus', 'Isi formulir', 'Pilih jenis masalah, jelaskan kejadian, dan lampirkan foto bukti.'],
                ['arrow-path', 'Diverifikasi & diproses', 'Petugas memeriksa laporan lalu menjadwalkan penanganan.'],
                ['check-circle', 'Selesai', 'Anda menerima pembaruan status di setiap tahap penanganan.'],
            ] as $i => [$icon, $judul, $teks])
                <li class="relative rounded-box border border-base-300 bg-base-100 p-6">
                    <span class="absolute right-5 top-4 text-4xl font-extrabold text-base-300">{{ $i + 1 }}</span>
                    <span class="grid size-11 place-items-center rounded-xl bg-primary/10 text-primary"><x-icon :name="$icon" /></span>
                    <h3 class="mt-4 font-semibold">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-base-content/60">{{ $teks }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- Jenis pengaduan --}}
    <section class="border-y border-base-300 bg-base-200">
        <div class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="text-3xl font-bold tracking-tight">Apa yang bisa dilaporkan?</h2>
            <p class="mt-2 text-base-content/60">Semua masalah layanan air bersih di wilayah PDAM Desa Pulau Aro.</p>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    'aliran' => 'Air mati, tidak mengalir, atau tekanan sangat kecil.',
                    'bocor' => 'Pipa distribusi atau sambungan rumah yang bocor.',
                    'tagihan' => 'Tagihan tidak sesuai dengan pemakaian.',
                    'kualitas' => 'Air keruh, berwarna, atau berbau.',
                    'meteran' => 'Meteran rusak, macet, atau angka tidak berubah.',
                    'lainnya' => 'Keluhan lain terkait pelayanan PDAM.',
                ] as $key => $teks)
                    <div class="flex gap-4 rounded-box bg-base-100 p-5">
                        <x-kategori-icon :kategori="$key" class="size-11" />
                        <div>
                            <h3 class="font-semibold">{{ \App\Models\Pengaduan::KATEGORI[$key] }}</h3>
                            <p class="mt-0.5 text-sm text-base-content/60">{{ $teks }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 flex items-center gap-2 text-sm text-base-content/60">
                <x-icon name="information-circle" class="size-4" /> Sistem ini khusus pengaduan. Pembayaran tagihan tetap dilakukan di kantor PDAM.
            </p>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-6xl px-4 py-16">
        <div class="flex flex-col items-start justify-between gap-6 rounded-box bg-primary p-8 text-primary-content sm:flex-row sm:items-center sm:p-10">
            <div>
                <h2 class="text-2xl font-bold">Ada gangguan air di rumah Anda?</h2>
                <p class="mt-1 opacity-80">Laporkan sekarang, petugas kami akan segera menindaklanjuti.</p>
            </div>
            <a href="{{ route('login') }}" class="btn btn-lg bg-base-100 text-primary border-0">Masuk & Buat Pengaduan</a>
        </div>
    </section>
</x-layouts.guest>
