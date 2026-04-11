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
                'ar' => 'Ø­Ù„Ù… ØªØ­Ù‚Ù‚',
            ],
            'subtitle' => [
                'fr' => 'Notre Histoire',
                'en' => 'Our Story',
                'ar' => 'Ù‚ØµØªÙ†Ø§',
            ],
            'hero_title' => [
                'fr' => 'Bienvenue dans notre histoire',
                'en' => 'Welcome to our story',
                'ar' => 'Ù…Ø±Ø­Ø¨Ø§ Ø¨ÙƒÙ… ÙÙŠ Ù‚ØµØªÙ†Ø§',
            ],
            'hero_subtitle' => [
                'fr' => 'Vallee de l Ourika',
                'en' => 'Ourika Valley',
                'ar' => 'ÙˆØ§Ø¯ÙŠ Ø§ÙˆØ±ÙŠÙƒØ§',
            ],
            'hero_description' => [
                'fr' => 'L histoire de Riad Belgika.',
                'en' => 'The story of Riad Belgika.',
                'ar' => 'Ù‚ØµØ© Ø±ÙŠØ§Ø¶ Ø¨Ù„Ø¬ÙŠÙƒØ§.',
            ],
            'hero_image' => null,
            'hero_button_text' => [
                'fr' => 'Decouvrir',
                'en' => 'Discover',
                'ar' => 'Ø§ÙƒØªØ´Ù',
            ],
            'hero_button_link' => '/#about',
            'content' => [
                'fr' => "Niche dans la vallee de l'Ourika, RIAD BELGIKA est la realisation du reve de Madame Habiba. Apres des annees en Belgique, elle est retournee au Maroc pour creer un sanctuaire de luxe intime, partageant son amour pour son pays avec les voyageurs du monde entier.",
                'en' => "Nestled in the Ourika Valley, RIAD BELGIKA is the realization of Madame Habiba's dream. After years in Belgium, she returned to Morocco to create a sanctuary of intimate luxury, sharing her love for her country with travelers from around the world.",
                'ar' => 'ÙÙŠ Ù‚Ù„Ø¨ ÙˆØ§Ø¯ÙŠ Ø§ÙˆØ±ÙŠÙƒØ§ØŒ ÙŠØ¬Ø³Ø¯ RIAD BELGIKA Ø­Ù„Ù… Ø§Ù„Ø³ÙŠØ¯Ø© Ø­Ø¨ÙŠØ¨Ø©. Ø¨Ø¹Ø¯ Ø³Ù†ÙˆØ§Øª ÙÙŠ Ø¨Ù„Ø¬ÙŠÙƒØ§ØŒ Ø¹Ø§Ø¯Øª Ø§Ù„Ù‰ Ø§Ù„Ù…ØºØ±Ø¨ Ù„ØªØµÙ†Ø¹ Ù…Ù„Ø§Ø°Ø§ Ù…Ù† Ø§Ù„Ø±ÙØ§Ù‡ÙŠØ© Ø§Ù„Ø­Ù…ÙŠÙ…Ø©ØŒ ÙˆØªØ´Ø§Ø±Ùƒ Ø­Ø¨Ù‡Ø§ Ù„Ø¨Ù„Ø¯Ù‡Ø§ Ù…Ø¹ Ù…Ø³Ø§ÙØ±ÙŠÙ† Ù…Ù† Ù…Ø®ØªÙ„Ù Ø§Ù†Ø­Ø§Ø¡ Ø§Ù„Ø¹Ø§Ù„Ù….',
            ],
            'gallery_images' => [],
            'sections' => [],
            'is_published' => true,
            'sort_order' => 1,
            'meta_title' => [
                'fr' => 'Notre histoire | Riad Belgika',
                'en' => 'Our Story | Riad Belgika',
                'ar' => 'Ù‚ØµØªÙ†Ø§ | Ø±ÙŠØ§Ø¶ Ø¨Ù„Ø¬ÙŠÙƒØ§',
            ],
            'meta_description' => [
                'fr' => 'Decouvrez l histoire de Riad Belgika.',
                'en' => 'Discover the story of Riad Belgika.',
                'ar' => 'Ø§ÙƒØªØ´Ù Ù‚ØµØ© Ø±ÙŠØ§Ø¶ Ø¨Ù„Ø¬ÙŠÙƒØ§.',
            ],
            'og_image' => null,
        ]);

        Page::create([
            'key' => 'host-story',
            'slug' => 'about/host-story',
            'title' => [
                'fr' => 'Madame Habiba',
                'en' => 'Madame Habiba',
                'ar' => 'Ù…Ø¯Ø§Ù… Ø­Ø¨ÙŠØ¨Ø©',
            ],
            'subtitle' => [
                'fr' => 'Notre Histoire',
                'en' => 'Our Story',
                'ar' => 'Ù‚ØµØªÙ†Ø§',
            ],
            'hero_title' => [
                'fr' => 'Madame Habiba',
                'en' => 'Madame Habiba',
                'ar' => 'Ù…Ø¯Ø§Ù… Ø­Ø¨ÙŠØ¨Ø©',
            ],
            'hero_subtitle' => [
                'fr' => 'L ame du lieu',
                'en' => 'The soul of the place',
                'ar' => 'Ø±ÙˆØ­ Ø§Ù„Ù…ÙƒØ§Ù†',
            ],
            'hero_description' => [
                'fr' => 'Madame Habiba incarne l elegance, la passion et le raffinement.',
                'en' => 'Madame Habiba embodies elegance, passion, and refinement.',
                'ar' => 'ØªØ¬Ø³Ø¯ Ù…Ø¯Ø§Ù… Ø­Ø¨ÙŠØ¨Ø© Ø§Ù„Ø§Ù†Ø§Ù‚Ø© ÙˆØ§Ù„Ø´ØºÙ ÙˆØ§Ù„Ø±Ù‚ÙŠ.',
            ],
            'hero_image' => null,
            'hero_button_text' => [
                'fr' => 'Nous contacter',
                'en' => 'Contact us',
                'ar' => 'Ø§ØªØµÙ„ Ø¨Ù†Ø§',
            ],
            'hero_button_link' => '/#contact',
            'content' => [
                'fr' => 'Madame Habiba incarne l elegance, la passion et le raffinement. Son parcours international et son lien profond avec la culture marocaine se refletent dans chaque detail du riad, offrant aux visiteurs une experience vraiment unique et authentique.',
                'en' => 'Madame Habiba embodies elegance, passion, and refinement. Her international journey and deep connection to Moroccan culture are reflected in every detail of the riad, offering visitors a truly unique and authentic experience.',
                'ar' => 'ØªØ¬Ø³Ø¯ Ù…Ø¯Ø§Ù… Ø­Ø¨ÙŠØ¨Ø© Ø§Ù„Ø§Ù†Ø§Ù‚Ø© ÙˆØ§Ù„Ø´ØºÙ ÙˆØ§Ù„Ø±Ù‚ÙŠ. Ø±Ø­Ù„ØªÙ‡Ø§ Ø§Ù„Ø¯ÙˆÙ„ÙŠØ© ÙˆØ§Ø±ØªØ¨Ø§Ø·Ù‡Ø§ Ø§Ù„Ø¹Ù…ÙŠÙ‚ Ø¨Ø§Ù„Ø«Ù‚Ø§ÙØ© Ø§Ù„Ù…ØºØ±Ø¨ÙŠØ© ÙŠÙ†Ø¹ÙƒØ³Ø§Ù† ÙÙŠ ÙƒÙ„ ØªÙØµÙŠÙ„ Ù…Ù† ØªÙØ§ØµÙŠÙ„ Ø§Ù„Ø±ÙŠØ§Ø¶ØŒ Ù„ÙŠÙ…Ù†Ø­Ø§ Ø§Ù„Ø²ÙˆØ§Ø± ØªØ¬Ø±Ø¨Ø© ÙØ±ÙŠØ¯Ø© ÙˆØ§ØµÙŠÙ„Ø© Ø¨Ø­Ù‚.',
            ],
            'gallery_images' => [],
            'sections' => [],
            'is_published' => true,
            'sort_order' => 2,
            'meta_title' => [
                'fr' => 'Madame Habiba | Riad Belgika',
                'en' => 'Madame Habiba | Riad Belgika',
                'ar' => 'Ù…Ø¯Ø§Ù… Ø­Ø¨ÙŠØ¨Ø© | Ø±ÙŠØ§Ø¶ Ø¨Ù„Ø¬ÙŠÙƒØ§',
            ],
            'meta_description' => [
                'fr' => 'Decouvrez Madame Habiba et l esprit du riad.',
                'en' => 'Discover Madame Habiba and the spirit of the riad.',
                'ar' => 'Ø§ÙƒØªØ´Ù Ù…Ø¯Ø§Ù… Ø­Ø¨ÙŠØ¨Ø© ÙˆØ±ÙˆØ­ Ø§Ù„Ø±ÙŠØ§Ø¶.',
            ],
            'og_image' => null,
        ]);
    }
}
