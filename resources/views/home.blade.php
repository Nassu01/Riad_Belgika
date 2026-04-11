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
            'rooms_label' => 'Rooms',
            'rooms_title' => 'Rooms & Suites',
            'rooms_text' => 'Each room is imagined as a quiet refuge, balancing natural textures, generous light, and understated luxury.',
            'rooms_cta' => 'Inquire',
            'rooms_config' => 'Intimate comfort, handcrafted details, and direct booking support.',
            'rooms_empty' => 'No rooms are available at the moment.',
            'experiences_label' => 'Experiences',
            'experiences_title' => 'Curated Experiences',
            'experiences_empty' => 'No experiences are available right now.',
            'gallery_label' => 'Gallery',
            'gallery_title' => 'A visual journey through the riad',
            'contact_label' => 'Contact',
            'contact_title' => 'Plan your stay',
            'contact_name' => 'Your name',
            'contact_email' => 'Email',
            'contact_dates' => 'Dates or phone',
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
            'about_host_title' => 'مدام حبيبة',
            'about_host_intro' => 'تجسد مدام حبيبة الأناقة والشغف والرقي. رحلتها الدولية وارتباطها العميق بالثقافة المغربية ينعكسان في كل تفصيل من تفاصيل الرياض، ليمنحا الزوار تجربة فريدة وأصيلة بحق.',
            'rooms_label' => 'الغرف',
            'rooms_title' => 'الغرف والأجنحة',
            'rooms_text' => 'كل غرفة صُممت كملاذ هادئ يوازن بين الخامات الطبيعية والضوء والرفاهية الهادئة.',
            'rooms_cta' => 'استفسر',
            'rooms_config' => 'راحة حميمة وتفاصيل مصنوعة بعناية ودعم مباشر للحجز.',
            'rooms_empty' => 'لا توجد غرف متاحة حالياً.',
            'experiences_label' => 'التجارب',
            'experiences_title' => 'تجارب مختارة',
            'experiences_empty' => 'لا توجد تجارب متاحة حالياً.',
            'gallery_label' => 'المعرض',
            'gallery_title' => 'رحلة بصرية داخل الرياض',
            'contact_label' => 'اتصل بنا',
            'contact_title' => 'خطط لإقامتك',
            'contact_name' => 'الاسم',
            'contact_email' => 'البريد الإلكتروني',
            'contact_dates' => 'التواريخ أو الهاتف',
            'contact_message' => 'الرسالة',
            'contact_send' => 'إرسال الطلب',
            'contact_whatsapp' => 'واتساب',
            'contact_email_label' => 'البريد الإلكتروني',
            'contact_success' => 'تم إرسال رسالتك بنجاح.',
        ],
        default => [
            'title' => ($settings?->site_name ?? 'Riad Belgika') . ' | Accueil',
            'description' => 'Découvrez les chambres, les expériences et l’hospitalité authentique du Riad Belgika.',
            'about_label' => 'Notre histoire',
            'about_title' => 'Un reve realise',
            'about_intro' => 'Niche dans la vallee de l’Ourika, RIAD BELGIKA est la concretisation du reve de Madame Habiba. Apres des annees en Belgique, elle est revenue au Maroc pour creer un havre de luxe intime et partager son amour du pays avec des voyageurs venus du monde entier.',
            'about_values' => ['Luxe discret', 'Intimite', 'Tranquillite'],
            'about_host_title' => 'Madame Habiba',
            'about_host_intro' => 'Madame Habiba incarne l’elegance, la passion et le raffinement. Son parcours international et son lien profond avec la culture marocaine se refletent dans chaque detail du riad, offrant aux visiteurs une experience veritablement unique et authentique.',
            'rooms_label' => 'Chambres',
            'rooms_title' => 'Chambres & Suites',
            'rooms_text' => 'Chaque chambre est pensée comme un refuge paisible, entre matières naturelles, lumière généreuse et luxe discret.',
            'rooms_cta' => 'Demander',
            'rooms_config' => 'Confort intimiste, détails artisanaux et accompagnement direct à la réservation.',
            'rooms_empty' => 'Aucune chambre n’est disponible pour le moment.',
            'experiences_label' => 'Expériences',
            'experiences_title' => 'Expériences choisies',
            'experiences_empty' => 'Aucune expérience n’est disponible pour le moment.',
            'gallery_label' => 'Galerie',
            'gallery_title' => 'Un voyage visuel à travers le riad',
            'contact_label' => 'Contact',
            'contact_title' => 'Préparez votre séjour',
            'contact_name' => 'Votre nom',
            'contact_email' => 'Email',
            'contact_dates' => 'Dates ou téléphone',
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
        ['src' => !empty($settings?->hero_image) ? asset($settings->hero_image) : asset('template/img/banner/banner2.png'), 'alt' => 'Hero', 'tall' => true],
        ['src' => asset('template/img/offers/1.png'), 'alt' => 'Room'],
        ['src' => asset('template/img/video/video.png'), 'alt' => 'Experience'],
        ['src' => asset('template/img/about/about_1.png'), 'alt' => 'Atlas', 'tall' => true],
        ['src' => asset('template/img/offers/2.png'), 'alt' => 'Pool'],
        ['src' => asset('template/img/offers/3.png'), 'alt' => 'Suite'],
        ['src' => asset('template/img/about/2.png'), 'alt' => 'Host'],
        ['src' => asset('template/img/banner/about_banner.png'), 'alt' => 'Terrace'],
    ];

    $phone = $settings?->contact_phone ?: '+212 675 932 779';
    $email = $settings?->contact_email ?: 'Ourikabelgika@gmail.com';
