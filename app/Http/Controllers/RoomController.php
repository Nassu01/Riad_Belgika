<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class RoomController extends Controller
{
    public function index(): View
    {
        $settings = Setting::first();

        $rooms = Room::published()
            ->ordered()
            ->get();

        return view('rooms.index', [
            'settings' => $settings,
            'rooms' => $rooms,
        ]);
    }

    public function show(string $slug): View
    {
        $settings = Setting::first();

        $room = Room::published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('rooms.show', [
            'settings' => $settings,
            'room' => $room,
        ]);
    }
}