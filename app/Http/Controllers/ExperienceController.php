<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class ExperienceController extends Controller
{
    public function index(): View
    {
        $settings = Setting::first();

        $experiences = Experience::published()
            ->ordered()
            ->get();

        return view('experience.index', [
            'settings' => $settings,
            'experiences' => $experiences,
        ]);
    }
}