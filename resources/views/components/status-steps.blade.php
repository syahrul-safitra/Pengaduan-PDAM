{{-- Progres tahapan status pengaduan --}}
@props(['status'])
@php
    $tahap = ['menunggu' => 'Menunggu', 'diverifikasi' => 'Diverifikasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai'];
    $posisi = array_search($status, array_keys($tahap));
@endphp
@if ($status === 'ditolak')
    <div role="alert" class="alert alert-error alert-soft text-sm">
        <x-icon name="x-circle" class="size-5" />
        <span>Pengaduan ini ditolak. Lihat catatan petugas pada riwayat penanganan.</span>
    </div>
@else
    <ul {{ $attributes->merge(['class' => 'steps w-full text-xs']) }}>
        @foreach ($tahap as $key => $label)
            <li @class(['step', 'step-primary' => $loop->index <= $posisi])>{{ $label }}</li>
        @endforeach
    </ul>
@endif
