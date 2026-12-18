<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Inquiries &amp; Newsletter | Anuj Films Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root { --dark: #0b1120; --card: #111827; --border: #1f2937; --primary: #22c55e; }
        body { background: var(--dark); color: #fff; font-family: Inter, sans-serif; overflow-x: hidden; }
        .sidebar { position: fixed; width: 260px; height: 100vh; left: 0; top: 0; background: #0f172a; border-right: 1px solid var(--border); z-index: 1000; }
        .logo { padding: 25px; font-size: 24px; font-weight: 700; color: var(--primary); }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { padding: 14px 25px; }
        .sidebar ul li:hover, .sidebar ul li.active-nav { background: #1e293b; }
        .sidebar ul li a { color: #d1d5db; text-decoration: none; display: block; }
        .main { margin-left: 260px; padding: 30px; }
        .card-box { background: var(--card); border: 1px solid var(--border); border-radius: 16px; padding: 22px; }
        .logout-btn { background: #ef4444; color: white; border: none; padding: 12px; border-radius: 12px; }

        @media(max-width:992px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="logo">🎬 Video Studio</div>
        <ul>
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-home me-2"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.bookings.index') }}"><i class="fa fa-calendar-check me-2"></i> Bookings &amp; Calendar</a></li>
            <li><a href="{{ route('admin.cms.index') }}"><i class="fa fa-layer-group me-2"></i> Website CMS</a></li>
            <li class="active-nav"><a href="{{ route('admin.inquiries.index') }}"><i class="fa fa-envelope me-2"></i> Inquiries</a></li>
            <li><a href="{{ route('home') }}" target="_blank"><i class="fa fa-globe me-2"></i> View Website</a></li>
            <li>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="logout-btn w-100 mt-2"><i class="fa fa-right-from-bracket me-2"></i> Logout</button>
                </form>
            </li>
            @include('Admin.partials.auto_logout')
        </ul>
    </div>

    <div class="main">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h2 class="mb-1">Contact Inquiries &amp; Newsletter Subscribers</h2>
                <p class="text-secondary mb-0">New Messages: <strong class="text-warning">{{ $newCount }}</strong> • Newsletter Subscribers: <strong class="text-info">{{ $subscribers->count() }}</strong></p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card-box">
                    <h5 class="mb-3">Contact Page Messages</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr><th>Sender</th><th>Message</th><th>Status</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($inquiries as $inq)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $inq->name }}</div>
                                            <div class="small text-secondary">{{ $inq->email }}</div>
                                            @if ($inq->phone)
                                                <div class="small text-info">{{ $inq->phone }}</div>
                                            @endif
                                            <div class="small text-secondary">{{ $inq->created_at->format('d M Y') }}</div>
                                        </td>
                                        <td style="max-width: 280px;">
                                            @if ($inq->website)
                                                <div class="small text-info">{{ $inq->website }}</div>
                                            @endif
                                            <div class="small">{{ $inq->message }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $inq->status === 'new' ? 'warning text-dark' : 'success' }}">
                                                {{ ucfirst($inq->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <form action="{{ route('admin.inquiries.toggle', $inq) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button class="btn btn-sm btn-outline-success">
                                                        {{ $inq->status === 'new' ? 'Mark Replied' : 'Mark New' }}
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" onsubmit="return confirm('Delete this inquiry?');">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-3">No contact messages yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $inquiries->links() }}</div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card-box">
                    <h5 class="mb-3">Newsletter Subscribers ({{ $subscribers->count() }})</h5>
                    @if ($subscribers->isNotEmpty())
                        <ul class="list-group list-group-flush">
                            @foreach ($subscribers as $sub)
                                <li class="list-group-item bg-transparent text-light border-secondary px-0 d-flex justify-content-between">
                                    <span>{{ $sub->email }}</span>
                                    <small class="text-secondary">{{ $sub->created_at->format('d M') }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-secondary mb-0">No newsletter subscribers yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
