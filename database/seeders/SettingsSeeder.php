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
                'fr' => 'Luxe discret, intimite et tranquillite dans la vallee de l Ourika.',
                'en' => 'Discreet luxury, intimacy, and tranquility in the Ourika Valley.',
                'ar' => 'رفاهية هادئة وحميمية وسكينة في وادي اوريكا.',
            ],
            'logo' => 'img/Logo.png',
            'footer_logo' => 'img/Logo.png',
            'favicon' => null,
            'navbar_links' => [],
            'footer_links' => [],
            'airbnb_url' => 'https://www.airbnb.fr/rooms/1384726154797296204?check_in=2026-05-06&check_out=2026-05-14&search_mode=regular_search&category_tag=Tag%3A8678&photo_id=2116809655&source_impression_id=p3_1775882285_P30qogGkiNxfyzKE&previous_page_section_name=1000&federated_search_id=215f6479-1f57-40d6-9869-0b194a820ea0',
            'booking_url' => 'https://www.booking.com/hotel/ma/riad-belgika.fr.html?aid=311984&label=riad-belgika-kWJRmGpxDTgnVPQzvlallgS747720102154%3Apl%3Ata%3Ap1%3Ap2%3Aac%3Aap%3Aneg%3Afi%3Atikwd-2429439072186%3Alp1009979%3Ali%3Adec%3Adm%3Appccp%3DUmFuZG9tSVYkc2RlIyh9YXdX6HrtnYy-Ml68sH-ljtU&sid=d409a54cce7a0b77e8fcc42cc232bf12&dest_id=900052601&dest_type=city&dist=0&group_adults=2&group_children=0&hapos=1&hpos=1&no_rooms=1&req_adults=2&req_children=0&room1=A%2CA&sb_price_type=total&sr_order=popularity&srepoch=1775882143&srpvid=ce3f20509d6101da&type=total&ucfs=1&',
            'whatsapp_number' => '+212 675 932 779',
            'whatsapp_message' => 'Bonjour, je souhaite reserver un sejour au Riad Belgika.',
            'contact_email' => 'Ourikabelgika@gmail.com',
            'contact_phone' => '+212 675 932 779',
            'contact_address' => 'Ourika Valley, Marrakech, Morocco',
            'google_maps_url' => null,
            'instagram_url' => null,
            'facebook_url' => null,
            'footer_text' => [
                'fr' => '© Riad Belgika - Tous droits reserves',
                'en' => '© Riad Belgika - All rights reserved',
                'ar' => '© رياض بلجيكا - جميع الحقوق محفوظة',
            ],
            'default_meta_title' => [
                'fr' => 'Riad Belgika',
                'en' => 'Riad Belgika',
                'ar' => 'رياض بلجيكا',
            ],
            'default_meta_description' => [
                'fr' => 'Riad Belgika dans la vallee de l Ourika.',
                'en' => 'Riad Belgika in the Ourika Valley.',
                'ar' => 'رياض بلجيكا في وادي اوريكا.',
            ],
            'hero_image' => 'img/hero.png',
        ]);
    }
}
