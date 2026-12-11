<x-layouts.app title="Dashboard">
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm text-base-content/60">{{ now()->translatedFormat('l, d F Y') }}</p>
            <h1 class="text-2xl font-bold tracking-tight">Halo, {{ $user->name }} 👋</h1>
        </div>
        <a href="{{ route('pelanggan.pengaduan.create') }}" class="btn btn-primary sm:hidden"><x-icon name="plus" class="size-4" /> Pengaduan Baru</a>
    </div>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
        <x-stat-card label="Total Pengaduan" :value="$jumlah->sum()" icon="clipboard-document-list" />
        <x-stat-card label="Menunggu" :value="$jumlah['menunggu'] ?? 0" icon="clock" color="warning" />
        <x-stat-card label="Diproses" :value="($jumlah['diverifikasi'] ?? 0) + ($jumlah['diproses'] ?? 0)" icon="arrow-path" color="info" />
        <x-stat-card label="Selesai" :value="$jumlah['selesai'] ?? 0" icon="check-circle" color="success" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Pengaduan yang sedang berjalan --}}
        <div class="card border border-base-300 bg-base-100 xl:col-span-2">
            <div class="card-body gap-5">
                @if ($aktif)
                    <div class="flex items-center justify-between">
                        <h2 class="card-title text-base">Pengaduan sedang berjalan</h2>
                        <a href="{{ route('pelanggan.pengaduan.show', $aktif) }}" class="btn btn-ghost btn-sm">Detail <x-icon name="chevron-right" class="size-4" /></a>
                    </div>
                    <div class="flex gap-4">
                        <x-kategori-icon :kategori="$aktif->kategori" class="size-12" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-base-content/60">{{ $aktif->kode }}</span>
                                <x-status-badge :status="$aktif->status" />
                            </div>
                            <p class="mt-1 font-semibold">{{ $aktif->judul }}</p>
                            <p class="text-sm text-base-content/60">{{ $aktif->lokasi }}</p>
                        </div>
                    </div>
                    <x-status-steps :status="$aktif->status" />
                    @if ($t = $aktif->tanggapanTerakhir)
                        <div class="rounded-box bg-base-200 p-4 text-sm">
                            <p class="font-semibold">Catatan terakhir</p>
                            <p class="mt-1 text-base-content/70">{{ $t->catatan }}</p>
                            <p class="mt-2 text-xs text-base-content/50">{{ $t->created_at->translatedFormat('d M Y, H:i') }} · {{ $t->oleh }}</p>
                        </div>
                    @endif
                @else
                    <div class="flex flex-1 flex-col items-center justify-center py-8 text-center">
                        <span class="grid size-14 place-items-center rounded-full bg-success/10 text-success"><x-icon name="check-circle" class="size-7" /></span>
                        <p class="mt-3 font-semibold">Tidak ada pengaduan yang sedang berjalan</p>
                        <p class="text-sm text-base-content/60">Semua pengaduan Anda sudah ditangani.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Ajakan buat pengaduan --}}
        <div class="card bg-primary text-primary-content">
            <div class="card-body justify-between gap-6">
                <div>
                    <span class="grid size-11 place-items-center rounded-xl bg-base-100/15"><x-icon name="document-plus" /></span>
                    <h2 class="mt-4 text-lg font-bold">Ada masalah air?</h2>
                    <p class="mt-1 text-sm opacity-80">Laporkan dengan foto agar petugas lebih cepat memahami kondisinya.</p>
                </div>
                <a href="{{ route('pelanggan.pengaduan.create') }}" class="btn border-0 bg-base-100 text-primary">Buat Pengaduan</a>
            </div>
        </div>
    </div>

    {{-- Riwayat singkat --}}
    <div class="card mt-6 border border-base-300 bg-base-100">
        <div class="card-body p-0">
            <div class="flex items-center justify-between px-6 pt-5">
                <h2 class="card-title text-base">Pengaduan terakhir</h2>
                <a href="{{ route('pelanggan.pengaduan.index') }}" class="btn btn-ghost btn-sm">Lihat semua</a>
            </div>
            @forelse ($terbaru as $p)
                @if ($loop->first)<ul class="mt-2 divide-y divide-base-300">@endif
                <li>
                    <a href="{{ route('pelanggan.pengaduan.show', $p) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-base-200/60">
                        <x-kategori-icon :kategori="$p->kategori" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium">{{ $p->judul }}</p>
                            <p class="text-xs text-base-content/60"><span class="font-mono">{{ $p->kode }}</span> · {{ $p->created_at->diffForHumans() }}</p>
                        </div>
                        <x-status-badge :status="$p->status" />
                    </a>
                </li>
                @if ($loop->last)</ul>@endif
            @empty
                <p class="px-6 pb-8 pt-4 text-center text-sm text-base-content/60">Anda belum pernah mengirim pengaduan.</p>
            @endforelse
        </div>
    </div>
</x-layouts.app>
