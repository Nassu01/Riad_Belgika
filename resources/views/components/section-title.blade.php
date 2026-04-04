@props([
    'eyebrow' => null,
    'title' => null,
    'align' => 'left',
])

@php
    $alignment = in_array($align, ['left', 'center'], true) ? $align : 'left';
@endphp

<div {{ $attributes->class(['section-title', 'section-title--' . $alignment]) }}>
    @if(filled($eyebrow))
        <span class="section-title__eyebrow">{{ $eyebrow }}</span>
    @endif

    @if(filled($title))
        <h2 class="section-title__heading">{{ $title }}</h2>
    @endif

    <span class="section-title__divider" aria-hidden="true"></span>
</div>