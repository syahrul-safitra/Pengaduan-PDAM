<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.laporan.index', $this->data($request));
    }

    /** Versi cetak lewat browser (Ctrl+P). */
    public function cetak(Request $request): View
    {
        return view('admin.laporan.cetak', $this->data($request));
    }

    /**
     * Laporan PDF memakai barryvdh/laravel-dompdf.
     * ?unduh=1 → langsung terunduh; tanpa parameter → dibuka di tab browser.
     */
    public function pdf(Request $request): Response
    {
        $data = $this->data($request);
        $data['dicetakOleh'] = $request->user()->name;

        $namaFile = sprintf('Laporan-Pengaduan-PDAM-%s-sd-%s.pdf', $data['filter']['dari'], $data['filter']['sampai']);

        $pdf = Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false]);

        return $request->boolean('unduh') ? $pdf->download($namaFile) : $pdf->stream($namaFile);
    }

    /** Data laporan bersama untuk halaman laporan, cetak, dan PDF. */
    private function data(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'status' => ['nullable', Rule::in(array_keys(Pengaduan::STATUS))],
            'kategori' => ['nullable', Rule::in(array_keys(Pengaduan::KATEGORI))],
        ]);

        $filter = [
            'dari' => $request->input('dari', now()->startOfMonth()->toDateString()),
            'sampai' => $request->input('sampai', now()->toDateString()),
            'status' => $request->input('status'),
            'kategori' => $request->input('kategori'),
        ];

        $pengaduan = Pengaduan::with('pelanggan')->filter($filter)->oldest()->get();

        return [
            'filter' => $filter,
            'pengaduan' => $pengaduan,
            'rekap' => $pengaduan->countBy('status'),
            'rekapKategori' => $pengaduan->countBy('kategori'),
            'periode' => Carbon::parse($filter['dari'])->translatedFormat('d F Y').' s.d. '.Carbon::parse($filter['sampai'])->translatedFormat('d F Y'),
        ];
    }
}
