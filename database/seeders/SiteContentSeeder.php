<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    /**
     * Seed default Anuj Films dynamic content.
     */
    public function run()
    {
        SiteSetting::setMany(SiteSetting::defaults());

        if (Service::count() === 0) {
            $services = [
                [
                    'title' => 'Cinematic Wedding Films',
                    'description' => '4K multi-camera wedding coverage with storytelling edits, emotional teasers, and timeless color grading.',
                    'icon_path' => 'img/icons/si-1.png',
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Pre-Wedding & Couple Shoots',
                    'description' => 'Scenic outdoor and destination pre-wedding films crafted with gimbal stability and creative direction.',
                    'icon_path' => 'img/icons/si-2.png',
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Drone & Aerial Cinematography',
                    'description' => '4K licensed aerial shots for grand wedding entries, resorts, real estate, and commercial events.',
                    'icon_path' => 'img/icons/si-3.png',
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Commercials & Music Videos',
                    'description' => 'High-impact brand reels, music videos, corporate aftermovies, and fast social media edits.',
                    'icon_path' => 'img/icons/si-4.png',
                    'sort_order' => 4,
                ],
                [
                    'title' => 'Candid Photography & Albums',
                    'description' => 'Natural candid moments captured alongside traditional rituals, delivered in luxury photo albums.',
                    'icon_path' => 'img/icons/si-1.png',
                    'sort_order' => 5,
                ],
                [
                    'title' => 'Same-Day Edit & Live LED',
                    'description' => 'Instant highlight reels edited on-site for reception playback and live LED wall projection.',
                    'icon_path' => 'img/icons/si-2.png',
                    'sort_order' => 6,
                ],
            ];

            foreach ($services as $service) {
                Service::create($service);
            }
        }

        if (Portfolio::count() === 0) {
            $portfolios = [
                [
                    'title' => 'Ranchi Royal Wedding Teaser',
                    'category' => 'Wedding',
                    'tags' => 'Wedding, 4K Cinema, Drone',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-1.jpg',
                    'grid_size' => 'wide',
                ],
                [
                    'title' => 'Patratu Valley Pre-Wedding',
                    'category' => 'Pre-Wedding',
                    'tags' => 'Pre-Wedding, Gimbal, Sunset',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-2.jpg',
                    'grid_size' => 'small',
                ],
                [
                    'title' => 'Haldi & Sangeet Highlight Reel',
                    'category' => 'Reels',
                    'tags' => 'Reels, Sangeet, Candid',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-3.jpg',
                    'grid_size' => 'small',
                ],
                [
                    'title' => 'Destination Engagement Film',
                    'category' => 'Engagement',
                    'tags' => 'Engagement, Cinematic',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-4.jpg',
                    'grid_size' => 'large',
                ],
                [
                    'title' => 'Jharkhand Folk Music Video',
                    'category' => 'Music Video',
                    'tags' => 'Music Video, 4K, Color Grade',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-5.jpg',
                    'grid_size' => 'small',
                ],
                [
                    'title' => 'Corporate Brand Launch Film',
                    'category' => 'Commercial',
                    'tags' => 'Commercial, Brand Film',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-6.jpg',
                    'grid_size' => 'small',
                ],
                [
                    'title' => 'Grand Reception & Drone Coverage',
                    'category' => 'Wedding',
                    'tags' => 'Wedding, Aerial Drone, Reception',
                    'video_url' => 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
                    'thumbnail_path' => 'img/work/work-7.jpg',
                    'grid_size' => 'wide',
                ],
            ];

            foreach ($portfolios as $item) {
                Portfolio::create($item);
            }
        }

        if (Blog::count() === 0) {
            $blogs = [
                [
                    'title' => 'Best Pre-Wedding Shoot Locations Around Ranchi',
                    'slug' => 'best-pre-wedding-shoot-locations-around-ranchi',
                    'author_name' => 'Anuj Kumar',
                    'category' => 'Pre-Wedding',
                    'excerpt' => 'Discover scenic valleys, waterfalls, and heritage spots near Ranchi for golden-hour couple cinematography.',
                    'content' => "Planning a pre-wedding shoot around Ranchi gives couples access to dramatic hilltops, serene lakes, and lush forest roads within a short drive.\n\nAt Anuj Films, we schedule shoots around sunrise and golden hour so natural warm tones elevate every frame. Pairing gimbal tracking shots with aerial drone reveals creates a truly theatrical story.\n\nReach out early to lock your preferred date and outfit coordination plan!",
                    'quote_text' => 'Great wedding cinematography is not about posing for the camera — it is about capturing natural emotion in perfect light.',
                    'quote_author' => 'Anuj Films Studio',
                    'tags' => 'Ranchi, Pre-Wedding, Drone',
                    'thumbnail_path' => 'img/blog/blog-1.jpg',
                    'published_at' => now()->subDays(12),
                ],
                [
                    'title' => 'How to Prepare for a Cinematic Wedding Film',
                    'slug' => 'how-to-prepare-for-a-cinematic-wedding-film',
                    'author_name' => 'Anuj Films Team',
                    'category' => 'Wedding Tips',
                    'excerpt' => 'Simple timeline, lighting, and venue tips that help your videographer capture cleaner audio and candid reactions.',
                    'content' => "From Haldi mornings to late-night Varmala ceremonies, thoughtful lighting and sound planning make a huge difference in your final wedding film.\n\nAlways allocate 20 minutes before dusk for couple portraits, keep key ritual areas well-lit, and share your event itinerary with our crew beforehand so no family moment is missed.",
                    'quote_text' => 'Twenty minutes of golden-hour planning creates memories your family will rewatch for decades.',
                    'quote_author' => 'Anuj Kumar',
                    'tags' => 'Wedding, Cinematography, Planning',
                    'thumbnail_path' => 'img/blog/blog-2.jpg',
                    'published_at' => now()->subDays(7),
                ],
                [
                    'title' => 'Why 4K Drone Shots Elevate Event Storytelling',
                    'slug' => 'why-4k-drone-shots-elevate-event-storytelling',
                    'author_name' => 'Anuj Films Crew',
                    'category' => 'Gear & Drone',
                    'excerpt' => 'How aerial establishing shots showcase venue scale, baraat energy, and outdoor destination weddings.',
                    'content' => "Aerial cinematography adds scale and grandeur that ground cameras alone cannot achieve. Whether capturing a bustling baraat procession or an open-air resort setup, 4K drone footage ties the entire wedding film together.\n\nOur crew handles safe flight planning and smooth color matching between aerial and ground cameras.",
                    'quote_text' => 'Every great story starts by showing the world your celebration lives in.',
                    'quote_author' => 'Anuj Films Aerial Unit',
                    'tags' => 'Drone, 4K, Wedding Film',
                    'thumbnail_path' => 'img/blog/blog-3.jpg',
                    'published_at' => now()->subDays(2),
                ],
            ];

            foreach ($blogs as $blog) {
                Blog::create($blog);
            }
        }

        if (Testimonial::count() === 0) {
            $testimonials = [
                [
                    'client_name' => 'Rohit & Priya',
                    'client_role' => 'Wedding Client, Ranchi',
                    'message' => 'Anuj Films captured our entire 3-day wedding so beautifully. Every family member teared up watching the cinematic teaser!',
                    'avatar_path' => 'img/testimonial/ta-1.jpg',
                ],
                [
                    'client_name' => 'Aman Verma',
                    'client_role' => 'Pre-Wedding Shoot, Patratu',
                    'message' => 'Super professional crew, punctual, and creative drone shots. Delivery was fast and the 4K color grading looked like a movie.',
                    'avatar_path' => 'img/testimonial/ta-2.jpg',
                ],
                [
                    'client_name' => 'Neha & Saurabh',
                    'client_role' => 'Engagement & Reception',
                    'message' => 'Best videography team in Ranchi! Their same-day edit reel at our reception amazed every single guest.',
                    'avatar_path' => 'img/testimonial/ta-3.jpg',
                ],
            ];

            foreach ($testimonials as $testimonial) {
                Testimonial::create($testimonial);
            }
        }
    }
}
