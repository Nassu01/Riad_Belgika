<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ReservationController extends Controller
{
    private const DEFAULT_AIRBNB_URL = 'https://www.airbnb.fr/rooms/1384726154797296204?check_in=2026-05-06&check_out=2026-05-14&search_mode=regular_search&category_tag=Tag%3A8678&photo_id=2116809655&source_impression_id=p3_1775882285_P30qogGkiNxfyzKE&previous_page_section_name=1000&federated_search_id=215f6479-1f57-40d6-9869-0b194a820ea0';
    private const DEFAULT_BOOKING_URL = 'https://www.booking.com/hotel/ma/riad-belgika.fr.html?aid=311984&label=riad-belgika-kWJRmGpxDTgnVPQzvlallgS747720102154%3Apl%3Ata%3Ap1%3Ap2%3Aac%3Aap%3Aneg%3Afi%3Atikwd-2429439072186%3Alp1009979%3Ali%3Adec%3Adm%3Appccp%3DUmFuZG9tSVYkc2RlIyh9YXdX6HrtnYy-Ml68sH-ljtU&sid=d409a54cce7a0b77e8fcc42cc232bf12&dest_id=900052601&dest_type=city&dist=0&group_adults=2&group_children=0&hapos=1&hpos=1&no_rooms=1&req_adults=2&req_children=0&room1=A%2CA&sb_price_type=total&sr_order=popularity&srepoch=1775882143&srpvid=ce3f20509d6101da&type=total&ucfs=1&';
    private const DEFAULT_WHATSAPP_NUMBER = '+212 675 932 779';
    private const DEFAULT_WHATSAPP_MESSAGE = 'Bonjour Riad Belgika, je souhaite reserver un sejour.';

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
        $airbnbUrl = $settings?->airbnb_url ?: self::DEFAULT_AIRBNB_URL;

        return redirect()->away($airbnbUrl);
    }

    public function booking(): RedirectResponse
    {
        $settings = Setting::first();
        $bookingUrl = $settings?->booking_url ?: self::DEFAULT_BOOKING_URL;

        return redirect()->away($bookingUrl);
    }

    public function whatsapp(): RedirectResponse
    {
        $settings = Setting::first();

        $number = preg_replace('/\D+/', '', $settings?->whatsapp_number ?: self::DEFAULT_WHATSAPP_NUMBER);
        $message = trim((string) ($settings?->whatsapp_message ?: self::DEFAULT_WHATSAPP_MESSAGE));

        abort_if(blank($number), 404);

        $url = 'https://api.whatsapp.com/send/?phone=' . $number
            . '&text=' . rawurlencode($message)
            . '&type=phone_number&app_absent=0';

        return redirect()->away($url);
    }
}
