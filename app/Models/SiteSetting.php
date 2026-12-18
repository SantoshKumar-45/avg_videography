<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value'];

    /**
     * Default studio settings when DB keys are not yet customized.
     */
    public static function defaults(): array
    {
        return [
            'studio_name' => 'Anuj Films',
            'hero_subtitle_1' => 'Wedding • Pre-Wedding • Drone • Commercial',
            'hero_title_1' => 'Cinematic Storytelling',
            'hero_subtitle_2' => 'Capturing Emotions in 4K Ultra HD',
            'hero_title_2' => 'Anuj Films Studio',
            'hero_subtitle_3' => 'Based in Ranchi • Available Outstation',
            'hero_title_3' => 'Memories Forever',
            'about_subtitle' => 'About Anuj Films',
            'about_heading' => 'Who We Are?',
            'about_description' => 'Anuj Films is a Ranchi-based creative videography and photography production house specializing in cinematic wedding films, pre-wedding shoots, drone aerials, music videos, and commercial brand stories.',
            'about_image_1' => 'img/about/about-1.jpg',
            'about_image_2' => 'img/about/about-2.jpg',
            'about_image_3' => 'img/about/about-3.jpg',
            'address' => 'Nagri, Ranchi, Jharkhand, India',
            'phone_primary' => '7779858276',
            'phone_secondary' => '9572165092',
            'email' => 'AnujVdo@gmail.com',
            'map_query' => 'Nagri Ranchi Jharkhand India',
            'instagram_url' => 'https://instagram.com/anujfilms',
            'youtube_url' => 'https://youtube.com',
            'facebook_url' => 'https://facebook.com',
            'twitter_url' => '#',
            'cta_title' => 'Fresh Ideas, Fresh Moments Giving Wings to your Stories.',
            'cta_subtitle' => 'Anuj Films — Wedding, Commercial & Event Production House, Ranchi',
            'counter_projects' => '230',
            'counter_clients' => '1068',
            'counter_perspectives' => '120',
            'counter_awards' => '18',
        ];
    }

    /**
     * Return all settings merged with defaults safely.
     */
    public static function allMap(): array
    {
        $defaults = self::defaults();

        if (!Schema::hasTable('site_settings')) {
            return $defaults;
        }

        $stored = self::pluck('value', 'key')->toArray();

        return array_merge($defaults, $stored);
    }

    /**
     * Upsert multiple key-value pairs.
     */
    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            self::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
