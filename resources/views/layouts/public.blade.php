<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="@yield('meta_description', $settings['about_description'] ?? 'Anuj Films Videography Studio')">
    <meta name="keywords" content="Anuj Films, Videography, Wedding Films, Pre-Wedding, Ranchi">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', ($settings['studio_name'] ?? 'Anuj Films') . ' | Videography Studio')</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Play:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/elegant-icons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/slicknav.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">

    <style>
        /* Premium Studio Footer */
        .premium-footer {
            position: relative;
            background:
                radial-gradient(circle at 12% 15%, rgba(0, 191, 231, 0.08), transparent 36%),
                radial-gradient(circle at 88% 85%, rgba(111, 66, 193, 0.12), transparent 40%),
                linear-gradient(180deg, #0c0122 0%, #060014 100%);
            color: #cbd5e1;
            padding-top: 0;
            border-top: 1px solid rgba(0, 191, 231, 0.22);
        }

        .footer-top-accent {
            height: 3px;
            width: 100%;
            background: linear-gradient(90deg, #00bfe7, #6f42c1, #00bfe7);
        }

        .footer-cta-strip {
            background: linear-gradient(135deg, rgba(0, 191, 231, 0.10), rgba(111, 66, 193, 0.16));
            border: 1px solid rgba(0, 191, 231, 0.24);
            border-radius: 16px;
            padding: 28px 32px;
            margin-top: 50px;
            margin-bottom: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-cta-strip h3 {
            color: #ffffff;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .footer-cta-strip p {
            color: #cbd5e1;
            margin: 0;
            font-size: 14.5px;
        }

        .footer-cta-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .f-btn-primary {
            background: linear-gradient(135deg, #00bfe7, #6f42c1);
            color: #ffffff !important;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
        }

        .f-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(0, 191, 231, 0.28);
        }

        .f-btn-wa {
            background: #25D366;
            color: #ffffff !important;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s;
        }

        .f-btn-wa:hover {
            background: #1ebe5d;
            transform: translateY(-2px);
        }

        .footer-col-title {
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-col-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 36px;
            height: 2px;
            background: #00bfe7;
        }

        .footer-brand-desc {
            color: #94a3b8;
            font-size: 14.5px;
            line-height: 1.7;
            margin: 16px 0 18px;
        }

        .footer-contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-contact-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #cbd5e1;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .footer-contact-list i {
            color: #00bfe7;
            margin-top: 4px;
            width: 16px;
            text-align: center;
        }

        .footer-contact-list a {
            color: #cbd5e1;
            text-decoration: none;
        }

        .footer-contact-list a:hover {
            color: #00bfe7;
        }

        .footer-links-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links-list li {
            margin-bottom: 10px;
        }

        .footer-links-list a {
            color: #94a3b8;
            font-size: 14.5px;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .footer-links-list a:hover {
            color: #00bfe7;
            padding-left: 4px;
        }

        .footer-newsletter-form {
            display: flex;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .footer-newsletter-form input {
            flex: 1;
            height: 46px;
            border: none;
            background: transparent;
            color: #ffffff;
            padding: 0 14px;
            font-size: 14px;
        }

        .footer-newsletter-form input::placeholder {
            color: #64748b;
        }

        .footer-newsletter-form button {
            width: 48px;
            height: 46px;
            border: none;
            background: linear-gradient(135deg, #00bfe7, #6f42c1);
            color: #ffffff;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .footer-newsletter-form button:hover {
            opacity: 0.9;
        }

        .footer-social-pills {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .footer-social-pills a {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #e2e8f0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.25s;
        }

        .footer-social-pills a:hover {
            background: #00bfe7;
            border-color: #00bfe7;
            color: #100028;
            transform: translateY(-2px);
        }

        .footer-payment-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 16px;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            color: #00bfe7;
            background: rgba(0, 191, 231, 0.08);
            border: 1px solid rgba(0, 191, 231, 0.25);
        }

        .footer-bottom-bar {
            margin-top: 48px;
            padding: 20px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13.5px;
            color: #94a3b8;
        }

        .back-to-top-btn {
            color: #00bfe7 !important;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
        }

        .floating-wa-btn {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 999;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #25D366;
            color: #ffffff !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 10px 26px rgba(37, 211, 102, 0.4);
            text-decoration: none;
            transition: transform 0.25s;
        }

        .floating-wa-btn:hover {
            transform: scale(1.08);
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Header Section Begin -->
    <header class="header">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <div class="header__logo">
                        <a href="{{ route('home') }}"><img src="{{ asset('img/avg1.png') }}" alt="{{ $settings['studio_name'] ?? 'Anuj Films' }}"></a>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="header__nav__option">
                        <nav class="header__nav__menu mobile-menu">
                            <ul>
                                <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                                <li class="{{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}">About</a></li>
                                <li class="{{ request()->routeIs('services') ? 'active' : '' }}"><a href="{{ route('services') }}">Services</a></li>
                                <li class="{{ request()->routeIs('portfolio') ? 'active' : '' }}"><a href="{{ route('portfolio') }}">Portfolio</a></li>
                                <li class="{{ request()->routeIs('booking.create') ? 'active' : '' }}"><a href="{{ route('booking.create') }}">Book Shoot</a></li>
                                <li class="{{ request()->routeIs('blog', 'blog.details', 'blog.show') ? 'active' : '' }}"><a href="{{ route('blog') }}">Blog</a></li>
                                <li class="{{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
                                <li><a href="{{ route('admin.login') }}">Admin</a></li>
                            </ul>
                        </nav>
                        <div class="header__nav__social">
                            <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-facebook"></i></a>
                            <a href="{{ $settings['twitter_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-twitter"></i></a>
                            <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-instagram"></i></a>
                            <a href="{{ $settings['youtube_url'] ?? '#' }}" target="_blank" rel="noopener"><i class="fa fa-youtube-play"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <div id="mobile-menu-wrap"></div>
        </div>
    </header>
    <!-- Header End -->

    @yield('content')

    @php
        $footerPhone = $settings['phone_primary'] ?? '7779858276';
        $footerPhoneDigits = preg_replace('/\D/', '', $footerPhone);
        $footerStudio = $settings['studio_name'] ?? 'Anuj Films';
    @endphp

    <!-- Premium Footer Section Begin -->
    <footer class="premium-footer">
        <div class="footer-top-accent"></div>
        <div class="container">

            <!-- Pre-Footer Booking Strip -->
            <div class="footer-cta-strip">
                <div>
                    <h3>Ready to Capture Your Story?</h3>
                    <p>Check live shoot date availability and book {{ $footerStudio }} for Ranchi or outstation events.</p>
                </div>
                <div class="footer-cta-actions">
                    <a href="{{ route('booking.create') }}" class="f-btn-primary">
                        <i class="fa fa-calendar-check-o"></i> Book Shoot Date
                    </a>
                    <a href="https://wa.me/91{{ $footerPhoneDigits }}?text={{ urlencode('Hello ' . $footerStudio . ', I want to inquire about a video shoot.') }}"
                       target="_blank" rel="noopener" class="f-btn-wa">
                        <i class="fa fa-whatsapp"></i> WhatsApp Us
                    </a>
                </div>
            </div>

            <!-- 4-Column Main Footer -->
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/avg1.png') }}" alt="{{ $footerStudio }}" style="max-height: 46px;">
                    </a>
                    <p class="footer-brand-desc">
                        {{ \Illuminate\Support\Str::limit($settings['about_description'] ?? 'Ranchi-based cinematic wedding & commercial videography studio.', 145) }}
                    </p>
                    <ul class="footer-contact-list">
                        <li>
                            <i class="fa fa-map-marker"></i>
                            <span>{{ $settings['address'] ?? 'Nagri, Ranchi, Jharkhand, India' }}</span>
                        </li>
                        <li>
                            <i class="fa fa-phone"></i>
                            <span>
                                <a href="tel:{{ $footerPhone }}">+91 {{ $footerPhone }}</a>
                                @if (!empty($settings['phone_secondary']))
                                    • <a href="tel:{{ $settings['phone_secondary'] }}">+91 {{ $settings['phone_secondary'] }}</a>
                                @endif
                            </span>
                        </li>
                        <li>
                            <i class="fa fa-envelope"></i>
                            <a href="mailto:{{ $settings['email'] ?? 'AnujVdo@gmail.com' }}">{{ $settings['email'] ?? 'AnujVdo@gmail.com' }}</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-col-title">Explore</h5>
                    <ul class="footer-links-list">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Studio</a></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                        <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-6 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-col-title">Quick Links</h5>
                    <ul class="footer-links-list">
                        <li><a href="{{ route('booking.create') }}">Book a Shoot</a></li>
                        <li><a href="{{ route('booking.create') }}">Date Calendar</a></li>
                        <li><a href="{{ route('blog') }}">Studio Blog</a></li>
                        <li><a href="{{ route('blog.details') }}">Latest Story</a></li>
                        <li><a href="{{ route('admin.login') }}">Admin Login</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-col-title">Stay Updated</h5>
                    <p class="text-white-50 mb-3" style="font-size: 14px;">
                        Subscribe for seasonal wedding offers, cinematic reels, and studio updates.
                    </p>

                    @if (session('newsletter_success'))
                        <div class="text-success small mb-2">{{ session('newsletter_success') }}</div>
                    @endif
                    @error('newsletter_email')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="footer-newsletter-form">
                        @csrf
                        <input type="email" name="newsletter_email" placeholder="Enter your email" required>
                        <button type="submit" aria-label="Subscribe"><i class="fa fa-send"></i></button>
                    </form>

                    <div class="footer-social-pills">
                        <a href="{{ $settings['instagram_url'] ?? '#' }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                        <a href="{{ $settings['youtube_url'] ?? '#' }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa fa-youtube-play"></i></a>
                        <a href="{{ $settings['facebook_url'] ?? '#' }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                        <a href="{{ $settings['twitter_url'] ?? '#' }}" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa fa-twitter"></i></a>
                    </div>

                    <div class="footer-payment-pill">
                        <i class="fa fa-qrcode"></i> Direct UPI &amp; Cash Accepted
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom-bar">
                <div>
                    © <script>document.write(new Date().getFullYear());</script>
                    <strong class="text-white">{{ $footerStudio }}</strong>. All Rights Reserved.
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span>Capturing Moments, Creating Memories</span>
                    <a href="#" class="back-to-top-btn ml-3" onclick="window.scrollTo({top:0,behavior:'smooth'});return false;">
                        Back to Top <i class="fa fa-arrow-up"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>
    <!-- Premium Footer Section End -->

    <!-- Floating WhatsApp Quick Chat -->
    <a href="https://wa.me/91{{ $footerPhoneDigits }}?text={{ urlencode('Hello ' . $footerStudio . ', mujhe video shoot ke baare mein inquiry karni hai.') }}"
       target="_blank" rel="noopener" class="floating-wa-btn" title="Chat on WhatsApp">
        <i class="fa fa-whatsapp"></i>
    </a>

    <!-- Js Plugins -->
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/mixitup.min.js') }}"></script>
    <script src="{{ asset('js/masonry.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/jquery.slicknav.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>
