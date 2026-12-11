<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        // Rata-rata lama penyelesaian (hari) dari pengaduan berstatus selesai.
        $durasi = Tanggapan::query()
            ->where('tanggapan.status', 'selesai')
            ->join('pengaduan', 'pengaduan.id', '=', 'tanggapan.pengaduan_id')
            ->get(['tanggapan.created_at as selesai_pada', 'pengaduan.created_at as dibuat_pada'])
            ->map(fn ($r) => \Carbon\Carbon::parse($r->dibuat_pada)->diffInHours(\Carbon\Carbon::parse($r->selesai_pada)) / 24);

        return view('beranda', [
            'total' => Pengaduan::count(),
            'selesai' => Pengaduan::where('status', 'selesai')->count(),
            'rataHari' => $durasi->isEmpty() ? null : round($durasi->avg(), 1),
        ]);
    }

    /** Lacak status pengaduan memakai kode, tanpa login. */
    public function cekStatus(Request $request): View
    {
        $kode = trim((string) $request->query('kode')) ?: null;

        $pengaduan = $kode
            ? Pengaduan::with('tanggapan.petugas')->where('kode', strtoupper($kode))->first()
            : null;

        return view('cek-status', compact('kode', 'pengaduan'));
    }
}
