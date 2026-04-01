<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'logo',
        'navbar_links',
        'reservation_links',
        'contact_email',
        'contact_phone',
        'contact_address',
        'footer_text',
        'footer_links',
    ];

    protected function casts(): array
    {
        return [
            'navbar_links' => 'array',
            'reservation_links' => 'array',
            'footer_links' => 'array',
        ];
    }
}