<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengaduanRequest;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $pengaduan = $user->pengaduan()
            ->filter($request->only('q', 'status'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.pengaduan.index', compact('pengaduan'));
    }

    public function create(Request $request): View
    {
        return view('pelanggan.pengaduan.create', ['user' => $request->user()]);
    }

    public function store(StorePengaduanRequest $request): RedirectResponse
    {

        $data = $request->safe()->except('foto', 'pernyataan');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pengaduan', Pengaduan::DISK_FOTO);
        }

        $pengaduan = DB::transaction(function () use ($request, $data) {
            $pengaduan = $request->user()->pengaduan()->create($data + [
                'kode' => Pengaduan::buatKode(),
                'status' => 'menunggu',
            ]);

            $pengaduan->tanggapan()->create([
                'status' => 'menunggu',
                'catatan' => 'Pengaduan diterima dan menunggu verifikasi petugas.',
            ]);

            return $pengaduan;
        });

        return redirect()
            ->route('pelanggan.pengaduan.show', $pengaduan)
            ->with('pengaduan_baru', $pengaduan->kode);
    }

    public function show(Request $request, Pengaduan $pengaduan): View
    {
        // Pelanggan hanya boleh melihat pengaduan miliknya sendiri.
        abort_unless($pengaduan->user_id === $request->user()->id, 404);

        $pengaduan->load('tanggapan.petugas');

        return view('pelanggan.pengaduan.show', compact('pengaduan'));
    }
}
