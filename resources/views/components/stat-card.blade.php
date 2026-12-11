@props(['label', 'value', 'icon', 'color' => 'primary', 'hint' => null])
@php
    $tone = [
        'primary' => 'bg-primary/10 text-primary',
        'warning' => 'bg-warning/15 text-warning-content',
        'info'    => 'bg-info/10 text-info',
        'success' => 'bg-success/10 text-success',
        'error'   => 'bg-error/10 text-error',
        'secondary' => 'bg-secondary/10 text-secondary',
    ][$color];
@endphp
<div {{ $attributes->merge(['class' => 'card border border-base-300 bg-base-100']) }}>
    <div class="card-body flex-row items-center gap-3 p-4 sm:gap-4 sm:p-5">
        <span class="grid size-10 shrink-0 sm:size-12 place-items-center rounded-xl {{ $tone }}">
            <x-icon :name="$icon" class="size-6" />
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm text-base-content/60">{{ $label }}</p>
            <p class="text-2xl font-bold tracking-tight">{{ $value }}</p>
            @if ($hint)
                <p class="text-xs text-base-content/50">{{ $hint }}</p>
            @endif
        </div>
    </div>
</div>
