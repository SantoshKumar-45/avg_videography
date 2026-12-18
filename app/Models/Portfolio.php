<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Wedding',
        'Pre-Wedding',
        'Engagement',
        'Music Video',
        'Commercial',
        'Reels',
    ];

    protected $fillable = [
        'title',
        'category',
        'tags',
        'video_url',
        'thumbnail_path',
        'grid_size',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getFilterClassAttribute(): string
    {
        return Str::slug($this->category);
    }

    public function getTagListAttribute(): array
    {
        if (!$this->tags) {
            return [$this->category];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->tags))));
    }
}
