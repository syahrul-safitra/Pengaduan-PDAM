@php $kategori = \App\Models\Pengaduan::KATEGORI; @endphp
<x-layouts.app title="Buat Pengaduan">
    <x-page-header title="Buat Pengaduan" subtitle="Jelaskan masalah yang Anda alami selengkap mungkin." :back="route('pelanggan.dashboard')" />

    <form action="{{ route('pelanggan.pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf
        <div class="space-y-6 xl:col-span-2">
            {{-- 1. Jenis pengaduan --}}
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="flex items-center gap-2 font-semibold"><span class="badge badge-primary badge-sm">1</span> Jenis pengaduan</h2>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($kategori as $key => $label)
                            <label class="flex cursor-pointer items-center gap-3 rounded-box border border-base-300 p-3 transition hover:border-primary/50 has-checked:border-primary has-checked:bg-primary/5 has-checked:ring-1 has-checked:ring-primary">
                                <input type="radio" name="kategori" value="{{ $key }}" class="sr-only" @checked(old('kategori', 'aliran') === $key) required>
                                <x-kategori-icon :kategori="$key" />
                                <span class="text-sm font-medium">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- 2. Detail --}}
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="flex items-center gap-2 font-semibold"><span class="badge badge-primary badge-sm">2</span> Detail masalah</h2>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Judul pengaduan <span class="text-error">*</span></legend>
                        <input type="text" name="judul" value="{{ old('judul') }}" @class(['input w-full', 'input-error' => $errors->has('judul')]) placeholder="Contoh: Air tidak mengalir sejak pagi" maxlength="100" required>
                        @error('judul')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Uraian <span class="text-error">*</span></legend>
                        <textarea name="deskripsi" rows="5" @class(['textarea w-full', 'textarea-error' => $errors->has('deskripsi')]) placeholder="Kapan mulai terjadi, seberapa parah, apakah tetangga juga mengalami, dll." minlength="5" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<p class="label text-error">{{ $message }}</p>@else<p class="label">Minimal 20 karakter.</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Lokasi kejadian <span class="text-error">*</span></legend>
                        <label @class(['input w-full', 'input-error' => $errors->has('lokasi')])>
                            <x-icon name="map-pin" class="size-4 opacity-50" />
                            <input type="text" name="lokasi" value="{{ old('lokasi', $user->alamat) }}" required>
                        </label>
                        @error('lokasi')<p class="label text-error">{{ $message }}</p>@enderror
                        <p class="label">Otomatis diisi alamat Anda. Ubah jika lokasi masalah berbeda, tambahkan patokan terdekat.</p>
                    </fieldset>
                </div>
            </div>

            {{-- 3. Foto --}}
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="flex items-center gap-2 font-semibold"><span class="badge badge-primary badge-sm">3</span> Foto bukti <span class="text-sm font-normal text-base-content/50">(disarankan)</span></h2>
                    <label for="foto" class="mt-3 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-box border-2 border-dashed border-base-300 bg-base-200/50 px-6 py-10 text-center transition hover:border-primary/60 hover:bg-primary/5" data-foto-dropzone>
                        <span class="grid size-12 place-items-center rounded-full bg-primary/10 text-primary"><x-icon name="arrow-up-tray" /></span>
                        <span class="font-medium">Klik untuk memilih foto</span>
                        <span class="text-xs text-base-content/60">JPG atau PNG, maksimal 2 MB</span>
                    </label>
                    <input id="foto" type="file" name="foto" accept="image/jpeg,image/png" class="hidden" data-foto-input>
                    @error('foto')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
                    <div class="relative mt-3 hidden" data-foto-preview>
                        <img src="" alt="Pratinjau foto" class="max-h-72 w-full rounded-box object-cover">
                        <button type="button" class="btn btn-circle btn-sm absolute right-3 top-3" data-foto-hapus aria-label="Hapus foto"><x-icon name="x-mark" class="size-4" /></button>
                        <p class="mt-2 text-xs text-base-content/60" data-foto-nama></p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan & kirim --}}
        <div class="space-y-6">
            <div class="card border border-base-300 bg-base-100 xl:sticky xl:top-24">
                <div class="card-body">
                    <h2 class="font-semibold">Data pelapor</h2>
                    <dl class="mt-2 space-y-3 text-sm">
                        <div><dt class="text-base-content/60">Nama</dt><dd class="font-medium">{{ $user->name }}</dd></div>
                        <div><dt class="text-base-content/60">No. Pelanggan</dt><dd class="font-mono font-medium">{{ $user->no_pelanggan }}</dd></div>
                        <div><dt class="text-base-content/60">No. HP</dt><dd class="font-medium">{{ $user->no_hp ?? '–' }}</dd></div>
                    </dl>
                    <p class="mt-2 text-xs text-base-content/50">Data diambil dari akun Anda. Ubah di halaman Profil jika tidak sesuai.</p>
                    <div class="divider my-2"></div>
                    <label class="flex cursor-pointer gap-3 text-sm">
                        <input type="checkbox" name="pernyataan" value="1" class="checkbox checkbox-primary checkbox-sm mt-0.5" @checked(old('pernyataan')) required>
                        <span>Saya menyatakan informasi yang saya sampaikan benar.</span>
                    </label>
                    <button class="btn btn-primary mt-4 w-full"><x-icon name="paper-airplane" class="size-4" /> Kirim Pengaduan</button>
                    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-ghost w-full">Batal</a>
                </div>
            </div>
        </div>
    </form>
</x-layouts.app>
