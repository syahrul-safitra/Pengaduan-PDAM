{{--
    Foto bukti pengaduan: thumbnail ukuran tetap + keterangan file + tombol Perbesar/Unduh.
    Klik thumbnail/Perbesar membuka foto penuh di modal (lightbox).
    Pemakaian: <x-foto-bukti :pengaduan="$pengaduan" />
--}}
@props(['pengaduan', 'kosong' => 'Tidak ada foto dilampirkan.'])
@php $info = $pengaduan->fotoInfo(); @endphp

@if (! $pengaduan->foto)
    <div class="flex items-center gap-3 rounded-box border border-dashed border-base-300 p-4 text-sm text-base-content/50">
        <x-icon name="photo" class="size-5" /> {{ $kosong }}
    </div>
@elseif (! $info)
    <div class="flex items-center gap-3 rounded-box border border-warning/40 bg-warning/5 p-4 text-sm">
        <x-icon name="exclamation-triangle" class="size-5 shrink-0 text-amber-600" />
        <span>File foto tidak ditemukan di server. Kemungkinan foto sudah terhapus atau belum dipindahkan ke folder <code>public/uploads</code>.</span>
    </div>
@else
    <div class="flex flex-col gap-4 rounded-box border border-base-300 bg-base-200/40 p-3 sm:flex-row sm:items-center">
        <button type="button" onclick="document.getElementById('modal-foto').showModal()"
            class="group relative aspect-[4/3] w-full shrink-0 cursor-zoom-in overflow-hidden rounded-lg bg-base-300 sm:w-56"
            aria-label="Perbesar foto bukti">
            <img src="{{ $info['url'] }}" alt="Foto bukti pengaduan {{ $pengaduan->kode }}" loading="lazy"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
            <span class="absolute inset-0 grid place-items-center bg-neutral/0 text-white opacity-0 transition group-hover:bg-neutral/40 group-hover:opacity-100">
                <x-icon name="magnifying-glass" class="size-7" />
            </span>
        </button>

        <div class="min-w-0 flex-1 space-y-3 px-1 pb-1 sm:pb-0">
            <div>
                <p class="truncate font-medium">{{ $info['nama'] }}</p>
                <p class="text-xs text-base-content/60">
                    {{ $info['dimensi'] ? $info['dimensi'].' · ' : '' }}{{ number_format($info['kb'], 0, ',', '.') }} KB
                    · Diunggah {{ $pengaduan->created_at->translatedFormat('d M Y, H:i') }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="document.getElementById('modal-foto').showModal()" class="btn btn-sm btn-primary btn-soft">
                    <x-icon name="magnifying-glass" class="size-4" /> Perbesar
                </button>
                <a href="{{ $info['url'] }}" download="{{ $info['nama'] }}" class="btn btn-sm btn-ghost">
                    <x-icon name="arrow-down-tray" class="size-4" /> Unduh
                </a>
            </div>
        </div>
    </div>

    {{-- Lightbox --}}
    <dialog id="modal-foto" class="modal">
        <div class="modal-box w-auto max-w-5xl bg-neutral p-2">
            <form method="dialog">
                <button class="btn btn-circle btn-sm absolute right-3 top-3 z-10" aria-label="Tutup"><x-icon name="x-mark" class="size-4" /></button>
            </form>
            <img src="{{ $info['url'] }}" alt="Foto bukti pengaduan {{ $pengaduan->kode }}" class="mx-auto max-h-[80vh] w-auto rounded-lg object-contain">
            <div class="flex items-center justify-between gap-3 px-2 pb-1 pt-3 text-sm text-neutral-content">
                <span class="truncate">{{ $pengaduan->kode }} · {{ $pengaduan->judul }}</span>
                <a href="{{ $info['url'] }}" download="{{ $info['nama'] }}" class="btn btn-sm btn-ghost text-neutral-content">
                    <x-icon name="arrow-down-tray" class="size-4" /> Unduh
                </a>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>tutup</button></form>
    </dialog>
@endif
