@props(['title', 'subtitle' => null, 'back' => null])
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="flex items-start gap-3">
        @if ($back)
            <a href="{{ $back }}" class="btn btn-ghost btn-sm btn-square mt-0.5" aria-label="Kembali">
                <x-icon name="arrow-left" />
            </a>
        @endif
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-1 text-sm text-base-content/60">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    @isset($actions)
        <div class="flex flex-wrap gap-2">{{ $actions }}</div>
    @endisset
</div>
