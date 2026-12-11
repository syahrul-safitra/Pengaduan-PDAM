@props(['kategori', 'size' => 'size-10'])
@php
    $map = [
        'aliran'   => ['arrow-path', 'bg-info/10 text-info'],
        'bocor'    => ['wrench-screwdriver', 'bg-primary/10 text-primary'],
        'tagihan'  => ['banknotes', 'bg-warning/15 text-warning-content'],
        'kualitas' => ['exclamation-triangle', 'bg-error/10 text-error'],
        'meteran'  => ['clock', 'bg-secondary/10 text-secondary'],
        'lainnya'  => ['chat-bubble-left-right', 'bg-base-300 text-base-content/70'],
    ];
    [$icon, $color] = $map[$kategori] ?? $map['lainnya'];
@endphp
<span {{ $attributes->merge(['class' => "inline-grid shrink-0 place-items-center rounded-lg $size $color"]) }}>
    <x-icon :name="$icon" class="size-5" />
</span>
