<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $jumlah = Pengaduan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        // Grafik 6 bulan terakhir (dihitung di PHP agar sama di MySQL & SQLite).
        $awal = now()->startOfMonth()->subMonths(5);
        $perBulan = Pengaduan::where('created_at', '>=', $awal)->pluck('created_at')
            ->countBy(fn ($tgl) => $tgl->format('Y-m'));
        $bulanan = collect(range(0, 5))->mapWithKeys(function ($i) use ($awal, $perBulan) {
            $bulan = $awal->copy()->addMonths($i);

            return [$bulan->translatedFormat('M') => $perBulan[$bulan->format('Y-m')] ?? 0];
        });

        $kategori = Pengaduan::selectRaw('kategori, count(*) as total')->groupBy('kategori')->pluck('total', 'kategori');

        return view('admin.dashboard', [
            'jumlah' => $jumlah,
            'totalPelanggan' => User::pelanggan()->count(),
            'bulanan' => $bulanan,
            'periode' => $awal->translatedFormat('F').' – '.now()->translatedFormat('F Y'),
            'kategori' => collect(Pengaduan::KATEGORI)->map(fn ($label, $key) => $kategori[$key] ?? 0)->sortDesc(),
            'perluTindakan' => Pengaduan::with('pelanggan')
                ->whereIn('status', Pengaduan::STATUS_AKTIF)
                ->oldest()->take(8)->get(),
        ]);
    }
}
