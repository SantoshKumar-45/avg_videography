<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Inquiry;
use App\Models\NewsletterSubscriber;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('index', [
            'settings' => SiteSetting::allMap(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->limit(4)->get(),
            'portfolios' => Portfolio::where('is_active', true)->latest()->limit(7)->get(),
            'teamMembers' => User::where('is_active', true)->orderBy('id')->limit(4)->get(),
            'blogs' => Blog::where('is_published', true)->orderByDesc('published_at')->latest()->limit(6)->get(),
        ]);
    }

    public function about()
    {
        return view('about', [
            'settings' => SiteSetting::allMap(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->limit(2)->get(),
            'testimonials' => Testimonial::where('is_active', true)->latest()->get(),
            'teamMembers' => User::where('is_active', true)->orderBy('id')->limit(4)->get(),
        ]);
    }

    public function services()
    {
        return view('services', [
            'settings' => SiteSetting::allMap(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function portfolio()
    {
        $portfolios = Portfolio::where('is_active', true)->latest()->get();
        $categories = $portfolios->pluck('category')->unique()->values();

        return view('portfolio', [
            'settings' => SiteSetting::allMap(),
            'portfolios' => $portfolios,
            'categories' => $categories,
        ]);
    }

    public function blog()
    {
        return view('blog', [
            'settings' => SiteSetting::allMap(),
            'blogs' => Blog::where('is_published', true)
                ->withCount('comments')
                ->orderByDesc('published_at')
                ->latest()
                ->paginate(9),
        ]);
    }

    public function blogDetails(?string $slug = null)
    {
        $query = Blog::where('is_published', true)->with('comments');

        $blog = $slug
            ? $query->where('slug', $slug)->firstOrFail()
            : $query->orderByDesc('published_at')->latest()->first();

        $prevBlog = $blog
            ? Blog::where('is_published', true)->where('id', '<', $blog->id)->orderByDesc('id')->first()
            : null;
        $nextBlog = $blog
            ? Blog::where('is_published', true)->where('id', '>', $blog->id)->orderBy('id')->first()
            : null;
        $recentBlogs = Blog::where('is_published', true)
            ->when($blog, fn ($q) => $q->where('id', '!=', $blog->id))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('blog-details', [
            'settings' => SiteSetting::allMap(),
            'blog' => $blog,
            'prevBlog' => $prevBlog,
            'nextBlog' => $nextBlog,
            'recentBlogs' => $recentBlogs,
        ]);
    }

    public function storeComment(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        BlogComment::create([
            'blog_id' => $blog->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'website' => $validated['website'] ?? null,
            'comment' => $validated['comment'],
            'is_approved' => true,
        ]);

        return back()->with('comment_success', 'Thank you! Your comment has been posted.');
    }

    public function contact()
    {
        return view('contact', [
            'settings' => SiteSetting::allMap(),
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'digits:10'],
            'website' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'phone.digits' => 'Mobile number must be exactly 10 digits.',
        ]);

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'website' => $validated['website'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('contact_success', 'Thank you! Your message has been received. Our team will reach out shortly.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $validated = $request->validate([
            'newsletter_email' => ['required', 'email', 'max:255'],
        ], [
            'newsletter_email.required' => 'Please enter your email address.',
            'newsletter_email.email' => 'Please enter a valid email address.',
        ]);

        NewsletterSubscriber::firstOrCreate([
            'email' => strtolower(trim($validated['newsletter_email'])),
        ]);

        return back()->with('newsletter_success', 'Subscribed! Thank you for joining Anuj Films updates.');
    }
}
