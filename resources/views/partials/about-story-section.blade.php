@php
    $locale = app()->getLocale();

    $t = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $eyebrow = trim((string) ($t($page->subtitle) ?? ''));
    $title = trim((string) ($t($page->title) ?? ''));
    $content = trim((string) ($t($page->content) ?? ''));
    $buttonText = trim((string) ($t($page->hero_button_text) ?? ''));
    $buttonLink = $page->hero_button_link ?? null;

    $sectionImage = $image ?? null;

    $defaultImageOne = asset('template/img/about/about_1.png');
    $defaultImageTwo = asset('template/img/about/about_2.png');

    $galleryImages = is_array($page->gallery_images ?? null) ? $page->gallery_images : [];

    $imageOne = $sectionImage
        ?: (!empty($galleryImages[0]) ? asset($galleryImages[0]) : (!empty($page->hero_image) ? asset($page->hero_image) : $defaultImageOne));

    $imageTwo = !empty($galleryImages[1])
        ? asset($galleryImages[1])
        : $defaultImageTwo;
@endphp

<div class="about_area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-5 col-lg-5">
                <div class="about_info">
                    <div class="section_title mb-20px">
                        @if($eyebrow !== '')
                            <span>{{ $eyebrow }}</span>
                        @endif

                        <h3>
                            {{ $title !== '' ? $title : 'About Us' }}
                        </h3>
                    </div>

                    @if($content !== '')
                        <p>{!! nl2br(e($content)) !!}</p>
                    @endif

                    @if($buttonText !== '' && !empty($buttonLink))
                        <a href="{{ url($buttonLink) }}" class="line-button">
                            {{ $buttonText }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-xl-7 col-lg-7">
                <div class="about_thumb d-flex">
                    <div class="img_1">
                        <img
                            src="{{ $imageOne }}"
                            alt="{{ $title !== '' ? $title : 'About image 1' }}"
                        >
                    </div>

                    <div class="img_2">
                        <img
                            src="{{ $imageTwo }}"
                            alt="{{ $title !== '' ? $title : 'About image 2' }}"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>