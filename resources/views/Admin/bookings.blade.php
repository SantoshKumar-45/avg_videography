<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings & Availability Calendar | Anuj Films Admin</title>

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

        .sidebar ul li:hover,
        .sidebar ul li.active-nav {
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

        .card-box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 22px;
        }

        .stat-pill {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
        }

        .stat-pill h3 {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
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

        /* Admin Mini Calendar */
        .admin-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
        }

        .admin-cal-head {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            padding-bottom: 6px;
        }

        .admin-cal-cell {
            text-align: center;
            padding: 8px 4px;
            border-radius: 8px;
            font-size: 13px;
            background: #0f172a;
            border: 1px solid #1e293b;
            color: #cbd5e1;
        }

        .admin-cal-cell.is-empty {
            background: transparent;
            border-color: transparent;
        }

        .admin-cal-cell.is-booked {
            background: rgba(239, 68, 68, 0.25);
            border-color: #ef4444;
            color: #fecaca;
            font-weight: 700;
        }

        .admin-cal-cell.is-pending {
            background: rgba(245, 158, 11, 0.22);
            border-color: #f59e0b;
            color: #fde68a;
            font-weight: 700;
        }

        .modal-content {
            background: #111827;
            border: 1px solid #374151;
            color: #fff;
        }

        .modal-header,
        .modal-footer {
            border-color: #1f2937;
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
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo">🎬 Video Studio</div>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a></li>
            <li class="active-nav"><a href="{{ route('admin.bookings.index') }}"><i class="fa fa-calendar-check me-2"></i> Bookings &amp; Calendar</a></li>
            <li><a href="{{ route('admin.cms.index') }}"><i class="fa fa-layer-group me-2"></i> Website CMS</a></li>
            <li><a href="{{ route('admin.inquiries.index') }}"><i class="fa fa-envelope me-2"></i> Inquiries</a></li>
            <li><a href="{{ route('booking.create') }}" target="_blank"><i class="fa fa-external-link-alt me-2"></i> Public Booking Page</a></li>
            <li>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="logout-btn w-100 mt-2">
                        <i class="fa fa-right-from-bracket me-2"></i> Logout
                    </button>
                </form>
            </li>
            @include('Admin.partials.auto_logout')
        </ul>
    </div>

    <div class="main">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="mb-1">Shoot Bookings (Online &amp; Offline)</h2>
                <p class="text-secondary mb-0">Manage online client requests, add offline studio/call bookings, and prevent date clashes.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#offlineBookingModal">
                    <i class="fa fa-plus me-1"></i> Add Offline Booking
                </button>
                <a href="{{ route('booking.create') }}" target="_blank" class="btn btn-outline-info">
                    <i class="fa fa-globe me-1"></i> Public Booking Page
                </a>
            </div>
        </div>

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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Please fix the errors:</strong>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-pill">
                    <div class="text-secondary small">Total Bookings</div>
                    <h3>{{ $stats['total'] }}</h3>
                    <div class="small text-secondary mt-1">
                        <span class="text-info">Online: {{ $stats['online'] }}</span> •
                        <span class="text-light">Offline: {{ $stats['offline'] }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-pill">
                    <div class="text-warning small">Pending Approval</div>
                    <h3 class="text-warning">{{ $stats['pending'] }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-pill">
                    <div class="text-success small">Confirmed (Booked)</div>
                    <h3 class="text-success">{{ $stats['confirmed'] }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-pill">
                    <div class="text-info small">Completed</div>
                    <h3 class="text-info">{{ $stats['completed'] }}</h3>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="card-box h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0" id="adminCalMonthLabel">Availability</h5>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-light" id="adminCalPrev"><i class="fa fa-chevron-left"></i></button>
                            <button type="button" class="btn btn-outline-light" id="adminCalNext"><i class="fa fa-chevron-right"></i></button>
                        </div>
                    </div>
                    <div class="admin-cal-grid mb-1">
                        <div class="admin-cal-head">Su</div>
                        <div class="admin-cal-head">Mo</div>
                        <div class="admin-cal-head">Tu</div>
                        <div class="admin-cal-head">We</div>
                        <div class="admin-cal-head">Th</div>
                        <div class="admin-cal-head">Fr</div>
                        <div class="admin-cal-head">Sa</div>
                    </div>
                    <div class="admin-cal-grid" id="adminCalDays"></div>
                    <div class="d-flex gap-3 mt-3 small text-secondary">
                        <span><span class="badge bg-danger">&nbsp;</span> Confirmed / Booked</span>
                        <span><span class="badge bg-warning">&nbsp;</span> Pending Request</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card-box h-100">
                    <h5 class="mb-3"><i class="fa fa-calendar-day text-success me-2"></i>Upcoming Confirmed Shoots</h5>
                    @if ($upcomingConfirmed->isNotEmpty())
                        <div class="list-group list-group-flush">
                            @foreach ($upcomingConfirmed as $item)
                                <div class="list-group-item bg-transparent text-white border-secondary d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <strong>{{ $item->event_date->format('d M Y') }}</strong> — {{ $item->event_type }} ({{ $item->package_name }})
                                        <span class="badge bg-{{ $item->booking_source === 'offline' ? 'secondary' : 'primary' }} ms-1">
                                            {{ ucfirst($item->booking_source) }}
                                        </span>
                                        <div class="small text-secondary">
                                            {{ $item->client_name }} • {{ $item->client_phone }} • {{ $item->location }} ({{ $item->location_type }})
                                        </div>
                                    </div>
                                    <span class="badge bg-success">{{ $item->booking_code }}</span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-secondary mb-0">No upcoming confirmed shoots yet.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-box">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
                <div class="d-flex flex-wrap gap-2">
                    <div class="btn-group btn-group-sm" role="group">
                        @foreach (['all' => 'All Status', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                            <a href="{{ route('admin.bookings.index', ['status' => $key, 'source' => $sourceFilter, 'search' => $search]) }}"
                               class="btn {{ $statusFilter === $key ? 'btn-success' : 'btn-outline-secondary text-light' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <div class="btn-group btn-group-sm" role="group">
                        @foreach (['all' => 'All Sources', 'online' => 'Online', 'offline' => 'Offline'] as $srcKey => $srcLabel)
                            <a href="{{ route('admin.bookings.index', ['status' => $statusFilter, 'source' => $srcKey, 'search' => $search]) }}"
                               class="btn {{ $sourceFilter === $srcKey ? 'btn-info text-dark fw-semibold' : 'btn-outline-secondary text-light' }}">
                                {{ $srcLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex gap-2">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="hidden" name="source" value="{{ $sourceFilter }}">
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Search name, phone, code...">
                    <button class="btn btn-sm btn-outline-success" type="submit">Search</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code / Source</th>
                            <th>Client</th>
                            <th>Event &amp; Package</th>
                            <th>Event Date</th>
                            <th>Location</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>
                                    <div class="text-info fw-semibold">{{ $booking->booking_code }}</div>
                                    <span class="badge bg-{{ ($booking->booking_source ?? 'online') === 'offline' ? 'secondary' : 'primary' }}">
                                        <i class="fa fa-{{ ($booking->booking_source ?? 'online') === 'offline' ? 'store' : 'globe' }} me-1"></i>
                                        {{ ucfirst($booking->booking_source ?? 'online') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $booking->client_name }}</div>
                                    <div class="small text-secondary">{{ $booking->client_phone }}</div>
                                    @if ($booking->client_email)
                                        <div class="small text-secondary">{{ $booking->client_email }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $booking->event_type }}</div>
                                    <span class="badge bg-secondary">{{ $booking->package_name }}</span>
                                    @if ($booking->notes)
                                        <div class="small text-secondary mt-1" style="max-width: 190px;">{{ $booking->notes }}</div>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $booking->event_date->format('d M Y') }}</strong>
                                </td>
                                <td>
                                    <div>{{ $booking->location }}</div>
                                    <span class="badge bg-dark border border-secondary">{{ $booking->location_type }}</span>
                                </td>
                                <td class="small">
                                    <div>
                                        <span class="badge bg-{{ ($booking->payment_mode ?? 'cash') === 'upi' ? 'info text-dark' : 'success' }}">
                                            {{ strtoupper($booking->payment_mode ?? 'cash') }}
                                        </span>
                                    </div>
                                    @if ($booking->upi_reference)
                                        <div class="text-info mt-1">UTR: {{ $booking->upi_reference }}</div>
                                    @endif
                                    @if ($booking->total_amount !== null)
                                        <div class="mt-1">Total: <strong>₹{{ number_format($booking->total_amount) }}</strong></div>
                                    @endif
                                    @if ($booking->advance_amount !== null)
                                        <div class="text-success">Adv: ₹{{ number_format($booking->advance_amount) }}</div>
                                    @endif
                                    @if ($booking->balance_amount !== null)
                                        <div class="text-warning">Due: ₹{{ number_format($booking->balance_amount) }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning text-dark' : ($booking->status === 'completed' ? 'info text-dark' : 'danger')) }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                    @if ($booking->admin_remarks)
                                        <div class="small text-secondary mt-1" style="max-width: 140px;">{{ $booking->admin_remarks }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @if ($booking->status !== 'confirmed')
                                            <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="confirmed">
                                                <button class="btn btn-sm btn-success" title="Confirm Date">Confirm</button>
                                            </form>
                                        @endif

                                        @if ($booking->status === 'confirmed')
                                            <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button class="btn btn-sm btn-info" title="Mark Completed">Complete</button>
                                            </form>
                                        @endif

                                        <button type="button"
                                                class="btn btn-sm btn-outline-light edit-payment-btn"
                                                title="Update Payment / Remarks"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editBookingModal"
                                                data-action="{{ route('admin.bookings.status', $booking) }}"
                                                data-code="{{ $booking->booking_code }}"
                                                data-status="{{ $booking->status }}"
                                                data-total="{{ $booking->total_amount }}"
                                                data-advance="{{ $booking->advance_amount }}"
                                                data-payment-mode="{{ $booking->payment_mode ?? 'cash' }}"
                                                data-upi-ref="{{ $booking->upi_reference }}"
                                                data-remarks="{{ $booking->admin_remarks }}">
                                            <i class="fa fa-pen"></i>
                                        </button>

                                        @if ($booking->status !== 'cancelled')
                                            <form action="{{ route('admin.bookings.status', $booking) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="cancelled">
                                                <button class="btn btn-sm btn-outline-warning" title="Cancel Booking">Cancel</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                              onsubmit="return confirm('Delete booking {{ $booking->booking_code }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-4">No bookings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>

    <!-- Add Offline Booking Modal -->
    <div class="modal fade" id="offlineBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('admin.bookings.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-store text-success me-2"></i>Add Offline Booking (Walk-in / Phone)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Client Name *</label>
                                <input type="text" name="client_name" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('client_name') }}" placeholder="e.g. Suresh Mahto" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mobile Number (10 Digits) *</label>
                                <input type="tel" name="client_phone" class="form-control bg-dark text-white border-secondary"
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
                            <div class="col-md-6">
                                <label class="form-label">Email (Optional)</label>
                                <input type="email" name="client_email" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('client_email') }}" placeholder="client@example.com">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Event Date *</label>
                                <input type="date" name="event_date" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('event_date') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Event Type *</label>
                                <select name="event_type" class="form-select bg-dark text-white border-secondary" required>
                                    @foreach ($eventTypes as $type)
                                        <option value="{{ $type }}" {{ old('event_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Package *</label>
                                <select name="package_name" class="form-select bg-dark text-white border-secondary" required>
                                    @foreach ($packages as $pkgName => $pkgDetails)
                                        <option value="{{ $pkgName }}" {{ old('package_name') === $pkgName ? 'selected' : '' }}>
                                            {{ $pkgName }} ({{ $pkgDetails['price'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Location Type *</label>
                                <select name="location_type" class="form-select bg-dark text-white border-secondary" required>
                                    <option value="Ranchi" {{ old('location_type', 'Ranchi') === 'Ranchi' ? 'selected' : '' }}>Ranchi (Local)</option>
                                    <option value="Outstation" {{ old('location_type') === 'Outstation' ? 'selected' : '' }}>Outstation</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Venue / City Address *</label>
                                <input type="text" name="location" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('location') }}" placeholder="e.g. Nagri, Ranchi / Bokaro" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Booking Status *</label>
                                <select name="status" class="form-select bg-dark text-white border-secondary" required>
                                    <option value="confirmed" {{ old('status', 'confirmed') === 'confirmed' ? 'selected' : '' }}>Confirmed (Block Date)</option>
                                    <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending Hold</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Total Amount (₹ Optional)</label>
                                <input type="number" min="0" name="total_amount" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('total_amount') }}" placeholder="e.g. 35000">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Advance Paid (₹ Optional)</label>
                                <input type="number" min="0" name="advance_amount" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('advance_amount') }}" placeholder="e.g. 10000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Payment Mode *</label>
                                <select name="payment_mode" class="form-select bg-dark text-white border-secondary" required>
                                    <option value="cash" {{ old('payment_mode', 'cash') === 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="upi" {{ old('payment_mode') === 'upi' ? 'selected' : '' }}>Online UPI</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">UPI Ref / UTR (If UPI)</label>
                                <input type="text" name="upi_reference" class="form-control bg-dark text-white border-secondary"
                                       value="{{ old('upi_reference') }}" placeholder="e.g. 432189012345">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Shoot Notes / Remarks</label>
                                <textarea name="notes" rows="2" class="form-control bg-dark text-white border-secondary"
                                          placeholder="Timings, camera/drone notes...">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success"><i class="fa fa-check me-1"></i> Save Offline Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Status / Payment / Remarks Modal -->
    <div class="modal fade" id="editBookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editBookingForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h5 class="modal-title">Update Booking <span id="editBookingCode" class="text-info"></span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="editStatus" class="form-select bg-dark text-white border-secondary">
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Total Amount (₹)</label>
                                <input type="number" min="0" name="total_amount" id="editTotal" class="form-control bg-dark text-white border-secondary">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Advance Paid (₹)</label>
                                <input type="number" min="0" name="advance_amount" id="editAdvance" class="form-control bg-dark text-white border-secondary">
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Payment Mode</label>
                                <select name="payment_mode" id="editPaymentMode" class="form-select bg-dark text-white border-secondary">
                                    <option value="cash">Cash</option>
                                    <option value="upi">Online UPI</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">UPI Ref / UTR</label>
                                <input type="text" name="upi_reference" id="editUpiRef" class="form-control bg-dark text-white border-secondary" placeholder="If UPI">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Admin Remarks</label>
                            <textarea name="admin_remarks" id="editRemarks" rows="2" class="form-control bg-dark text-white border-secondary"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const url = @json(route('booking.availability'));
            const monthLabel = document.getElementById('adminCalMonthLabel');
            const daysEl = document.getElementById('adminCalDays');
            const prevBtn = document.getElementById('adminCalPrev');
            const nextBtn = document.getElementById('adminCalNext');
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

            const now = new Date();
            let year = now.getFullYear();
            let month = now.getMonth() + 1;

            function pad(n) { return n < 10 ? '0' + n : String(n); }

            async function load() {
                monthLabel.textContent = `${months[month - 1]} ${year} Availability`;
                let booked = new Set();
                let pending = new Set();
                try {
                    const res = await fetch(`${url}?month=${month}&year=${year}`, { headers: { 'Accept': 'application/json' } });
                    if (res.ok) {
                        const data = await res.json();
                        booked = new Set(data.booked_dates || []);
                        pending = new Set(data.pending_dates || []);
                    }
                } catch (e) {}

                daysEl.innerHTML = '';
                const firstDay = new Date(year, month - 1, 1).getDay();
                const total = new Date(year, month, 0).getDate();

                for (let i = 0; i < firstDay; i++) {
                    const d = document.createElement('div');
                    d.className = 'admin-cal-cell is-empty';
                    daysEl.appendChild(d);
                }

                for (let day = 1; day <= total; day++) {
                    const dateStr = `${year}-${pad(month)}-${pad(day)}`;
                    const d = document.createElement('div');
                    d.className = 'admin-cal-cell';
                    d.textContent = day;
                    if (booked.has(dateStr)) d.classList.add('is-booked');
                    else if (pending.has(dateStr)) d.classList.add('is-pending');
                    daysEl.appendChild(d);
                }
            }

            prevBtn.addEventListener('click', () => { month--; if (month < 1) { month = 12; year--; } load(); });
            nextBtn.addEventListener('click', () => { month++; if (month > 12) { month = 1; year++; } load(); });
            load();

            // Edit modal population
            document.querySelectorAll('.edit-payment-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.getElementById('editBookingForm').action = btn.dataset.action;
                    document.getElementById('editBookingCode').textContent = btn.dataset.code;
                    document.getElementById('editStatus').value = btn.dataset.status || 'pending';
                    document.getElementById('editTotal').value = btn.dataset.total || '';
                    document.getElementById('editAdvance').value = btn.dataset.advance || '';
                    document.getElementById('editPaymentMode').value = btn.dataset.paymentMode || 'cash';
                    document.getElementById('editUpiRef').value = btn.dataset.upiRef || '';
                    document.getElementById('editRemarks').value = btn.dataset.remarks || '';
                });
            });

            // Auto open offline modal if requested via ?add=offline or validation failure
            const shouldOpenOffline = @json(session('open_offline_modal') || request()->query('add') === 'offline');
            if (shouldOpenOffline) {
                const modalEl = document.getElementById('offlineBookingModal');
                if (modalEl) {
                    new bootstrap.Modal(modalEl).show();
                }
            }
        })();
    </script>
</body>

</html>
