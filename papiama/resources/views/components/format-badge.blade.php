@props(['format'])
@php
    $meta = match ($format) {
        'reels' => ['label' => 'Reels', 'class' => 'bg-brand-50 text-brand-700', 'icon' => 'M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z'],
        'carousel' => ['label' => 'Carousel', 'class' => 'bg-amber-50 text-amber-800', 'icon' => 'M8.25 6.75h11.25v11.25H8.25zM4.5 4.5h11.25'],
        default => ['label' => 'Foto', 'class' => 'bg-sky-50 text-sky-700', 'icon' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5V4.5H3.75z'],
    };
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold whitespace-nowrap '.$meta['class']]) }}>
    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $meta['icon'] }}" /></svg>
    {{ $meta['label'] }}
</span>
