<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Management | Badminton Admin</title>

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

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--light);
            color: var(--dark);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        /* Sidebar */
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

        .brand i,
        .brand span {
            color: var(--green);
        }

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

        .sidebar a.menu-link i {
            font-size: 17px;
        }

        .sidebar a.menu-link:hover,
        .sidebar a.menu-link.active {
            background: #EAF3EE;
            color: var(--green);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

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

        .admin-name {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-role {
            color: var(--muted);
            font-size: 10px;
        }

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

        .logout-btn:hover {
            background: #FDE3E1;
        }

        /* Main */
        .main-content {
            padding: 35px;
        }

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
            padding: 23px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
        }

        /* Buttons */
        .btn-add {
            background: var(--green);
            color: white;
            border: 1px solid var(--green);
            border-radius: 7px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-add:hover {
            background: var(--dark-green);
            border-color: var(--dark-green);
            color: white;
        }

        .btn-outline-custom {
            background: white;
            border: 1px solid var(--border);
            color: var(--dark);
            border-radius: 7px;
            padding: 10px 15px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-outline-custom:hover {
            border-color: var(--green);
            color: var(--green);
        }

        /* Search */
        .form-control {
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.1);
        }

        .btn-search {
            background: var(--green);
            color: white;
            border: 0;
            border-radius: 7px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-search:hover {
            background: var(--dark-green);
            color: white;
        }

        /* Table */
        .table {
            margin-bottom: 0;
            white-space: nowrap;
        }

        .table thead th {
            background: #FAFBFA;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 15px 13px;
            border-bottom: 1px solid var(--border);
        }

        .table tbody td {
            color: #4D5851;
            font-size: 12px;
            padding: 13px;
            vertical-align: middle;
            border-color: var(--border);
        }

        .category-image {
            width: 65px;
            height: 55px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: var(--light);
        }

        .no-image {
            width: 65px;
            height: 55px;
            border-radius: 7px;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A0AAA4;
            font-size: 20px;
        }

        .category-name {
            font-weight: 700;
            color: var(--dark);
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border-radius: 5px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            border: 0;
        }

        .btn-view {
            background: #EAF1FA;
            color: #4778B8;
        }

        .btn-view:hover {
            background: #DCE9F7;
            color: #315F97;
        }

        .btn-edit {
            background: #FFF3E5;
            color: #B9781E;
        }

        .btn-edit:hover {
            background: #FBE8CE;
            color: #956018;
        }

        .btn-delete {
            background: #FDE9E7;
            color: #BD4035;
        }

        .btn-delete:hover {
            background: #FAD8D5;
            color: #A52E24;
        }

        .empty-state {
            padding: 50px 15px !important;
            text-align: center;
            color: var(--muted) !important;
        }

        .empty-state i {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
        }

        .main-footer {
            color: var(--muted);
            font-size: 11px;
            padding-top: 25px;
            text-align: center;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: var(--green);
            border-color: var(--border);
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: var(--green);
            border-color: var(--green);
            color: white;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                height: auto;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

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

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main-content {
                padding: 25px 18px;
            }
        }

        @media (max-width: 575px) {
            .main-content {
                padding: 22px 13px;
            }

            .content-card {
                padding: 15px;
            }

            .page-title {
                font-size: 22px;
            }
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
                    <i class="bi bi-grid"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}" class="menu-link active">
                    <i class="bi bi-tags"></i>
                    Categories
                </a>

                <a href="{{ route('admin.products.index') }}" class="menu-link">
                    <i class="bi bi-box-seam"></i>
                    Products
                </a>

                <a href="{{ route('admin.orders.index') }}" class="menu-link">
                    <i class="bi bi-receipt"></i>
                    Orders
                </a>

                <a href="{{ route('admin.stock.index') }}" class="menu-link">
                    <i class="bi bi-boxes"></i>
                    Stock Management
                </a>

                <a href="{{ route('admin.banners.index') }}" class="menu-link">
                    <i class="bi bi-images"></i>
                    Banner Management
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
                    <i class="bi bi-house"></i>
                    Back to Home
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

            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h1 class="page-title mb-1">Category Management</h1>
                    <p class="page-subtitle mb-0">
                        Manage and organize your product categories.
                    </p>
                </div>

                <div class="d-flex gap-2 flex-wrap">

                    <a href="{{ route('admin.dashboard') }}" class="btn-outline-custom">
                        <i class="bi bi-arrow-left me-1"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('admin.categories.create') }}" class="btn-add">
                        <i class="bi bi-plus-lg me-1"></i>
                        Add Category
                    </a>

                </div>

            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show small">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Category Table Card -->
            <div class="content-card">

                <div class="mb-4">
                    <h5 class="section-title mb-1">All Categories</h5>
                    <p class="section-description mb-0">
                        View, search, edit and manage your categories.
                    </p>
                </div>

                <!-- Search -->
                <form method="GET"
                      action="{{ route('admin.categories.index') }}"
                      class="row g-2 mb-4">

                    <div class="col-md-9">
                        <div class="input-group">
                            <span class="input-group-text bg-white"
                                  style="border-color: var(--border);">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search category name..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="col-md-3 d-flex gap-2">

                        <button type="submit" class="btn-search flex-grow-1">
                            Search
                        </button>

                        <a href="{{ route('admin.categories.index') }}"
                           class="btn-outline-custom">
                            Reset
                        </a>

                    </div>

                </form>

                <!-- Table -->
                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th width="100">Image</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($categories as $category)

                            <tr>

                                <td>
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($category->image)

                                        <img
                                            src="{{ Str::startsWith($category->image, ['http://', 'https://'])
                                                ? $category->image
                                                : asset('storage/' . ltrim($category->image, '/')) }}"
                                            alt="{{ $category->name }}"
                                            class="category-image"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                        <div class="no-image" style="display:none;">
                                            <i class="bi bi-image"></i>
                                        </div>

                                    @else

                                        <div class="no-image">
                                            <i class="bi bi-image"></i>
                                        </div>

                                    @endif
                                </td>

                                <td>
                                    <span class="category-name">
                                        {{ $category->name }}
                                    </span>
                                </td>

                                <td style="white-space: normal; min-width: 200px;">
                                    <span class="text-muted">
                                        {{ Str::limit($category->description, 60) ?: 'No description' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('admin.categories.show', $category->id) }}"
                                           class="btn-action btn-view"
                                           title="View">
                                            <i class="bi bi-eye"></i>
                                            View
                                        </a>

                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                           class="btn-action btn-edit"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this category?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn-action btn-delete"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-state">
                                    <i class="bi bi-folder2-open"></i>
                                    No categories found.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                    <small class="text-muted">
                        Showing {{ $categories->firstItem() ?? 0 }}
                        to {{ $categories->lastItem() ?? 0 }}
                        of {{ $categories->total() }} categories
                    </small>

                    {{ $categories->links('pagination::bootstrap-5') }}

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
