@props([
    'experiences' => collect(),
    'heading' => null,
    'eyebrow' => null,
    'intro' => null,
    'empty' => null,
])

@php
    $locale = app()->getLocale();

    $translate = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $items = collect($experiences)->take(4)->values();
@endphp

<section id="experiences" class="rb-exp-showcase">
    <div class="rb-exp-showcase__container">
        <div class="rb-exp-showcase__header rb-reveal">
            @if($eyebrow)
                <span class="rb-ui-badge">{{ $eyebrow }}</span>
            @endif

            @if($heading)
                <h2 class="rb-exp-showcase__title">{{ $heading }}</h2>
            @endif

            <div class="rb-exp-showcase__line"></div>

            @if($intro)
                <p class="rb-exp-showcase__intro">{{ $intro }}</p>
            @endif
        </div>

        @if($items->isEmpty())
            <p class="rb-exp-showcase__empty">{{ $empty }}</p>
        @else
            <div class="rb-exp-showcase__grid">
                @foreach($items as $experience)
                    @php
                        $index = $loop->index;
                        $title = trim((string) ($translate($experience->title) ?? 'Experience'));
                        $description = trim((string) (
                            $translate($experience->short_description)
                            ?? $translate($experience->description)
                            ?? ''
                        ));
                        $summary = $description !== '' ? \Illuminate\Support\Str::limit($description, 85) : '';
                    @endphp

                    <article class="rb-exp-showcase__card rb-reveal">
                        <div class="rb-exp-showcase__icon" aria-hidden="true">
                            @if($index === 0)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M4 18L9 8l3 5 2-3 6 8H4z"/>
                                </svg>
                            @elseif($index === 1)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M12 3l1.2 3.4L16.5 7l-3.3.8L12 11l-1.2-3.2L7.5 7l3.3-.6L12 3z"/>
                                    <path d="M18 12l.8 2.2L21 15l-2.2.5L18 18l-.8-2.5L15 15l2.2-.8L18 12z"/>
                                    <path d="M6 13l.7 1.8L8.5 15l-1.8.4L6 17l-.7-1.6L3.5 15l1.8-.2L6 13z"/>
                                </svg>
                            @elseif($index === 2)
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M7 7h8a4 4 0 0 1 0 8H7z"/>
                                    <path d="M15 9h2a2 2 0 1 1 0 4h-2"/>
                                    <path d="M9 3v2"/>
                                    <path d="M12 3v2"/>
                                    <path d="M15 3v2"/>
                                    <path d="M8 19h8"/>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="9" cy="8" r="3"/>
                                    <circle cx="17" cy="7" r="2.5"/>
                                    <path d="M4 18c0-2.8 2.3-5 5-5s5 2.2 5 5"/>
                                    <path d="M14 18c0-2.2 1.8-4 4-4s4 1.8 4 4"/>
                                </svg>
                            @endif
                        </div>

                        <span class="rb-ui-badge rb-ui-badge--outline rb-exp-showcase__badge">{{ __('Experience') }}</span>
                        <h3 class="rb-exp-showcase__card-title">{{ $title }}</h3>

                        @if($summary !== '')
                            <p class="rb-exp-showcase__text">{{ e($summary) }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
