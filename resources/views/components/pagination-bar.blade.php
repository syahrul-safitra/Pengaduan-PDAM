{{-- Baris info + tombol halaman di bawah tabel --}}
@props(['paginator', 'satuan' => 'data'])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-between gap-3 text-sm text-base-content/60 sm:flex-row']) }}>
    <span>
        @if ($paginator->total())
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} {{ $satuan }}
        @else
            Tidak ada {{ $satuan }}
        @endif
    </span>
    {{ $paginator->links() }}
</div>
