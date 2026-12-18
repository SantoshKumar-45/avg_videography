<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_dynamic_public_pages_render_seeded_content(): void
    {
        $this->seed(SiteContentSeeder::class);

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('Cinematic Wedding Films')
            ->assertSee('Ranchi Royal Wedding Teaser')
            ->assertSee('Best Pre-Wedding Shoot Locations Around Ranchi');

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('Rohit &amp; Priya', false)
            ->assertSee('Anuj Films');

        $this->get(route('services'))
            ->assertStatus(200)
            ->assertSee('Drone &amp; Aerial Cinematography', false);

        $this->get(route('portfolio'))
            ->assertStatus(200)
            ->assertSee('Patratu Valley Pre-Wedding');

        $this->get(route('blog'))
            ->assertStatus(200)
            ->assertSee('How to Prepare for a Cinematic Wedding Film');

        $this->get(route('blog.show', 'best-pre-wedding-shoot-locations-around-ranchi'))
            ->assertStatus(200)
            ->assertSee('Anuj Kumar');

        $this->get(route('blog.details'))
            ->assertStatus(200);

        $this->get(route('contact'))
            ->assertStatus(200)
            ->assertSee('Nagri, Ranchi, Jharkhand, India');
    }

    public function test_contact_newsletter_and_blog_comment_forms_save_to_database(): void
    {
        $this->seed(SiteContentSeeder::class);

        // Contact form
        $this->post(route('contact.submit'), [
            'name' => 'Vikram Singh',
            'email' => 'vikram@example.com',
            'phone' => '9876543210',
            'website' => 'Wedding Shoot',
            'message' => 'Looking for December wedding videography.',
        ])->assertSessionHas('contact_success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Vikram Singh',
            'email' => 'vikram@example.com',
            'phone' => '9876543210',
            'status' => 'new',
        ]);

        // Newsletter form
        $this->post(route('newsletter.subscribe'), [
            'newsletter_email' => 'fan@example.com',
        ])->assertSessionHas('newsletter_success');

        $this->assertDatabaseHas('newsletter_subscribers', [
            'email' => 'fan@example.com',
        ]);

        // Blog comment
        $blog = Blog::first();
        $this->post(route('blog.comment', $blog), [
            'name' => 'Neha',
            'email' => 'neha@example.com',
            'comment' => 'Great locations around Ranchi!',
        ])->assertSessionHas('comment_success');

        $this->assertDatabaseHas('blog_comments', [
            'blog_id' => $blog->id,
            'name' => 'Neha',
        ]);
    }

    public function test_admin_can_manage_cms_content_and_inquiries(): void
    {
        $admin = User::factory()->create();

        // Add Portfolio item
        $this->actingAs($admin)->post(route('admin.cms.portfolio.store'), [
            'title' => 'Custom Ranchi Film',
            'category' => 'Wedding',
            'tags' => 'Wedding, 4K',
            'grid_size' => 'wide',
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'portfolio']));

        $this->assertDatabaseHas('portfolios', ['title' => 'Custom Ranchi Film']);
        $this->get(route('portfolio'))->assertSee('Custom Ranchi Film');

        // Add Service
        $this->actingAs($admin)->post(route('admin.cms.services.store'), [
            'title' => '4K Live Streaming',
            'description' => 'Multi-cam wedding YouTube live broadcast.',
            'icon_path' => 'img/icons/si-3.png',
            'sort_order' => 1,
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'services']));

        $this->assertDatabaseHas('services', ['title' => '4K Live Streaming']);
        $this->get(route('services'))->assertSee('4K Live Streaming');

        // Add Blog post
        $this->actingAs($admin)->post(route('admin.cms.blogs.store'), [
            'title' => 'Top Wedding Lighting Tips',
            'author_name' => 'Anuj',
            'category' => 'Tips',
            'excerpt' => 'Quick lighting tips.',
            'content' => 'Warm LEDs look awesome for reception stages.',
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'blogs']));

        $this->assertDatabaseHas('blogs', ['slug' => 'top-wedding-lighting-tips']);
        $this->get(route('blog'))->assertSee('Top Wedding Lighting Tips');

        // Update Settings
        $this->actingAs($admin)->post(route('admin.cms.settings.update'), [
            'studio_name' => 'Anuj Films Studio',
            'address' => 'Kanke Road, Ranchi',
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'settings']));

        $this->get(route('contact'))->assertSee('Kanke Road, Ranchi');

        // Toggle inquiry status
        $inquiry = Inquiry::create([
            'name' => 'Caller',
            'email' => 'caller@example.com',
            'message' => 'Call me back',
            'status' => 'new',
        ]);

        $this->actingAs($admin)->get(route('admin.inquiries.index'))
            ->assertStatus(200)
            ->assertSee('Caller');

        $this->actingAs($admin)->patch(route('admin.inquiries.toggle', $inquiry))
            ->assertSessionHas('success');

        $this->assertEquals('replied', $inquiry->fresh()->status);
    }

    public function test_admin_can_update_about_page_and_edit_or_hide_services(): void
    {
        $admin = User::factory()->create();

        // Update About page content
        $this->actingAs($admin)->post(route('admin.cms.about.update'), [
            'about_subtitle' => 'Ranchi Creative House',
            'about_heading' => 'Our Story & Vision',
            'about_description' => 'We create timeless wedding and commercial films in Jharkhand.',
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'about']));

        $this->get(route('about'))
            ->assertStatus(200)
            ->assertSee('Ranchi Creative House')
            ->assertSee('Our Story &amp; Vision', false);

        // Create and then Edit + Hide a service
        $service = Service::create([
            'title' => 'Old Service Name',
            'description' => 'Old description',
            'icon_path' => 'img/icons/si-1.png',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)->patch(route('admin.cms.services.update', $service), [
            'title' => 'Updated Drone Package',
            'description' => '4K aerial cinematography across Ranchi.',
            'icon_path' => 'img/icons/si-3.png',
            'sort_order' => 2,
            'is_active' => 1,
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'services']));

        $this->get(route('services'))
            ->assertStatus(200)
            ->assertSee('Updated Drone Package');

        // Hide the service -> should no longer appear on public Services page
        $this->actingAs($admin)->patch(route('admin.cms.services.update', $service), [
            'title' => 'Updated Drone Package',
            'description' => '4K aerial cinematography across Ranchi.',
            'icon_path' => 'img/icons/si-3.png',
            'sort_order' => 2,
            'is_active' => 0,
        ])->assertRedirect(route('admin.cms.index', ['tab' => 'services']));

        $this->get(route('services'))
            ->assertStatus(200)
            ->assertDontSee('Updated Drone Package');
    }
}
