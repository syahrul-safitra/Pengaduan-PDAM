@php
    $maks = max(1, $bulanan->max());
    $totalKat = max(1, $kategori->sum());
    $menunggu = $jumlah['menunggu'] ?? 0;
@endphp
<x-layouts.app title="Dashboard Admin">
    <x-page-header title="Dashboard" subtitle="Ringkasan pengaduan pelanggan PDAM Desa Pulau Aro.">
        <x-slot:actions>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline"><x-icon name="document-chart-bar" class="size-4" /> Laporan</a>
            @if ($menunggu)
                <a href="{{ route('admin.pengaduan.index', ['status' => 'menunggu']) }}" class="btn btn-primary"><x-icon name="inbox" class="size-4" /> {{ $menunggu }} Menunggu Verifikasi</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-3 xl:grid-cols-5">
        <x-stat-card label="Total" :value="$jumlah->sum()" icon="clipboard-document-list" />
        <x-stat-card label="Menunggu" :value="$menunggu" icon="clock" color="warning" />
        <x-stat-card label="Diproses" :value="($jumlah['diverifikasi'] ?? 0) + ($jumlah['diproses'] ?? 0)" icon="arrow-path" color="info" />
        <x-stat-card label="Selesai" :value="$jumlah['selesai'] ?? 0" icon="check-circle" color="success" />
        <x-stat-card label="Pelanggan" :value="$totalPelanggan" icon="user-group" color="secondary" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Grafik bulanan --}}
        <div class="card border border-base-300 bg-base-100 xl:col-span-2">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <h2 class="card-title text-base">Pengaduan per bulan</h2>
                    <span class="text-xs text-base-content/50">{{ $periode }}</span>
                </div>
                <div class="mt-4 flex h-64 items-end gap-3 sm:gap-6">
                    @foreach ($bulanan as $bulan => $n)
                        <div class="group flex h-full flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-xs font-semibold text-base-content/70">{{ $n }}</span>
                            <div class="w-full max-w-14 rounded-t-lg {{ $loop->last ? 'bg-primary/35' : 'bg-primary' }} transition group-hover:opacity-80" style="height: {{ max(1, round($n / $maks * 100)) }}%"></div>
                            <span class="text-xs text-base-content/60">{{ $bulan }}</span>
                        </div>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-base-content/50">Bulan berjalan ditampilkan lebih terang.</p>
            </div>
        </div>

        {{-- Per kategori --}}
        <div class="card border border-base-300 bg-base-100">
            <div class="card-body">
                <h2 class="card-title text-base">Berdasarkan jenis</h2>
                <ul class="mt-4 space-y-4">
                    @foreach ($kategori as $key => $n)
                        <li>
                            <div class="mb-1.5 flex items-center justify-between text-sm">
                                <a href="{{ route('admin.pengaduan.index', ['kategori' => $key]) }}" class="link-hover text-base-content/80">{{ \App\Models\Pengaduan::KATEGORI[$key] }}</a>
                                <span class="font-semibold">{{ $n }}</span>
                            </div>
                            <progress class="progress progress-primary h-1.5 w-full" value="{{ $n }}" max="{{ $totalKat }}"></progress>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Perlu tindak lanjut --}}
    <div class="card mt-6 border border-base-300 bg-base-100">
        <div class="card-body p-0">
            <div class="flex items-center justify-between px-6 pt-5">
                <div>
                    <h2 class="card-title text-base">Perlu ditindaklanjuti</h2>
                    <p class="text-xs text-base-content/50">Pengaduan terlama ditampilkan lebih dulu</p>
                </div>
                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-ghost btn-sm">Semua pengaduan <x-icon name="chevron-right" class="size-4" /></a>
            </div>
            @if ($perluTindakan->isEmpty())
                <p class="px-6 py-10 text-center text-sm text-base-content/60">Tidak ada pengaduan yang perlu ditindaklanjuti. 🎉</p>
            @else
                <div class="overflow-x-auto">
                    <table class="table">
                        <thead>
                            <tr><th>Kode</th><th>Pelapor</th><th>Pengaduan</th><th>Masuk</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($perluTindakan as $p)
                                <tr class="hover:bg-base-200/60">
                                    <td class="whitespace-nowrap font-mono text-xs">{{ $p->kode }}</td>
                                    <td>
                                        <p class="font-medium">{{ $p->pelanggan->name }}</p>
                                        <p class="font-mono text-xs text-base-content/50">{{ $p->pelanggan->no_pelanggan }}</p>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <x-kategori-icon :kategori="$p->kategori" class="size-8" />
                                            <span class="max-w-64 truncate">{{ $p->judul }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-base-content/70">{{ $p->created_at->diffForHumans() }}</td>
                                    <td><x-status-badge :status="$p->status" /></td>
                                    <td class="text-right"><a href="{{ route('admin.pengaduan.show', $p) }}" class="btn btn-sm btn-ghost">Tangani</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
