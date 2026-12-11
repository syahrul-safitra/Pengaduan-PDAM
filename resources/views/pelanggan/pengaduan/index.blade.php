@php $tabs = ['' => 'Semua'] + \App\Models\Pengaduan::STATUS; @endphp
<x-layouts.app title="Riwayat Pengaduan">
    <x-page-header title="Riwayat Pengaduan" subtitle="Semua pengaduan yang pernah Anda kirim.">
        <x-slot:actions>
            <a href="{{ route('pelanggan.pengaduan.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Pengaduan Baru</a>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div role="tablist" class="tabs tabs-box w-fit max-w-full overflow-x-auto bg-base-100">
            @foreach ($tabs as $key => $label)
                <a role="tab" href="{{ route('pelanggan.pengaduan.index', array_filter(['status' => $key, 'q' => request('q')])) }}" @class(['tab whitespace-nowrap', 'tab-active' => (string) request('status') === (string) $key])>{{ $label }}</a>
            @endforeach
        </div>
        <form class="w-full lg:w-72">
            @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <label class="input w-full">
                <x-icon name="magnifying-glass" class="size-4 opacity-50" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau judul…">
            </label>
        </form>
    </div>

    @if ($pengaduan->isEmpty())
        <div class="card border border-dashed border-base-300 bg-base-100">
            <div class="card-body items-center py-16 text-center">
                <span class="grid size-14 place-items-center rounded-full bg-base-200 text-base-content/40"><x-icon name="inbox" class="size-7" /></span>
                <p class="mt-3 font-semibold">Belum ada pengaduan</p>
                <p class="text-sm text-base-content/60">{{ request()->hasAny(['status', 'q']) ? 'Tidak ada pengaduan yang cocok dengan filter.' : 'Pengaduan yang Anda kirim akan muncul di sini.' }}</p>
            </div>
        </div>
    @else
        <div class="grid gap-3">
            @foreach ($pengaduan as $p)
                <a href="{{ route('pelanggan.pengaduan.show', $p) }}" class="card border border-base-300 bg-base-100 transition hover:border-primary/40 hover:shadow-sm">
                    <div class="card-body flex-row items-center gap-4 p-4 sm:p-5">
                        <x-kategori-icon :kategori="$p->kategori" class="size-11" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <p class="font-semibold">{{ $p->judul }}</p>
                                @if ($p->foto)<span class="tooltip" data-tip="Ada foto"><x-icon name="photo" class="size-4 text-base-content/40" /></span>@endif
                            </div>
                            <p class="mt-0.5 text-sm text-base-content/60">
                                <span class="font-mono">{{ $p->kode }}</span> · {{ $p->kategori_label }} · {{ $p->created_at->translatedFormat('d M Y') }}
                            </p>
                        </div>
                        <x-status-badge :status="$p->status" />
                        <x-icon name="chevron-right" class="hidden size-5 text-base-content/30 sm:block" />
                    </div>
                </a>
            @endforeach
        </div>
        <x-pagination-bar :paginator="$pengaduan" satuan="pengaduan" class="mt-6" />
    @endif
</x-layouts.app>
