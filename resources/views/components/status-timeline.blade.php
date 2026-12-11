{{-- Riwayat status pengaduan (dipakai pelanggan, admin, dan cek status publik) --}}
@props(['riwayat'])
<ul class="timeline timeline-vertical timeline-compact -ms-2">
    @foreach ($riwayat as $r)
        <li>
            @unless ($loop->first)<hr class="bg-primary/30" />@endunless
            <div class="timeline-middle">
                <span class="grid size-6 place-items-center rounded-full {{ $loop->last ? 'bg-primary text-primary-content' : 'bg-primary/15 text-primary' }}">
                    <x-icon name="check" class="size-3.5" />
                </span>
            </div>
            <div class="timeline-end mb-6 ms-3 w-full">
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$r->status" />
                    <time class="text-xs text-base-content/50">{{ $r->created_at->translatedFormat('d M Y, H:i') }}</time>
                </div>
                <p class="mt-1.5 text-sm">{{ $r->catatan }}</p>
                <p class="mt-0.5 text-xs text-base-content/50">oleh {{ $r->oleh }}</p>
            </div>
            @unless ($loop->last)<hr class="bg-primary/30" />@endunless
        </li>
    @endforeach
</ul>
