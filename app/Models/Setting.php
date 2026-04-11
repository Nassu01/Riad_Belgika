<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_tagline',
        'logo',
        'footer_logo',
        'favicon',
        'navbar_links',
        'footer_links',
        'airbnb_url',
        'booking_url',
        'whatsapp_number',
        'whatsapp_message',
        'contact_email',
        'contact_phone',
        'contact_address',
        'google_maps_url',
        'instagram_url',
        'facebook_url',
        'footer_text',
        'default_meta_title',
        'default_meta_description',
        'hero_image',
    ];

    protected function casts(): array
    {
        return [
            'site_tagline' => 'array',
            'navbar_links' => 'array',
            'footer_links' => 'array',
            'footer_text' => 'array',
            'default_meta_title' => 'array',
            'default_meta_description' => 'array',
        ];
    }
}
