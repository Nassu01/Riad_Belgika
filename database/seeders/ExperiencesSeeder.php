<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperiencesSeeder extends Seeder
{
    public function run(): void
    {
        Experience::query()->delete();

        $experiences = [
            [
                'slug' => 'spa-wellness',
                'image' => 'img/e1.png',
                'title' => ['fr' => 'Spa & Bien-etre', 'en' => 'Spa & Wellness', 'ar' => 'السبا والعافية'],
                'text' => [
                    'fr' => 'Offrez-vous une serenite absolue dans notre espace bien-etre luxueux.',
                    'en' => 'Indulge in absolute serenity in our luxurious wellness space.',
                    'ar' => 'استمتع بالسكينة المطلقة في فضاء العافية الفاخر لدينا.',
                ],
            ],
            [
                'slug' => 'concierge',
                'image' => 'img/e2.png',
                'title' => ['fr' => 'Conciergerie', 'en' => 'Concierge', 'ar' => 'الكونسيرج'],
                'text' => [
                    'fr' => 'Chaque besoin anticipe, chaque souhait exauce avec discretion.',
                    'en' => 'Every need anticipated, every wish fulfilled with discretion.',
                    'ar' => 'كل احتياج متوقع، وكل رغبة ملباة بكل خصوصية.',
                ],
            ],
            [
                'slug' => 'atlas-hiking',
                'image' => 'img/e3.jpg',
                'title' => ['fr' => 'Randonnee Atlas', 'en' => 'Atlas Hiking', 'ar' => 'المشي في الاطلس'],
                'text' => [
                    'fr' => 'Decouvrez les tresors caches de l Atlas en toute intimite.',
                    'en' => "Discover the Atlas Mountains' hidden gems in complete privacy.",
                    'ar' => 'اكتشف كنوز جبال الاطلس المخفية في خصوصية تامة.',
                ],
            ],
            [
                'slug' => 'paragliding',
                'image' => 'img/e4.jpg',
                'title' => ['fr' => 'Parapente', 'en' => 'Paragliding', 'ar' => 'الطيران الشراعي'],
                'text' => [
                    'fr' => 'Survolez l Atlas et creez des souvenirs inoubliables.',
                    'en' => 'Soar above the Atlas and create unforgettable memories.',
                    'ar' => 'حلق فوق الاطلس واصنع ذكريات لا تنسى.',
                ],
            ],
            [
                'slug' => 'camel-rides',
                'image' => 'img/e5.jpg',
                'title' => ['fr' => 'Balades a dos de chameau', 'en' => 'Camel Rides', 'ar' => 'جولات الجمال'],
                'text' => [
                    'fr' => 'Traversez des paysages anciens dans une tradition intemporelle.',
                    'en' => 'Traverse ancient landscapes in timeless tradition.',
                    'ar' => 'اعبر المناظر العتيقة في تجربة خالدة.',
                ],
            ],
            [
                'slug' => 'private-evenings',
                'image' => 'img/e6.jpg',
                'title' => ['fr' => 'Soirees privees', 'en' => 'Private Evenings', 'ar' => 'امسيات خاصة'],
                'text' => [
                    'fr' => 'Des instants exclusifs sous les etoiles, empreints d elegance.',
                    'en' => 'Exclusive moments under the stars, wrapped in elegance.',
                    'ar' => 'لحظات حصرية تحت النجوم، تكسوها الاناقة.',
                ],
            ],
        ];

        foreach ($experiences as $index => $experience) {
            Experience::create([
                'title' => $experience['title'],
                'slug' => $experience['slug'],
                'short_description' => $experience['text'],
                'description' => $experience['text'],
                'featured_image' => $experience['image'],
                'gallery_images' => [],
                'is_published' => true,
                'sort_order' => $index + 1,
                'meta_title' => [
                    'fr' => $experience['title']['fr'] . ' | Riad Belgika',
                    'en' => $experience['title']['en'] . ' | Riad Belgika',
                    'ar' => $experience['title']['ar'] . ' | رياض بلجيكا',
                ],
                'meta_description' => $experience['text'],
                'og_image' => null,
            ]);
        }
    }
}
