<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::query()->delete();

        Setting::create([
            'site_name' => 'Riad Belgika',

            'site_tagline' => [
                'fr' => 'Un séjour authentique au cœur de Marrakech',
                'en' => 'An authentic stay in the heart of Marrakech',
                'ar' => 'إقامة أصيلة في قلب مراكش',
            ],

            'logo' => null,
            'footer_logo' => null,
            'favicon' => null,

            'navbar_links' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About', 'url' => '/about/story'],
                ['label' => 'Rooms', 'url' => '/rooms'],
                ['label' => 'Experience', 'url' => '/experience'],
                ['label' => 'Réserver', 'url' => '/reservation'],
                ['label' => 'Contact', 'url' => '/contact'],
            ],

            'footer_links' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About', 'url' => '/about/story'],
                ['label' => 'Rooms', 'url' => '/rooms'],
                ['label' => 'Experience', 'url' => '/experience'],
                ['label' => 'Contact', 'url' => '/contact'],
            ],

            'airbnb_url' => 'https://www.airbnb.com/',
            'booking_url' => 'https://www.booking.com/',
            'whatsapp_number' => '+212600000000',
            'whatsapp_message' => 'Bonjour, je souhaite réserver un séjour au Riad Belgika.',

            'contact_email' => 'contact@riadbelgika.com',
            'contact_phone' => '+212600000000',
            'contact_address' => 'Marrakech, Maroc',
            'google_maps_url' => null,

            'instagram_url' => null,
            'facebook_url' => null,

            'footer_text' => [
                'fr' => '© Riad Belgika - Tous droits réservés',
                'en' => '© Riad Belgika - All rights reserved',
                'ar' => '© رياض بلجيكا - جميع الحقوق محفوظة',
            ],

            'default_meta_title' => [
                'fr' => 'Riad Belgika - Riad élégant à Marrakech',
                'en' => 'Riad Belgika - Elegant riad in Marrakech',
                'ar' => 'رياض بلجيكا - رياض أنيق في مراكش',
            ],

            'default_meta_description' => [
                'fr' => 'Découvrez Riad Belgika, un riad élégant à Marrakech. Réservez via Airbnb, Booking ou WhatsApp.',
                'en' => 'Discover Riad Belgika, an elegant riad in Marrakech. Book via Airbnb, Booking or WhatsApp.',
                'ar' => 'اكتشف رياض بلجيكا، رياض أنيق في مراكش. احجز عبر Airbnb أو Booking أو واتساب.',
            ],
        ]);
    }
}
