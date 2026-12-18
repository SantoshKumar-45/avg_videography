@extends('layouts.public')

@section('title', 'About Us | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@section('content')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option spad set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>About us</h2>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <span>About</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- About Section Begin -->
    <section class="about spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about__pic">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="about__pic__item about__pic__item--large set-bg"
                                    data-setbg="{{ asset($settings['about_image_1'] ?? 'img/about/about-1.jpg') }}"></div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="about__pic__item set-bg" data-setbg="{{ asset($settings['about_image_2'] ?? 'img/about/about-2.jpg') }}"></div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="about__pic__item set-bg" data-setbg="{{ asset($settings['about_image_3'] ?? 'img/about/about-3.jpg') }}"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about__text">
                        <div class="section-title">
                            <span>{{ $settings['about_subtitle'] ?? ('About ' . ($settings['studio_name'] ?? 'Anuj Films')) }}</span>
                            <h2>{{ $settings['about_heading'] ?? 'Who We Are?' }}</h2>
                        </div>
                        <div class="row">
                            @foreach ($services as $service)
                                <div class="col-lg-6 col-md-6 col-sm-6">
                                    <div class="services__item">
                                        <div class="services__item__icon">
                                            <img src="{{ asset($service->icon_path) }}" alt="{{ $service->title }}">
                                        </div>
                                        <h4>{{ $service->title }}</h4>
                                        <p>{{ \Illuminate\Support\Str::limit($service->description, 85) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="about__text__desc">
                            <p>{{ $settings['about_description'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- About Section End -->

    <!-- Testimonial Section Begin -->
    @if ($testimonials->isNotEmpty())
        <section class="testimonial spad set-bg" data-setbg="{{ asset('img/testimonial-bg.jpg') }}">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title center-title">
                            <span>Loved By Clients</span>
                            <h2>What clients say?</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="testimonial__slider owl-carousel">
                        @foreach ($testimonials as $testimonial)
                            <div class="col-lg-4">
                                <div class="testimonial__item">
                                    <div class="testimonial__text">
                                        <p>{{ $testimonial->message }}</p>
                                    </div>
                                    <div class="testimonial__author">
                                        <div class="testimonial__author__pic">
                                            <img src="{{ asset($testimonial->avatar_path) }}" alt="{{ $testimonial->client_name }}">
                                        </div>
                                        <div class="testimonial__author__text">
                                            <h5>{{ $testimonial->client_name }}</h5>
                                            <span>{{ $testimonial->client_role }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Testimonial Section End -->

    <!-- Counter Section Begin -->
    <section class="counter">
        <div class="container">
            <div class="counter__content">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="counter__item">
                            <div class="counter__item__text">
                                <img src="{{ asset('img/icons/ci-1.png') }}" alt="">
                                <h2 class="counter_num">{{ $settings['counter_projects'] ?? '230' }}</h2>
                                <p>Completed Projects</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="counter__item second__item">
                            <div class="counter__item__text">
                                <img src="{{ asset('img/icons/ci-2.png') }}" alt="">
                                <h2 class="counter_num">{{ $settings['counter_clients'] ?? '1068' }}</h2>
                                <p>Happy Clients</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="counter__item third__item">
                            <div class="counter__item__text">
                                <img src="{{ asset('img/icons/ci-3.png') }}" alt="">
                                <h2 class="counter_num">{{ $settings['counter_perspectives'] ?? '120' }}</h2>
                                <p>Drone &amp; Aerial Shoots</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="counter__item four__item">
                            <div class="counter__item__text">
                                <img src="{{ asset('img/icons/ci-4.png') }}" alt="">
                                <h2 class="counter_num">{{ $settings['counter_awards'] ?? '18' }}</h2>
                                <p>Awards &amp; Features</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Counter Section End -->

    <!-- Team Section Begin -->
    <section class="team spad set-bg" data-setbg="{{ asset('img/team-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title team__title">
                        <span>Nice to meet</span>
                        <h2>OUR Team</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @php($teamClasses = ['', 'team__item--second', 'team__item--third', 'team__item--four'])
                @forelse ($teamMembers as $idx => $member)
                    @php($imgNum = ($idx % 4) + 1)
                    <div class="col-lg-3 col-md-6 col-sm-6 p-0">
                        <div class="team__item {{ $teamClasses[$idx % 4] }} set-bg" data-setbg="{{ asset('img/team/team-' . $imgNum . '.jpg') }}">
                            <div class="team__item__text">
                                <h4>{{ $member->name }}</h4>
                                <p>{{ $member->role ?? 'Videographer' }}</p>
                                <div class="team__item__social">
                                    <a href="{{ $settings['facebook_url'] ?? '#' }}"><i class="fa fa-facebook"></i></a>
                                    <a href="{{ $settings['instagram_url'] ?? '#' }}"><i class="fa fa-instagram"></i></a>
                                    <a href="{{ $settings['youtube_url'] ?? '#' }}"><i class="fa fa-youtube-play"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-white-50">Studio crew profiles will appear here.</p>
                    </div>
                @endforelse
                <div class="col-lg-12 p-0">
                    <div class="team__btn">
                        <a href="{{ route('booking.create') }}" class="primary-btn">Book Our Team</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Team Section End -->
@endsection
