<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    public function index(): View
    {
        $settings = Setting::first();

        return view('reservation.index', [
            'settings' => $settings,
        ]);
    }

    public function airbnb(): RedirectResponse
    {
        $settings = Setting::first();

        abort_if(blank($settings?->airbnb_url), 404);

        return redirect()->away($settings->airbnb_url);
    }

    public function booking(): RedirectResponse
    {
        $settings = Setting::first();

        abort_if(blank($settings?->booking_url), 404);

        return redirect()->away($settings->booking_url);
    }

    public function whatsapp(): RedirectResponse
    {
        $settings = Setting::first();

        abort_if(blank($settings?->whatsapp_number), 404);

        $number = preg_replace('/\D+/', '', $settings->whatsapp_number);
        $message = urlencode($settings->whatsapp_message ?? '');

        $url = "https://wa.me/{$number}";

        if ($message !== '') {
            $url .= "?text={$message}";
        }

        return redirect()->away($url);
    }
}