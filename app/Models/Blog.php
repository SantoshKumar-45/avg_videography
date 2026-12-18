<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author_name',
        'category',
        'excerpt',
        'content',
        'quote_text',
        'quote_author',
        'tags',
        'thumbnail_path',
        'published_at',
        'is_published',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean',
    ];

    public function comments()
    {
        return $this->hasMany(BlogComment::class)->where('is_approved', true)->latest();
    }

    public function getTagListAttribute(): array
    {
        if (!$this->tags) {
            return [$this->category];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->tags))));
    }

    public static function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i = 1;
        while (self::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
