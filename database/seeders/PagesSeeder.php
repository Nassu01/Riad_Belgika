<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        Page::query()->delete();

        Page::create([
            'key' => 'story',
            'slug' => 'about/story',
            'title' => [
                'fr' => 'Un reve realise',
                'en' => 'A Dream Realized',
                'ar' => 'حلم تحقق',
            ],
            'subtitle' => [
                'fr' => 'Notre histoire',
                'en' => 'Our Story',
                'ar' => 'قصتنا',
            ],
            'hero_title' => [
                'fr' => 'Bienvenue dans notre histoire',
                'en' => 'Welcome to our story',
                'ar' => 'مرحبا بكم في قصتنا',
            ],
            'hero_subtitle' => [
                'fr' => 'Vallee de l Ourika',
                'en' => 'Ourika Valley',
                'ar' => 'وادي اوريكا',
            ],
            'hero_description' => [
                'fr' => 'L histoire de Riad Belgika.',
                'en' => 'The story of Riad Belgika.',
                'ar' => 'قصة رياض بلجيكا.',
            ],
            'hero_image' => null,
            'hero_button_text' => [
                'fr' => 'Decouvrir',
                'en' => 'Discover',
                'ar' => 'اكتشف',
            ],
            'hero_button_link' => '/#about',
            'content' => [
                'fr' => "Niche dans la vallee de l'Ourika, RIAD BELGIKA est la realisation du reve de Madame Habiba. Apres des annees en Belgique, elle est retournee au Maroc pour creer un sanctuaire de luxe intime, partageant son amour pour son pays avec les voyageurs du monde entier.",
                'en' => "Nestled in the Ourika Valley, RIAD BELGIKA is the realization of Madame Habiba's dream. After years in Belgium, she returned to Morocco to create a sanctuary of intimate luxury, sharing her love for her country with travelers from around the world.",
                'ar' => 'في قلب وادي اوريكا، يجسد RIAD BELGIKA حلم السيدة حبيبة. بعد سنوات في بلجيكا، عادت الى المغرب لتصنع ملاذا من الرفاهية الحميمة، وتشارك حبها لبلدها مع مسافرين من مختلف انحاء العالم.',
            ],
            'gallery_images' => [],
            'sections' => [],
            'is_published' => true,
            'sort_order' => 1,
            'meta_title' => [
                'fr' => 'Notre histoire | Riad Belgika',
                'en' => 'Our Story | Riad Belgika',
                'ar' => 'قصتنا | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Decouvrez l histoire de Riad Belgika.',
                'en' => 'Discover the story of Riad Belgika.',
                'ar' => 'اكتشف قصة رياض بلجيكا.',
            ],
            'og_image' => null,
        ]);

        Page::create([
            'key' => 'host-story',
            'slug' => 'about/host-story',
            'title' => [
                'fr' => 'Madame Habiba',
                'en' => 'Madame Habiba',
                'ar' => 'مدام حبيبة',
            ],
            'subtitle' => [
                'fr' => 'Notre histoire',
                'en' => 'Our Story',
                'ar' => 'قصتنا',
            ],
            'hero_title' => [
                'fr' => 'Madame Habiba',
                'en' => 'Madame Habiba',
                'ar' => 'مدام حبيبة',
            ],
            'hero_subtitle' => [
                'fr' => 'L ame du lieu',
                'en' => 'The soul of the place',
                'ar' => 'روح المكان',
            ],
            'hero_description' => [
                'fr' => 'Madame Habiba incarne l elegance, la passion et le raffinement.',
                'en' => 'Madame Habiba embodies elegance, passion, and refinement.',
                'ar' => 'تجسد مدام حبيبة الاناقة والشغف والرقي.',
            ],
            'hero_image' => null,
            'hero_button_text' => [
                'fr' => 'Nous contacter',
                'en' => 'Contact us',
                'ar' => 'اتصل بنا',
            ],
            'hero_button_link' => '/#contact',
            'content' => [
                'fr' => 'Madame Habiba incarne l elegance, la passion et le raffinement. Son parcours international et son lien profond avec la culture marocaine se refletent dans chaque detail du riad, offrant aux visiteurs une experience vraiment unique et authentique.',
                'en' => 'Madame Habiba embodies elegance, passion, and refinement. Her international journey and deep connection to Moroccan culture are reflected in every detail of the riad, offering visitors a truly unique and authentic experience.',
                'ar' => 'تجسد مدام حبيبة الاناقة والشغف والرقي. رحلتها الدولية وارتباطها العميق بالثقافة المغربية ينعكسان في كل تفصيل من تفاصيل الرياض، ليمنحا الزوار تجربة فريدة واصيلة بحق.',
            ],
            'gallery_images' => [],
            'sections' => [],
            'is_published' => true,
            'sort_order' => 2,
            'meta_title' => [
                'fr' => 'Madame Habiba | Riad Belgika',
                'en' => 'Madame Habiba | Riad Belgika',
                'ar' => 'مدام حبيبة | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Decouvrez Madame Habiba et l esprit du riad.',
                'en' => 'Discover Madame Habiba and the spirit of the riad.',
                'ar' => 'اكتشف مدام حبيبة وروح الرياض.',
            ],
            'og_image' => null,
        ]);
    }
}
