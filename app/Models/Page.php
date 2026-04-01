<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'title',
        'subtitle',
        'hero_title',
        'hero_subtitle',
        'hero_description',
        'hero_image',
        'hero_button_text',
        'hero_button_link',
        'content',
        'gallery_images',
        'sections',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'sections' => 'array',
            'is_active' => 'boolean',
        ];
    }
}