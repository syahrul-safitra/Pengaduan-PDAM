<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $jumlah = $user->pengaduan()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('pelanggan.dashboard', [
            'user' => $user,
            'jumlah' => $jumlah,
            'aktif' => $user->pengaduan()->with('tanggapanTerakhir.petugas')
                ->whereIn('status', Pengaduan::STATUS_AKTIF)->latest()->first(),
            'terbaru' => $user->pengaduan()->latest()->take(5)->get(),
        ]);
    }
}
