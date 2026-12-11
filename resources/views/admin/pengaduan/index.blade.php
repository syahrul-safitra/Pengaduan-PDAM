@php $tabQuery = request()->except('status', 'page'); @endphp
<x-layouts.app title="Data Pengaduan">
    <x-page-header title="Data Pengaduan" subtitle="Verifikasi, proses, dan pantau seluruh pengaduan pelanggan." />

    @if ($pelanggan)
        <div role="alert" class="alert alert-info alert-soft mb-4">
            <x-icon name="funnel" class="size-5" />
            <span>Menampilkan pengaduan milik <b>{{ $pelanggan->name }}</b> ({{ $pelanggan->no_pelanggan }}).</span>
            <a href="{{ route('admin.pengaduan.index', request()->except('pelanggan', 'page')) }}" class="btn btn-sm btn-ghost">Hapus filter</a>
        </div>
    @endif

    <div role="tablist" class="tabs tabs-box mb-4 w-fit max-w-full overflow-x-auto bg-base-100">
        <a role="tab" href="{{ route('admin.pengaduan.index', $tabQuery) }}" @class(['tab whitespace-nowrap', 'tab-active' => ! request('status')])>Semua <span class="badge badge-sm ms-2">{{ $jumlah->sum() }}</span></a>
        @foreach (\App\Models\Pengaduan::STATUS as $key => $label)
            <a role="tab" href="{{ route('admin.pengaduan.index', $tabQuery + ['status' => $key]) }}" @class(['tab whitespace-nowrap', 'tab-active' => request('status') === $key])>{{ $label }} <span class="badge badge-sm ms-2">{{ $jumlah[$key] ?? 0 }}</span></a>
        @endforeach
    </div>

    <div class="card border border-base-300 bg-base-100">
        {{-- Filter --}}
        <form class="flex flex-col gap-3 border-b border-base-300 p-4 md:flex-row md:flex-wrap md:items-center">
            @foreach (request()->only('status', 'pelanggan') as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
            <label class="input w-full md:max-w-xs">
                <x-icon name="magnifying-glass" class="size-4 opacity-50" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode, judul, atau nama pelapor…">
            </label>
            <select name="kategori" class="select w-full md:w-52">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Pengaduan::KATEGORI as $key => $label)
                    <option value="{{ $key }}" @selected(request('kategori') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="date" name="dari" value="{{ request('dari') }}" class="input w-full md:w-44" aria-label="Dari tanggal" title="Dari tanggal">
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="input w-full md:w-44" aria-label="Sampai tanggal" title="Sampai tanggal">
            <div class="flex gap-2 md:ms-auto">
                @if (request()->hasAny(['q', 'kategori', 'dari', 'sampai']))
                    <a href="{{ route('admin.pengaduan.index', request()->only('status')) }}" class="btn btn-ghost">Reset</a>
                @endif
                <button class="btn btn-outline"><x-icon name="funnel" class="size-4" /> Terapkan</button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr><th>Kode</th><th>Tanggal</th><th>Pelapor</th><th>Pengaduan</th><th>Status</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($pengaduan as $p)
                        <tr class="hover:bg-base-200/60">
                            <td class="whitespace-nowrap font-mono text-xs">{{ $p->kode }}</td>
                            <td class="whitespace-nowrap text-sm">{{ $p->created_at->translatedFormat('d M Y') }}<br><span class="text-xs text-base-content/50">{{ $p->created_at->format('H:i') }}</span></td>
                            <td>
                                <p class="font-medium">{{ $p->pelanggan->name }}</p>
                                <p class="font-mono text-xs text-base-content/50">{{ $p->pelanggan->no_pelanggan }}</p>
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-kategori-icon :kategori="$p->kategori" class="size-8" />
                                    <div class="min-w-0">
                                        <p class="max-w-72 truncate font-medium">{{ $p->judul }}</p>
                                        <p class="text-xs text-base-content/50">{{ $p->kategori_label }} @if ($p->foto)· <x-icon name="photo" class="inline size-3.5" /> foto @endif</p>
                                    </div>
                                </div>
                            </td>
                            <td><x-status-badge :status="$p->status" /></td>
                            <td class="text-right">
                                <a href="{{ route('admin.pengaduan.show', $p) }}" class="btn btn-sm btn-ghost"><x-icon name="eye" class="size-4" /> Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-12 text-center text-base-content/50">Tidak ada pengaduan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-bar :paginator="$pengaduan" satuan="pengaduan" class="border-t border-base-300 p-4" />
    </div>
</x-layouts.app>
