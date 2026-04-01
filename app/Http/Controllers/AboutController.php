<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AboutController extends Controller
{
    public function story(): View
    {
        $settings = Setting::first();

        $page = Page::published()
            ->where('key', 'story')
            ->firstOrFail();

        return view('about.story', [
            'settings' => $settings,
            'page' => $page,
        ]);
    }

    public function hostStory(): View
    {
        $settings = Setting::first();

        $page = Page::published()
            ->where('key', 'host-story')
            ->firstOrFail();

        return view('about.host-story', [
            'settings' => $settings,
            'page' => $page,
        ]);
    }
}