@endphp

@section('title', $labels['title'])
@section('meta_description', $labels['description'])
@section('body_class', 'page-home')

@section('content')
    <div class="rb-editorial-home">
        <x-hero :settings="$settings" />

        <section id="about" class="rb-editorial-section rb-editorial-section--cream rb-editorial-about">
            <div class="rb-editorial-shell">
                <div class="rb-editorial-heading rb-editorial-heading--story rb-reveal">
                    <p class="rb-editorial-kicker">{{ $labels['about_label'] }}</p>
                    <h2 class="rb-editorial-title">{{ $storyTitle ?: $labels['about_title'] }}</h2>
                    <div class="rb-editorial-separator"></div>
                    <p class="rb-editorial-copy rb-editorial-copy--story rb-editorial-copy--wide">{{ $storyIntro }}</p>
                </div>

                <div class="rb-editorial-values rb-editorial-values--story rb-reveal">
                    @foreach($labels['about_values'] as $value)
                        <div class="rb-editorial-value">
                            <div class="rb-editorial-value__line"></div>
                            <p>{{ $value }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="rb-editorial-banner rb-reveal">
                    <img src="{{ asset('template/img/about/about_1.png') }}" alt="{{ $storyTitle ?: $labels['about_title'] }}">
                </div>

                @if($hostStoryPage || $hostParagraphs->isNotEmpty())
                    <div class="rb-editorial-split rb-editorial-split--host rb-reveal">
                        <div class="rb-editorial-split__media">
                            <img src="{{ asset('template/img/about/2.png') }}" alt="{{ $hostTitle }}">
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

                @if(collect($rooms)->isEmpty())
                    <p class="rb-editorial-empty">{{ $labels['rooms_empty'] }}</p>
                @else
                    <div class="rb-editorial-room-grid">
                        @foreach(collect($rooms)->take(4) as $room)
                            @php
                                $roomTitle = trim((string) ($t($room->title) ?? 'Room'));
                                $roomImage = !empty($room->featured_image) ? asset($room->featured_image) : asset('template/img/offers/' . (($loop->iteration % 3) + 1) . '.png');
                            @endphp
                            <article class="rb-editorial-room-card rb-reveal">
                                <img src="{{ $roomImage }}" alt="{{ $roomTitle }}">
                                <div class="rb-editorial-room-card__overlay"></div>
                                <div class="rb-editorial-room-card__body">
                                    <p class="rb-editorial-kicker">{{ $roomTitle }}</p>
                                    <a href="{{ route('rooms.show', $room->slug) }}" class="rb-editorial-button">
                                        {{ $labels['rooms_cta'] }}
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="experiences" class="rb-editorial-section rb-editorial-section--cream rb-editorial-experiences">
            <div class="rb-editorial-shell">
                <div class="rb-editorial-heading rb-reveal">
                    <p class="rb-editorial-kicker">{{ $labels['experiences_label'] }}</p>
                    <h2 class="rb-editorial-title">{{ $labels['experiences_title'] }}</h2>
                    <div class="rb-editorial-separator"></div>
                </div>

                @if(collect($experiences)->isEmpty())
                    <p class="rb-editorial-empty">{{ $labels['experiences_empty'] }}</p>
                @else
                    <div class="rb-editorial-experience-grid">
                        @foreach(collect($experiences)->take(6) as $experience)
                            @php
                                $experienceTitle = trim((string) ($t($experience->title) ?? 'Experience'));
                                $experienceDesc = trim((string) ($t($experience->short_description) ?? $t($experience->description) ?? ''));
                                $experienceImage = $experienceImages[$loop->index % count($experienceImages)];
                            @endphp
                            <article class="rb-editorial-experience-card rb-reveal">
                                <div class="rb-editorial-experience-card__image">
                                    <img src="{{ $experienceImage }}" alt="{{ $experienceTitle }}">
                                </div>
                                <h3>{{ $experienceTitle }}</h3>
                                <div class="rb-editorial-separator rb-editorial-separator--left rb-editorial-separator--short"></div>
                                <p>{{ \Illuminate\Support\Str::limit($experienceDesc, 110) }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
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
                                class="{{ !empty($image['tall']) ? 'is-tall' : '' }}"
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
                            <label for="home_phone">{{ $labels['contact_dates'] }}</label>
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
