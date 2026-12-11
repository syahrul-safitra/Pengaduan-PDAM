<x-layouts.app title="Data Pelanggan">
    <x-page-header title="Data Pelanggan" subtitle="Akun pelanggan dibuat oleh admin. Pelanggan masuk dengan nomor pelanggan.">
        <x-slot:actions>
            <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary"><x-icon name="plus" class="size-4" /> Tambah Pelanggan</a>
        </x-slot:actions>
    </x-page-header>

    <div class="card border border-base-300 bg-base-100">
        <form class="flex flex-col gap-3 border-b border-base-300 p-4 sm:flex-row sm:items-center">
            <label class="input w-full sm:max-w-sm">
                <x-icon name="magnifying-glass" class="size-4 opacity-50" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, no. pelanggan, atau alamat…">
            </label>
            <select name="status" class="select w-full sm:w-44" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button class="btn btn-outline sm:ms-auto"><x-icon name="funnel" class="size-4" /> Cari</button>
        </form>
        <div class="overflow-x-auto">
            <table class="table">
                <thead>
                    <tr><th>No. Pelanggan</th><th>Nama</th><th>Alamat</th><th>Kontak</th><th class="text-center">Pengaduan</th><th>Status</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan as $u)
                        <tr class="hover:bg-base-200/60">
                            <td class="font-mono text-sm">{{ $u->no_pelanggan }}</td>
                            <td class="font-medium">{{ $u->name }}</td>
                            <td class="max-w-56 text-sm text-base-content/70">{{ $u->alamat }}</td>
                            <td class="text-sm">
                                {{ $u->no_hp }}
                                @if ($u->email)<br><span class="text-xs text-base-content/50">{{ $u->email }}</span>@endif
                            </td>
                            <td class="text-center">
                                @if ($u->pengaduan_count)
                                    <a href="{{ route('admin.pengaduan.index', ['pelanggan' => $u->id]) }}" class="link link-primary">{{ $u->pengaduan_count }}</a>
                                @else
                                    0
                                @endif
                            </td>
                            <td>
                                <span @class(['badge badge-soft badge-sm', 'badge-success' => $u->is_active, 'badge-ghost' => ! $u->is_active])>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="text-right">
                                <div class="dropdown dropdown-end">
                                    <button type="button" tabindex="0" class="btn btn-ghost btn-sm btn-square" aria-label="Aksi"><x-icon name="ellipsis-vertical" /></button>
                                    <ul tabindex="0" class="menu dropdown-content z-10 w-48 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg">
                                        <li><a href="{{ route('admin.pelanggan.edit', $u) }}"><x-icon name="pencil-square" class="size-4" /> Edit / reset sandi</a></li>
                                        <li><a href="{{ route('admin.pengaduan.index', ['pelanggan' => $u->id]) }}"><x-icon name="clipboard-document-list" class="size-4" /> Lihat pengaduan</a></li>
                                        <li>
                                            <button type="button" class="text-error" onclick="hapusPelanggan('{{ route('admin.pelanggan.destroy', $u) }}', @js($u->name))">
                                                <x-icon name="trash" class="size-4" /> Hapus
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-12 text-center text-base-content/50">Tidak ada pelanggan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <x-pagination-bar :paginator="$pelanggan" satuan="pelanggan" class="border-t border-base-300 p-4" />
    </div>

    <dialog id="modalHapus" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Hapus <span data-nama></span>?</h3>
            <p class="py-3 text-sm text-base-content/70">Akun dan seluruh pengaduan milik pelanggan ini akan ikut terhapus permanen. Pertimbangkan untuk menonaktifkan akun saja melalui menu Edit.</p>
            <div class="modal-action">
                <form method="dialog"><button class="btn btn-ghost">Batal</button></form>
                <form method="POST" data-form-hapus>
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-error">Ya, hapus</button>
                </form>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>tutup</button></form>
    </dialog>
    <script>
        function hapusPelanggan(url, nama) {
            const modal = document.getElementById('modalHapus');
            modal.querySelector('[data-form-hapus]').action = url;
            modal.querySelector('[data-nama]').textContent = nama;
            modal.showModal();
        }
    </script>
</x-layouts.app>
