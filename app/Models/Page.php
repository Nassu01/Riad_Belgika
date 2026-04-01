<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'slug',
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
        'is_published',
        'sort_order',
        'meta_title',
        'meta_description',
        'og_image',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'subtitle' => 'array',
            'hero_title' => 'array',
            'hero_subtitle' => 'array',
            'hero_description' => 'array',
            'hero_button_text' => 'array',
            'content' => 'array',
            'gallery_images' => 'array',
            'sections' => 'array',
            'is_published' => 'boolean',
            'meta_title' => 'array',
            'meta_description' => 'array',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }
}