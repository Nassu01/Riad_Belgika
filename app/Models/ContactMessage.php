<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'locale',
        'status',
    ];

    protected function casts(): array
    {
        return [];
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', 'new');
    }
}