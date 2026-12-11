{{-- Satu view untuk tambah & edit pelanggan. $pelanggan = null saat tambah. --}}
@php $edit = (bool) $pelanggan; @endphp
<x-layouts.app :title="$edit ? 'Edit Pelanggan' : 'Tambah Pelanggan'">
    <x-page-header :title="$edit ? 'Edit Pelanggan' : 'Tambah Pelanggan'" :subtitle="$edit ? 'Perbarui data sambungan dan akun pelanggan.' : 'Buat akun agar pelanggan dapat mengirim pengaduan secara online.'" :back="route('admin.pelanggan.index')" />

    <form method="POST" action="{{ $edit ? route('admin.pelanggan.update', $pelanggan) : route('admin.pelanggan.store') }}" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="card border border-base-300 bg-base-100 xl:col-span-2">
            <div class="card-body">
                <h2 class="font-semibold">Data pelanggan</h2>
                <div class="grid gap-x-4 sm:grid-cols-2">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">No. Pelanggan <span class="text-error">*</span></legend>
                        <input type="text" name="no_pelanggan" value="{{ old('no_pelanggan', $pelanggan?->no_pelanggan) }}" @class(['input w-full font-mono uppercase', 'input-error' => $errors->has('no_pelanggan')]) placeholder="PA-0000" required>
                        @error('no_pelanggan')<p class="label text-error">{{ $message }}</p>@else<p class="label">Dipakai pelanggan untuk masuk.</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Nama lengkap <span class="text-error">*</span></legend>
                        <input type="text" name="name" value="{{ old('name', $pelanggan?->name) }}" @class(['input w-full', 'input-error' => $errors->has('name')]) required>
                        @error('name')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">No. HP / WhatsApp <span class="text-error">*</span></legend>
                        <input type="tel" name="no_hp" value="{{ old('no_hp', $pelanggan?->no_hp) }}" @class(['input w-full', 'input-error' => $errors->has('no_hp')]) placeholder="08xx-xxxx-xxxx" required>
                        @error('no_hp')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Email <span class="font-normal text-base-content/50">(opsional)</span></legend>
                        <input type="email" name="email" value="{{ old('email', $pelanggan?->email) }}" @class(['input w-full', 'input-error' => $errors->has('email')])>
                        @error('email')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset sm:col-span-2">
                        <legend class="fieldset-legend">Alamat sambungan <span class="text-error">*</span></legend>
                        <textarea name="alamat" rows="2" @class(['textarea w-full', 'textarea-error' => $errors->has('alamat')]) required>{{ old('alamat', $pelanggan?->alamat) }}</textarea>
                        @error('alamat')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card border border-base-300 bg-base-100">
                <div class="card-body">
                    <h2 class="font-semibold">Akun</h2>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Kata sandi {{ $edit ? 'baru' : '' }} @unless ($edit)<span class="text-error">*</span>@endunless</legend>
                        <input type="text" name="password" @class(['input w-full font-mono', 'input-error' => $errors->has('password')]) placeholder="{{ $edit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" autocomplete="off" @required(! $edit)>
                        @error('password')<p class="label text-error">{{ $message }}</p>@else<p class="label">{{ $edit ? 'Isi untuk mengatur ulang kata sandi pelanggan.' : 'Berikan kata sandi ini kepada pelanggan.' }}</p>@enderror
                    </fieldset>
                    <label class="mt-2 flex cursor-pointer items-center justify-between rounded-box border border-base-300 p-3">
                        <span>
                            <span class="block text-sm font-medium">Akun aktif</span>
                            <span class="block text-xs text-base-content/60">Nonaktif = tidak bisa masuk</span>
                        </span>
                        <input type="hidden" name="aktif" value="0">
                        <input type="checkbox" name="aktif" value="1" class="toggle toggle-primary" @checked(old('aktif', $pelanggan?->is_active ?? true))>
                    </label>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-ghost flex-1">Batal</a>
                <button class="btn btn-primary flex-1">{{ $edit ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}</button>
            </div>
        </div>
    </form>
</x-layouts.app>
