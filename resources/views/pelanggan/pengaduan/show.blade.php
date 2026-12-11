<x-layouts.app title="Detail Pengaduan">
    @if (session('pengaduan_baru'))
        <div role="alert" class="alert alert-success mb-6">
            <x-icon name="check-circle" class="size-6" />
            <div>
                <h3 class="font-bold">Pengaduan berhasil dikirim!</h3>
                <p class="text-sm">Simpan kode pengaduan Anda: <span class="font-mono font-bold">{{ $pengaduan->kode }}</span>. Petugas akan segera memverifikasi laporan.</p>
            </div>
        </div>
    @endif

    <x-page-header :title="$pengaduan->judul" :back="route('pelanggan.pengaduan.index')">
        <x-slot:subtitle>
            <span class="font-mono">{{ $pengaduan->kode }}</span> · Dikirim {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}
        </x-slot:subtitle>
        <x-slot:actions>
            <x-status-badge :status="$pengaduan->status" class="badge-lg" />
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="mb-2 font-semibold">Progres penanganan</h2>
                    <x-status-steps :status="$pengaduan->status" />
                </div>
            </div>

            <div class="card border border-base-300 bg-base-100">
                <div class="card-body gap-5">
                    <h2 class="font-semibold">Detail pengaduan</h2>
                    <dl class="grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-base-content/60">Jenis</dt>
                            <dd class="mt-1 flex items-center gap-2 font-medium"><x-kategori-icon :kategori="$pengaduan->kategori" class="size-7" /> {{ $pengaduan->kategori_label }}</dd>
                        </div>
                        <div>
                            <dt class="text-base-content/60">Lokasi</dt>
                            <dd class="mt-1 flex items-start gap-1.5 font-medium"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-base-content/50" /> {{ $pengaduan->lokasi }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-base-content/60">Uraian</dt>
                            <dd class="mt-1 whitespace-pre-line leading-relaxed">{{ $pengaduan->deskripsi }}</dd>
                        </div>
                    </dl>
                    <div>
                        <p class="mb-2 text-sm text-base-content/60">Foto bukti</p>
                        <x-foto-bukti :pengaduan="$pengaduan" kosong="Tidak ada foto dilampirkan." />
                    </div>
                </div>
            </div>
        </div>

        <div class="card h-fit border border-base-300 bg-base-100">
            <div class="card-body">
                <h2 class="mb-4 font-semibold">Riwayat penanganan</h2>
                <x-status-timeline :riwayat="$pengaduan->tanggapan" />
            </div>
        </div>
    </div>
</x-layouts.app>
