@props(['status'])
@php
    $map = [
        'menunggu'     => ['badge-warning text-amber-700', 'Menunggu'],
        'diverifikasi' => ['badge-info', 'Diverifikasi'],
        'diproses'     => ['badge-primary', 'Diproses'],
        'selesai'      => ['badge-success', 'Selesai'],
        'ditolak'      => ['badge-error', 'Ditolak'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-ghost', ucfirst($status)];
@endphp
<span {{ $attributes->merge(['class' => "badge badge-soft $class gap-1.5 font-medium whitespace-nowrap"]) }}>
    <span class="size-1.5 rounded-full bg-current"></span>{{ $label }}
</span>
