<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminContentController extends Controller
{
    /**
     * Show the unified Website CMS page (Portfolio, Services, Blogs, Testimonials, Settings).
     */
    public function index(Request $request)
    {
        return view('Admin.cms', [
            'activeTab' => $request->query('tab', 'portfolio'),
            'settings' => SiteSetting::allMap(),
            'portfolios' => Portfolio::latest()->get(),
            'services' => Service::orderBy('sort_order')->get(),
            'blogs' => Blog::orderByDesc('published_at')->latest()->get(),
            'testimonials' => Testimonial::latest()->get(),
            'categories' => Portfolio::CATEGORIES,
        ]);
    }

    public function storePortfolio(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Portfolio::CATEGORIES)],
            'tags' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'grid_size' => ['required', Rule::in(['small', 'wide', 'large'])],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
            'thumbnail_path' => ['nullable', 'string', 'max:255'],
        ]);

        $thumbnail = !empty($validated['thumbnail_path']) ? $validated['thumbnail_path'] : 'img/portfolio/portfolio-1.jpg';
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $filename = 'portfolio-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/cms'), $filename);
            $thumbnail = 'uploads/cms/' . $filename;
        }

        Portfolio::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'tags' => $validated['tags'] ?? $validated['category'],
            'video_url' => $validated['video_url'] ?? 'https://www.youtube.com/watch?v=LXb3EKWsInQ',
            'thumbnail_path' => $thumbnail,
            'grid_size' => $validated['grid_size'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'portfolio'])
            ->with('success', 'Portfolio item added successfully.');
    }

    public function destroyPortfolio(Portfolio $portfolio)
    {
        $portfolio->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'portfolio'])
            ->with('success', 'Portfolio item deleted.');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon_path' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Service::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon_path' => $validated['icon_path'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'services'])
            ->with('success', 'Service added successfully.');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'icon_path' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $service->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'icon_path' => $validated['icon_path'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'services'])
            ->with('success', 'Service updated successfully.');
    }

    public function destroyService(Service $service)
    {
        $service->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'services'])
            ->with('success', 'Service deleted.');
    }

    public function storeBlog(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'quote_text' => ['nullable', 'string', 'max:500'],
            'quote_author' => ['nullable', 'string', 'max:120'],
            'tags' => ['nullable', 'string', 'max:255'],
        ]);

        Blog::create([
            'title' => $validated['title'],
            'slug' => Blog::generateUniqueSlug($validated['title']),
            'author_name' => $validated['author_name'],
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'quote_text' => $validated['quote_text'] ?? null,
            'quote_author' => $validated['quote_author'] ?? null,
            'tags' => $validated['tags'] ?? $validated['category'],
            'thumbnail_path' => 'img/blog/blog-1.jpg',
            'published_at' => now(),
            'is_published' => true,
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'blogs'])
            ->with('success', 'Blog post published.');
    }

    public function destroyBlog(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'blogs'])
            ->with('success', 'Blog post deleted.');
    }

    public function storeTestimonial(Request $request)
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'client_role' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:1000'],
            'avatar_path' => ['required', 'string', 'max:255'],
        ]);

        Testimonial::create([
            'client_name' => $validated['client_name'],
            'client_role' => $validated['client_role'],
            'message' => $validated['message'],
            'avatar_path' => $validated['avatar_path'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.cms.index', ['tab' => 'testimonials'])
            ->with('success', 'Client testimonial added.');
    }

    public function destroyTestimonial(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.cms.index', ['tab' => 'testimonials'])
            ->with('success', 'Testimonial deleted.');
    }

    public function updateAbout(Request $request)
    {
        $validated = $request->validate([
            'about_subtitle' => ['required', 'string', 'max:150'],
            'about_heading' => ['required', 'string', 'max:150'],
            'about_description' => ['required', 'string', 'max:2000'],
            'about_image_1_file' => ['nullable', 'image', 'max:4096'],
            'about_image_2_file' => ['nullable', 'image', 'max:4096'],
            'about_image_3_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $updates = [
            'about_subtitle' => $validated['about_subtitle'],
            'about_heading' => $validated['about_heading'],
            'about_description' => $validated['about_description'],
        ];

        foreach ([1, 2, 3] as $idx) {
            $field = "about_image_{$idx}_file";
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = "about-{$idx}-" . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/cms'), $filename);
                $updates["about_image_{$idx}"] = 'uploads/cms/' . $filename;
            }
        }

        SiteSetting::setMany($updates);

        return redirect()->route('admin.cms.index', ['tab' => 'about'])
            ->with('success', 'About page content updated successfully.');
    }

    public function updateSettings(Request $request)
    {
        $allowedKeys = array_keys(SiteSetting::defaults());
        $data = $request->only($allowedKeys);

        SiteSetting::setMany($data);

        return redirect()->route('admin.cms.index', ['tab' => 'settings'])
            ->with('success', 'Studio website settings updated successfully.');
    }

    public function inquiries()
    {
        return view('Admin.inquiries', [
            'inquiries' => Inquiry::latest()->paginate(15),
            'subscribers' => NewsletterSubscriber::latest()->get(),
            'newCount' => Inquiry::where('status', 'new')->count(),
        ]);
    }

    public function toggleInquiryStatus(Inquiry $inquiry)
    {
        $inquiry->update([
            'status' => $inquiry->status === 'new' ? 'replied' : 'new',
        ]);

        return back()->with('success', 'Inquiry status updated.');
    }

    public function destroyInquiry(Inquiry $inquiry)
    {
        $inquiry->delete();

        return back()->with('success', 'Inquiry deleted.');
    }
}
