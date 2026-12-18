@extends('layouts.public')

@section('title', 'Portfolio | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@section('content')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option spad set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Portfolio</h2>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Portfolio</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Portfolio Section Begin -->
    <section class="portfolio spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="portfolio__filter">
                        <li class="active" data-filter="*">All</li>
                        @foreach ($categories as $category)
                            <li data-filter=".{{ \Illuminate\Support\Str::slug($category) }}">{{ $category }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="row portfolio__gallery">
                @forelse ($portfolios as $item)
                    <div class="col-lg-4 col-md-6 col-sm-6 mix {{ $item->filter_class }}">
                        <div class="portfolio__item">
                            <div class="portfolio__item__video set-bg" data-setbg="{{ asset($item->thumbnail_path) }}">
                                <a href="{{ $item->video_url ?: '#' }}" class="play-btn video-popup">
                                    <i class="fa fa-play"></i>
                                </a>
                            </div>
                            <div class="portfolio__item__text">
                                <h4>{{ $item->title }}</h4>
                                <ul>
                                    @foreach ($item->tag_list as $tag)
                                        <li>{{ $tag }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-white-50">No portfolio projects added yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- Portfolio Section End -->
@endsection
