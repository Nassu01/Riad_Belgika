<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperiencesSeeder extends Seeder
{
    public function run(): void
    {
        Experience::query()->delete();

        Experience::create([
            'title' => [
                'fr' => 'Cours de cuisine marocaine',
                'en' => 'Moroccan cooking class',
                'ar' => 'درس في الطبخ المغربي',
            ],
            'slug' => 'cours-cuisine-marocaine',
            'short_description' => [
                'fr' => 'Apprenez à préparer des plats marocains traditionnels.',
                'en' => 'Learn how to prepare traditional Moroccan dishes.',
                'ar' => 'تعلم كيفية تحضير الأطباق المغربية التقليدية.',
            ],
            'description' => [
                'fr' => 'Participez à une expérience culinaire authentique et découvrez les saveurs du Maroc dans une ambiance conviviale.',
                'en' => 'Join an authentic culinary experience and discover the flavors of Morocco in a friendly atmosphere.',
                'ar' => 'شارك في تجربة طهو أصيلة واكتشف نكهات المغرب في أجواء ودية.',
            ],
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 1,
            'meta_title' => [
                'fr' => 'Cours de cuisine marocaine | Riad Belgika',
                'en' => 'Moroccan cooking class | Riad Belgika',
                'ar' => 'درس في الطبخ المغربي | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Vivez une expérience culinaire unique à Marrakech avec un cours de cuisine marocaine.',
                'en' => 'Enjoy a unique culinary experience in Marrakech with a Moroccan cooking class.',
                'ar' => 'استمتع بتجربة طهو فريدة في مراكش مع درس في الطبخ المغربي.',
            ],
            'og_image' => null,
        ]);

        Experience::create([
            'title' => [
                'fr' => 'Excursion dans la médina',
                'en' => 'Medina excursion',
                'ar' => 'جولة في المدينة القديمة',
            ],
            'slug' => 'excursion-medina',
            'short_description' => [
                'fr' => 'Explorez la médina et ses trésors cachés.',
                'en' => 'Explore the medina and its hidden treasures.',
                'ar' => 'استكشف المدينة القديمة وكنوزها المخفية.',
            ],
            'description' => [
                'fr' => 'Partez à la découverte des ruelles, souks et monuments emblématiques de Marrakech avec une expérience immersive.',
                'en' => 'Discover the alleys, souks and iconic monuments of Marrakech through an immersive experience.',
                'ar' => 'اكتشف أزقة وأسواق ومعالم مراكش الشهيرة من خلال تجربة غامرة.',
            ],
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 2,
            'meta_title' => [
                'fr' => 'Excursion dans la médina | Riad Belgika',
                'en' => 'Medina excursion | Riad Belgika',
                'ar' => 'جولة في المدينة القديمة | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Découvrez la médina de Marrakech avec une excursion authentique proposée par Riad Belgika.',
                'en' => 'Discover the Marrakech medina through an authentic excursion offered by Riad Belgika.',
                'ar' => 'اكتشف المدينة القديمة في مراكش من خلال جولة أصيلة يقدمها رياض بلجيكا.',
            ],
            'og_image' => null,
        ]);

        Experience::create([
            'title' => [
                'fr' => 'Dîner romantique sur rooftop',
                'en' => 'Romantic rooftop dinner',
                'ar' => 'عشاء رومانسي على السطح',
            ],
            'slug' => 'diner-rooftop-romantique',
            'short_description' => [
                'fr' => 'Profitez d’un dîner raffiné avec vue sur Marrakech.',
                'en' => 'Enjoy a refined dinner overlooking Marrakech.',
                'ar' => 'استمتع بعشاء راقٍ مع إطلالة على مراكش.',
            ],
            'description' => [
                'fr' => 'Offrez-vous un moment unique sur le rooftop du riad avec une ambiance intime, une cuisine soignée et une vue magnifique.',
                'en' => 'Treat yourself to a unique moment on the riad rooftop with an intimate atmosphere, refined cuisine and a beautiful view.',
                'ar' => 'استمتع بلحظة فريدة على سطح الرياض مع أجواء حميمة ومطبخ راقٍ وإطلالة جميلة.',
            ],
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 3,
            'meta_title' => [
                'fr' => 'Dîner romantique sur rooftop | Riad Belgika',
                'en' => 'Romantic rooftop dinner | Riad Belgika',
                'ar' => 'عشاء رومانسي على السطح | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Vivez un dîner romantique sur rooftop à Marrakech avec l’expérience signée Riad Belgika.',
                'en' => 'Enjoy a romantic rooftop dinner in Marrakech with the Riad Belgika experience.',
                'ar' => 'استمتع بعشاء رومانسي على السطح في مراكش مع تجربة رياض بلجيكا.',
            ],
            'og_image' => null,
        ]);
        Experience::create([
            'title' => [
                'fr' => 'Immersion culturelle',
                'en' => 'Cultural immersion',
                'ar' => 'Ø§Ù†ØºÙ…Ø§Ø³ Ø«Ù‚Ø§ÙÙŠ',
            ],
            'slug' => 'immersion-culturelle',
            'short_description' => [
                'fr' => 'Connectez-vous aux traditions berbÃ¨res et aux artisans locaux.',
                'en' => 'Connect with Berber traditions and local artisans.',
                'ar' => 'ØªØ¹Ø±Ù Ø¹Ù„Ù‰ Ø§Ù„ØªÙ‚Ø§Ù„ÙŠØ¯ Ø§Ù„Ø¨Ø±Ø¨Ø±ÙŠØ© ÙˆØ§Ù„Ø­Ø±ÙÙŠÙŠÙ† Ø§Ù„Ù…Ø­Ù„ÙŠÙŠÙ†.',
            ],
            'description' => [
                'fr' => 'Vivez une rencontre authentique avec les traditions, l artisanat et les gestes du quotidien qui font l Ã¢me de la rÃ©gion.',
                'en' => 'Enjoy an authentic encounter with traditions, craftsmanship and daily rituals that shape the soul of the region.',
                'ar' => 'Ø¹Ø´ ØªØ¬Ø±Ø¨Ø© Ø£ØµÙŠÙ„Ø© Ù…Ø¹ Ø§Ù„ØªÙ‚Ø§Ù„ÙŠØ¯ ÙˆØ§Ù„Ø­Ø±Ù ÙˆØ§Ù„Ø­ÙŠØ§Ø© Ø§Ù„ÙŠÙˆÙ…ÙŠØ© Ø§Ù„ØªÙŠ ØªØ´ÙƒÙ„ Ø±ÙˆØ­ Ø§Ù„Ù…Ù†Ø·Ù‚Ø©.',
            ],
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 4,
            'meta_title' => [
                'fr' => 'Immersion culturelle | Riad Belgika',
                'en' => 'Cultural immersion | Riad Belgika',
                'ar' => 'Ø§Ù†ØºÙ…Ø§Ø³ Ø«Ù‚Ø§ÙÙŠ | Ø±ÙŠØ§Ø¶ Ø¨Ù„Ø¬ÙŠÙƒØ§',
            ],
            'meta_description' => [
                'fr' => 'DÃ©couvrez les traditions, l artisanat et la culture vivante de la rÃ©gion avec Riad Belgika.',
                'en' => 'Discover local traditions, craftsmanship and living culture with Riad Belgika.',
                'ar' => 'Ø§ÙƒØªØ´Ù Ø§Ù„ØªÙ‚Ø§Ù„ÙŠØ¯ ÙˆØ§Ù„Ø­Ø±Ù ÙˆØ§Ù„Ø«Ù‚Ø§ÙØ© Ø§Ù„Ù…Ø­Ù„ÙŠØ© Ù…Ø¹ Ø±ÙŠØ§Ø¶ Ø¨Ù„Ø¬ÙŠÙƒØ§.',
            ],
            'og_image' => null,
        ]);
    }
}
