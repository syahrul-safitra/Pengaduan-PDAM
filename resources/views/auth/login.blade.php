<x-layouts.base title="Masuk" class="bg-base-100">
    <div class="grid min-h-screen lg:grid-cols-2">
        {{-- Panel kiri --}}
        <div class="relative hidden overflow-hidden bg-primary p-12 text-primary-content lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-24 -top-24 size-96 rounded-full bg-accent/25 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-20 size-96 rounded-full bg-secondary/30 blur-3xl"></div>

            <a href="{{ route('beranda') }}" class="relative flex items-center gap-3">
                <x-logo class="size-10 bg-base-100! text-primary!" />
                <span class="leading-tight">
                    <span class="block font-bold">PDAM Desa Pulau Aro</span>
                    <span class="block text-sm opacity-80">Layanan Pengaduan Pelanggan</span>
                </span>
            </a>

            <div class="relative">
                <h1 class="text-4xl font-extrabold leading-tight">Satu tempat untuk melaporkan dan memantau keluhan air Anda.</h1>
                <ul class="mt-8 space-y-3 opacity-90">
                    <li class="flex items-center gap-3"><x-icon name="photo" /> Lampirkan foto sebagai bukti</li>
                    <li class="flex items-center gap-3"><x-icon name="arrow-path" /> Pantau status penanganan secara langsung</li>
                    <li class="flex items-center gap-3"><x-icon name="clipboard-document-list" /> Riwayat pengaduan tersimpan rapi</li>
                </ul>
            </div>

            <p class="relative text-sm opacity-70">Desa Pulau Aro, Kec. Palawan, Kab. Sarolangun</p>
        </div>

        {{-- Form --}}
        <div class="flex items-center justify-center px-4 py-12">
            <div class="w-full max-w-sm">
                <a href="{{ route('beranda') }}" class="mb-8 flex items-center gap-2.5 lg:hidden">
                    <x-logo />
                    <span class="font-bold">PDAM Desa Pulau Aro</span>
                </a>

                <h2 class="text-2xl font-bold tracking-tight">Masuk ke akun Anda</h2>
                <p class="mt-1 text-sm text-base-content/60">Gunakan nomor pelanggan atau email yang terdaftar.</p>

                @if (session('success'))
                    <div role="alert" class="alert alert-success alert-soft mt-6 text-sm">
                        <x-icon name="check-circle" class="size-5" /><span>{{ session('success') }}</span>
                    </div>
                @endif
                @error('login')
                    <div role="alert" class="alert alert-error alert-soft mt-6 text-sm">
                        <x-icon name="x-circle" class="size-5" /><span>{{ $message }}</span>
                    </div>
                @enderror

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">No. Pelanggan / Email</legend>
                        <label @class(['input w-full', 'input-error' => $errors->has('login')])>
                            <x-icon name="identification" class="size-4 opacity-50" />
                            <input type="text" name="login" value="{{ old('login') }}" placeholder="PA-0012 atau email@contoh.com" required autofocus autocomplete="username">
                        </label>
                    </fieldset>
                    <fieldset class="fieldset">
                        <legend class="fieldset-legend">Kata Sandi</legend>
                        <label @class(['input w-full', 'input-error' => $errors->has('password')])>
                            <x-icon name="key" class="size-4 opacity-50" />
                            <input type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
                        </label>
                        @error('password')<p class="label text-error">{{ $message }}</p>@enderror
                    </fieldset>
                    {{-- <div class="flex items-center justify-between text-sm">
                        <label class="flex cursor-pointer items-center gap-2">
                            <input type="checkbox" name="remember" value="1" class="checkbox checkbox-primary checkbox-sm" @checked(old('remember'))> Ingat saya
                        </label>
                        <span class="tooltip tooltip-left" data-tip="Hubungi petugas PDAM untuk mengatur ulang kata sandi">
                            <span class="link link-hover text-primary">Lupa kata sandi?</span>
                        </span>
                    </div> --}}
                    <button class="btn btn-primary w-full">Masuk</button>
                </form>

                <p class="mt-6 text-center text-sm text-base-content/60">
                    Belum punya akun? Silakan datang ke kantor PDAM dengan membawa nomor pelanggan.
                </p>

            </div>
        </div>
    </div>
</x-layouts.base>
