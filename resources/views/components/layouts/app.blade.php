{{-- Layout dasbor untuk Admin dan Pelanggan; menu mengikuti peran pengguna yang login. --}}
@props(['title' => null])
@php
    $user = auth()->user();
    $role = $user->role;

    $menu = $role === 'admin'
        ? [
            ['Utama', [
                ['Dashboard', 'admin.dashboard', 'squares-2x2', 'admin.dashboard'],
                ['Data Pengaduan', 'admin.pengaduan.index', 'clipboard-document-list', 'admin.pengaduan.*', $jumlahMenunggu ?? 0],
                ['Data Pelanggan', 'admin.pelanggan.index', 'user-group', 'admin.pelanggan.*'],
                ['Laporan', 'admin.laporan.index', 'document-chart-bar', 'admin.laporan.*'],
            ]],
            ['Akun', [
                ['Profil Saya', 'admin.profil', 'user-circle', 'admin.profil'],
            ]],
        ]
        : [
            ['Utama', [
                ['Dashboard', 'pelanggan.dashboard', 'squares-2x2', 'pelanggan.dashboard'],
                ['Buat Pengaduan', 'pelanggan.pengaduan.create', 'document-plus', 'pelanggan.pengaduan.create'],
                ['Riwayat Pengaduan', 'pelanggan.pengaduan.index', 'clipboard-document-list', ['pelanggan.pengaduan.index', 'pelanggan.pengaduan.show']],
            ]],
            ['Akun', [
                ['Profil Saya', 'pelanggan.profil', 'user-circle', 'pelanggan.profil'],
            ]],
        ];
@endphp
<x-layouts.base :title="$title">
    <div class="drawer lg:drawer-open">
        <input id="sidebar" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content flex min-h-screen flex-col">
            {{-- Topbar --}}
            <header class="sticky top-0 z-20 border-b border-base-300 bg-base-100/90 backdrop-blur">
                <div class="navbar gap-2 px-4 lg:px-8">
                    <label for="sidebar" class="btn btn-ghost btn-square btn-sm lg:hidden" aria-label="Buka menu">
                        <x-icon name="bars-3" />
                    </label>
                    <div class="flex-1">
                        <span class="badge badge-soft {{ $role === 'admin' ? 'badge-secondary' : 'badge-primary' }} hidden sm:inline-flex">
                            {{ $role === 'admin' ? 'Panel Admin' : 'Area Pelanggan' }}
                        </span>
                    </div>
                    @if ($role === 'pelanggan')
                        <a href="{{ route('pelanggan.pengaduan.create') }}" class="btn btn-primary btn-sm hidden sm:inline-flex">
                            <x-icon name="plus" class="size-4" /> Pengaduan Baru
                        </a>
                    @endif
                    <div class="dropdown dropdown-end">
                        <div tabindex="0" role="button" class="btn btn-ghost btn-sm h-auto gap-2 py-1.5 ps-1.5">
                            <div class="avatar avatar-placeholder">
                                <div class="w-8 rounded-full bg-primary/15 text-primary">
                                    <span class="text-xs font-bold">{{ $user->inisial }}</span>
                                </div>
                            </div>
                            <span class="hidden text-left leading-tight md:block">
                                <span class="block text-sm font-semibold">{{ $user->name }}</span>
                                <span class="block text-xs font-normal text-base-content/60">{{ $user->isAdmin() ? 'Administrator' : 'No. Pelanggan '.$user->no_pelanggan }}</span>
                            </span>
                        </div>
                        <ul tabindex="0" class="menu dropdown-content z-30 mt-2 w-52 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg">
                            <li><a href="{{ route($role.'.profil') }}"><x-icon name="user-circle" class="size-4" /> Profil Saya</a></li>
                            <li class="mt-1 border-t border-base-300 pt-1">
                                <button type="submit" form="form-logout" class="text-error hover:bg-error/10"><x-icon name="arrow-right-start-on-rectangle" class="size-4" /> Keluar</button>
                            </li>
                        </ul>
                        {{-- Form logout di luar menu agar tombol "Keluar" tetap bergaya item menu --}}
                        <form id="form-logout" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 lg:px-8 lg:py-8">
                @if (session('success'))
                    <div role="alert" class="alert alert-success alert-soft mb-6">
                        <x-icon name="check-circle" /> <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div role="alert" class="alert alert-error alert-soft mb-6">
                        <x-icon name="exclamation-triangle" />
                        <div>
                            <p class="font-semibold">Periksa kembali isian Anda:</p>
                            <ul class="list-inside list-disc text-sm">
                                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                {{ $slot }}
            </main>

            <footer class="px-4 pb-6 text-xs text-base-content/50 lg:px-8">© {{ date('Y') }} PDAM Desa Pulau Aro</footer>
        </div>

        {{-- Sidebar --}}
        <div class="drawer-side z-30">
            <label for="sidebar" aria-label="Tutup menu" class="drawer-overlay"></label>
            <aside class="flex min-h-full w-68 flex-col border-e border-base-300 bg-base-100">
                <a href="{{ route($role.'.dashboard') }}" class="flex items-center gap-2.5 px-5 py-4">
                    <x-logo />
                    <span class="leading-tight">
                        <span class="block text-sm font-bold">PDAM Pulau Aro</span>
                        <span class="block text-xs text-base-content/60">Sistem Pengaduan</span>
                    </span>
                </a>

                <nav class="flex-1 px-3 py-2">
                    @foreach ($menu as [$group, $items])
                        <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-base-content/40">{{ $group }}</p>
                        <ul class="menu w-full gap-0.5 p-0">
                            @foreach ($items as $item)
                                @php $active = request()->routeIs(...(array) $item[3]); @endphp
                                <li>
                                    <a href="{{ route($item[1]) }}" @class(['menu-active bg-primary/10! text-primary! font-semibold' => $active, 'text-base-content/75' => ! $active])>
                                        <x-icon :name="$item[2]" />
                                        <span class="flex-1">{{ $item[0] }}</span>
                                        @if (! empty($item[4]))
                                            <span class="badge badge-warning badge-sm" title="Menunggu verifikasi">{{ $item[4] }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </nav>

                <div class="m-3 rounded-box bg-primary/5 p-4 text-sm">
                    <p class="flex items-center gap-2 font-semibold text-primary"><x-icon name="phone" class="size-4" /> Gangguan darurat?</p>
                    <p class="mt-1 text-xs text-base-content/60">Hubungi petugas PDAM di 0812-0000-0000 (jam kerja).</p>
                </div>
            </aside>
        </div>
    </div>
</x-layouts.base>
