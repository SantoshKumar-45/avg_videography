@extends('layouts.public')

@section('title', ($settings['studio_name'] ?? 'Anuj Films') . ' | Cinematic Videography Studio')

@section('content')
    <!-- Hero Section Begin -->
    <section class="hero">
        <div class="hero__slider owl-carousel">
            @for ($i = 1; $i <= 3; $i++)
                <div class="hero__item set-bg" data-setbg="{{ asset('img/hero/hero-1.jpg') }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="hero__text">
                                    <span>{{ $settings["hero_subtitle_{$i}"] ?? 'Wedding & Commercial Production' }}</span>
                                    <h2>{{ $settings["hero_title_{$i}"] ?? 'Anuj Films Studio' }}</h2>
                                    <a href="{{ route('booking.create') }}" class="primary-btn">Book Your Shoot</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Services Section Begin -->
    <section class="services spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="services__title">
                        <div class="section-title">
                            <span>Our services</span>
                            <h2>What We do?</h2>
                        </div>
                        <p>{{ $settings['about_description'] ?? '' }}</p>
                        <a href="{{ route('services') }}" class="primary-btn">View all services</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        @forelse ($services as $service)
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="services__item">
                                    <div class="services__item__icon">
                                        <img src="{{ asset($service->icon_path) }}" alt="{{ $service->title }}">
                                    </div>
                                    <h4>{{ $service->title }}</h4>
                                    <p>{{ $service->description }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <p class="text-white-50">Services will appear here once added from the Admin CMS.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section End -->

    <!-- Work Section Begin -->
    @if ($portfolios->isNotEmpty())
        <section class="work">
            <div class="work__gallery">
                <div class="grid-sizer"></div>
                @foreach ($portfolios as $work)
                    @php($sizeClass = $work->grid_size === 'wide' ? 'wide__item' : ($work->grid_size === 'large' ? 'large__item' : 'small__item'))
                    <div class="work__item {{ $sizeClass }} set-bg" data-setbg="{{ asset($work->thumbnail_path) }}">
                        <a href="{{ $work->video_url ?: '#' }}" class="play-btn video-popup">
                            <i class="fa fa-play"></i>
                        </a>
                        <div class="work__item__hover">
                            <h4>{{ $work->title }}</h4>
                            <ul>
                                @foreach ($work->tag_list as $tag)
                                    <li>{{ $tag }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
    <!-- Work Section End -->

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
                        <p class="text-white-50">Studio team members added in Admin will appear here.</p>
                    </div>
                @endforelse
                <div class="col-lg-12 p-0">
                    <div class="team__btn">
                        <a href="{{ route('about') }}" class="primary-btn">Meet Our Team</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Team Section End -->

    <!-- Latest Blog Section Begin -->
    @if ($blogs->isNotEmpty())
        <section class="latest spad">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title center-title">
                            <span>Our Blog</span>
                            <h2>Blog Update</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="latest__slider owl-carousel">
                        @foreach ($blogs as $blog)
                            <div class="col-lg-4">
                                <div class="blog__item latest__item">
                                    <h4>{{ $blog->title }}</h4>
                                    <ul>
                                        <li>{{ optional($blog->published_at ?? $blog->created_at)->format('M d, Y') }}</li>
                                        <li>{{ $blog->category }}</li>
                                    </ul>
                                    <p>{{ \Illuminate\Support\Str::limit($blog->excerpt, 110) }}</p>
                                    <a href="{{ route('blog.show', $blog->slug) }}">Read more <span class="arrow_right"></span></a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Latest Blog Section End -->

    <!-- Call To Action Section Begin -->
    <section class="callto spad set-bg" data-setbg="{{ asset('img/callto-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="callto__text">
                        <h2>{{ $settings['cta_title'] ?? 'Fresh Ideas, Fresh Moments Giving Wings to your Stories.' }}</h2>
                        <p>{{ $settings['cta_subtitle'] ?? 'Anuj Films Production House' }}</p>
                        <a href="{{ route('booking.create') }}">Book your shoot now</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Call To Action Section End -->
@endsection
