<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Videography Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --dark: #0b1120;
            --card: #111827;
            --border: #1f2937;
            --primary: #22c55e;
        }

        body {
            background: var(--dark);
            color: #fff;
            font-family: Inter, sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            position: fixed;
            width: 260px;
            height: 100vh;
            left: 0;
            top: 0;
            background: #0f172a;
            border-right: 1px solid var(--border);
            z-index: 1000;
        }

        .logo {
            padding: 25px;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 14px 25px;
        }

        .sidebar ul li:hover {
            background: #1e293b;
        }

        .sidebar ul li a {
            color: #d1d5db;
            text-decoration: none;
            display: block;
        }

        .main {
            margin-left: 260px;
            padding: 30px;
        }

        .hero {
            background: linear-gradient(135deg, #111827, #1e293b);
            padding: 40px;
            border-radius: 25px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: 42px;
            font-weight: 700;
        }

        .hero p {
            color: #cbd5e1;
        }

        .btn-project {
            background: var(--primary);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            color: #fff;
        }

        .card-box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
        }

        .stat-card {
            padding: 25px;
            border-radius: 20px;
            background: linear-gradient(135deg, #22c55e, #14b8a6);
        }

        .stat-card h2 {
            font-size: 34px;
            margin-bottom: 5px;
        }

        .carousel-item img {
            height: 450px;
            object-fit: cover;
        }

        .section-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .project-card img {
            height: 220px;
            object-fit: cover;
        }

        .project-content {
            padding: 15px;
        }

        .gallery-img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 15px;
            transition: .4s;
        }

        .gallery-img:hover {
            transform: scale(1.04);
        }

        .activity-item {
            padding: 15px;
            border-bottom: 1px solid var(--border);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        @media(max-width:992px) {

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }

        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            transition: .3s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="logo">
            🎬 Video Studio
            @auth
                <div class="small text-light fw-normal mt-1" style="font-size:13px;">
                    {{ auth()->user()->name }}
                    <span class="badge bg-success ms-1">{{ auth()->user()->role ?? 'Owner' }}</span>
                </div>
            @endauth
        </div>

        <ul>
            <li style="background:#1e293b;"><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.bookings.index') }}"><i class="fa fa-calendar-check me-2"></i> Bookings &amp; Calendar</a></li>
            <li><a href="{{ route('admin.bookings.index', ['add' => 'offline']) }}"><i class="fa fa-plus-circle me-2"></i> Add Offline Booking</a></li>
            <li><a href="{{ route('admin.cms.index') }}"><i class="fa fa-layer-group me-2"></i> Website CMS</a></li>
            <li><a href="{{ route('admin.inquiries.index') }}"><i class="fa fa-envelope me-2"></i> Inquiries</a></li>
            <li><a href="{{ route('booking.create') }}" target="_blank"><i class="fa fa-external-link-alt me-2"></i> Public Booking Page</a></li>
            <li><a href="{{ route('admin.register') }}"><i class="fa fa-user-plus me-2"></i> Add Admin / Staff</a></li>
            <li>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf

                    <button class="logout-btn w-100 mt-2">
                        <i class="fa fa-right-from-bracket me-2"></i>
                        Logout
                    </button>

                </form>
            </li>
            @include('Admin.partials.auto_logout')
        </ul>

    </div>

    <div class="main">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="hero d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h1>Anuj Films — Studio Dashboard</h1>
                <p class="mb-0">
                    Manage online &amp; offline shoot bookings, UPI/Cash payments, and date availability.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.bookings.index', ['add' => 'offline']) }}" class="btn-project text-decoration-none">
                    <i class="fa fa-plus me-1"></i> Add Offline Booking
                </a>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-light d-flex align-items-center" style="border-radius:10px;">
                    <i class="fa fa-calendar-check me-2"></i> Manage All
                </a>
            </div>

        </div>

        <div class="row g-4 mb-4">

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <h2>{{ $bookingStats['total'] ?? 0 }}</h2>
                    <p class="mb-1">Total Bookings</p>
                    <small>Online: {{ $bookingStats['online'] ?? 0 }} • Offline: {{ $bookingStats['offline'] ?? 0 }}</small>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <h2>{{ $bookingStats['pending'] ?? 0 }}</h2>
                    <p class="mb-1">Pending Requests</p>
                    <small>Need confirmation</small>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <h2>{{ $bookingStats['confirmed'] ?? 0 }}</h2>
                    <p class="mb-1">Confirmed Shoots</p>
                    <small>Dates locked</small>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <h2>{{ $bookingStats['upcoming'] ?? 0 }}</h2>
                    <p class="mb-1">Upcoming Shoots</p>
                    <small>Today &amp; future</small>
                </div>
            </div>

        </div>

        <!-- Payment Summary Row -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card-box p-4">
                    <div class="text-secondary small">Total Active Booking Value</div>
                    <h3 class="mt-1 mb-0">₹{{ number_format($paymentStats['total_value'] ?? 0) }}</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box p-4">
                    <div class="text-success small">Total Advance Received</div>
                    <h3 class="mt-1 mb-1 text-success">₹{{ number_format($paymentStats['total_advance'] ?? 0) }}</h3>
                    <div class="small text-secondary">
                        UPI: ₹{{ number_format($paymentStats['upi_advance'] ?? 0) }} • Cash: ₹{{ number_format($paymentStats['cash_advance'] ?? 0) }}
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box p-4">
                    <div class="text-warning small">Pending Balance Due</div>
                    <h3 class="mt-1 mb-0 text-warning">₹{{ number_format($paymentStats['pending_due'] ?? 0) }}</h3>
                </div>
            </div>
        </div>

        <!-- Upcoming 7 Days Confirmed Shoots -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="section-title mb-0"><i class="fa fa-bolt text-warning me-2"></i>Next 7 Days Confirmed Shoots</h3>
        </div>

        <div class="card-box mb-4 p-3">
            @if (isset($upcomingSevenDays) && $upcomingSevenDays->isNotEmpty())
                <div class="list-group list-group-flush">
                    @foreach ($upcomingSevenDays as $shoot)
                        <div class="list-group-item bg-transparent text-white border-secondary d-flex justify-content-between align-items-center flex-wrap gap-2 px-2">
                            <div>
                                <strong class="text-success">{{ $shoot->event_date->format('D, d M Y') }}</strong>
                                — {{ $shoot->event_type }} ({{ $shoot->package_name }})
                                <div class="small text-secondary">
                                    {{ $shoot->client_name }} ({{ $shoot->client_phone }}) • {{ $shoot->location }} ({{ $shoot->location_type }})
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-{{ ($shoot->payment_mode ?? 'cash') === 'upi' ? 'info text-dark' : 'success' }}">
                                    {{ strtoupper($shoot->payment_mode ?? 'cash') }}
                                </span>
                                @if ($shoot->balance_amount !== null && $shoot->balance_amount > 0)
                                    <div class="small text-warning mt-1">Due: ₹{{ number_format($shoot->balance_amount) }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-secondary mb-0 p-2">No confirmed shoots scheduled in the next 7 days.</p>
            @endif
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="section-title mb-0">Recent Booking Requests</h3>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-success">View All &amp; Calendar</a>
        </div>

        <div class="card-box mb-5 p-3">
            @if (isset($recentBookings) && $recentBookings->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Client</th>
                                <th>Event</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentBookings as $booking)
                                <tr>
                                    <td>
                                        <span class="text-info fw-semibold">{{ $booking->booking_code }}</span>
                                        <div>
                                            <span class="badge bg-{{ ($booking->booking_source ?? 'online') === 'offline' ? 'secondary' : 'primary' }}">
                                                {{ ucfirst($booking->booking_source ?? 'online') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $booking->client_name }}<br><small class="text-secondary">{{ $booking->client_phone }}</small></td>
                                    <td>{{ $booking->event_type }}<br><small class="text-secondary">{{ $booking->package_name }}</small></td>
                                    <td>{{ $booking->event_date->format('d M Y') }}</td>
                                    <td>{{ $booking->location }} <small class="text-secondary">({{ $booking->location_type }})</small></td>
                                    <td class="small">
                                        <span class="badge bg-{{ ($booking->payment_mode ?? 'cash') === 'upi' ? 'info text-dark' : 'success' }}">
                                            {{ strtoupper($booking->payment_mode ?? 'cash') }}
                                        </span>
                                        @if ($booking->advance_amount !== null)
                                            <div class="text-success mt-1">Adv: ₹{{ number_format($booking->advance_amount) }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning text-dark' : ($booking->status === 'completed' ? 'info text-dark' : 'danger')) }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-secondary mb-0 p-2">No shoot booking requests yet.</p>
            @endif
        </div>

        <!-- Studio Team & Access -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="section-title mb-0"><i class="fa fa-users text-success me-2"></i>Studio Team &amp; Access</h3>
            <a href="{{ route('admin.register') }}" class="btn btn-sm btn-outline-success">+ Add Team Member</a>
        </div>

        <div class="card-box mb-4 p-3">
            @if (isset($teamMembers) && $teamMembers->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teamMembers as $member)
                                <tr>
                                    <td class="fw-semibold">{{ $member->name }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $member->role ?? 'Owner' }}</span></td>
                                    <td>{{ $member->phone ?: '—' }}</td>
                                    <td class="text-secondary small">{{ $member->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $member->is_active ? 'success' : 'danger' }}">
                                            {{ $member->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($member->id !== auth()->id())
                                            <form action="{{ route('admin.users.toggle-status', $member) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-{{ $member->is_active ? 'warning' : 'success' }}">
                                                    {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="small text-secondary">Current Session</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-secondary mb-0 p-2">No studio team members found.</p>
            @endif
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>