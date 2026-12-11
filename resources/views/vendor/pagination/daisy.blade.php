{{-- Tampilan pagination dengan komponen daisyUI --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="join">
        @if ($paginator->onFirstPage())
            <span class="join-item btn btn-sm btn-disabled" aria-disabled="true"><x-icon name="chevron-left" class="size-4" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn btn-sm" aria-label="Sebelumnya"><x-icon name="chevron-left" class="size-4" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="join-item btn btn-sm btn-disabled">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="join-item btn btn-sm btn-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="join-item btn btn-sm">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn btn-sm" aria-label="Berikutnya"><x-icon name="chevron-right" class="size-4" /></a>
        @else
            <span class="join-item btn btn-sm btn-disabled" aria-disabled="true"><x-icon name="chevron-right" class="size-4" /></span>
        @endif
    </nav>
@endif
