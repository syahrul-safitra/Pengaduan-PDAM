<x-layouts.app title="Laporan">
    <x-page-header title="Laporan Pengaduan" subtitle="Rekap pengaduan berdasarkan periode untuk arsip dan pelaporan ke pimpinan.">
        <x-slot:actions>
            <a href="{{ route('admin.laporan.cetak', array_filter($filter)) }}" target="_blank" class="btn btn-ghost"><x-icon name="printer" class="size-4" /> Cetak</a>
            <a href="{{ route('admin.laporan.pdf', array_filter($filter)) }}" target="_blank" class="btn btn-outline btn-primary"><x-icon name="eye" class="size-4" /> Lihat PDF</a>
            <a href="{{ route('admin.laporan.pdf', array_filter($filter) + ['unduh' => 1]) }}" class="btn btn-primary"><x-icon name="arrow-down-tray" class="size-4" /> Unduh PDF</a>
        </x-slot:actions>
    </x-page-header>

    <form class="card mb-6 border border-base-300 bg-base-100">
        <div class="card-body grid gap-x-4 p-5 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Dari tanggal</legend>
                <input type="date" name="dari" value="{{ $filter['dari'] }}" class="input w-full" required>
            </fieldset>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Sampai tanggal</legend>
                <input type="date" name="sampai" value="{{ $filter['sampai'] }}" class="input w-full" required>
            </fieldset>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Status</legend>
                <select name="status" class="select w-full">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Pengaduan::STATUS as $key => $label)<option value="{{ $key }}" @selected($filter['status'] === $key)>{{ $label }}</option>@endforeach
                </select>
            </fieldset>
            <fieldset class="fieldset">
                <legend class="fieldset-legend">Jenis</legend>
                <select name="kategori" class="select w-full">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Models\Pengaduan::KATEGORI as $key => $label)<option value="{{ $key }}" @selected($filter['kategori'] === $key)>{{ $label }}</option>@endforeach
                </select>
            </fieldset>
            <button class="btn btn-outline mt-2 lg:mt-0"><x-icon name="funnel" class="size-4" /> Tampilkan</button>
        </div>
    </form>

    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-6">
        <div class="rounded-box border border-base-300 bg-base-100 p-4">
            <p class="text-sm text-base-content/60">Total</p>
            <p class="text-2xl font-bold">{{ $pengaduan->count() }}</p>
        </div>
        @foreach (\App\Models\Pengaduan::STATUS as $key => $label)
            <div class="rounded-box border border-base-300 bg-base-100 p-4">
                <x-status-badge :status="$key" class="badge-sm" />
                <p class="mt-1 text-2xl font-bold">{{ $rekap[$key] ?? 0 }}</p>
            </div>
        @endforeach
    </div>

    <div class="card border border-base-300 bg-base-100">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-base-300 px-5 py-4">
            <h2 class="font-semibold">Periode {{ $periode }}</h2>
            <span class="text-sm text-base-content/60">{{ $pengaduan->count() }} pengaduan</span>
        </div>
        <div class="overflow-x-auto">
            <table class="table table-zebra">
                <thead>
                    <tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Pelapor</th><th>Jenis</th><th>Judul</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="whitespace-nowrap font-mono text-xs"><a href="{{ route('admin.pengaduan.show', $p) }}" class="link-hover">{{ $p->kode }}</a></td>
                            <td class="whitespace-nowrap text-sm">{{ $p->created_at->translatedFormat('d M Y') }}</td>
                            <td>{{ $p->pelanggan->name }}</td>
                            <td class="whitespace-nowrap text-sm">{{ $p->kategori_label }}</td>
                            <td class="max-w-64 truncate">{{ $p->judul }}</td>
                            <td><x-status-badge :status="$p->status" class="badge-sm" /></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-12 text-center text-base-content/50">Tidak ada pengaduan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
