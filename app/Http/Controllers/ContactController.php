<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    public function index(): View
    {
        $settings = Setting::first();

        return view('contact.index', [
            'settings' => $settings,
        ]);
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $message = $request->string('message')->toString();

        if ($request->filled('preferred_date')) {
            $message = 'Preferred date: ' . $request->string('preferred_date')->toString() . PHP_EOL . PHP_EOL . $message;
        }

        ContactMessage::create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'phone' => $request->filled('phone') ? $request->string('phone')->toString() : null,
            'subject' => $request->filled('subject') ? $request->string('subject')->toString() : null,
            'message' => $message,
            'locale' => app()->getLocale(),
            'status' => 'new',
        ]);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Votre message a été envoyé avec succès.');
    }
}
