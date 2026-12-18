<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website CMS | Anuj Films Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --dark: #0b1120;
            --card: #111827;
            --border: #1f2937;
            --primary: #22c55e;
        }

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
            <li class="active-nav"><a href="{{ route('admin.cms.index') }}"><i class="fa fa-layer-group me-2"></i> Website CMS</a></li>
            <li><a href="{{ route('admin.inquiries.index') }}"><i class="fa fa-envelope me-2"></i> Inquiries</a></li>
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
                <h2 class="mb-1">Website Content Manager (CMS)</h2>
                <p class="text-secondary mb-0">Manage live Portfolio, Services, Blog Posts, Testimonials, and Studio Settings.</p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-info">
                <i class="fa fa-external-link-alt me-1"></i> Open Live Website
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Navigation Tabs -->
        <div class="btn-group flex-wrap mb-4">
            @foreach (['portfolio' => 'Portfolio / Videos', 'services' => 'Services', 'about' => 'About Page', 'blogs' => 'Blog Posts', 'testimonials' => 'Testimonials', 'settings' => 'Studio Settings & Counters'] as $tabKey => $tabLabel)
                <a href="{{ route('admin.cms.index', ['tab' => $tabKey]) }}"
                   class="btn {{ $activeTab === $tabKey ? 'btn-success' : 'btn-outline-secondary text-light' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>

        <!-- TAB 1: PORTFOLIO -->
        @if ($activeTab === 'portfolio')
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card-box">
                        <h5 class="mb-3">Add Portfolio Video / Project</h5>
                        <form action="{{ route('admin.cms.portfolio.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Project Title *</label>
                                <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required placeholder="e.g. Ranchi Royal Wedding Film">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label">Category *</label>
                                    <select name="category" class="form-select bg-dark text-white border-secondary" required>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}">{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Home Grid Size</label>
                                    <select name="grid_size" class="form-select bg-dark text-white border-secondary">
                                        <option value="small">Small</option>
                                        <option value="wide">Wide</option>
                                        <option value="large">Large</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tags (comma separated)</label>
                                <input type="text" name="tags" class="form-control bg-dark text-white border-secondary" placeholder="Wedding, Drone, 4K">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">YouTube / Video URL</label>
                                <input type="url" name="video_url" class="form-control bg-dark text-white border-secondary" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Upload Thumbnail (Optional)</label>
                                <input type="file" name="thumbnail_file" accept="image/*" class="form-control bg-dark text-white border-secondary">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Or Preset Image</label>
                                <select name="thumbnail_path" class="form-select bg-dark text-white border-secondary">
                                    @for ($i = 1; $i <= 7; $i++)
                                        <option value="img/work/work-{{ $i }}.jpg">Template Work {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <button class="btn btn-success w-100">Add Portfolio Item</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card-box">
                        <h5 class="mb-3">Published Portfolio ({{ $portfolios->count() }})</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead>
                                    <tr><th>Title</th><th>Category</th><th>Tags</th><th>Action</th></tr>
                                </thead>
                                <tbody>
                                    @forelse ($portfolios as $item)
                                        <tr>
                                            <td>{{ $item->title }}</td>
                                            <td><span class="badge bg-info text-dark">{{ $item->category }}</span></td>
                                            <td class="small text-secondary">{{ $item->tags }}</td>
                                            <td>
                                                <form action="{{ route('admin.cms.portfolio.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this portfolio item?');">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-secondary text-center">No portfolio items yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- TAB 2: SERVICES -->
        @if ($activeTab === 'services')
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card-box">
                        <h5 class="mb-3">Add Studio Service</h5>
                        <form action="{{ route('admin.cms.services.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Service Title *</label>
                                <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required placeholder="e.g. Drone Cinematography">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description *</label>
                                <textarea name="description" rows="3" class="form-control bg-dark text-white border-secondary" required></textarea>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-8">
                                    <label class="form-label">Icon</label>
                                    <select name="icon_path" class="form-select bg-dark text-white border-secondary">
                                        <option value="img/icons/si-1.png">Camera / Motion</option>
                                        <option value="img/icons/si-2.png">Editing / Script</option>
                                        <option value="img/icons/si-3.png">Drone / Distribution</option>
                                        <option value="img/icons/si-4.png">Video / Studio</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label">Order</label>
                                    <input type="number" name="sort_order" value="1" min="0" class="form-control bg-dark text-white border-secondary">
                                </div>
                            </div>
                            <button class="btn btn-success w-100">Add Service</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card-box">
                        <h5 class="mb-3">Studio Services ({{ $services->count() }})</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead><tr><th>Order</th><th>Title</th><th>Status</th><th>Action</th></tr></thead>
                                <tbody>
                                    @forelse ($services as $service)
                                        <tr>
                                            <td><span class="badge bg-secondary">#{{ $service->sort_order }}</span></td>
                                            <td>
                                                <div class="fw-semibold">{{ $service->title }}</div>
                                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit($service->description, 75) }}</div>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $service->is_active ? 'success' : 'warning text-dark' }}">
                                                    {{ $service->is_active ? 'Active' : 'Hidden' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <button type="button"
                                                            class="btn btn-sm btn-outline-info edit-service-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editServiceModal"
                                                            data-action="{{ route('admin.cms.services.update', $service) }}"
                                                            data-title="{{ $service->title }}"
                                                            data-description="{{ $service->description }}"
                                                            data-icon="{{ $service->icon_path }}"
                                                            data-order="{{ $service->sort_order }}"
                                                            data-active="{{ $service->is_active ? '1' : '0' }}">
                                                        <i class="fa fa-pen"></i>
                                                    </button>
                                                    <form action="{{ route('admin.cms.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Delete this service?');">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-secondary text-center">No services yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- TAB: ABOUT PAGE -->
        @if ($activeTab === 'about')
            <div class="card-box">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="mb-0">About Page Content &amp; Photos</h5>
                    <a href="{{ route('about') }}" target="_blank" class="btn btn-sm btn-outline-info">Preview About Page</a>
                </div>
                <form action="{{ route('admin.cms.about.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">About Subtitle *</label>
                            <input type="text" name="about_subtitle" value="{{ $settings['about_subtitle'] ?? 'About Anuj Films' }}" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">About Main Heading *</label>
                            <input type="text" name="about_heading" value="{{ $settings['about_heading'] ?? 'Who We Are?' }}" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">About Studio Story / Description *</label>
                            <textarea name="about_description" rows="4" class="form-control bg-dark text-white border-secondary" required>{{ $settings['about_description'] ?? '' }}</textarea>
                        </div>

                        @foreach ([1 => 'Large Left Photo', 2 => 'Top Right Photo', 3 => 'Bottom Right Photo'] as $imgIdx => $imgLabel)
                            <div class="col-md-4">
                                <label class="form-label">{{ $imgLabel }}</label>
                                <div class="mb-2">
                                    <img src="{{ asset($settings["about_image_{$imgIdx}"] ?? "img/about/about-{$imgIdx}.jpg") }}"
                                         alt="{{ $imgLabel }}"
                                         style="width:100%; height:140px; object-fit:cover; border-radius:10px; border:1px solid #374151;">
                                </div>
                                <input type="file" name="about_image_{{ $imgIdx }}_file" accept="image/*" class="form-control form-control-sm bg-dark text-white border-secondary">
                            </div>
                        @endforeach
                    </div>
                    <button class="btn btn-success mt-4 px-4">Save About Page</button>
                </form>
            </div>
        @endif

        <!-- TAB 3: BLOGS -->
        @if ($activeTab === 'blogs')
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card-box">
                        <h5 class="mb-3">Publish Blog Post</h5>
                        <form action="{{ route('admin.cms.blogs.store') }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label">Title *</label>
                                <input type="text" name="title" class="form-control bg-dark text-white border-secondary" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label">Author *</label>
                                    <input type="text" name="author_name" value="Anuj Films" class="form-control bg-dark text-white border-secondary" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Category *</label>
                                    <input type="text" name="category" value="Wedding Tips" class="form-control bg-dark text-white border-secondary" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Short Excerpt *</label>
                                <textarea name="excerpt" rows="2" class="form-control bg-dark text-white border-secondary" required></textarea>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Full Article Content *</label>
                                <textarea name="content" rows="4" class="form-control bg-dark text-white border-secondary" required></textarea>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-7">
                                    <label class="form-label">Highlight Quote (Optional)</label>
                                    <input type="text" name="quote_text" class="form-control bg-dark text-white border-secondary">
                                </div>
                                <div class="col-5">
                                    <label class="form-label">Quote Author</label>
                                    <input type="text" name="quote_author" class="form-control bg-dark text-white border-secondary">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tags (comma separated)</label>
                                <input type="text" name="tags" class="form-control bg-dark text-white border-secondary" placeholder="Wedding, Ranchi, Drone">
                            </div>
                            <button class="btn btn-success w-100">Publish Post</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card-box">
                        <h5 class="mb-3">Published Blog Posts ({{ $blogs->count() }})</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead><tr><th>Title</th><th>Category</th><th>Action</th></tr></thead>
                                <tbody>
                                    @forelse ($blogs as $blog)
                                        <tr>
                                            <td>
                                                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="text-info text-decoration-none">{{ $blog->title }}</a>
                                                <div class="small text-secondary">{{ $blog->author_name }}</div>
                                            </td>
                                            <td><span class="badge bg-secondary">{{ $blog->category }}</span></td>
                                            <td>
                                                <form action="{{ route('admin.cms.blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Delete this blog post?');">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-secondary text-center">No blog posts yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- TAB 4: TESTIMONIALS -->
        @if ($activeTab === 'testimonials')
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card-box">
                        <h5 class="mb-3">Add Client Testimonial</h5>
                        <form action="{{ route('admin.cms.testimonials.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Client Name *</label>
                                <input type="text" name="client_name" class="form-control bg-dark text-white border-secondary" required placeholder="e.g. Priya & Rohit">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Shoot / Role *</label>
                                <input type="text" name="client_role" class="form-control bg-dark text-white border-secondary" required placeholder="e.g. Wedding Client, Ranchi">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Review Message *</label>
                                <textarea name="message" rows="3" class="form-control bg-dark text-white border-secondary" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Avatar</label>
                                <select name="avatar_path" class="form-select bg-dark text-white border-secondary">
                                    <option value="img/testimonial/ta-1.jpg">Avatar 1</option>
                                    <option value="img/testimonial/ta-2.jpg">Avatar 2</option>
                                    <option value="img/testimonial/ta-3.jpg">Avatar 3</option>
                                </select>
                            </div>
                            <button class="btn btn-success w-100">Add Testimonial</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card-box">
                        <h5 class="mb-3">Testimonials ({{ $testimonials->count() }})</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover align-middle mb-0">
                                <thead><tr><th>Client</th><th>Review</th><th>Action</th></tr></thead>
                                <tbody>
                                    @forelse ($testimonials as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->client_name }}</strong>
                                                <div class="small text-secondary">{{ $item->client_role }}</div>
                                            </td>
                                            <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($item->message, 90) }}</td>
                                            <td>
                                                <form action="{{ route('admin.cms.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Delete this testimonial?');">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-secondary text-center">No testimonials yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- TAB 5: SETTINGS & COUNTERS -->
        @if ($activeTab === 'settings')
            <div class="card-box">
                <h5 class="mb-3">Studio Website Settings, Contact Info &amp; Counters</h5>
                <form action="{{ route('admin.cms.settings.update') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Studio Name</label>
                            <input type="text" name="studio_name" value="{{ $settings['studio_name'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Primary Phone</label>
                            <input type="text" name="phone_primary" value="{{ $settings['phone_primary'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Secondary Phone</label>
                            <input type="text" name="phone_secondary" value="{{ $settings['phone_secondary'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ $settings['email'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Studio Address</label>
                            <input type="text" name="address" value="{{ $settings['address'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">About Heading</label>
                            <input type="text" name="about_heading" value="{{ $settings['about_heading'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Google Map Search Query</label>
                            <input type="text" name="map_query" value="{{ $settings['map_query'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-12">
                            <label class="form-label">About Description</label>
                            <textarea name="about_description" rows="2" class="form-control bg-dark text-white border-secondary">{{ $settings['about_description'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hero Slide 1 Title</label>
                            <input type="text" name="hero_title_1" value="{{ $settings['hero_title_1'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hero Slide 1 Subtitle</label>
                            <input type="text" name="hero_subtitle_1" value="{{ $settings['hero_subtitle_1'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Completed Projects Count</label>
                            <input type="number" name="counter_projects" value="{{ $settings['counter_projects'] ?? '230' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Happy Clients Count</label>
                            <input type="number" name="counter_clients" value="{{ $settings['counter_clients'] ?? '1068' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Drone Shoots Count</label>
                            <input type="number" name="counter_perspectives" value="{{ $settings['counter_perspectives'] ?? '120' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Awards Count</label>
                            <input type="number" name="counter_awards" value="{{ $settings['counter_awards'] ?? '18' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Instagram URL</label>
                            <input type="text" name="instagram_url" value="{{ $settings['instagram_url'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">YouTube URL</label>
                            <input type="text" name="youtube_url" value="{{ $settings['youtube_url'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Facebook URL</label>
                            <input type="text" name="facebook_url" value="{{ $settings['facebook_url'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Banner Title</label>
                            <input type="text" name="cta_title" value="{{ $settings['cta_title'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">CTA Banner Subtitle</label>
                            <input type="text" name="cta_subtitle" value="{{ $settings['cta_subtitle'] ?? '' }}" class="form-control bg-dark text-white border-secondary">
                        </div>
                    </div>
                    <button class="btn btn-success mt-4 px-4">Save Studio Settings</button>
                </form>
            </div>
        @endif
    </div>

    <!-- Edit Service Modal -->
    <div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white border-secondary">
                <form id="editServiceForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title">Edit Service</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Service Title *</label>
                            <input type="text" name="title" id="editServiceTitle" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description *</label>
                            <textarea name="description" id="editServiceDesc" rows="3" class="form-control bg-dark text-white border-secondary" required></textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-5">
                                <label class="form-label">Icon</label>
                                <select name="icon_path" id="editServiceIcon" class="form-select bg-dark text-white border-secondary">
                                    <option value="img/icons/si-1.png">Camera / Motion</option>
                                    <option value="img/icons/si-2.png">Editing / Script</option>
                                    <option value="img/icons/si-3.png">Drone / Distribution</option>
                                    <option value="img/icons/si-4.png">Video / Studio</option>
                                </select>
                            </div>
                            <div class="col-3">
                                <label class="form-label">Order</label>
                                <input type="number" name="sort_order" id="editServiceOrder" min="0" class="form-control bg-dark text-white border-secondary">
                            </div>
                            <div class="col-4">
                                <label class="form-label">Status</label>
                                <select name="is_active" id="editServiceActive" class="form-select bg-dark text-white border-secondary">
                                    <option value="1">Active</option>
                                    <option value="0">Hidden</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Update Service</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.edit-service-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('editServiceForm').action = btn.dataset.action;
                document.getElementById('editServiceTitle').value = btn.dataset.title || '';
                document.getElementById('editServiceDesc').value = btn.dataset.description || '';
                document.getElementById('editServiceIcon').value = btn.dataset.icon || 'img/icons/si-1.png';
                document.getElementById('editServiceOrder').value = btn.dataset.order || '0';
                document.getElementById('editServiceActive').value = btn.dataset.active || '1';
            });
        });
    </script>
</body>
</html>
