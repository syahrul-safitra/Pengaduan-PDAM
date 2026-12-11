{{--
    Template PDF laporan pengaduan (dirender oleh DomPDF).
    Catatan: DomPDF hanya mendukung CSS 2.1 → pakai tabel, warna hex, tanpa Tailwind/flex/grid.
--}}
@php
    use App\Models\Pengaduan;

    $logo = public_path('images/logo-pdam.png');
    $logoSrc = file_exists($logo) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logo)) : null;

    $warnaStatus = [
        'menunggu' => ['#fff4d6', '#9a6700'],
        'diverifikasi' => ['#e3f0fc', '#1c5fa3'],
        'diproses' => ['#dcebfa', '#0b5394'],
        'selesai' => ['#ddf4e6', '#1e7a44'],
        'ditolak' => ['#fde4e1', '#b3261e'],
    ];
    $total = $pengaduan->count();
    $filterTambahan = collect([
        $filter['status'] ? 'Status: '.Pengaduan::STATUS[$filter['status']] : null,
        $filter['kategori'] ? 'Jenis: '.Pengaduan::KATEGORI[$filter['kategori']] : null,
    ])->filter()->join(' · ');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan Pelanggan — {{ $periode }}</title>
    <style>
        @page { margin: 34mm 15mm 20mm 15mm; }
        * { font-family: "DejaVu Sans", sans-serif; }
        body { font-size: 9pt; color: #1f2937; line-height: 1.35; }

        /* Header & footer berulang di setiap halaman */
        .header { position: fixed; top: -27mm; left: 0; right: 0; height: 18mm; }
        .footer { position: fixed; bottom: -14mm; left: 0; right: 0; height: 8mm; font-size: 7.5pt; color: #6b7280; border-top: 0.6pt solid #d1d5db; padding-top: 2mm; }
        .footer .halaman:after { content: "Halaman " counter(page) " dari " counter(pages); }

        table { border-collapse: collapse; width: 100%; }
        .kop td { vertical-align: middle; }
        .kop .nama { font-size: 12.5pt; font-weight: bold; color: #0b3d6b; letter-spacing: 0.3pt; }
        .kop .sub { font-size: 8pt; color: #4b5563; }
        .garis-kop { border-bottom: 2.2pt solid #0b5394; margin-top: 2mm; }
        .garis-kop-tipis { border-bottom: 0.6pt solid #0b5394; margin-top: 0.6mm; }

        h1 { font-size: 13pt; text-align: center; margin: 0 0 1mm; color: #111827; letter-spacing: 0.6pt; }
        .periode { text-align: center; font-size: 9pt; color: #374151; margin: 0; }
        .filter { text-align: center; font-size: 8pt; color: #6b7280; margin: 1mm 0 0; }

        .judul-bagian { font-size: 9.5pt; font-weight: bold; color: #0b3d6b; margin: 6mm 0 2mm; }

        /* Kotak ringkasan */
        .ringkasan td { width: 16.66%; text-align: center; padding: 2.5mm 1mm; border: 0.6pt solid #d1d5db; }
        .ringkasan .angka { font-size: 15pt; font-weight: bold; display: block; }
        .ringkasan .label { font-size: 7.5pt; color: #4b5563; }

        /* Tabel data */
        .data th { background: #0b5394; color: #ffffff; font-size: 8pt; font-weight: bold; text-align: left; padding: 2mm 1.8mm; border: 0.6pt solid #0b5394; }
        .data td { padding: 1.8mm; border: 0.6pt solid #d1d5db; vertical-align: top; font-size: 8.3pt; }
        .data tr:nth-child(even) td { background: #f5f8fb; }
        .data tr { page-break-inside: avoid; }
        .data thead { display: table-header-group; }
        .kecil { font-size: 7.3pt; color: #6b7280; }
        .mono { font-family: "DejaVu Sans Mono", monospace; font-size: 7.6pt; }
        .tengah { text-align: center; }
        .kanan { text-align: right; }
        .status { padding: 0.6mm 1.8mm; border-radius: 2mm; font-size: 7.3pt; font-weight: bold; white-space: nowrap; }

        .kategori td { padding: 1.6mm 1.8mm; border-bottom: 0.6pt solid #e5e7eb; }
        .bar-latar { width: 100%; height: 2.4mm; background: #e5edf5; }
        .bar { height: 2.4mm; background: #0b5394; }

        .kosong { text-align: center; padding: 8mm; color: #6b7280; font-style: italic; border: 0.6pt dashed #d1d5db; }

    </style>
</head>
<body>
    {{-- HEADER (kop) --}}
    <div class="header">
        <table class="kop">
            <tr>
                <td style="width: 15mm;">
                    @if ($logoSrc)<img src="{{ $logoSrc }}" style="width: 13mm; height: 13mm;">@endif
                </td>
                <td>
                    <div class="nama">PDAM DESA PULAU ARO</div>
                    <div class="sub">Desa Pulau Aro, Kecamatan Palawan, Kabupaten Sarolangun, Jambi</div>
                    <div class="sub">Sistem Informasi Pengaduan Pelanggan</div>
                </td>
                <td class="kanan sub" style="width: 45mm;">
                    Dicetak: {{ now()->translatedFormat('d F Y, H:i') }}<br>
                    Oleh: {{ $dicetakOleh }}
                </td>
            </tr>
        </table>
        <div class="garis-kop"></div>
        <div class="garis-kop-tipis"></div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <table>
            <tr>
                <td>Laporan Pengaduan Pelanggan · {{ $periode }}</td>
                <td class="kanan"><span class="halaman"></span></td>
            </tr>
        </table>
    </div>

    {{-- JUDUL --}}
    <h1>LAPORAN PENGADUAN PELANGGAN</h1>
    <p class="periode">Periode {{ $periode }}</p>
    @if ($filterTambahan)<p class="filter">{{ $filterTambahan }}</p>@endif

    {{-- RINGKASAN STATUS --}}
    <div class="judul-bagian">A. Ringkasan Status</div>
    <table class="ringkasan">
        <tr>
            <td style="background: #f3f4f6;">
                <span class="angka">{{ $total }}</span>
                <span class="label">Total Pengaduan</span>
            </td>
            @foreach (Pengaduan::STATUS as $key => $label)
                <td style="background: {{ $warnaStatus[$key][0] }};">
                    <span class="angka" style="color: {{ $warnaStatus[$key][1] }};">{{ $rekap[$key] ?? 0 }}</span>
                    <span class="label">{{ $label }}</span>
                </td>
            @endforeach
        </tr>
    </table>

    {{-- REKAP PER JENIS --}}
    <div class="judul-bagian">B. Rekap Berdasarkan Jenis Pengaduan</div>
    <table class="kategori">
        @foreach (Pengaduan::KATEGORI as $key => $label)
            @php $n = $rekapKategori[$key] ?? 0; $persen = $total ? round($n / $total * 100) : 0; @endphp
            <tr>
                <td style="width: 42mm;">{{ $label }}</td>
                <td>
                    <div class="bar-latar"><div class="bar" style="width: {{ max($persen, 0.5) }}%;"></div></div>
                </td>
                <td class="kanan" style="width: 12mm;"><b>{{ $n }}</b></td>
                <td class="kanan kecil" style="width: 12mm;">{{ $persen }}%</td>
            </tr>
        @endforeach
    </table>

    {{-- DAFTAR PENGADUAN --}}
    <div class="judul-bagian">C. Daftar Pengaduan</div>
    @if ($pengaduan->isEmpty())
        <div class="kosong">Tidak ada pengaduan pada periode ini.</div>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th class="tengah" style="width: 7mm;">No</th>
                    <th style="width: 31mm;">Kode / Tanggal</th>
                    <th style="width: 34mm;">Pelapor</th>
                    <th>Pengaduan</th>
                    <th style="width: 21mm;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pengaduan as $p)
                    <tr>
                        <td class="tengah">{{ $loop->iteration }}</td>
                        <td>
                            <span class="mono">{{ $p->kode }}</span><br>
                            <span class="kecil">{{ $p->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </td>
                        <td>
                            {{ $p->pelanggan->name }}<br>
                            <span class="kecil">{{ $p->pelanggan->no_pelanggan }}</span>
                        </td>
                        <td>
                            <b>{{ $p->judul }}</b><br>
                            <span class="kecil">{{ $p->kategori_label }} · {{ $p->lokasi }}</span>
                        </td>
                        <td>
                            <span class="status" style="background: {{ $warnaStatus[$p->status][0] ?? '#eee' }}; color: {{ $warnaStatus[$p->status][1] ?? '#333' }};">{{ $p->status_label }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

</body>
</html>
