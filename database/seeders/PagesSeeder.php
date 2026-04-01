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
                'fr' => 'Notre Histoire',
                'en' => 'Our Story',
                'ar' => 'قصتنا',
            ],

            'subtitle' => [
                'fr' => 'L’âme de Riad Belgika',
                'en' => 'The soul of Riad Belgika',
                'ar' => 'روح رياض بلجيكا',
            ],

            'hero_title' => [
                'fr' => 'Bienvenue dans notre histoire',
                'en' => 'Welcome to our story',
                'ar' => 'مرحبًا بكم في قصتنا',
            ],

            'hero_subtitle' => [
                'fr' => 'Tradition, élégance et hospitalité',
                'en' => 'Tradition, elegance and hospitality',
                'ar' => 'التقاليد والأناقة والضيافة',
            ],

            'hero_description' => [
                'fr' => 'Découvrez l’univers de Riad Belgika, un lieu pensé pour offrir une expérience chaleureuse et raffinée à Marrakech.',
                'en' => 'Discover the world of Riad Belgika, a place designed to offer a warm and refined experience in Marrakech.',
                'ar' => 'اكتشف عالم رياض بلجيكا، مكان صُمم ليمنح تجربة دافئة وراقية في مراكش.',
            ],

            'hero_image' => null,

            'hero_button_text' => [
                'fr' => 'Découvrir les chambres',
                'en' => 'Discover the rooms',
                'ar' => 'اكتشف الغرف',
            ],

            'hero_button_link' => '/rooms',

            'content' => [
                'fr' => 'Riad Belgika est né d’une passion pour l’hospitalité marocaine, l’élégance intemporelle et les séjours authentiques au cœur de Marrakech.',
                'en' => 'Riad Belgika was born from a passion for Moroccan hospitality, timeless elegance and authentic stays in the heart of Marrakech.',
                'ar' => 'وُلد رياض بلجيكا من شغف بالضيافة المغربية والأناقة الخالدة والإقامات الأصيلة في قلب مراكش.',
            ],

            'gallery_images' => [],
            'sections' => [],

            'is_published' => true,
            'sort_order' => 1,

            'meta_title' => [
                'fr' => 'Notre Histoire | Riad Belgika',
                'en' => 'Our Story | Riad Belgika',
                'ar' => 'قصتنا | رياض بلجيكا',
            ],

            'meta_description' => [
                'fr' => 'Découvrez l’histoire de Riad Belgika et l’esprit qui anime ce riad à Marrakech.',
                'en' => 'Discover the story of Riad Belgika and the spirit behind this riad in Marrakech.',
                'ar' => 'اكتشف قصة رياض بلجيكا والروح التي تميز هذا الرياض في مراكش.',
            ],

            'og_image' => null,
        ]);

        Page::create([
            'key' => 'host-story',
            'slug' => 'about/host-story',

            'title' => [
                'fr' => 'L’Histoire de l’Hôte',
                'en' => 'Host Story',
                'ar' => 'قصة المضيف',
            ],

            'subtitle' => [
                'fr' => 'Rencontrez l’âme du lieu',
                'en' => 'Meet the soul behind the place',
                'ar' => 'تعرف على روح المكان',
            ],

            'hero_title' => [
                'fr' => 'Une hospitalité sincère',
                'en' => 'A sincere hospitality',
                'ar' => 'ضيافة صادقة',
            ],

            'hero_subtitle' => [
                'fr' => 'Une vision personnelle du séjour à Marrakech',
                'en' => 'A personal vision of staying in Marrakech',
                'ar' => 'رؤية شخصية للإقامة في مراكش',
            ],

            'hero_description' => [
                'fr' => 'Découvrez le parcours, la vision et l’accueil qui donnent à Riad Belgika son caractère unique.',
                'en' => 'Discover the journey, the vision and the hospitality that give Riad Belgika its unique character.',
                'ar' => 'اكتشف المسار والرؤية والضيافة التي تمنح رياض بلجيكا شخصيته الفريدة.',
            ],

            'hero_image' => null,

            'hero_button_text' => [
                'fr' => 'Nous contacter',
                'en' => 'Contact us',
                'ar' => 'اتصل بنا',
            ],

            'hero_button_link' => '/contact',

            'content' => [
                'fr' => 'Derrière Riad Belgika se trouve une volonté simple : créer un lieu de séjour raffiné, humain et mémorable pour chaque voyageur.',
                'en' => 'Behind Riad Belgika is a simple mission: to create a refined, human and memorable stay for every traveler.',
                'ar' => 'وراء رياض بلجيكا توجد رغبة بسيطة: خلق إقامة راقية وإنسانية ولا تُنسى لكل مسافر.',
            ],

            'gallery_images' => [],
            'sections' => [],

            'is_published' => true,
            'sort_order' => 2,

            'meta_title' => [
                'fr' => 'L’Histoire de l’Hôte | Riad Belgika',
                'en' => 'Host Story | Riad Belgika',
                'ar' => 'قصة المضيف | رياض بلجيكا',
            ],

            'meta_description' => [
                'fr' => 'Découvrez l’histoire et la vision de l’hôte derrière Riad Belgika à Marrakech.',
                'en' => 'Discover the story and vision of the host behind Riad Belgika in Marrakech.',
                'ar' => 'اكتشف قصة ورؤية المضيف وراء رياض بلجيكا في مراكش.',
            ],

            'og_image' => null,
        ]);
    }
}