<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PelangganRequest;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PelangganController extends Controller
{
    public function index(Request $request): View
    {
        $pelanggan = User::pelanggan()
            ->withCount('pengaduan')
            ->when($request->q, fn (Builder $q, $cari) => $q->where(fn (Builder $w) => $w
                ->where('name', 'like', "%{$cari}%")
                ->orWhere('no_pelanggan', 'like', "%{$cari}%")
                ->orWhere('alamat', 'like', "%{$cari}%")))
            ->when($request->status, fn (Builder $q, $s) => $q->where('is_active', $s === 'aktif'))
            ->orderBy('no_pelanggan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }

    public function create(): View
    {
        return view('admin.pelanggan.form', ['pelanggan' => null]);
    }

    public function store(PelangganRequest $request): RedirectResponse
    {
        $pelanggan = User::create($request->dataPelanggan() + ['role' => User::ROLE_PELANGGAN]);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', "Pelanggan {$pelanggan->name} ({$pelanggan->no_pelanggan}) berhasil ditambahkan.");
    }

    public function edit(User $pelanggan): View
    {
        abort_unless($pelanggan->isPelanggan(), 404);

        return view('admin.pelanggan.form', compact('pelanggan'));
    }

    public function update(PelangganRequest $request, User $pelanggan): RedirectResponse
    {
        abort_unless($pelanggan->isPelanggan(), 404);

        $pelanggan->update($request->dataPelanggan());

        return redirect()->route('admin.pelanggan.index')
            ->with('success', "Data {$pelanggan->name} berhasil diperbarui.");
    }

    public function destroy(User $pelanggan): RedirectResponse
    {
        abort_unless($pelanggan->isPelanggan(), 404);

        // Hapus file foto milik pengaduan pelanggan ini sebelum datanya ikut terhapus (cascade).
        $pelanggan->pengaduan()->whereNotNull('foto')->pluck('foto')
            ->each(fn ($path) => Storage::disk(Pengaduan::DISK_FOTO)->delete($path));
        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', "Pelanggan {$pelanggan->name} telah dihapus.");
    }
}
