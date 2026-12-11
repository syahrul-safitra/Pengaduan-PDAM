<x-layouts.guest title="Cek Status Pengaduan">
    <section class="bg-water min-h-[60vh]">
        <div class="mx-auto max-w-3xl px-4 py-14">
            <h1 class="text-3xl font-bold tracking-tight">Cek status pengaduan</h1>
            <p class="mt-2 text-base-content/60">Kode pengaduan tercantum pada halaman konfirmasi setelah laporan dikirim, misalnya <span class="font-mono">ADU-20261206-001</span>.</p>

            <form method="GET" class="join mt-6 w-full">
                <label class="input input-lg join-item w-full">
                    <x-icon name="magnifying-glass" class="size-5 opacity-50" />
                    <input type="text" name="kode" value="{{ $kode }}" placeholder="Masukkan kode pengaduan" class="uppercase placeholder:normal-case" required>
                </label>
                <button class="btn btn-primary btn-lg join-item">Lacak</button>
            </form>

            @if ($pengaduan)
                <div class="card mt-8 border border-base-300 bg-base-100">
                    <div class="card-body gap-6 p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex gap-3">
                                <x-kategori-icon :kategori="$pengaduan->kategori" />
                                <div>
                                    <p class="font-mono text-xs text-base-content/60">{{ $pengaduan->kode }}</p>
                                    <h2 class="text-lg font-semibold">{{ $pengaduan->judul }}</h2>
                                    <p class="text-sm text-base-content/60">{{ $pengaduan->kategori_label }} · Dilaporkan {{ $pengaduan->created_at->translatedFormat('d F Y') }}</p>
                                </div>
                            </div>
                            <x-status-badge :status="$pengaduan->status" class="badge-lg" />
                        </div>

                        <x-status-steps :status="$pengaduan->status" />

                        <div class="divider my-0"></div>

                        <div>
                            <h3 class="mb-4 text-sm font-semibold uppercase tracking-wide text-base-content/50">Riwayat penanganan</h3>
                            <x-status-timeline :riwayat="$pengaduan->tanggapan" />
                        </div>

                        <div role="alert" class="alert alert-soft text-sm">
                            <x-icon name="lock-closed" class="size-4" />
                            <span>Detail pelapor dan foto hanya dapat dilihat setelah masuk ke akun pelanggan.</span>
                        </div>
                    </div>
                </div>
            @elseif ($kode)
                <div role="alert" class="alert alert-warning alert-soft mt-8">
                    <x-icon name="exclamation-triangle" />
                    <span>Pengaduan dengan kode <span class="font-mono font-semibold">{{ strtoupper($kode) }}</span> tidak ditemukan. Periksa kembali penulisan kode.</span>
                </div>
            @else
                <div class="mt-8 grid gap-3 sm:grid-cols-5">
                    @foreach (\App\Models\Pengaduan::STATUS as $key => $label)
                        <div class="rounded-box border border-base-300 bg-base-100 p-3 text-center">
                            <x-status-badge :status="$key" />
                        </div>
                    @endforeach
                </div>
                <p class="mt-3 text-center text-sm text-base-content/50">Tahapan status yang akan Anda lihat</p>
            @endif
        </div>
    </section>
</x-layouts.guest>
