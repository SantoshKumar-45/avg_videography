@extends('layouts.public')

@section('title', 'Contact Us | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@push('styles')
<style>
    .contact-premium {
        background: #100028;
        padding: 75px 0 90px;
        position: relative;
    }

    .info-card-premium {
        background: linear-gradient(155deg, rgba(26, 8, 61, 0.95), rgba(16, 4, 42, 0.95));
        border: 1px solid rgba(0, 191, 231, 0.22);
        border-radius: 14px;
        padding: 28px 24px;
        height: 100%;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .info-card-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #00bfe7, #6f42c1);
        opacity: 0.7;
    }

    .info-card-premium:hover {
        transform: translateY(-5px);
        border-color: #00bfe7;
        box-shadow: 0 14px 36px rgba(0, 191, 231, 0.14);
    }

    .info-icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(0, 191, 231, 0.12);
        border: 1px solid rgba(0, 191, 231, 0.35);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #00bfe7;
        font-size: 22px;
        margin-bottom: 18px;
    }

    .info-card-premium h4 {
        color: #ffffff;
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .info-card-premium p,
    .info-card-premium a {
        color: #cbd5e1;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 0;
        text-decoration: none;
    }

    .info-card-premium a:hover {
        color: #00bfe7;
    }

    .info-meta-tag {
        display: inline-block;
        margin-top: 12px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #00bfe7;
    }

    /* Main Split Studio Panel */
    .studio-panel-card {
        background: #170738;
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 16px;
        padding: 32px;
        height: 100%;
    }

    .map-frame-wrap {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid rgba(0, 191, 231, 0.28);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
    }

    .map-badge-overlay {
        position: absolute;
        left: 14px;
        bottom: 14px;
        background: rgba(16, 0, 40, 0.9);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(0, 191, 231, 0.45);
        color: #ffffff;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .quick-connect-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-top: 22px;
    }

    @media (max-width: 576px) {
        .quick-connect-grid {
            grid-template-columns: 1fr;
        }
    }

    .connect-action-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 16px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
    }

    .connect-wa {
        background: #25D366;
        color: #ffffff !important;
    }

    .connect-wa:hover {
        background: #1ebe5d;
        transform: translateY(-2px);
    }

    .connect-book {
        background: rgba(0, 191, 231, 0.14);
        border: 1px solid #00bfe7;
        color: #00bfe7 !important;
    }

    .connect-book:hover {
        background: #00bfe7;
        color: #100028 !important;
        transform: translateY(-2px);
    }

    .studio-hours-box {
        margin-top: 20px;
        padding: 16px 18px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .studio-hours-box span {
        color: #cbd5e1;
        font-size: 14px;
    }

    /* Form Controls */
    .premium-form-header h3 {
        color: #ffffff;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .premium-form-header p {
        color: #94a3b8;
        font-size: 15px;
        margin-bottom: 22px;
    }

    .topic-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .topic-chip {
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #cbd5e1;
        border-radius: 50px;
        padding: 6px 14px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .topic-chip:hover,
    .topic-chip.active-topic {
        background: rgba(0, 191, 231, 0.18);
        border-color: #00bfe7;
        color: #ffffff;
    }

    .premium-form label {
        color: #e2e8f0;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
    }

    .premium-input {
        width: 100%;
        height: 48px;
        padding: 0 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 8px;
        color: #ffffff;
        font-size: 14.5px;
        margin-bottom: 16px;
        transition: all 0.25s;
    }

    .premium-input:focus {
        border-color: #00bfe7;
        background: rgba(0, 191, 231, 0.06);
        box-shadow: 0 0 0 3px rgba(0, 191, 231, 0.14);
    }

    .premium-input::placeholder {
        color: #7c7a96;
    }

    textarea.premium-input {
        height: 125px;
        padding-top: 12px;
        resize: vertical;
    }

    .btn-premium-submit {
        width: 100%;
        height: 52px;
        border: none;
        border-radius: 8px;
        background: linear-gradient(135deg, #00bfe7, #6f42c1);
        color: #ffffff;
        font-family: "Play", sans-serif;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-premium-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(0, 191, 231, 0.30);
    }

    .contact-success-card {
        background: rgba(34, 197, 94, 0.14);
        border: 1px solid rgba(34, 197, 94, 0.45);
        border-radius: 10px;
        padding: 16px 18px;
        color: #dcfce7;
        margin-bottom: 20px;
    }

    /* FAQ Section */
    .faq-strip {
        margin-top: 55px;
        padding-top: 45px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    .faq-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 12px;
        padding: 22px;
        height: 100%;
    }

    .faq-card h5 {
        color: #00bfe7;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .faq-card p {
        color: #cbd5e1;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }
</style>
@endpush

@section('content')
    @php
        $studioName = $settings['studio_name'] ?? 'Anuj Films';
        $primaryPhone = $settings['phone_primary'] ?? '7779858276';
        $secondaryPhone = $settings['phone_secondary'] ?? '9572165092';
        $studioEmail = $settings['email'] ?? 'AnujVdo@gmail.com';
        $studioAddress = $settings['address'] ?? 'Nagri, Ranchi, Jharkhand, India';
        $mapQuery = $settings['map_query'] ?? 'Nagri Ranchi Jharkhand India';
    @endphp

    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option spad set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Let’s Create Together</h2>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Contact</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Premium Contact Section Begin -->
    <section class="contact-premium">
        <div class="container">

            <!-- Top 3 Info Cards -->
            <div class="row mb-5">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="info-card-premium">
                        <div class="info-icon-circle">
                            <i class="fa fa-map-marker"></i>
                        </div>
                        <h4>Studio Address</h4>
                        <p>{{ $studioAddress }}</p>
                        <a href="https://maps.google.com/?q={{ urlencode($mapQuery) }}" target="_blank" rel="noopener" class="info-meta-tag">
                            Open in Google Maps <i class="fa fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="info-card-premium">
                        <div class="info-icon-circle">
                            <i class="fa fa-phone"></i>
                        </div>
                        <h4>Call &amp; WhatsApp</h4>
                        <p>
                            <a href="tel:{{ $primaryPhone }}">+91 {{ $primaryPhone }}</a>
                            @if (!empty($secondaryPhone))
                                <br><a href="tel:{{ $secondaryPhone }}">+91 {{ $secondaryPhone }}</a>
                            @endif
                        </p>
                        <a href="https://wa.me/91{{ preg_replace('/\D/', '', $primaryPhone) }}?text={{ urlencode('Hello ' . $studioName . ', I would like to discuss a video shoot.') }}"
                           target="_blank" rel="noopener" class="info-meta-tag">
                            Start WhatsApp Chat <i class="fa fa-whatsapp ml-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="info-card-premium">
                        <div class="info-icon-circle">
                            <i class="fa fa-envelope"></i>
                        </div>
                        <h4>Email &amp; Support</h4>
                        <p><a href="mailto:{{ $studioEmail }}">{{ $studioEmail }}</a></p>
                        <p class="mt-1 text-white-50" style="font-size: 13.5px;">Local (Ranchi) &amp; Outstation Shoots</p>
                        <a href="{{ route('booking.create') }}" class="info-meta-tag">
                            Check Shoot Availability <i class="fa fa-calendar ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Split Panel: Map + Quick Actions | Inquiry Form -->
            <div class="row">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="studio-panel-card">
                        <h4 class="text-white font-weight-bold mb-2" style="font-family: 'Play', sans-serif;">
                            Visit {{ $studioName }}
                        </h4>
                        <p class="text-white-50 mb-3" style="font-size: 14px;">
                            Drop by our studio for package discussions, wedding film previews, or equipment planning.
                        </p>

                        <div class="map-frame-wrap">
                            <iframe
                                src="https://maps.google.com/maps?q={{ urlencode($mapQuery) }}&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                height="300" style="border:0; width:100%; display:block;" allowfullscreen="" loading="lazy">
                            </iframe>
                            <div class="map-badge-overlay">
                                <i class="fa fa-video-camera text-info mr-1"></i> {{ $studioName }} • Ranchi
                            </div>
                        </div>

                        <div class="quick-connect-grid">
                            <a href="https://wa.me/91{{ preg_replace('/\D/', '', $primaryPhone) }}?text={{ urlencode('Hi ' . $studioName . ', I want to inquire about a shoot.') }}"
                               target="_blank" rel="noopener" class="connect-action-btn connect-wa">
                                <i class="fa fa-whatsapp"></i> WhatsApp Now
                            </a>
                            <a href="{{ route('booking.create') }}" class="connect-action-btn connect-book">
                                <i class="fa fa-calendar-check-o"></i> Book a Date
                            </a>
                        </div>

                        <div class="studio-hours-box">
                            <span><i class="fa fa-clock-o text-info mr-1"></i> <strong>Mon – Sun:</strong> 9:00 AM – 9:00 PM</span>
                            <span class="badge badge-info px-2 py-1">Quick Reply</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="studio-panel-card">
                        <div class="premium-form-header">
                            <h3>Send Us a Message</h3>
                            <p>Share your event type, preferred dates, and location — we usually respond within a few hours.</p>
                        </div>

                        @if (session('contact_success'))
                            <div class="contact-success-card">
                                <strong><i class="fa fa-check-circle mr-1"></i> Message Sent!</strong>
                                <div class="mt-1">{{ session('contact_success') }}</div>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger mb-3">
                                <i class="fa fa-exclamation-triangle mr-1"></i> {{ $errors->first() }}
                            </div>
                        @endif

                        <label class="text-white-50 mb-2" style="font-size: 13px; display:block;">Quick Select Inquiry Topic</label>
                        <div class="topic-chips">
                            @foreach (['Wedding Film', 'Pre-Wedding Shoot', 'Drone Aerials', 'Music Video', 'Commercial / Brand', 'General Inquiry'] as $topic)
                                <button type="button" class="topic-chip" data-topic="{{ $topic }}">{{ $topic }}</button>
                            @endforeach
                        </div>

                        <form action="{{ route('contact.submit') }}" method="POST" class="premium-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="contactName">Your Name *</label>
                                    <input type="text" id="contactName" name="name" value="{{ old('name') }}"
                                           class="premium-input" placeholder="e.g. Rahul Verma" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail">Email Address *</label>
                                    <input type="email" id="contactEmail" name="email" value="{{ old('email') }}"
                                           class="premium-input" placeholder="you@example.com" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="contactPhone">10-Digit Mobile Number (Optional)</label>
                                    <input type="tel" id="contactPhone" name="phone" value="{{ old('phone') }}"
                                           class="premium-input" placeholder="e.g. 9876543210"
                                           inputmode="numeric" maxlength="10" minlength="10" pattern="[0-9]{10}"
                                           title="Enter exactly 10 digits"
                                           oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)">
                                </div>
                                <div class="col-md-6">
                                    <label for="contactTopic">Event / Subject (Optional)</label>
                                    <input type="text" id="contactTopic" name="website" value="{{ old('website') }}"
                                           class="premium-input" placeholder="e.g. Wedding Film / Drone">
                                </div>
                            </div>

                            <label for="contactMessage">Project Details &amp; Message *</label>
                            <textarea id="contactMessage" name="message" class="premium-input"
                                      placeholder="Tell us your event date, venue city (Ranchi or Outstation), and requirements..." required>{{ old('message') }}</textarea>

                            <button type="submit" class="btn-premium-submit">
                                <i class="fa fa-paper-plane mr-2"></i> Send Message
                            </button>

                            <div class="text-center mt-3 text-white-50" style="font-size: 13px;">
                                <i class="fa fa-lock text-info mr-1"></i> Direct studio inquiry • Want to lock a shoot date right now?
                                <a href="{{ route('booking.create') }}" class="text-info font-weight-bold">Book Online</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Studio FAQ Strip -->
            <div class="faq-strip">
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                        <div class="faq-card">
                            <h5><i class="fa fa-plane mr-2"></i>Do you shoot outside Ranchi?</h5>
                            <p>Yes! While we are based in Nagri, Ranchi, our crew regularly covers destination weddings and commercial shoots across Jharkhand and outstation cities.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
                        <div class="faq-card">
                            <h5><i class="fa fa-calendar mr-2"></i>How do we lock a wedding date?</h5>
                            <p>Visit our <a href="{{ route('booking.create') }}" class="text-info">Book Shoot</a> page to view live open dates on the availability calendar and submit your request with zero date clashes.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12">
                        <div class="faq-card">
                            <h5><i class="fa fa-qrcode mr-2"></i>How are advance payments accepted?</h5>
                            <p>We keep payments simple with direct <strong>Online UPI</strong> (GPay / PhonePe / Paytm) or <strong>Cash</strong> at our Ranchi studio — no hidden gateway charges.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- Premium Contact Section End -->
@endsection

@push('scripts')
<script>
    (function () {
        const topicInput = document.getElementById('contactTopic');
        const chips = document.querySelectorAll('.topic-chip');

        chips.forEach(chip => {
            chip.addEventListener('click', function () {
                const val = chip.getAttribute('data-topic');
                if (topicInput) topicInput.value = val;
                chips.forEach(c => c.classList.remove('active-topic'));
                chip.classList.add('active-topic');
            });
        });
    })();
</script>
@endpush
