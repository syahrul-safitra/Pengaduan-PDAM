{{-- Form profil bersama untuk pelanggan & admin. Variabel: $user --}}
@php $role = $user->role; @endphp
<div class="grid gap-6 xl:grid-cols-3">
    <div class="card h-fit border border-base-300 bg-base-100">
        <div class="card-body items-center text-center">
            <div class="avatar avatar-placeholder">
                <div class="w-20 rounded-full bg-primary/15 text-primary">
                    <span class="text-2xl font-bold">{{ $user->inisial }}</span>
                </div>
            </div>
            <h2 class="mt-3 text-lg font-bold">{{ $user->name }}</h2>
            <span class="badge badge-soft {{ $user->isAdmin() ? 'badge-secondary' : 'badge-primary' }}">{{ $user->isAdmin() ? 'Administrator' : 'Pelanggan' }}</span>
            <dl class="mt-4 w-full space-y-2 text-left text-sm">
                @if ($user->isPelanggan())
                    <div class="flex justify-between"><dt class="text-base-content/60">No. Pelanggan</dt><dd class="font-mono font-medium">{{ $user->no_pelanggan }}</dd></div>
                    <div class="flex justify-between"><dt class="text-base-content/60">Total pengaduan</dt><dd class="font-medium">{{ $user->pengaduan()->count() }}</dd></div>
                @endif
                <div class="flex justify-between"><dt class="text-base-content/60">Terdaftar</dt><dd class="font-medium">{{ $user->created_at->translatedFormat('d M Y') }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="space-y-6 xl:col-span-2">
        <form method="POST" action="{{ route($role.'.profil.update') }}" class="card border border-base-300 bg-base-100">
            @csrf
            @method('PUT')
            <div class="card-body">
                <h2 class="font-semibold">Data diri</h2>
                <div class="grid gap-x-4 sm:grid-cols-2">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Nama lengkap</legend>
                        @if ($user->isAdmin())
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" @class(['input w-full', 'input-error' => $errors->has('name')]) required>
                            @error('name')<p class="label text-error">{{ $message }}</p>@enderror
                        @else
                            <input type="text" class="input w-full" value="{{ $user->name }}" disabled>
                        @endif
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Email @if ($user->isPelanggan())<span class="font-normal text-base-content/50">(opsional)</span>@endif</legend>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" @class(['input w-full', 'input-error' => $errors->has('email')]) @required($user->isAdmin())>
                        @error('email')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    @if ($user->isPelanggan())
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">No. HP / WhatsApp</legend>
                            <input type="tel" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" @class(['input w-full', 'input-error' => $errors->has('no_hp')]) required>
                            @error('no_hp')<p class="label text-error">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend">No. Pelanggan</legend>
                            <input type="text" class="input w-full font-mono" value="{{ $user->no_pelanggan }}" disabled>
                        </fieldset>
                        <fieldset class="fieldset sm:col-span-2">
                            <legend class="fieldset-legend">Alamat sambungan</legend>
                            <input type="text" class="input w-full" value="{{ $user->alamat }}" disabled>
                            <p class="label">Nama, nomor pelanggan, dan alamat hanya dapat diubah oleh petugas PDAM.</p>
                        </fieldset>
                    @endif
                </div>
                <div class="card-actions mt-2 justify-end">
                    <button class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>

        <form method="POST" action="{{ route($role.'.profil.password') }}" class="card border border-base-300 bg-base-100">
            @csrf
            @method('PUT')
            <div class="card-body">
                <h2 class="font-semibold">Ubah kata sandi</h2>
                <div class="grid gap-x-4 sm:grid-cols-3">
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Kata sandi lama</legend>
                        <input type="password" name="current_password" @class(['input w-full', 'input-error' => $errors->password->has('current_password')]) autocomplete="current-password" required>
                        @error('current_password', 'password')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Kata sandi baru</legend>
                        <input type="password" name="password" @class(['input w-full', 'input-error' => $errors->password->has('password')]) placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                        @error('password', 'password')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Ulangi kata sandi baru</legend>
                        <input type="password" name="password_confirmation" class="input w-full" autocomplete="new-password" required>
                    </fieldset>
                </div>
                <div class="card-actions mt-2 justify-end">
                    <button class="btn btn-outline btn-primary">Perbarui Kata Sandi</button>
                </div>
            </div>
        </form>
    </div>
</div>
