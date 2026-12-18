@extends('layouts.public')

@section('title', 'Book Your Shoot | ' . ($settings['studio_name'] ?? 'Anuj Films'))

@push('styles')
    <style>
        .booking-section {
            background: #100028;
            padding-top: 80px;
            padding-bottom: 90px;
        }

        .booking-card {
            background: #1a083d;
            border: 1px solid rgba(0, 191, 231, 0.2);
            border-radius: 12px;
            padding: 32px;
            height: 100%;
        }

        .booking-card h3 {
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 10px;
            font-size: 24px;
        }

        .booking-card .subtext {
            color: #adadad;
            font-size: 15px;
            margin-bottom: 24px;
        }

        /* Calendar Styling */
        .calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .calendar-month-label {
            color: #ffffff;
            font-family: "Play", sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .calendar-nav-btn {
            background: rgba(0, 191, 231, 0.12);
            border: 1px solid rgba(0, 191, 231, 0.4);
            color: #00bfe7;
            width: 38px;
            height: 38px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.25s;
        }

        .calendar-nav-btn:hover {
            background: #00bfe7;
            color: #100028;
        }

        .calendar-weekdays,
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }

        .calendar-weekdays div {
            text-align: center;
            color: #00bfe7;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            padding-bottom: 8px;
        }

        .calendar-day {
            position: relative;
            aspect-ratio: 1 / 0.92;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.03);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .calendar-day:hover:not(.is-empty):not(.is-past):not(.is-booked) {
            border-color: #00bfe7;
            background: rgba(0, 191, 231, 0.18);
            transform: translateY(-2px);
        }

        .calendar-day.is-empty {
            background: transparent;
            border-color: transparent;
            cursor: default;
        }

        .calendar-day.is-past {
            color: rgba(255, 255, 255, 0.24);
            background: rgba(255, 255, 255, 0.01);
            cursor: not-allowed;
        }

        .calendar-day.is-available {
            border-color: rgba(34, 197, 94, 0.35);
            background: rgba(34, 197, 94, 0.08);
        }

        .calendar-day.is-pending {
            border-color: rgba(245, 158, 11, 0.65);
            background: rgba(245, 158, 11, 0.16);
            color: #fde68a;
        }

        .calendar-day.is-booked {
            border-color: rgba(239, 68, 68, 0.65);
            background: rgba(239, 68, 68, 0.22);
            color: #fecaca;
            cursor: not-allowed;
            text-decoration: line-through;
        }

        .calendar-day.is-selected {
            border-color: #00bfe7 !important;
            background: #00bfe7 !important;
            color: #100028 !important;
            box-shadow: 0 0 18px rgba(0, 191, 231, 0.45);
        }

        .day-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            margin-top: 3px;
        }

        .is-available .day-dot { background: #22c55e; }
        .is-pending .day-dot { background: #f59e0b; }
        .is-booked .day-dot { background: #ef4444; }
        .is-selected .day-dot { background: #100028; }

        .calendar-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 13px;
            color: #d1d5db;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .legend-box {
            width: 13px;
            height: 13px;
            border-radius: 3px;
            display: inline-block;
        }

        .legend-available { background: rgba(34, 197, 94, 0.35); border: 1px solid #22c55e; }
        .legend-pending { background: rgba(245, 158, 11, 0.35); border: 1px solid #f59e0b; }
        .legend-booked { background: rgba(239, 68, 68, 0.4); border: 1px solid #ef4444; }
        .legend-selected { background: #00bfe7; border: 1px solid #00bfe7; }

        .availability-feedback {
            margin-top: 15px;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 14px;
            display: none;
        }

        .availability-feedback.show { display: block; }
        .availability-feedback.ok { background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.4); color: #bbf7d0; }
        .availability-feedback.warn { background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.45); color: #fde68a; }
        .availability-feedback.err { background: rgba(239, 68, 68, 0.18); border: 1px solid rgba(239, 68, 68, 0.45); color: #fecaca; }

        /* Packages Mini Cards */
        .package-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 22px;
        }

        @media (max-width: 576px) {
            .package-grid { grid-template-columns: 1fr; }
        }

        .package-pill {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 14px;
            cursor: pointer;
            transition: all 0.25s;
        }

        .package-pill:hover,
        .package-pill.active-pkg {
            border-color: #00bfe7;
            background: rgba(0, 191, 231, 0.12);
        }

        .package-pill h5 {
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .package-pill .pkg-price {
            color: #00bfe7;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .package-pill p {
            color: #b8b8d0;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
        }

        /* Form Styling */
        .booking-form label {
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .booking-form .form-control,
        .booking-form select.form-control {
            height: 48px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(225, 225, 225, 0.2);
            border-radius: 6px;
            color: #ffffff;
            font-size: 15px;
            padding: 0 15px;
            margin-bottom: 16px;
        }

        .booking-form select.form-control option {
            background: #1a083d;
            color: #ffffff;
        }

        .booking-form textarea.form-control {
            height: 105px;
            padding-top: 12px;
            resize: vertical;
        }

        .booking-form .form-control:focus {
            border-color: #00bfe7;
            background: rgba(0, 191, 231, 0.06);
            box-shadow: none;
            color: #ffffff;
        }

        .booking-form .form-control::placeholder {
            color: #8f8ca8;
        }

        .booking-success-box {
            background: rgba(34, 197, 94, 0.14);
            border: 1px solid rgba(34, 197, 94, 0.45);
            border-radius: 10px;
            padding: 20px 24px;
            margin-bottom: 30px;
            color: #dcfce7;
        }

        .booking-success-box h4 {
            color: #4ade80;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .whatsapp-btn {
            display: inline-block;
            background: #25D366;
            color: #ffffff !important;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            margin-top: 10px;
        }

        .whatsapp-btn:hover {
            background: #1ebe5d;
        }

        .location-toggle {
            display: flex;
            gap: 10px;
            margin-bottom: 16px;
        }

        .location-toggle label {
            flex: 1;
            margin: 0;
            cursor: pointer;
        }

        .location-toggle input[type="radio"] {
            display: none;
        }

        .location-toggle span {
            display: block;
            text-align: center;
            padding: 11px 14px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.04);
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .location-toggle input[type="radio"]:checked + span {
            border-color: #00bfe7;
            background: rgba(0, 191, 231, 0.2);
            color: #ffffff;
        }

        .upi-box {
            background: rgba(0, 191, 231, 0.08);
            border: 1px dashed rgba(0, 191, 231, 0.5);
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 16px;
            color: #e2e8f0;
            font-size: 14px;
        }

        .upi-id-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            background: rgba(16, 0, 40, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 8px 12px;
            border-radius: 6px;
            margin: 8px 0 12px;
        }

        .cash-box {
            background: rgba(34, 197, 94, 0.08);
            border: 1px dashed rgba(34, 197, 94, 0.45);
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 16px;
            color: #bbf7d0;
            font-size: 13px;
        }

        .advance-box {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 16px;
        }

        .advance-summary {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 13.5px;
            color: #cbd5e1;
            margin-bottom: 10px;
        }

        .adv-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .adv-chip {
            background: rgba(0, 191, 231, 0.10);
            border: 1px solid rgba(0, 191, 231, 0.35);
            color: #00bfe7;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .adv-chip:hover,
        .adv-chip.active-chip {
            background: #00bfe7;
            color: #100028;
        }
    </style>
@endpush

@section('content')
    <!-- Breadcrumb Begin -->
    <div class="breadcrumb-option spad set-bg" data-setbg="{{ asset('img/breadcrumb-bg.jpg') }}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="breadcrumb__text">
                        <h2>Online Shoot Booking</h2>
                        <div class="breadcrumb__links">
                            <a href="{{ route('home') }}">Home</a>
                            <span>Book Shoot</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->

    <!-- Booking & Availability Calendar Section Begin -->
    <section class="booking-section">
        <div class="container">

            @if (session('booking_success'))
                @php($info = session('booking_success'))
                <div class="booking-success-box">
                    <h4><i class="fa fa-check-circle mr-2"></i>Booking Request Received!</h4>
                    <p class="mb-2 text-white">
                        Thank you <strong>{{ $info['client_name'] }}</strong>! Your booking reference is
                        <strong class="text-info">{{ $info['booking_code'] }}</strong>.
                        We will confirm your slot for <strong>{{ $info['event_date'] }}</strong> ({{ $info['event_type'] }} — {{ $info['package_name'] }}) at <strong>{{ $info['location'] }}</strong> shortly.
                        <br>Payment Mode: <strong>{{ $info['payment_mode'] }}</strong>
                        @if (!empty($info['total_amount']))
                            • Package: <strong>₹{{ number_format($info['total_amount']) }}</strong>
                        @endif
                        @if ($info['advance_amount'] !== null)
                            • Advance Paid: <strong class="text-success">₹{{ number_format($info['advance_amount']) }}</strong>
                        @endif
                        @if ($info['balance_amount'] !== null)
                            • Balance Due: <strong class="text-warning">₹{{ number_format($info['balance_amount']) }}</strong>
                        @endif
                        @if (!empty($info['upi_reference']))
                            (UPI Ref: <strong>{{ $info['upi_reference'] }}</strong>)
                        @endif
                    </p>
                    @php(
                        $waMessage = urlencode("Hello Anuj Films, I submitted a shoot booking request.\nRef: {$info['booking_code']}\nName: {$info['client_name']}\nEvent: {$info['event_type']}\nDate: {$info['event_date']}\nPackage: {$info['package_name']}\nLocation: {$info['location']}\nPayment Mode: {$info['payment_mode']}" . ($info['advance_amount'] !== null ? "\nAdvance Given: ₹" . number_format($info['advance_amount']) : '') . (!empty($info['upi_reference']) ? "\nUPI Ref: {$info['upi_reference']}" : ''))
                    )
                    @php($waPhone = preg_replace('/\D/', '', $settings['phone_primary'] ?? '7779858276'))
                    <a href="https://wa.me/91{{ $waPhone }}?text={{ $waMessage }}" target="_blank" rel="noopener" class="whatsapp-btn">
                        <i class="fa fa-whatsapp mr-1"></i> Send Fast Confirmation on WhatsApp
                    </a>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <strong><i class="fa fa-exclamation-triangle mr-1"></i> Please fix the following:</strong>
                    <ul class="mb-0 mt-2 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <!-- Left Column: Live Availability Calendar & Packages -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="booking-card">
                        <h3>Availability Calendar</h3>
                        <p class="subtext">Click any available date on the calendar to select your shoot date. Already booked dates are blocked to prevent clashes.</p>

                        <div class="calendar-header">
                            <button type="button" class="calendar-nav-btn" id="prevMonthBtn" aria-label="Previous month">
                                <i class="fa fa-chevron-left"></i>
                            </button>
                            <div class="calendar-month-label" id="calendarMonthLabel">Loading...</div>
                            <button type="button" class="calendar-nav-btn" id="nextMonthBtn" aria-label="Next month">
                                <i class="fa fa-chevron-right"></i>
                            </button>
                        </div>

                        <div class="calendar-weekdays">
                            <div>Sun</div>
                            <div>Mon</div>
                            <div>Tue</div>
                            <div>Wed</div>
                            <div>Thu</div>
                            <div>Fri</div>
                            <div>Sat</div>
                        </div>

                        <div class="calendar-days" id="calendarDays"></div>

                        <div id="availabilityFeedback" class="availability-feedback"></div>

                        <div class="calendar-legend">
                            <div class="legend-item"><span class="legend-box legend-available"></span> Available</div>
                            <div class="legend-item"><span class="legend-box legend-pending"></span> Pending Hold</div>
                            <div class="legend-item"><span class="legend-box legend-booked"></span> Booked</div>
                            <div class="legend-item"><span class="legend-box legend-selected"></span> Selected</div>
                        </div>

                        <h5 class="text-white mt-4 mb-1" style="font-weight:700;">Quick Select Package</h5>
                        <div class="package-grid">
                            @foreach ($packages as $pkgName => $pkgDetails)
                                <div class="package-pill {{ old('package_name', $preselectedPackage) === $pkgName ? 'active-pkg' : '' }}"
                                     data-package="{{ $pkgName }}">
                                    <h5>{{ $pkgName }}</h5>
                                    <div class="pkg-price">{{ $pkgDetails['price'] }}</div>
                                    <p>{{ $pkgDetails['tagline'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right Column: Booking Request Form -->
                <div class="col-lg-6">
                    <div class="booking-card">
                        <h3>Request Your Shoot</h3>
                        <p class="subtext">Fill in your event details, location (Ranchi or Outstation), and preferred package.</p>

                        <form action="{{ route('booking.store') }}" method="POST" class="booking-form" id="bookingForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="client_name">Your Name *</label>
                                    <input type="text" id="client_name" name="client_name" class="form-control"
                                           value="{{ old('client_name') }}" placeholder="e.g. Rahul Verma" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="client_phone">Mobile Number (10 Digits) *</label>
                                    <input type="tel" id="client_phone" name="client_phone" class="form-control"
                                           value="{{ old('client_phone') }}"
                                           placeholder="e.g. 9876543210"
                                           inputmode="numeric"
                                           maxlength="10"
                                           minlength="10"
                                           pattern="[0-9]{10}"
                                           title="Enter exactly 10 digits"
                                           oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                           required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="client_email">Email Address *</label>
                                    <input type="email" id="client_email" name="client_email" class="form-control"
                                           value="{{ old('client_email') }}" placeholder="you@example.com" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="event_date">Event Date *</label>
                                    <input type="date" id="event_date" name="event_date" class="form-control"
                                           min="{{ date('Y-m-d') }}"
                                           value="{{ old('event_date', $preselectedDate) }}" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <label for="event_type">Event Type *</label>
                                    <select id="event_type" name="event_type" class="form-control" required>
                                        <option value="">-- Select Event Type --</option>
                                        @foreach ($eventTypes as $type)
                                            <option value="{{ $type }}" {{ old('event_type') === $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="package_name">Package *</label>
                                    <select id="package_name" name="package_name" class="form-control" required>
                                        <option value="">-- Select Package --</option>
                                        @foreach ($packages as $pkgName => $pkgDetails)
                                            <option value="{{ $pkgName }}"
                                                {{ old('package_name', $preselectedPackage) === $pkgName ? 'selected' : '' }}>
                                                {{ $pkgName }} ({{ $pkgDetails['price'] }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <label>Shoot Location Type *</label>
                            <div class="location-toggle">
                                <label>
                                    <input type="radio" name="location_type" value="Ranchi"
                                        {{ old('location_type', 'Ranchi') === 'Ranchi' ? 'checked' : '' }}>
                                    <span><i class="fa fa-map-marker mr-1"></i> Ranchi (Local)</span>
                                </label>
                                <label>
                                    <input type="radio" name="location_type" value="Outstation"
                                        {{ old('location_type') === 'Outstation' ? 'checked' : '' }}>
                                    <span><i class="fa fa-plane mr-1"></i> Outstation</span>
                                </label>
                            </div>

                            <label for="location">Venue / City Address *</label>
                            <input type="text" id="location" name="location" class="form-control"
                                   value="{{ old('location') }}"
                                   placeholder="e.g. Nagri, Ranchi / Jamshedpur / Patna Hotel Venue" required>

                            <div class="advance-box">
                                <div class="advance-summary">
                                    <span>Package Total: <strong id="pkgTotalDisplay" class="text-white">—</strong></span>
                                    <span>Balance Due: <strong id="balanceDueDisplay" class="text-warning">—</strong></span>
                                </div>
                                <label for="advance_amount" class="mb-1">Advance Payment Given (₹ Optional)</label>
                                <div class="adv-chips">
                                    <button type="button" class="adv-chip" data-adv="0">₹0 (Pay Later)</button>
                                    <button type="button" class="adv-chip" data-adv="5000">₹5,000</button>
                                    <button type="button" class="adv-chip" data-adv="10000">₹10,000</button>
                                    <button type="button" class="adv-chip" id="halfAdvanceBtn" data-adv="half">50% Advance</button>
                                </div>
                                <input type="number" id="advance_amount" name="advance_amount" min="0"
                                       class="form-control mb-0"
                                       value="{{ old('advance_amount') }}"
                                       placeholder="Enter advance amount in ₹ (e.g. 5000)">
                            </div>

                            <label>Payment Option (No Gateway — Direct UPI or Cash) *</label>
                            <div class="location-toggle">
                                <label>
                                    <input type="radio" name="payment_mode" value="upi"
                                        {{ old('payment_mode', 'upi') === 'upi' ? 'checked' : '' }}>
                                    <span><i class="fa fa-qrcode mr-1"></i> Online UPI</span>
                                </label>
                                <label>
                                    <input type="radio" name="payment_mode" value="cash"
                                        {{ old('payment_mode') === 'cash' ? 'checked' : '' }}>
                                    <span><i class="fa fa-money mr-1"></i> Cash</span>
                                </label>
                            </div>

                            <div id="upiDetailsBox" class="upi-box">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span><strong>Pay via GPay / PhonePe / Paytm:</strong></span>
                                    <a href="upi://pay?pa={{ urlencode($studioUpiId) }}&pn={{ urlencode($studioUpiName) }}&cu=INR"
                                       id="openUpiAppLink"
                                       class="text-info font-weight-bold" style="font-size:13px;">
                                        Open UPI App <i class="fa fa-external-link"></i>
                                    </a>
                                </div>
                                <div class="upi-id-row">
                                    <span id="studioUpiText" class="text-info font-weight-bold">{{ $studioUpiId }}</span>
                                    <button type="button" id="copyUpiBtn" class="btn btn-sm btn-outline-info">
                                        <i class="fa fa-copy mr-1"></i> Copy UPI ID
                                    </button>
                                </div>
                                <label for="upi_reference" class="mb-1" style="font-size:13px;">UPI Transaction / UTR Reference (Optional)</label>
                                <input type="text" id="upi_reference" name="upi_reference" class="form-control mb-0"
                                       value="{{ old('upi_reference') }}"
                                       placeholder="Enter 12-digit UTR / Ref ID if paid advance">
                            </div>

                            <div id="cashDetailsBox" class="cash-box" style="display:none;">
                                <i class="fa fa-info-circle mr-1"></i>
                                Pay Cash directly at <strong>Anuj Films Studio (Nagri, Ranchi)</strong> or at the time of booking confirmation.
                            </div>

                            <label for="notes">Additional Requirements (Optional)</label>
                            <textarea id="notes" name="notes" class="form-control"
                                      placeholder="Share timings, drone requirement, multi-day details, or special instructions...">{{ old('notes') }}</textarea>

                            <button type="submit" class="site-btn w-100" id="submitBookingBtn">
                                <i class="fa fa-calendar-check-o mr-2"></i> Send Booking Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Booking & Availability Calendar Section End -->
@endsection

@push('scripts')
    <script>
        (function () {
            const availabilityUrl = @json(route('booking.availability'));
            const monthLabelEl = document.getElementById('calendarMonthLabel');
            const daysContainer = document.getElementById('calendarDays');
            const prevBtn = document.getElementById('prevMonthBtn');
            const nextBtn = document.getElementById('nextMonthBtn');
            const dateInput = document.getElementById('event_date');
            const feedbackEl = document.getElementById('availabilityFeedback');
            const submitBtn = document.getElementById('submitBookingBtn');
            const packageSelect = document.getElementById('package_name');
            const packagePills = document.querySelectorAll('.package-pill');

            const monthNames = [
                'January', 'February', 'March', 'April', 'May', 'June',
                'July', 'August', 'September', 'October', 'November', 'December'
            ];

            const now = new Date();
            const todayStr = formatDate(now.getFullYear(), now.getMonth() + 1, now.getDate());

            let initialDate = dateInput.value ? new Date(dateInput.value + 'T00:00:00') : new Date();
            if (isNaN(initialDate.getTime())) initialDate = new Date();

            let viewYear = initialDate.getFullYear();
            let viewMonth = initialDate.getMonth() + 1; // 1-12
            let bookedDates = new Set();
            let pendingDates = new Set();

            function pad(n) {
                return n < 10 ? '0' + n : String(n);
            }

            function formatDate(year, month, day) {
                return `${year}-${pad(month)}-${pad(day)}`;
            }

            function showFeedback(type, message) {
                feedbackEl.className = 'availability-feedback show ' + type;
                feedbackEl.textContent = message;
            }

            function checkDateSelection(dateStr) {
                if (!dateStr) {
                    feedbackEl.className = 'availability-feedback';
                    submitBtn.disabled = false;
                    return;
                }
                if (dateStr < todayStr) {
                    showFeedback('err', 'Please choose today or an upcoming date.');
                    submitBtn.disabled = true;
                    return;
                }
                if (bookedDates.has(dateStr)) {
                    showFeedback('err', `${dateStr} is already booked. Please choose another available date.`);
                    submitBtn.disabled = true;
                    return;
                }
                if (pendingDates.has(dateStr)) {
                    showFeedback('warn', `${dateStr} currently has a pending inquiry (not yet confirmed). You can still submit a request.`);
                    submitBtn.disabled = false;
                    return;
                }
                showFeedback('ok', `${dateStr} is available! Complete the form to request this date.`);
                submitBtn.disabled = false;
            }

            async function loadMonth(year, month) {
                monthLabelEl.textContent = `${monthNames[month - 1]} ${year}`;
                try {
                    const response = await fetch(`${availabilityUrl}?month=${month}&year=${year}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (response.ok) {
                        const data = await response.json();
                        bookedDates = new Set(data.booked_dates || []);
                        pendingDates = new Set(data.pending_dates || []);
                    }
                } catch (e) {
                    // Graceful fallback if network call fails
                }
                renderCalendar(year, month);
                if (dateInput.value) {
                    checkDateSelection(dateInput.value);
                }
            }

            function renderCalendar(year, month) {
                daysContainer.innerHTML = '';
                const firstDay = new Date(year, month - 1, 1).getDay();
                const totalDays = new Date(year, month, 0).getDate();
                const selectedDate = dateInput.value;

                for (let i = 0; i < firstDay; i++) {
                    const emptyCell = document.createElement('div');
                    emptyCell.className = 'calendar-day is-empty';
                    daysContainer.appendChild(emptyCell);
                }

                for (let day = 1; day <= totalDays; day++) {
                    const dateStr = formatDate(year, month, day);
                    const cell = document.createElement('div');
                    cell.className = 'calendar-day';
                    cell.textContent = day;

                    const dot = document.createElement('span');
                    dot.className = 'day-dot';

                    if (dateStr < todayStr) {
                        cell.classList.add('is-past');
                    } else if (bookedDates.has(dateStr)) {
                        cell.classList.add('is-booked');
                        cell.title = 'Booked';
                        cell.appendChild(dot);
                        cell.addEventListener('click', function () {
                            showFeedback('err', `${dateStr} is already booked. Please choose another date.`);
                        });
                    } else {
                        if (pendingDates.has(dateStr)) {
                            cell.classList.add('is-pending');
                            cell.title = 'Pending inquiry';
                        } else {
                            cell.classList.add('is-available');
                            cell.title = 'Available - click to select';
                        }
                        cell.appendChild(dot);

                        if (selectedDate === dateStr) {
                            cell.classList.add('is-selected');
                        }

                        cell.addEventListener('click', function () {
                            dateInput.value = dateStr;
                            renderCalendar(viewYear, viewMonth);
                            checkDateSelection(dateStr);
                        });
                    }

                    daysContainer.appendChild(cell);
                }
            }

            prevBtn.addEventListener('click', function () {
                viewMonth -= 1;
                if (viewMonth < 1) {
                    viewMonth = 12;
                    viewYear -= 1;
                }
                loadMonth(viewYear, viewMonth);
            });

            nextBtn.addEventListener('click', function () {
                viewMonth += 1;
                if (viewMonth > 12) {
                    viewMonth = 1;
                    viewYear += 1;
                }
                loadMonth(viewYear, viewMonth);
            });

            dateInput.addEventListener('change', function () {
                if (!dateInput.value) return;
                const picked = new Date(dateInput.value + 'T00:00:00');
                if (!isNaN(picked.getTime())) {
                    const pYear = picked.getFullYear();
                    const pMonth = picked.getMonth() + 1;
                    if (pYear !== viewYear || pMonth !== viewMonth) {
                        viewYear = pYear;
                        viewMonth = pMonth;
                        loadMonth(viewYear, viewMonth);
                        return;
                    }
                }
                renderCalendar(viewYear, viewMonth);
                checkDateSelection(dateInput.value);
            });

            packagePills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    const pkg = pill.getAttribute('data-package');
                    packageSelect.value = pkg;
                    packagePills.forEach(p => p.classList.remove('active-pkg'));
                    pill.classList.add('active-pkg');
                    updateAdvanceSummary();
                });
            });

            packageSelect.addEventListener('change', function () {
                const chosen = packageSelect.value;
                packagePills.forEach(p => {
                    p.classList.toggle('active-pkg', p.getAttribute('data-package') === chosen);
                });
                updateAdvanceSummary();
            });

            loadMonth(viewYear, viewMonth);

            // Package Price, Advance Amount & Balance Summary
            const packageAmounts = @json(collect($packages)->map(fn($p) => $p['amount']));
            const studioUpiId = @json($studioUpiId);
            const studioUpiName = @json($studioUpiName);
            const advanceInput = document.getElementById('advance_amount');
            const pkgTotalDisplay = document.getElementById('pkgTotalDisplay');
            const balanceDueDisplay = document.getElementById('balanceDueDisplay');
            const openUpiAppLink = document.getElementById('openUpiAppLink');
            const advChips = document.querySelectorAll('.adv-chip');
            const halfAdvanceBtn = document.getElementById('halfAdvanceBtn');

            function updateAdvanceSummary() {
                const pkg = packageSelect.value;
                const total = pkg && packageAmounts[pkg] !== undefined ? packageAmounts[pkg] : null;
                const adv = Math.max(0, parseInt(advanceInput.value || '0', 10) || 0);

                if (total !== null) {
                    pkgTotalDisplay.textContent = '₹' + Number(total).toLocaleString('en-IN');
                    const due = Math.max(0, total - adv);
                    balanceDueDisplay.textContent = '₹' + Number(due).toLocaleString('en-IN');
                    advanceInput.max = total;
                    if (halfAdvanceBtn) halfAdvanceBtn.style.display = 'inline-block';
                } else {
                    pkgTotalDisplay.textContent = pkg ? 'Custom Quote' : '—';
                    balanceDueDisplay.textContent = adv > 0 ? 'After Quote (Adv: ₹' + Number(adv).toLocaleString('en-IN') + ')' : '—';
                    advanceInput.removeAttribute('max');
                    if (halfAdvanceBtn) halfAdvanceBtn.style.display = 'none';
                }

                if (openUpiAppLink) {
                    let upiUri = `upi://pay?pa=${encodeURIComponent(studioUpiId)}&pn=${encodeURIComponent(studioUpiName)}&cu=INR`;
                    if (adv > 0) {
                        upiUri += `&am=${adv}`;
                    }
                    openUpiAppLink.href = upiUri;
                }
            }

            advChips.forEach(chip => {
                chip.addEventListener('click', function () {
                    const val = chip.getAttribute('data-adv');
                    const pkg = packageSelect.value;
                    const total = pkg && packageAmounts[pkg] !== undefined ? packageAmounts[pkg] : null;

                    if (val === 'half') {
                        if (total !== null) {
                            advanceInput.value = Math.round(total / 2);
                        }
                    } else {
                        advanceInput.value = val;
                    }

                    advChips.forEach(c => c.classList.remove('active-chip'));
                    chip.classList.add('active-chip');
                    updateAdvanceSummary();
                });
            });

            if (advanceInput) {
                advanceInput.addEventListener('input', () => {
                    advChips.forEach(c => c.classList.remove('active-chip'));
                    updateAdvanceSummary();
                });
            }

            updateAdvanceSummary();

            // Payment mode toggle (Online UPI vs Cash)
            const paymentRadios = document.querySelectorAll('input[name="payment_mode"]');
            const upiBox = document.getElementById('upiDetailsBox');
            const cashBox = document.getElementById('cashDetailsBox');
            const copyUpiBtn = document.getElementById('copyUpiBtn');
            const studioUpiText = document.getElementById('studioUpiText');

            function syncPaymentUI() {
                const selected = document.querySelector('input[name="payment_mode"]:checked');
                const mode = selected ? selected.value : 'upi';
                if (mode === 'upi') {
                    upiBox.style.display = 'block';
                    cashBox.style.display = 'none';
                } else {
                    upiBox.style.display = 'none';
                    cashBox.style.display = 'block';
                }
            }

            paymentRadios.forEach(r => r.addEventListener('change', syncPaymentUI));
            syncPaymentUI();

            if (copyUpiBtn && studioUpiText) {
                copyUpiBtn.addEventListener('click', function () {
                    const upiId = studioUpiText.textContent.trim();
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(upiId).then(() => {
                            copyUpiBtn.innerHTML = '<i class="fa fa-check mr-1"></i> Copied';
                            setTimeout(() => {
                                copyUpiBtn.innerHTML = '<i class="fa fa-copy mr-1"></i> Copy UPI ID';
                            }, 2000);
                        });
                    }
                });
            }
        })();
    </script>
@endpush
