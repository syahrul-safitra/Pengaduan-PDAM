@php
    $pel = $pengaduan->pelanggan;
    $wa = $pel->no_hp ? '62'.ltrim(preg_replace('/\D/', '', $pel->no_hp), '0') : null;
    // Saran status berikutnya agar admin tidak perlu memilih manual.
    $urutan = ['menunggu' => 'diverifikasi', 'diverifikasi' => 'diproses', 'diproses' => 'selesai'];
    $saran = old('status', $urutan[$pengaduan->status] ?? $pengaduan->status);
@endphp
<x-layouts.app title="Detail Pengaduan">
    <x-page-header :title="$pengaduan->judul" :back="route('admin.pengaduan.index')">
        <x-slot:subtitle>
            <span class="font-mono">{{ $pengaduan->kode }}</span> · Masuk {{ $pengaduan->created_at->translatedFormat('d F Y, H:i') }}
        </x-slot:subtitle>
        <x-slot:actions>
            <x-status-badge :status="$pengaduan->status" class="badge-lg" />
            <button type="button" class="btn btn-ghost btn-sm text-error" onclick="modalHapus.showModal()"><x-icon name="trash" class="size-4" /> Hapus</button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="space-y-6 xl:col-span-2">
            {{-- Detail --}}
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body gap-5">
                    <x-status-steps :status="$pengaduan->status" />
                    <div class="divider my-0"></div>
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
                        <x-foto-bukti :pengaduan="$pengaduan" kosong="Pelapor tidak melampirkan foto." />
                    </div>
                </div>
            </div>

            {{-- Form tindak lanjut --}}
            <form method="POST" action="{{ route('admin.pengaduan.tanggapan', $pengaduan) }}" class="card border border-primary/30 bg-base-100">
                @csrf
                <div class="card-body">
                    <h2 class="flex items-center gap-2 font-semibold"><x-icon name="pencil-square" class="size-5 text-primary" /> Tindak lanjut</h2>
                    <p class="text-sm text-base-content/60">Perbarui status dan beri catatan. Catatan akan terlihat oleh pelanggan.</p>
                    <div class="mt-2 grid gap-x-4 sm:grid-cols-3">
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">Ubah status</legend>
                            <select name="status" @class(['select w-full', 'select-error' => $errors->has('status')]) required>
                                @foreach (\App\Models\Pengaduan::STATUS as $key => $label)
                                    <option value="{{ $key }}" @selected($key === $saran)>{{ $label }}{{ $key === $pengaduan->status ? ' (saat ini)' : '' }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                        <fieldset class="fieldset sm:col-span-2">
                            <legend class="fieldset-legend">Catatan untuk pelanggan</legend>
                            <textarea name="catatan" rows="3" @class(['textarea w-full', 'textarea-error' => $errors->has('catatan')]) placeholder="Contoh: Tim lapangan akan datang besok pukul 08.00." required>{{ old('catatan') }}</textarea>
                            @error('catatan')<p class="label text-error">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="card-actions mt-2 justify-end">
                        <button class="btn btn-primary"><x-icon name="check" class="size-4" /> Simpan Tindak Lanjut</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            {{-- Pelapor --}}
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="font-semibold">Pelapor</h2>
                    <div class="mt-2 flex items-center gap-3">
                        <div class="avatar avatar-placeholder">
                            <div class="w-11 rounded-full bg-primary/15 text-primary"><span class="font-bold">{{ $pel->inisial }}</span></div>
                        </div>
                        <div>
                            <p class="font-semibold">{{ $pel->name }}</p>
                            <p class="font-mono text-xs text-base-content/60">{{ $pel->no_pelanggan }}</p>
                        </div>
                    </div>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li class="flex gap-2"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-base-content/50" /> {{ $pel->alamat ?? '–' }}</li>
                        <li class="flex gap-2"><x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-base-content/50" /> {{ $pel->no_hp ?? '–' }}</li>
                        @if ($pel->email)<li class="flex gap-2"><x-icon name="envelope" class="mt-0.5 size-4 shrink-0 text-base-content/50" /> {{ $pel->email }}</li>@endif
                    </ul>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @if ($wa)
                            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline btn-success"><x-icon name="chat-bubble-left-right" class="size-4" /> WhatsApp</a>
                        @endif
                        <a href="{{ route('admin.pengaduan.index', ['pelanggan' => $pel->id]) }}" class="btn btn-sm btn-ghost">Pengaduan lainnya</a>
                    </div>
                </div>
            </div>

            {{-- Riwayat --}}
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="mb-4 font-semibold">Riwayat penanganan</h2>
                    <x-status-timeline :riwayat="$pengaduan->tanggapan" />
                </div>
            </div>
        </div>
    </div>

    <dialog id="modalHapus" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Hapus pengaduan ini?</h3>
            <p class="py-3 text-sm text-base-content/70">Pengaduan <span class="font-mono font-semibold">{{ $pengaduan->kode }}</span> beserta foto dan riwayatnya akan dihapus permanen.</p>
            <div class="modal-action">
                <form method="dialog"><button class="btn btn-ghost">Batal</button></form>
                <form method="POST" action="{{ route('admin.pengaduan.destroy', $pengaduan) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-error">Ya, hapus</button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>tutup</button></form>
    </dialog>
</x-layouts.app>
