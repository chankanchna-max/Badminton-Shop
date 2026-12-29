<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Details | Badminton Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #176B50;
            --dark-green: #104B39;
            --dark: #202522;
            --muted: #7B8580;
            --light: #F4F7F5;
            --border: #E8ECE9;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--light);
            color: var(--dark);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        .sidebar {
            background: #fff;
            border-right: 1px solid var(--border);
            min-height: 100vh;
            padding: 28px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: -1px;
            display: block;
            margin: 0 5px 35px;
        }

        .brand i, .brand span { color: var(--green); }

        .sidebar-label {
            color: #A0A9A3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar a.menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #68736C;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar a.menu-link i { font-size: 17px; }

        .sidebar a.menu-link:hover,
        .sidebar a.menu-link.active {
            background: #EAF3EE;
            color: var(--green);
        }

        .sidebar-bottom { margin-top: auto; }

        .admin-profile {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #DDECE3;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .admin-name { font-size: 12px; font-weight: 700; }
        .admin-role { color: var(--muted); font-size: 10px; }

        .logout-btn {
            background: #FFF1F0;
            color: #C0392B;
            border: 0;
            border-radius: 7px;
            width: 100%;
            padding: 11px;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
        }

        .logout-btn:hover { background: #FDE3E1; }

        .main-content { padding: 35px; }

        .page-title {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 28px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
        }

        .category-image-box {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 10px;
            min-height: 280px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .category-image {
            max-width: 100%;
            max-height: 320px;
            object-fit: contain;
            border-radius: 7px;
        }

        .no-image {
            color: var(--muted);
            font-size: 13px;
            text-align: center;
        }

        .no-image i {
            display: block;
            font-size: 45px;
            margin-bottom: 10px;
            color: #A0AAA4;
        }

        .detail-item {
            padding: 17px 0;
            border-bottom: 1px solid var(--border);
        }

        .detail-item:last-child { border-bottom: 0; }

        .detail-label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 8px;
        }

        .detail-value {
            color: var(--dark);
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description-value {
            color: #58635C;
            font-size: 13px;
            line-height: 1.9;
            font-weight: 400;
            white-space: pre-line;
        }

        .id-badge {
            display: inline-block;
            color: var(--green);
            background: #EAF3EE;
            padding: 6px 11px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-edit {
            background: var(--green);
            color: white;
            border: 1px solid var(--green);
            border-radius: 7px;
            padding: 11px 19px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-edit:hover {
            background: var(--dark-green);
            border-color: var(--dark-green);
            color: white;
        }

        .btn-back {
            background: white;
            color: var(--dark);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 11px 19px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-back:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .main-footer {
            color: var(--muted);
            font-size: 11px;
            padding-top: 25px;
            text-align: center;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                height: auto;
                min-height: auto;
                padding: 18px;
            }

            .brand { margin-bottom: 20px; }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .sidebar a.menu-link {
                margin-bottom: 0;
                padding: 10px;
                font-size: 12px;
            }

            .sidebar-bottom { margin-top: 20px; }
            .main-content { padding: 25px 18px; }
        }

        @media (max-width: 575px) {
            .main-content { padding: 22px 13px; }
            .content-card { padding: 19px; }
            .page-title { font-size: 22px; }
            .category-image-box { min-height: 220px; }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row g-0">

        <!-- Sidebar -->
        <aside class="col-lg-2 sidebar">

            <a href="{{ route('admin.dashboard') }}" class="brand">
                <i class="bi bi-bullseye"></i> Badminton<span>.</span>
            </a>

            <div class="sidebar-label">Main Menu</div>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-link">
                    <i class="bi bi-grid"></i> Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}" class="menu-link active">
                    <i class="bi bi-tags"></i> Categories
                </a>

                <a href="{{ route('admin.products.index') }}" class="menu-link">
                    <i class="bi bi-box-seam"></i> Products
                </a>

                <a href="{{ route('admin.orders.index') }}" class="menu-link">
                    <i class="bi bi-receipt"></i> Orders
                </a>

                <a href="{{ route('admin.stock.index') }}" class="menu-link">
                    <i class="bi bi-boxes"></i> Stock Management
                </a>

                <a href="{{ route('admin.banners.index') }}" class="menu-link">
                    <i class="bi bi-images"></i> Banner Management
                </a>
            </nav>

            <div class="sidebar-bottom">

                <div class="admin-profile d-flex align-items-center gap-2">
                    <div class="admin-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="overflow-hidden">
                        <div class="admin-name text-truncate">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="admin-role">Administrator</div>
                    </div>
                </div>

                <a href="{{ route('home') }}" class="menu-link">
                    <i class="bi bi-house"></i> Back to Home
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>

            </div>
        </aside>

        <!-- Main Content -->
        <main class="col-lg-10 main-content">

            <!-- Header -->
            <div class="mb-4">

                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="{{ route('admin.categories.index') }}"
                       class="text-decoration-none text-muted small">
                        Categories
                    </a>

                    <i class="bi bi-chevron-right text-muted small"></i>

                    <span class="small" style="color: var(--green);">
                        Details
                    </span>
                </div>

                <h1 class="page-title mb-1">Category Details</h1>

                <p class="page-subtitle mb-0">
                    View complete information about this category.
                </p>

            </div>

            <!-- Details Card -->
            <div class="content-card">

                <div class="mb-4">
                    <h5 class="section-title mb-1">Category Information</h5>
                    <p class="section-description mb-0">
                        Details and image for this category.
                    </p>
                </div>

                <div class="row g-4">

                    <!-- Image -->
                    <div class="col-lg-5">

                        <div class="category-image-box">

                            @if($category->image)

                                <img
                                    src="{{ \Illuminate\Support\Str::startsWith($category->image, ['http://', 'https://'])
                                        ? $category->image
                                        : asset('storage/' . ltrim($category->image, '/')) }}"
                                    alt="{{ $category->name }}"
                                    class="category-image"
                                    onerror="this.style.display='none'; document.getElementById('imageFallback').classList.remove('d-none');">

                                <div id="imageFallback" class="no-image d-none">
                                    <i class="bi bi-image"></i>
                                    Image unavailable
                                </div>

                            @else

                                <div class="no-image">
                                    <i class="bi bi-image"></i>
                                    No image uploaded
                                </div>

                            @endif

                        </div>

                    </div>

                    <!-- Information -->
                    <div class="col-lg-7">

                        <div class="detail-item pt-0">
                            <span class="detail-label">Category ID</span>
                            <span class="id-badge">#{{ $category->id }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Category Name</span>
                            <div class="detail-value">
                                {{ $category->name }}
                            </div>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Description</span>
                            <div class="description-value">
                                {{ $category->description ?? 'No description available.' }}
                            </div>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Created At</span>
                            <div class="detail-value">
                                <i class="bi bi-calendar3 me-2 text-muted"></i>
                                {{ $category->created_at->format('d M Y, H:i') }}
                            </div>
                        </div>

                    </div>

                </div>

                <hr class="my-4" style="border-color: var(--border);">

                <!-- Actions -->
                <div class="d-flex flex-wrap gap-2">

                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                       class="btn-edit">
                        <i class="bi bi-pencil me-1"></i>
                        Edit Category
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                       class="btn-back">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Categories
                    </a>

                </div>

            </div>

            <div class="main-footer">
                © {{ date('Y') }} Badminton. All rights reserved.
            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
