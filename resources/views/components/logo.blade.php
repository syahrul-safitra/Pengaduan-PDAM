@props(['class' => 'size-9'])
<span {{ $attributes->merge(['class' => "inline-grid place-items-center rounded-xl bg-primary text-primary-content $class"]) }}>
    <svg viewBox="0 0 24 24" fill="none" class="size-[60%]" aria-hidden="true">
        <path d="M12 2.75s-6.25 6.9-6.25 11.4a6.25 6.25 0 0 0 12.5 0C18.25 9.65 12 2.75 12 2.75Z" fill="currentColor" fill-opacity=".25" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
        <path d="M8.6 15.2c1.1.9 2.3.9 3.4 0s2.3-.9 3.4 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
    </svg>
</span>
