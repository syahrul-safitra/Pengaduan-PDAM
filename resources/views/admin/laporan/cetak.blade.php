@php $status = \App\Models\Pengaduan::STATUS; @endphp
<x-layouts.base title="Cetak Laporan" class="bg-base-200 print:bg-white">
    <div class="no-print sticky top-0 z-10 flex items-center justify-center gap-2 border-b border-base-300 bg-base-100 p-3">
        <button class="btn btn-primary btn-sm" data-print><x-icon name="printer" class="size-4" /> Cetak / Simpan PDF</button>
        <a href="{{ route('admin.laporan.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
    </div>

    <div class="mx-auto my-8 max-w-[210mm] bg-white p-[15mm] text-[11pt] text-black shadow print:my-0 print:p-0 print:shadow-none">
        {{-- Kop --}}
        <div class="flex items-center gap-4 border-b-4 border-double border-black pb-3">
            <x-logo class="size-16 print:bg-white print:text-black print:ring-2 print:ring-black" />
            <div class="flex-1 text-center">
                <p class="text-lg font-bold uppercase">Perusahaan Daerah Air Minum</p>
                <p class="text-xl font-extrabold uppercase">Desa Pulau Aro</p>
                <p class="text-sm">Desa Pulau Aro, Kecamatan Palawan, Kabupaten Sarolangun, Jambi</p>
            </div>
            <div class="size-16"></div>
        </div>

        <div class="mt-6 text-center">
            <p class="text-base font-bold uppercase underline">Laporan Pengaduan Pelanggan</p>
            @if ($filter['status'] || $filter['kategori'])
                <p class="text-sm">{{ collect([$filter['status'] ? 'Status: '.$status[$filter['status']] : null, $filter['kategori'] ? 'Jenis: '.\App\Models\Pengaduan::KATEGORI[$filter['kategori']] : null])->filter()->join(' · ') }}</p>
            @endif
            <p class="text-sm">Periode {{ $periode }}</p>
        </div>

        <table class="mt-6 w-full border-collapse text-sm [&_td]:border [&_td]:border-black [&_td]:px-2 [&_td]:py-1.5 [&_th]:border [&_th]:border-black [&_th]:bg-gray-100 [&_th]:px-2 [&_th]:py-1.5">
            <thead>
                <tr><th>No</th><th>Kode</th><th>Tanggal</th><th>Pelapor</th><th>Jenis</th><th>Judul Pengaduan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($pengaduan as $p)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="whitespace-nowrap font-mono text-xs">{{ $p->kode }}</td>
                        <td class="whitespace-nowrap">{{ $p->created_at->format('d/m/Y') }}</td>
                        <td>{{ $p->pelanggan->name }}</td>
                        <td>{{ $p->kategori_label }}</td>
                        <td>{{ $p->judul }}</td>
                        <td>{{ $status[$p->status] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center italic">Tidak ada pengaduan pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6 text-sm">
            <p class="font-semibold">Rekapitulasi:</p>
            <table class="mt-1">
                <tr><td class="pe-6">Total pengaduan</td><td>: {{ $pengaduan->count() }}</td></tr>
                @foreach ($status as $key => $label)
                    <tr><td class="pe-6">{{ $label }}</td><td>: {{ $rekap[$key] ?? 0 }}</td></tr>
                @endforeach
            </table>
        </div>

        <div class="mt-12 flex justify-end text-sm">
            <div class="w-64 text-center">
                <p>Pulau Aro, {{ now()->translatedFormat('d F Y') }}</p>
                <p>Kepala PDAM Desa Pulau Aro</p>
                <div class="h-20"></div>
                <p class="font-semibold underline">(..............................)</p>
            </div>
        </div>
    </div>
</x-layouts.base>
