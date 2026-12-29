<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banner Management | Badminton Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #176B50;
            --green-dark: #104B39;
            --bg: #F4F7F5;
            --text: #202522;
            --muted: #7A8580;
            --border: #E8ECE9;
        }

        * {
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            color: var(--text);
            text-decoration: none;
            display: block;
            margin: 0 10px 38px;
        }

        .brand i {
            color: var(--green);
        }

        .sidebar-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 0 12px 12px;
        }

        .sidebar .nav-link {
            color: #68736D;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .nav-link i {
            font-size: 17px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #EAF3EF;
            color: var(--green);
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .main-content {
            margin-left: 250px;
            padding: 38px 42px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .btn-green {
            background: var(--green);
            color: #fff;
            border: 1px solid var(--green);
            border-radius: 8px;
            padding: 10px 17px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: #fff;
        }

        .btn-light-custom {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
        }

        .card-heading {
            padding: 21px 24px;
            border-bottom: 1px solid var(--border);
        }

        .card-heading h5 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #F8FAF9;
            color: #7A8580;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px 18px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 18px;
            font-size: 13px;
            border-bottom: 1px solid #F0F2F0;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .banner-image {
            width: 145px;
            height: 76px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .banner-title {
            font-weight: 600;
            color: var(--text);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-active {
            background: #E8F5EE;
            color: #18764F;
        }

        .status-inactive {
            background: #F0F1F2;
            color: #737B77;
        }

        .btn-action {
            width: 33px;
            height: 33px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: #fff;
            color: #64716A;
            text-decoration: none;
        }

        .btn-action:hover {
            background: #EAF3EF;
            color: var(--green);
        }

        .btn-delete:hover {
            background: #FCECEC;
            color: #D64545;
        }

        .empty-state {
            padding: 55px 20px !important;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 38px;
            color: #B8C5BE;
            display: block;
            margin-bottom: 12px;
        }

        .alert {
            border: none;
            border-radius: 9px;
            font-size: 13px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: var(--green);
            border-color: var(--border);
            font-size: 13px;
        }

        .pagination .active .page-link {
            background: var(--green);
            border-color: var(--green);
            color: #fff;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin: 0 0 18px;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 4px;
            }

            .sidebar-bottom {
                position: static;
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 25px 18px;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 23px;
            }

            .sidebar nav {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="bi bi-bullseye"></i>
        Badminton<span style="color:var(--green)">.</span>
    </a>

    <div class="sidebar-label">MAIN MENU</div>

    <nav class="nav flex-column">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}" class="nav-link">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="{{ route('admin.products.index') }}" class="nav-link">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('admin.orders.index') }}" class="nav-link">
            <i class="bi bi-receipt"></i> Orders
        </a>

        <a href="{{ route('admin.stock.index') }}" class="nav-link">
            <i class="bi bi-boxes"></i> Stock Management
        </a>

        <a href="{{ route('admin.banners.index') }}" class="nav-link active">
            <i class="bi bi-images"></i> Banner Management
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}" class="nav-link">
            <i class="bi bi-house"></i> Back to Home
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

</aside>

<main class="main-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="page-title mb-1">Banner Management</h2>
            <p class="page-subtitle mb-0">
                Manage homepage promotional banners.
            </p>
        </div>

        <a href="{{ route('admin.banners.create') }}" class="btn btn-green">
            <i class="bi bi-plus-lg me-1"></i> Add Banner
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="content-card">

        <div class="card-heading d-flex justify-content-between align-items-center">
            <div>
                <h5>All Banners</h5>
                <small class="text-muted">Homepage promotional content</small>
            </div>

            <span class="text-muted small">
                {{ $banners->total() }} banners
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Banner Image</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($banners as $banner)

                        <tr>
                            <td class="text-muted">
                                {{ $banners->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <img
                                    src="{{ \Illuminate\Support\Str::startsWith($banner->image, ['http://', 'https://'])
                                        ? $banner->image
                                        : asset('storage/' . ltrim($banner->image, '/')) }}"
                                    class="banner-image"
                                    alt="{{ $banner->title }}"
                                >
                            </td>

                            <td>
                                <div class="banner-title">
                                    {{ $banner->title }}
                                </div>
                            </td>

                            <td>
                                @if($banner->status)
                                    <span class="status-badge status-active">
                                        <i class="bi bi-check-circle me-1"></i> Active
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="text-muted">
                                {{ $banner->created_at->format('d M Y') }}
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('admin.banners.edit', $banner->id) }}"
                                       class="btn-action"
                                       title="Edit Banner">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.banners.destroy', $banner->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this banner?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-action btn-delete"
                                                title="Delete Banner">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-images"></i>
                                <div class="fw-semibold mb-1">No banners found</div>
                                <small>Add your first promotional banner.</small>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        @if($banners->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $banners->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
