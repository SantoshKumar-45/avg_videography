@extends('layouts.public')

@section('title', ($blog->title ?? 'Blog Details') . ' | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@section('content')
    @if ($blog)
        <!-- Blog Details Hero Begin -->
        <section class="blog-hero spad set-bg" data-setbg="{{ asset('img/blog/blog-hero.jpg') }}">
            <div class="container">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8">
                        <div class="blog__hero__text">
                            <h2>{{ $blog->title }}</h2>
                            <ul>
                                <li>by <span>{{ $blog->author_name }}</span></li>
                                <li>{{ optional($blog->published_at ?? $blog->created_at)->format('M d, Y') }}</li>
                                <li>{{ str_pad($blog->comments->count(), 2, '0', STR_PAD_LEFT) }} Comment</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Blog Details Hero End -->

        <!-- Blog Details Section Begin -->
        <div class="blog-details spad">
            <div class="container">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8">
                        <div class="blog__details__content">
                            <div class="blog__details__text">
                                @foreach (preg_split("/\r\n|\n|\r/", $blog->content) as $paragraph)
                                    @if (trim($paragraph) !== '')
                                        <p>{{ $paragraph }}</p>
                                    @endif
                                @endforeach
                            </div>

                            @if ($blog->quote_text)
                                <div class="blog__details__quote">
                                    <p>{{ $blog->quote_text }}</p>
                                    @if ($blog->quote_author)
                                        <h6>{{ $blog->quote_author }}</h6>
                                    @endif
                                    <i class="fa fa-quote-right"></i>
                                </div>
                            @endif

                            <div class="blog__details__tags">
                                <span><i class="fa fa-tag"></i> Tag:</span>
                                @foreach ($blog->tag_list as $tag)
                                    <a href="{{ route('blog') }}">{{ $tag }}</a>
                                @endforeach
                            </div>

                            <div class="blog__details__option">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        @if ($prevBlog)
                                            <a href="{{ route('blog.show', $prevBlog->slug) }}" class="blog__details__option__item">
                                                <h5><i class="fa fa-angle-left"></i> Previous post</h5>
                                                <div class="blog__details__option__item__img">
                                                    <img src="{{ asset('img/blog/prev.jpg') }}" alt="">
                                                </div>
                                                <div class="blog__details__option__item__text">
                                                    <h6>{{ \Illuminate\Support\Str::limit($prevBlog->title, 45) }}</h6>
                                                    <span>{{ optional($prevBlog->published_at ?? $prevBlog->created_at)->format('M d, Y') }}</span>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6">
                                        @if ($nextBlog)
                                            <a href="{{ route('blog.show', $nextBlog->slug) }}" class="blog__details__option__item blog__details__option__item--right">
                                                <h5>Next post <i class="fa fa-angle-right"></i></h5>
                                                <div class="blog__details__option__item__img">
                                                    <img src="{{ asset('img/blog/next.jpg') }}" alt="">
                                                </div>
                                                <div class="blog__details__option__item__text">
                                                    <h6>{{ \Illuminate\Support\Str::limit($nextBlog->title, 45) }}</h6>
                                                    <span>{{ optional($nextBlog->published_at ?? $nextBlog->created_at)->format('M d, Y') }}</span>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if ($recentBlogs->isNotEmpty())
                                <div class="blog__details__recent">
                                    <h4>Recent Posts</h4>
                                    <div class="row">
                                        @foreach ($recentBlogs as $idx => $recent)
                                            <div class="col-lg-4 col-md-6 col-sm-6">
                                                <a href="{{ route('blog.show', $recent->slug) }}" class="blog__details__recent__item d-block">
                                                    <img src="{{ asset('img/blog/ri-' . (($idx % 3) + 1) . '.jpg') }}" alt="{{ $recent->title }}">
                                                    <h5>{{ \Illuminate\Support\Str::limit($recent->title, 50) }}</h5>
                                                    <span>{{ optional($recent->published_at ?? $recent->created_at)->format('M d, Y') }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($blog->comments->isNotEmpty())
                                <div class="mb-5">
                                    <h4 class="text-white mb-3">Comments ({{ $blog->comments->count() }})</h4>
                                    @foreach ($blog->comments as $comment)
                                        <div class="p-3 mb-2 rounded" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                                            <div class="d-flex justify-content-between">
                                                <strong class="text-info">{{ $comment->name }}</strong>
                                                <small class="text-white-50">{{ $comment->created_at->format('d M Y') }}</small>
                                            </div>
                                            <p class="text-light mb-0 mt-1">{{ $comment->comment }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="blog__details__comment">
                                <h4>Leave a comment</h4>
                                @if (session('comment_success'))
                                    <div class="alert alert-success">{{ session('comment_success') }}</div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                                @endif
                                <form action="{{ route('blog.comment', $blog) }}" method="POST">
                                    @csrf
                                    <div class="input__list">
                                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Name *" required>
                                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email *" required>
                                        <input type="text" name="website" value="{{ old('website') }}" placeholder="Website (Optional)">
                                    </div>
                                    <textarea name="comment" placeholder="Comment *" required>{{ old('comment') }}</textarea>
                                    <button type="submit" class="site-btn">Send Message</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Blog Details Section End -->
    @else
        <section class="blog spad">
            <div class="container text-center">
                <p class="text-white-50">No blog posts available yet.</p>
                <a href="{{ route('blog') }}" class="primary-btn">Back to Blog</a>
            </div>
        </section>
    @endif
@endsection
