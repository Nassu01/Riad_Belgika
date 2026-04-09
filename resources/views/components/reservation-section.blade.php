@props([
    'settings' => null,
    'embedded' => false,
    'headingTag' => 'h2',
    'sectionId' => null,
])

@php
    $locale = app()->getLocale();

    $labels = match ($locale) {
        'en' => [
            'heading' => 'Reserve Your Stay',
            'intro' => 'Book directly or contact us instantly via WhatsApp for a personalized experience.',
            'query' => 'For reservation or query?',
            'or' => 'OR',
            'subject' => 'Reservation request',
            'name' => 'Full Name',
            'email' => 'Email Address',
            'phone' => 'Phone Number',
            'message' => 'Message',
            'message_placeholder' => 'Tell us your dates, number of guests, preferred room, and any special request.',
            'submit' => 'Send Reservation Request',
            'success' => 'Your message has been sent successfully.',
        ],
        'ar' => [
            'heading' => '???? ??????',
            'intro' => '???? ?????? ?? ????? ???? ????? ??? ?????? ?????? ??? ????? ?????.',
            'query' => '????? ?? ??????????',
            'or' => '??',
            'subject' => '??? ???',
            'name' => '????? ??????',
            'email' => '?????? ??????????',
            'phone' => '??? ??????',
            'message' => '???????',
            'message_placeholder' => '?????? ???????? ???? ?????? ??????? ??????? ??? ??? ???.',
            'submit' => '????? ??? ?????',
            'success' => '?? ????? ?????? ?????.',
        ],
        default => [
            'heading' => 'Réservez Votre Séjour',
            'intro' => 'Réservez directement ou contactez-nous instantanément via WhatsApp pour une expérience personnalisée.',
            'query' => 'Pour une réservation ou une demande ?',
            'or' => 'OU',
            'subject' => 'Demande de réservation',
            'name' => 'Nom complet',
            'email' => 'Adresse email',
            'phone' => 'Téléphone',
            'message' => 'Message',
            'message_placeholder' => 'Indiquez vos dates, le nombre de voyageurs, la chambre souhaitée et toute demande particulière.',
            'submit' => 'Envoyer la demande',
            'success' => 'Votre message a été envoyé avec succès.',
        ],
    };

    $sectionClasses = 'rb-reservation';

    if ($embedded) {
        $sectionClasses .= ' rb-reservation--embedded';
    }
@endphp

<section @if($sectionId) id="{{ $sectionId }}" @endif class="{{ $sectionClasses }}">
    <div class="rb-reservation__container">
        <div class="rb-reservation__heading rb-reveal">
            <<?= $headingTag ?> class="rb-reservation__title">{{ $labels['heading'] }}</<?= $headingTag ?>>
            <div class="rb-reservation__divider"></div>
            <p class="rb-reservation__intro">{{ $labels['intro'] }}</p>
        </div>

        <div class="rb-reservation__card rb-reveal">
            @if(!empty($settings?->contact_phone) || !empty($settings?->contact_email))
                <div class="rb-reservation__contact-bar">
                    <span class="rb-reservation__contact-label">{{ $labels['query'] }}</span>

                    @if(!empty($settings?->contact_phone))
                        <a href="tel:{{ preg_replace('/\s+/', '', $settings->contact_phone) }}" class="rb-reservation__contact-link">
                            {{ $settings->contact_phone }}
                        </a>
                    @elseif(!empty($settings?->contact_email))
                        <a href="mailto:{{ $settings->contact_email }}" class="rb-reservation__contact-link">
                            {{ $settings->contact_email }}
                        </a>
                    @endif
                </div>
            @endif

            <x-reservation-buttons />

            <div class="rb-reservation__separator">
                <span>{{ $labels['or'] }}</span>
            </div>

            @if(session('success'))
                <div class="rb-reservation__alert rb-reservation__alert--success">
                    {{ session('success') ?: $labels['success'] }}
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="rb-reservation__form" novalidate>
                @csrf

                <input type="hidden" name="subject" value="{{ $labels['subject'] }}">

                <div class="rb-reservation__grid">
                    <div class="rb-reservation__field">
                        <label for="reservation_name">{{ $labels['name'] }}</label>
                        <input
                            type="text"
                            id="reservation_name"
                            name="name"
                            value="{{ old('name') }}"
                            class="@error('name') is-invalid @enderror"
                            required
                        >
                        @error('name')
                            <p class="rb-reservation__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rb-reservation__field">
                        <label for="reservation_email">{{ $labels['email'] }}</label>
                        <input
                            type="email"
                            id="reservation_email"
                            name="email"
                            value="{{ old('email') }}"
                            class="@error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <p class="rb-reservation__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rb-reservation__field">
                        <label for="reservation_phone">{{ $labels['phone'] }}</label>
                        <input
                            type="text"
                            id="reservation_phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="@error('phone') is-invalid @enderror"
                        >
                        @error('phone')
                            <p class="rb-reservation__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rb-reservation__field rb-reservation__field--full">
                        <label for="reservation_message">{{ $labels['message'] }}</label>
                        <textarea
                            id="reservation_message"
                            name="message"
                            rows="6"
                            placeholder="{{ $labels['message_placeholder'] }}"
                            class="@error('message') is-invalid @enderror"
                            required
                        >{{ old('message') }}</textarea>
                        @error('message')
                            <p class="rb-reservation__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="rb-reservation__submit-wrap">
                    <button type="submit" class="rb-reservation__submit">
                        {{ $labels['submit'] }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
