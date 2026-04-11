<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomsSeeder extends Seeder
{
    public function run(): void
    {
        Room::query()->delete();

        $rooms = [
            ['slug' => 'room-1', 'fr' => 'Room 1', 'en' => 'Room 1', 'ar' => 'الغرفة 1', 'image' => 'img/room1.png', 'order' => 1],
            ['slug' => 'room-2', 'fr' => 'Room 2', 'en' => 'Room 2', 'ar' => 'الغرفة 2', 'image' => 'img/room2.png', 'order' => 2],
            ['slug' => 'room-3', 'fr' => 'Room 3', 'en' => 'Room 3', 'ar' => 'الغرفة 3', 'image' => 'img/room3.png', 'order' => 3],
            ['slug' => 'room-4', 'fr' => 'Room 4', 'en' => 'Room 4', 'ar' => 'الغرفة 4', 'image' => 'img/room4.png', 'order' => 4],
            ['slug' => 'room-5', 'fr' => 'Room 5', 'en' => 'Room 5', 'ar' => 'الغرفة 5', 'image' => 'img/room5.png', 'order' => 5],
            ['slug' => 'room-2-bis', 'fr' => 'Room 2', 'en' => 'Room 2', 'ar' => 'الغرفة 2', 'image' => 'img/room2.png', 'order' => 6],
            ['slug' => 'room-7', 'fr' => 'Room 7', 'en' => 'Room 7', 'ar' => 'الغرفة 7', 'image' => 'img/room7.png', 'order' => 7],
            ['slug' => 'room-4-bis', 'fr' => 'Room 4', 'en' => 'Room 4', 'ar' => 'الغرفة 4', 'image' => 'img/room4.png', 'order' => 8],
        ];

        foreach ($rooms as $room) {
            Room::create([
                'title' => [
                    'fr' => $room['fr'],
                    'en' => $room['en'],
                    'ar' => $room['ar'],
                ],
                'slug' => $room['slug'],
                'short_description' => [
                    'fr' => 'Chambre du Riad Belgika.',
                    'en' => 'Room at Riad Belgika.',
                    'ar' => 'غرفة في رياض بلجيكا.',
                ],
                'description' => [
                    'fr' => 'Une chambre elegante du Riad Belgika.',
                    'en' => 'An elegant room at Riad Belgika.',
                    'ar' => 'غرفة انيقة في رياض بلجيكا.',
                ],
                'capacity' => 2,
                'size' => '25 m2',
                'price_note' => 'On request',
                'featured_image' => $room['image'],
                'gallery_images' => [],
                'is_published' => true,
                'sort_order' => $room['order'],
                'meta_title' => [
                    'fr' => $room['fr'] . ' | Riad Belgika',
                    'en' => $room['en'] . ' | Riad Belgika',
                    'ar' => $room['ar'] . ' | رياض بلجيكا',
                ],
                'meta_description' => [
                    'fr' => 'Decouvrez ' . $room['fr'] . ' au Riad Belgika.',
                    'en' => 'Discover ' . $room['en'] . ' at Riad Belgika.',
                    'ar' => 'اكتشف ' . $room['ar'] . ' في رياض بلجيكا.',
                ],
                'og_image' => null,
            ]);
        }
    }
}
