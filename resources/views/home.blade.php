@extends('layouts.app')

@php
    $locale = app()->getLocale();
    $t = function ($value) use ($locale) {
        if (is_array($value)) {
            return $value[$locale] ?? $value['fr'] ?? $value['en'] ?? reset($value);
        }

        return $value;
    };

    $labels = match ($locale) {
        'en' => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Home',
            'description' => 'Discover rooms, experiences, and authentic hospitality at Riad Belgika.',
            'about_label' => 'Our Story',
            'about_title' => 'A Dream Realized',
            'about_intro' => "Nestled in the Ourika Valley, RIAD BELGIKA is the realization of Madame Habiba's dream. After years in Belgium, she returned to Morocco to create a sanctuary of intimate luxury, sharing her love for her country with travelers from around the world.",
            'about_values' => ['Discreet Luxury', 'Intimacy', 'Tranquility'],
            'about_host_title' => 'Madame Habiba',
            'about_host_intro' => 'Madame Habiba embodies elegance, passion, and refinement. Her international journey and deep connection to Moroccan culture are reflected in every detail of the riad, offering visitors a truly unique and authentic experience.',
            'rooms_label' => 'Accommodation',
            'rooms_title' => 'Rooms & Suites',
            'rooms_text' => "Each room is a sanctuary, offering a perfect escape from the city's bustle. Immerse yourself in the Atlas Mountains' calm and experience the serenity of nature in exclusive comfort, just 20 minutes from Marrakech.",
            'rooms_cta' => 'Inquire',
            'rooms_config' => '4 Ground Floor Rooms · 4 Upstairs Suites',
            'rooms_empty' => 'No rooms are available at the moment.',
            'experiences_label' => 'Experiences',
            'experiences_title' => 'Curated Moments',
            'experiences_empty' => 'No experiences are available right now.',
            'experiences_items' => [
                ['title' => 'Spa & Wellness', 'text' => 'Indulge in absolute serenity in our luxurious wellness space.'],
                ['title' => 'Concierge', 'text' => 'Every need anticipated, every wish fulfilled with discretion.'],
                ['title' => 'Atlas Hiking', 'text' => "Discover the Atlas Mountains' hidden gems in complete privacy."],
                ['title' => 'Paragliding', 'text' => 'Soar above the Atlas and create unforgettable memories.'],
                ['title' => 'Camel Rides', 'text' => 'Traverse ancient landscapes in timeless tradition.'],
                ['title' => 'Private Evenings', 'text' => 'Exclusive moments under the stars, wrapped in elegance.'],
            ],
            'gallery_label' => 'Gallery',
            'gallery_title' => 'A visual journey through the riad',
            'contact_label' => 'Contact',
            'contact_title' => 'Plan your stay',
            'contact_name' => 'Your name',
            'contact_email' => 'Email',
            'contact_dates' => 'Desired dates',
            'contact_phone_field' => 'Phone',
            'contact_booking' => 'Booking',
            'contact_airbnb' => 'Airbnb',
            'contact_message' => 'Message',
            'contact_send' => 'Send inquiry',
            'contact_whatsapp' => 'WhatsApp',
            'contact_email_label' => 'Email',
            'contact_success' => 'Your message was sent successfully.',
        ],
        'ar' => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | الرئيسية',
            'description' => 'اكتشف الغرف والتجارب وكرم الضيافة الأصيل في رياض بلجيكا.',
            'about_label' => 'قصتنا',
            'about_title' => 'حلم تحقق',
            'about_intro' => 'في قلب وادي أوريكا، يجسد RIAD BELGIKA حلم السيدة حبيبة. بعد سنوات في بلجيكا، عادت إلى المغرب لتصنع ملاذا من الرفاهية الحميمة، وتشارك حبها لبلدها مع مسافرين من مختلف أنحاء العالم.',
            'about_values' => ['رفاهية هادئة', 'حميمية', 'سكينة'],
            'about_host_title' => 'السيدة حبيبة',
            'about_host_intro' => 'تجسد مدام حبيبة الأناقة والشغف والرقي. رحلتها الدولية وارتباطها العميق بالثقافة المغربية ينعكسان في كل تفصيل من تفاصيل الرياض، ليمنحا الزوار تجربة فريدة وأصيلة بحق.',
            'rooms_label' => 'الإقامة',
            'rooms_title' => 'الغرف والأجنحة',
            'rooms_text' => 'كل غرفة هي ملاذ هادئ يمنحك هروبا مثاليا من صخب المدينة. استمتع بسكينة جبال الأطلس وهدوء الطبيعة في راحة حصرية، على بعد 20 دقيقة فقط من مراكش.',
            'rooms_cta' => 'استفسر',
            'rooms_config' => '4 غرف في الطابق الارضي · 4 أجنحة في الطابق العلوي',
            'rooms_empty' => 'لا توجد غرف متاحة حالياً.',
            'experiences_label' => 'التجارب',
            'experiences_title' => 'لحظات مختارة',
            'experiences_empty' => 'لا توجد تجارب متاحة حالياً.',
            'experiences_items' => [
                ['title' => 'السبا والعافية', 'text' => 'استمتع بالسكينة المطلقة في فضاء العافية الفاخر لدينا.'],
                ['title' => 'الكونسيرج', 'text' => 'كل احتياج متوقع، وكل رغبة ملباة بكل خصوصية.'],
                ['title' => 'المشي في الأطلس', 'text' => 'اكتشف كنوز جبال الأطلس المخفية في خصوصية تامة.'],
                ['title' => 'الطيران الشراعي', 'text' => 'حلّق فوق الأطلس واصنع ذكريات لا تنسى.'],
                ['title' => 'جولات الجمال', 'text' => 'اعبر المناظر العتيقة في تجربة خالدة.'],
                ['title' => 'أمسيات خاصة', 'text' => 'لحظات حصرية تحت النجوم، تكسوها الأناقة.'],
            ],
            'gallery_label' => 'المعرض',
            'gallery_title' => 'رحلة بصرية داخل الرياض',
            'contact_label' => 'اتصل بنا',
            'contact_title' => 'خطط لإقامتك',
            'contact_name' => 'الاسم',
            'contact_email' => 'البريد الإلكتروني',
            'contact_dates' => 'التواريخ المطلوبة',
            'contact_phone_field' => 'الهاتف',
            'contact_booking' => 'Booking',
            'contact_airbnb' => 'Airbnb',
            'contact_message' => 'الرسالة',
            'contact_send' => 'إرسال الطلب',
            'contact_whatsapp' => 'واتساب',
            'contact_email_label' => 'البريد الإلكتروني',
            'contact_success' => 'تم إرسال رسالتك بنجاح.',
        ],
        default => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Accueil',
            'description' => 'Découvrez les chambres, les expériences et l’hospitalité authentique du Riad Belgika.',
            'about_label' => 'Notre Histoire',
            'about_title' => 'Un Rêve Réalisé',
            'about_intro' => 'Niché dans la vallée de l’Ourika, RIAD BELGIKA est la réalisation du rêve de Madame Habiba. Après des années en Belgique, elle est retournée au Maroc pour créer un sanctuaire de luxe intime, partageant son amour pour son pays avec les voyageurs du monde entier.',
            'about_values' => ['Luxe Discret', 'Intimité', 'Tranquillité'],
            'about_host_title' => 'Madame Habiba',
            'about_host_intro' => 'Madame Habiba incarne l’élégance, la passion et le raffinement. Son parcours international et son lien profond avec la culture marocaine se reflètent dans chaque détail du riad, offrant aux visiteurs une expérience véritablement unique et authentique.',
            'rooms_label' => 'Hébergement',
            'rooms_title' => 'Chambres & Suites',
            'rooms_text' => 'Chaque chambre est un sanctuaire, une parenthese parfaite loin de l’agitation de la ville. Retrouvez le calme des montagnes de l’Atlas et la serenite de la nature dans un confort exclusif, a seulement 20 minutes de Marrakech.',
            'rooms_cta' => 'Demander',
            'rooms_config' => '4 chambres au rez-de-chaussee · 4 suites a l’etage',
            'rooms_empty' => 'Aucune chambre n’est disponible pour le moment.',
            'experiences_label' => 'Expériences',
            'experiences_title' => 'Moments choisis',
            'experiences_empty' => 'Aucune expérience n’est disponible pour le moment.',
            'experiences_items' => [
                ['title' => 'Spa & Bien-etre', 'text' => 'Offrez-vous une serenite absolue dans notre espace bien-etre luxueux.'],
                ['title' => 'Conciergerie', 'text' => 'Chaque besoin anticipe, chaque souhait exauce avec discretion.'],
                ['title' => 'Randonnee Atlas', 'text' => 'Decouvrez les tresors caches de l’Atlas en toute intimite.'],
                ['title' => 'Parapente', 'text' => 'Survolez l’Atlas et creez des souvenirs inoubliables.'],
                ['title' => 'Balades a dos de chameau', 'text' => 'Traversez des paysages anciens dans une tradition intemporelle.'],
                ['title' => 'Soirees privees', 'text' => 'Des instants exclusifs sous les etoiles, empreints d’elegance.'],
            ],
            'gallery_label' => 'Galerie',
            'gallery_title' => 'Un voyage visuel à travers le riad',
            'contact_label' => 'Contact',
            'contact_title' => 'Préparez votre séjour',
            'contact_name' => 'Votre nom',
            'contact_email' => 'Email',
            'contact_dates' => 'Dates souhaitees',
            'contact_phone_field' => 'Telephone',
            'contact_booking' => 'Booking',
            'contact_airbnb' => 'Airbnb',
            'contact_message' => 'Message',
            'contact_send' => 'Envoyer la demande',
            'contact_whatsapp' => 'WhatsApp',
            'contact_email_label' => 'Email',
            'contact_success' => 'Votre message a été envoyé avec succès.',
        ],
    };

    $storyTitle = $storyPage ? trim((string) ($t($storyPage->title) ?? '')) : $labels['about_title'];
    $storyBody = $storyPage ? trim((string) ($t($storyPage->content) ?? '')) : '';
    $storyParagraphs = collect(preg_split('/\r\n|\r|\n/', $storyBody))->map(fn ($p) => trim((string) $p))->filter()->values();
    if ($storyParagraphs->isEmpty() && $storyBody !== '') {
        $storyParagraphs = collect([$storyBody]);
    }
    $storyIntro = $storyParagraphs->first() ?: $labels['about_intro'];

    $hostTitle = $hostStoryPage ? trim((string) ($t($hostStoryPage->title) ?? '')) : $labels['about_host_title'];
    $hostBody = $hostStoryPage ? trim((string) ($t($hostStoryPage->content) ?? '')) : '';
    $hostParagraphs = collect(preg_split('/\r\n|\r|\n/', $hostBody))->map(fn ($p) => trim((string) $p))->filter()->values();
    if ($hostParagraphs->isEmpty() && $hostBody !== '') {
        $hostParagraphs = collect([$hostBody]);
    }
    if ($hostParagraphs->isEmpty()) {
        $hostParagraphs = collect([$labels['about_host_intro']]);
    }

    $experienceImages = [
        asset('template/img/video/video.png'),
        asset('template/img/about/about_1.png'),
        asset('template/img/about/2.png'),
        asset('template/img/banner/about_banner.png'),
    ];

    $galleryImages = [
        ['src' => asset('img/g1.png'), 'alt' => 'Gallery 1', 'tall' => true],
        ['src' => asset('img/g2.png'), 'alt' => 'Gallery 2', 'tall' => true],
        ['src' => asset('img/g3.png'), 'alt' => 'Gallery 3', 'tall' => true],
        ['src' => asset('img/g4.png'), 'alt' => 'Gallery 4', 'tall' => true],
        ['src' => asset('img/g5.png'), 'alt' => 'Gallery 5', 'tall' => true],
        ['src' => asset('img/g6.png'), 'alt' => 'Gallery 6', 'tall' => true],
        ['src' => asset('img/g7.png'), 'alt' => 'Gallery 7', 'tall' => true],
        ['src' => asset('img/g8.png'), 'alt' => 'Gallery 8', 'tall' => true],
        ['src' => asset('img/g9.png'), 'alt' => 'Gallery 9', 'tall' => true],
        ['src' => asset('img/g10.png'), 'alt' => 'Gallery 10'],
        ['src' => asset('img/g11.png'), 'alt' => 'Gallery 11'],
        ['src' => asset('img/g12.png'), 'alt' => 'Gallery 12'],
        ['src' => asset('img/g13.png'), 'alt' => 'Gallery 13'],
        ['src' => asset('img/g21.png'), 'alt' => 'Gallery 21', 'tall' => true, 'class' => 'is-g21'],
        ['src' => asset('img/g23.png'), 'alt' => 'Gallery 23', 'tall' => true],
        ['src' => asset('img/g24.png'), 'alt' => 'Gallery 24', 'tall' => true],
        ['src' => asset('img/g25.jpg'), 'alt' => 'Gallery 25', 'tall' => true],
        ['src' => asset('img/g26.jpg'), 'alt' => 'Gallery 26', 'tall' => true],
        ['src' => asset('img/g27.jpg'), 'alt' => 'Gallery 27', 'tall' => true],
        ['src' => asset('img/g28.jpg'), 'alt' => 'Gallery 28', 'tall' => true],
    ];

    $roomCollection = collect($rooms)->values();
    $roomFallbackImageOrder = [1, 2, 3, 4, 5, 2, 7, 4];
    $roomShowcaseItems = $roomCollection->map(function ($room, int $index) use ($t, $roomFallbackImageOrder) {
        $fallbackImageNumber = $roomFallbackImageOrder[$index] ?? $roomFallbackImageOrder[$index % count($roomFallbackImageOrder)];
        $title = trim((string) ($t($room->title) ?? ('Room ' . ($index + 1))));

        return [
            'title' => $title,
            'image' => !empty($room->featured_image) ? asset($room->featured_image) : asset("img/room{$fallbackImageNumber}.png"),
        ];
    });

    if ($roomShowcaseItems->count() < 8) {
        $roomFallbackItems = collect($roomFallbackImageOrder)->values()->map(function (int $imageNumber) {
            return [
                'title' => 'Room ' . $imageNumber,
                'image' => asset("img/room{$imageNumber}.png"),
            ];
        });

        $roomShowcaseItems = $roomShowcaseItems
            ->concat($roomFallbackItems->slice($roomShowcaseItems->count()))
            ->take(8)
            ->values();
    }

    $experienceCollection = collect($experiences)->values();
    $experienceFallbackImages = [
        asset('img/e1.png'),
        asset('img/e2.png'),
        asset('img/e3.jpg'),
        asset('img/e4.jpg'),
        asset('img/e5.jpg'),
        asset('img/e6.jpg'),
    ];
    $experienceShowcaseItems = $experienceCollection->map(function ($experience, int $index) use ($t, $experienceFallbackImages) {
        $fallbackImage = $experienceFallbackImages[$index] ?? $experienceFallbackImages[$index % count($experienceFallbackImages)];

        return [
            'title' => trim((string) ($t($experience->title) ?? '')),
            'text' => trim((string) ($t($experience->short_description) ?? $t($experience->description) ?? '')),
            'image' => !empty($experience->featured_image) ? asset($experience->featured_image) : $fallbackImage,
        ];
    });

    if ($experienceShowcaseItems->count() < 6) {
        $experienceFallbackItems = collect([
            ['image' => asset('img/e1.png')] + $labels['experiences_items'][0],
            ['image' => asset('img/e2.png')] + $labels['experiences_items'][1],
            ['image' => asset('img/e3.jpg')] + $labels['experiences_items'][2],
            ['image' => asset('img/e4.jpg')] + $labels['experiences_items'][3],
            ['image' => asset('img/e5.jpg')] + $labels['experiences_items'][4],
            ['image' => asset('img/e6.jpg')] + $labels['experiences_items'][5],
        ]);

        $experienceShowcaseItems = $experienceShowcaseItems
            ->concat($experienceFallbackItems->slice($experienceShowcaseItems->count()))
            ->take(6)
            ->values();
    }

    $storyImage = !empty($storyPage?->hero_image) ? asset($storyPage->hero_image) : asset('img/atlas.jpg');
    $hostImage = !empty($hostStoryPage?->hero_image) ? asset($hostStoryPage->hero_image) : asset('img/habiba.jpg');
    $aboutStoryImages = [
        asset('img/g5.png'),
        asset('img/g8.png'),
        asset('img/g6.png'),
        asset('img/g7.png'),
    ];

    $phone = '+212 675 932 779';
    $email = 'Ourikabelgika@gmail.com';
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-home')

