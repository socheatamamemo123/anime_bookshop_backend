<?php

namespace App\Models;

// CHANGE THIS - use MongoDB instead of regular Eloquent
use MongoDB\Laravel\Eloquent\Model;

class Book extends Model
{
    protected $connection = 'mongodb';
    protected $appends = ['cover_url'];

    public function getCoverUrlAttribute(): string
    {
        $cover = $this->cover_image ?? '';
        if (!$cover) return '';
        return str_starts_with($cover, 'http') ? $cover : asset($cover);
    }

    protected $fillable = [
        'anime_id',
        'title',
        'author_name',
        'volume',
        'price',
        'stock',
        'category',
        'cover_image',
        'description',
        'is_winner',
        'is_bestseller',
        'in_newyear_promo',
        'is_gift_pick',
    ];

    protected $casts = [
        'is_winner' => 'boolean',
        'is_bestseller' => 'boolean',
        'in_newyear_promo' => 'boolean',
        'is_gift_pick' => 'boolean',
    ];
}
