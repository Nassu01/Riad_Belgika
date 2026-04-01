<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomsSeeder extends Seeder
{
    public function run(): void
    {
        Room::query()->delete();

        Room::create([
            'title' => [
                'fr' => 'Chambre Atlas',
                'en' => 'Atlas Room',
                'ar' => 'غرفة أطلس',
            ],
            'slug' => 'chambre-atlas',
            'short_description' => [
                'fr' => 'Une chambre élégante et lumineuse pour un séjour paisible.',
                'en' => 'An elegant and bright room for a peaceful stay.',
                'ar' => 'غرفة أنيقة ومشرقة لإقامة هادئة.',
            ],
            'description' => [
                'fr' => 'La Chambre Atlas offre une atmosphère chaleureuse avec une décoration raffinée, idéale pour découvrir Marrakech dans le confort.',
                'en' => 'The Atlas Room offers a warm atmosphere with refined decor, ideal for discovering Marrakech in comfort.',
                'ar' => 'توفر غرفة أطلس أجواء دافئة مع ديكور راقٍ، مثالية لاكتشاف مراكش براحة.',
            ],
            'capacity' => 2,
            'size' => '25 m²',
            'price_note' => 'À partir de 120€ / nuit',
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 1,
            'meta_title' => [
                'fr' => 'Chambre Atlas | Riad Belgika',
                'en' => 'Atlas Room | Riad Belgika',
                'ar' => 'غرفة أطلس | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Découvrez la Chambre Atlas de Riad Belgika, une chambre élégante pour un séjour raffiné à Marrakech.',
                'en' => 'Discover the Atlas Room at Riad Belgika, an elegant room for a refined stay in Marrakech.',
                'ar' => 'اكتشف غرفة أطلس في رياض بلجيكا، غرفة أنيقة لإقامة راقية في مراكش.',
            ],
            'og_image' => null,
        ]);

        Room::create([
            'title' => [
                'fr' => 'Suite Bahia',
                'en' => 'Bahia Suite',
                'ar' => 'جناح البهية',
            ],
            'slug' => 'suite-bahia',
            'short_description' => [
                'fr' => 'Une suite spacieuse avec une ambiance intimiste et raffinée.',
                'en' => 'A spacious suite with an intimate and refined atmosphere.',
                'ar' => 'جناح واسع بأجواء حميمة وراقية.',
            ],
            'description' => [
                'fr' => 'La Suite Bahia combine espace, confort et charme marocain dans un cadre idéal pour une escapade haut de gamme.',
                'en' => 'The Bahia Suite combines space, comfort and Moroccan charm in an ideal setting for a premium getaway.',
                'ar' => 'يجمع جناح البهية بين المساحة والراحة والسحر المغربي في أجواء مثالية لإقامة راقية.',
            ],
            'capacity' => 3,
            'size' => '35 m²',
            'price_note' => 'À partir de 170€ / nuit',
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 2,
            'meta_title' => [
                'fr' => 'Suite Bahia | Riad Belgika',
                'en' => 'Bahia Suite | Riad Belgika',
                'ar' => 'جناح البهية | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Découvrez la Suite Bahia de Riad Belgika, une suite spacieuse et élégante à Marrakech.',
                'en' => 'Discover the Bahia Suite at Riad Belgika, a spacious and elegant suite in Marrakech.',
                'ar' => 'اكتشف جناح البهية في رياض بلجيكا، جناح واسع وأنيق في مراكش.',
            ],
            'og_image' => null,
        ]);

        Room::create([
            'title' => [
                'fr' => 'Suite Majorelle',
                'en' => 'Majorelle Suite',
                'ar' => 'جناح ماجوريل',
            ],
            'slug' => 'suite-majorelle',
            'short_description' => [
                'fr' => 'Une suite inspirée par les couleurs et la douceur de Marrakech.',
                'en' => 'A suite inspired by the colors and softness of Marrakech.',
                'ar' => 'جناح مستوحى من ألوان وهدوء مراكش.',
            ],
            'description' => [
                'fr' => 'La Suite Majorelle propose une expérience raffinée avec une décoration soignée, parfaite pour un séjour mémorable.',
                'en' => 'The Majorelle Suite offers a refined experience with careful decoration, perfect for a memorable stay.',
                'ar' => 'يوفر جناح ماجوريل تجربة راقية مع ديكور أنيق، مثالي لإقامة لا تُنسى.',
            ],
            'capacity' => 2,
            'size' => '30 m²',
            'price_note' => 'À partir de 150€ / nuit',
            'featured_image' => null,
            'gallery_images' => [],
            'is_published' => true,
            'sort_order' => 3,
            'meta_title' => [
                'fr' => 'Suite Majorelle | Riad Belgika',
                'en' => 'Majorelle Suite | Riad Belgika',
                'ar' => 'جناح ماجوريل | رياض بلجيكا',
            ],
            'meta_description' => [
                'fr' => 'Découvrez la Suite Majorelle de Riad Belgika, une suite élégante pour un séjour d’exception à Marrakech.',
                'en' => 'Discover the Majorelle Suite at Riad Belgika, an elegant suite for an exceptional stay in Marrakech.',
                'ar' => 'اكتشف جناح ماجوريل في رياض بلجيكا، جناح أنيق لإقامة استثنائية في مراكش.',
            ],
            'og_image' => null,
        ]);
    }
}