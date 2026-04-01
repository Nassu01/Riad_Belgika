<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Room;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = Setting::first();

        $rooms = Room::published()
            ->ordered()
            ->take(3)
            ->get();

        $experiences = Experience::published()
            ->ordered()
            ->take(3)
            ->get();

        return view('home', [
            'settings' => $settings,
            'rooms' => $rooms,
            'experiences' => $experiences,
        ]);
    }
}