@section('content')
    <div class="rb-editorial-home">
        <x-hero :settings="$settings" />

        <section id="about" class="rb-editorial-section rb-editorial-section--cream rb-editorial-about">
            <div class="rb-editorial-shell">
                <div id="about-us" class="rb-about-overlap rb-reveal">
                    <div class="rb-about-overlap__column rb-about-overlap__column--left" aria-hidden="true">
                        <figure class="rb-about-overlap__card rb-about-overlap__card--left-top">
                            <img src="{{ $aboutStoryImages[0] }}" alt="{{ $storyTitle ?: $labels['about_title'] }} image 1">
                        </figure>
                        <figure class="rb-about-overlap__card rb-about-overlap__card--left-bottom">
                            <img src="{{ $aboutStoryImages[1] }}" alt="{{ $storyTitle ?: $labels['about_title'] }} image 2">
                        </figure>
                    </div>

                    <div class="rb-about-overlap__content">
                        <p class="rb-about-overlap__kicker">{{ $labels['about_label'] }}</p>
                        <h2 class="rb-about-overlap__title">{{ $storyTitle ?: $labels['about_title'] }}</h2>
                        <div class="rb-about-overlap__separator"></div>
                        <div class="rb-about-overlap__copy">
                            @foreach($storyParagraphs as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>

                    <div class="rb-about-overlap__column rb-about-overlap__column--right" aria-hidden="true">
                        <figure class="rb-about-overlap__card rb-about-overlap__card--right-top">
                            <img src="{{ $aboutStoryImages[2] }}" alt="{{ $storyTitle ?: $labels['about_title'] }} image 3">
                        </figure>
                        <figure class="rb-about-overlap__card rb-about-overlap__card--right-bottom">
                            <img src="{{ $aboutStoryImages[3] }}" alt="{{ $storyTitle ?: $labels['about_title'] }} image 4">
                        </figure>
                    </div>
                </div>

                @if($hostStoryPage || $hostParagraphs->isNotEmpty())
                    <div id="about-host" class="rb-editorial-split rb-editorial-split--host rb-reveal">
                        <div class="rb-editorial-split__media">
                            <img src="{{ $hostImage }}" alt="{{ $hostTitle }}">
                        </div>
                        <div class="rb-editorial-split__content rb-editorial-split__content--host">
                            <p class="rb-editorial-kicker">{{ $labels['about_label'] }}</p>
                            <h3 class="rb-editorial-subtitle">{{ $hostTitle ?: $labels['about_host_title'] }}</h3>
                            <div class="rb-editorial-separator rb-editorial-separator--left"></div>
                            @foreach($hostParagraphs->take(1) as $paragraph)
                                <p class="rb-editorial-copy">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section id="rooms" class="rb-editorial-section rb-editorial-section--dark rb-editorial-rooms">
            <div class="rb-editorial-shell">
                <div class="rb-editorial-heading rb-reveal">
                    <p class="rb-editorial-kicker">{{ $labels['rooms_label'] }}</p>
                    <h2 class="rb-editorial-title rb-editorial-title--light">{{ $labels['rooms_title'] }}</h2>
                    <div class="rb-editorial-separator"></div>
                    <p class="rb-editorial-copy rb-editorial-copy--wide rb-editorial-copy--light">{{ $labels['rooms_text'] }}</p>
                    <p class="rb-editorial-note">{{ $labels['rooms_config'] }}</p>
                </div>

                <div class="rb-editorial-room-grid">
                    @foreach($roomShowcaseItems as $roomItem)
                        <article class="rb-editorial-room-card rb-reveal">
                            <img src="{{ $roomItem['image'] }}" alt="{{ $roomItem['title'] }}">
                            <div class="rb-editorial-room-card__overlay"></div>
                            <div class="rb-editorial-room-card__body">
                                <p class="rb-editorial-kicker">{{ $roomItem['title'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="experiences" class="rb-editorial-section rb-editorial-section--cream rb-editorial-experiences">
            <div class="rb-editorial-shell">
                <div class="rb-editorial-heading rb-reveal">
                    <p class="rb-editorial-kicker">{{ $labels['experiences_label'] }}</p>
                    <h2 class="rb-editorial-title">{{ $labels['experiences_title'] }}</h2>
                    <div class="rb-editorial-separator"></div>
                </div>

                <div class="rb-editorial-experience-grid">
                    @foreach($experienceShowcaseItems as $experienceItem)
                        <article class="rb-editorial-experience-card rb-reveal">
                            <div class="rb-editorial-experience-card__image">
                                <img src="{{ $experienceItem['image'] }}" alt="{{ $experienceItem['title'] }}">
                            </div>
                            <h3>{{ $experienceItem['title'] }}</h3>
                            <div class="rb-editorial-separator rb-editorial-separator--left rb-editorial-separator--short"></div>
                            <p>{{ $experienceItem['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="gallery" class="rb-editorial-section rb-editorial-section--dark rb-editorial-gallery">
            <div class="rb-editorial-shell">
                <div class="rb-editorial-heading rb-reveal">
                    <p class="rb-editorial-kicker">{{ $labels['gallery_label'] }}</p>
                    <h2 class="rb-editorial-title rb-editorial-title--light">{{ $labels['gallery_title'] }}</h2>
                    <div class="rb-editorial-separator"></div>
                </div>

                <div class="rb-editorial-masonry">
                    @foreach($galleryImages as $image)
                        <div class="rb-editorial-masonry__item rb-reveal">
                            <img
                                src="{{ $image['src'] }}"
                                alt="{{ $image['alt'] }}"
                                class="{{ trim((!empty($image['tall']) ? 'is-tall ' : '') . ($image['class'] ?? '')) }}"
                            >
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="contact" class="rb-editorial-section rb-editorial-section--cream rb-editorial-contact">
            <div class="rb-editorial-shell rb-editorial-shell--narrow">
                <div class="rb-editorial-heading rb-reveal">
                    <p class="rb-editorial-kicker">{{ $labels['contact_label'] }}</p>
                    <h2 class="rb-editorial-title">{{ $labels['contact_title'] }}</h2>
                    <div class="rb-editorial-separator"></div>
                </div>

                <div class="rb-editorial-contact__grid rb-reveal">
                    <form action="{{ route('contact.store') }}" method="POST" class="rb-editorial-form">
                        @csrf
                        <input type="hidden" name="subject" value="{{ $labels['contact_title'] }}">

                        <div class="rb-editorial-form__field">
                            <label for="home_name">{{ $labels['contact_name'] }}</label>
                            <input id="home_name" name="name" type="text" value="{{ old('name') }}" required>
                        </div>

                        <div class="rb-editorial-form__field">
                            <label for="home_email">{{ $labels['contact_email'] }}</label>
                            <input id="home_email" name="email" type="email" value="{{ old('email') }}" required>
                        </div>

                        <div class="rb-editorial-form__field">
                            <label for="home_date">{{ $labels['contact_dates'] }}</label>
                            <input id="home_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}">
                        </div>

                        <div class="rb-editorial-form__field">
                            <label for="home_phone">{{ $labels['contact_phone_field'] }}</label>
                            <input id="home_phone" name="phone" type="text" value="{{ old('phone') }}">
                        </div>

                        <div class="rb-editorial-form__field">
                            <label for="home_message">{{ $labels['contact_message'] }}</label>
                            <textarea id="home_message" name="message" rows="4">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="rb-editorial-button rb-editorial-button--filled">
                            {{ session('success') ? '✓' : $labels['contact_send'] }}
                        </button>
                    </form>

                    <div class="rb-editorial-contact__links">
                        <a href="{{ route('reservation.booking') }}" class="rb-editorial-contact-link">
                            <span class="rb-editorial-contact-link__icon">
                                <i class="fa fa-calendar"></i>
                            </span>
                            <span>
                                <small>{{ $labels['contact_booking'] }}</small>
                                <strong>Booking.com</strong>
                            </span>
                        </a>

                        <a href="{{ route('reservation.airbnb') }}" class="rb-editorial-contact-link">
                            <span class="rb-editorial-contact-link__icon">
                                <i class="fa fa-home"></i>
                            </span>
                            <span>
                                <small>{{ $labels['contact_airbnb'] }}</small>
                                <strong>Airbnb</strong>
                            </span>
                        </a>

                        <a href="{{ route('reservation.whatsapp') }}" class="rb-editorial-contact-link">
                            <span class="rb-editorial-contact-link__icon">
                                <i class="fa fa-whatsapp"></i>
                            </span>
                            <span>
                                <small>{{ $labels['contact_whatsapp'] }}</small>
                                <strong>{{ $phone }}</strong>
                            </span>
                        </a>

                        <a href="mailto:{{ $email }}" class="rb-editorial-contact-link">
                            <span class="rb-editorial-contact-link__icon">
                                <i class="fa fa-envelope-o"></i>
                            </span>
                            <span>
                                <small>{{ $labels['contact_email_label'] }}</small>
                                <strong>{{ $email }}</strong>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <a href="{{ route('reservation.whatsapp') }}" class="rb-floating-contact" aria-label="WhatsApp">
            <i class="fa fa-whatsapp"></i>
        </a>
    </div>
@endsection
