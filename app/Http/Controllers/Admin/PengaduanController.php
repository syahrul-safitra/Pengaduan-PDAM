<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTanggapanRequest;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->only('q', 'status', 'kategori', 'dari', 'sampai', 'pelanggan');

        $pengaduan = Pengaduan::with('pelanggan')
            ->filter($filter)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Jumlah per status untuk tab (mengikuti filter selain status).
        $jumlah = Pengaduan::filter(array_merge($filter, ['status' => null]))
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $pelanggan = $request->filled('pelanggan') ? User::find($request->pelanggan) : null;

        return view('admin.pengaduan.index', compact('pengaduan', 'jumlah', 'pelanggan'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load('pelanggan', 'tanggapan.petugas');

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /** Simpan tindak lanjut: ubah status + catatan untuk pelanggan. */
    public function tanggapan(StoreTanggapanRequest $request, Pengaduan $pengaduan): RedirectResponse
    {
        DB::transaction(function () use ($request, $pengaduan) {
            $pengaduan->tanggapan()->create($request->validated() + ['user_id' => $request->user()->id]);
            $pengaduan->update(['status' => $request->validated('status')]);
        });

        return back()->with('success', 'Tindak lanjut disimpan. Status: '.Pengaduan::STATUS[$request->validated('status')].'.');
    }

    public function destroy(Pengaduan $pengaduan): RedirectResponse
    {
        if ($pengaduan->foto) {
            Storage::disk(Pengaduan::DISK_FOTO)->delete($pengaduan->foto);
        }
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan.index')->with('success', "Pengaduan {$pengaduan->kode} telah dihapus.");
    }
}
