@extends('layouts.public')

@section('title', 'Blog | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@section('content')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option spad set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Our Blog</h2>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Blog</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Blog Section Begin -->
    <section class="blog spad">
        <div class="container">
            <div class="row">
                @forelse ($blogs as $blog)
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="blog__item">
                            <h4>{{ $blog->title }}</h4>
                            <ul>
                                <li>{{ optional($blog->published_at ?? $blog->created_at)->format('M d, Y') }}</li>
                                <li>{{ str_pad($blog->comments_count, 2, '0', STR_PAD_LEFT) }} Comment</li>
                            </ul>
                            <p>{{ \Illuminate\Support\Str::limit($blog->excerpt, 125) }}</p>
                            <a href="{{ route('blog.show', $blog->slug) }}">Read more <span class="arrow_right"></span></a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-white-50">No blog posts published yet.</p>
                    </div>
                @endforelse
            </div>

            @if ($blogs->hasPages())
                <div class="row mt-4">
                    <div class="col-lg-12 d-flex justify-content-center">
                        {{ $blogs->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
    <!-- Blog Section End -->
@endsection
