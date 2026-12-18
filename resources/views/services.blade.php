@extends('layouts.public')

@section('title', 'Our Services | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@section('content')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option spad set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Our Services</h2>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Services</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Services Section Begin -->
    <section class="services-page spad">
        <div class="container">
            <div class="row">
                @forelse ($services as $service)
                    <div class="col-lg-4 col-md-6 col-sm-6">
                        <div class="services__item">
                            <div class="services__item__icon">
                                <img src="{{ asset($service->icon_path) }}" alt="{{ $service->title }}">
                            </div>
                            <h4>{{ $service->title }}</h4>
                            <p>{{ $service->description }}</p>
                            <a href="{{ route('booking.create') }}" class="text-info small font-weight-bold">
                                Book Shoot <i class="fa fa-angle-right"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-white-50">No services added yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
    <!-- Services Section End -->

    <!-- Call To Action Section Begin -->
    <section class="callto sp__callto">
        <div class="container">
            <div class="callto__services spad set-bg" data-setbg="{{ asset('img/calltos-bg.jpg') }}">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-10 text-center">
                        <div class="callto__text">
                            <h2>{{ $settings['cta_title'] ?? 'CREATE AWESOME VIDEOS WITH ANUJ FILMS' }}</h2>
                            <p>{{ $settings['cta_subtitle'] ?? 'Wedding, Pre-Wedding, Drone & Commercial Videography' }}</p>
                            <a href="{{ route('booking.create') }}">Book your shoot now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Call To Action Section End -->

    <!-- Logo Begin -->
    <div class="logo spad">
        <div class="container">
            <div class="logo__carousel owl-carousel">
                <a href="#" class="logo__item"><img src="{{ asset('img/logo/logo-1.png') }}" alt=""></a>
                <a href="#" class="logo__item"><img src="{{ asset('img/logo/logo-2.png') }}" alt=""></a>
                <a href="#" class="logo__item"><img src="{{ asset('img/logo/logo-3.png') }}" alt=""></a>
                <a href="#" class="logo__item"><img src="{{ asset('img/logo/logo-4.png') }}" alt=""></a>
                <a href="#" class="logo__item"><img src="{{ asset('img/logo/logo-5.png') }}" alt=""></a>
                <a href="#" class="logo__item"><img src="{{ asset('img/logo/logo-6.png') }}" alt=""></a>
            </div>
        </div>
    </div>
    <!-- Logo End -->
@endsection
