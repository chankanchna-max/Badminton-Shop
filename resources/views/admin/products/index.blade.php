<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Badminton Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #176B50;
            --green-dark: #104B39;
            --bg: #F4F7F5;
            --text: #202522;
            --muted: #7B8580;
            --border: #E8ECE9;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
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
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 800;
            color: var(--text);
            text-decoration: none;
            padding: 0 10px;
            margin-bottom: 42px;
        }

        .brand i { color: var(--green); font-size: 25px; }
        .brand span { color: var(--green); }

        .menu-label {
            color: #A0A8A3;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #68736D;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .side-link i { font-size: 17px; }

        .side-link:hover,
        .side-link.active {
            background: #EAF3EE;
            color: var(--green);
        }

        .side-link.active { font-weight: 700; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 18px;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
        }

        .page-title {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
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
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: #fff;
        }

        .btn-light-custom {
            background: #fff;
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 13px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(20, 50, 35, .025);
        }

        .search-input {
            max-width: 420px;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 13px;
        }

        .search-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.08);
        }

        .table { margin-bottom: 0; }

        .table thead th {
            background: #F8FAF8;
            color: #758079;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            padding: 15px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 12px;
            vertical-align: middle;
            border-color: #F0F2F0;
            font-size: 13px;
        }

        .table tbody tr:hover { background: #FBFCFB; }

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: contain;
            border-radius: 9px;
            background: #F5F7F5;
            border: 1px solid var(--border);
            padding: 4px;
        }

        .no-image {
            width: 55px;
            height: 55px;
            background: #F5F7F5;
            border: 1px solid var(--border);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #A0AAA4;
            font-size: 10px;
        }

        .product-name {
            font-weight: 700;
            color: var(--text);
        }

        .sku-text { color: var(--muted); font-size: 12px; }

        .stock-low {
            color: #C65B48;
            background: #FDF0ED;
            padding: 5px 9px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
        }

        .stock-normal {
            color: var(--green);
            background: #EAF4EE;
            padding: 5px 9px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
        }

        .status-active {
            background: #EAF4EE;
            color: var(--green);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-inactive {
            background: #FCEFED;
            color: #C65B48;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .action-btn {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: #fff;
            color: #68736D;
            text-decoration: none;
            font-size: 13px;
        }

        .action-btn:hover { background: #F1F5F2; color: var(--green); }
        .action-btn.delete:hover { background: #FCEFED; color: #C65B48; }

        .summary-text { color: var(--muted); font-size: 12px; }

        .empty-state {
            padding: 55px 15px !important;
            text-align: center;
            color: var(--muted);
        }

        .pagination { margin-bottom: 0; }

        .pagination .page-link {
            color: var(--green);
            border-color: var(--border);
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: var(--green);
            border-color: var(--green);
            color: #fff;
        }

        .alert { border-radius: 9px; font-size: 13px; }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .brand { margin-bottom: 18px; }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }

            .menu-label { margin-top: 10px; }

            .sidebar-bottom { margin-top: 12px; }

            .main-content {
                margin-left: 0;
                padding: 22px 15px;
            }
        }

        @media (max-width: 576px) {
            .page-title { font-size: 23px; }
            .content-card { padding: 15px; }
            .sidebar-menu { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="bi bi-bullseye"></i>
        Badminton<span>.</span>
    </a>

    <div class="menu-label">MAIN MENU</div>

    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="side-link">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}" class="side-link">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="{{ route('admin.products.index') }}" class="side-link active">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('admin.orders.index') }}" class="side-link">
            <i class="bi bi-receipt"></i> Orders
        </a>

        <a href="{{ route('admin.stock.index') }}" class="side-link">
            <i class="bi bi-boxes"></i> Stock Management
        </a>

        <a href="{{ route('admin.banners.index') }}" class="side-link">
            <i class="bi bi-images"></i> Banner Management
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}" class="side-link">
            <i class="bi bi-house"></i> Back to Home
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="side-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

</aside>

<main class="main-content">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-title mb-1">Products</h1>
            <p class="page-subtitle mb-0">Manage your badminton shop products.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light-custom">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>

            <a href="{{ route('admin.products.create') }}" class="btn btn-green">
                <i class="bi bi-plus-lg me-1"></i> Add Product
            </a>
        </div>

    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Product Table -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">All Products</h5>
                <p class="summary-text mb-0">View and manage your product inventory.</p>
            </div>

            <span class="summary-text">
                Total <strong class="text-dark">{{ $products->total() }}</strong> products
            </span>

        </div>

        <!-- Search -->
        <form action="{{ route('admin.products.index') }}" method="GET"
              class="d-flex flex-wrap gap-2 mb-4">

            <input type="text"
                   name="search"
                   class="form-control search-input"
                   placeholder="Search product name or SKU..."
                   value="{{ request('search') }}">

            <button type="submit" class="btn btn-green">
                <i class="bi bi-search me-1"></i> Search
            </button>

            <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom">
                Reset
            </a>

        </form>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td class="text-muted">
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if($product->image)

                                    <img
                                        src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . ltrim($product->image, '/')) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                    <div class="no-image" style="display:none;">
                                        No Image
                                    </div>

                                @else
                                    <div class="no-image">No Image</div>
                                @endif
                            </td>

                            <td>
                                <span class="product-name">{{ $product->name }}</span>
                            </td>

                            <td>
                                <span class="sku-text">{{ $product->sku ?? '-' }}</span>
                            </td>

                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td class="fw-bold">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td>
                                @if($product->stock <= 5)
                                    <span class="stock-low">
                                        {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="stock-normal">
                                        {{ $product->stock }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($product->status)
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-1">

                                    <a href="{{ route('admin.products.show', $product->id) }}"
                                       class="action-btn"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="action-btn"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn delete"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-state">
                                <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                                <h6 class="fw-bold">No Products Found</h6>
                                <p class="mb-3">Start by adding your first product.</p>

                                <a href="{{ route('admin.products.create') }}"
                                   class="btn btn-green btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i> Add Product
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <span class="summary-text">
                Showing {{ $products->firstItem() ?? 0 }}
                to {{ $products->lastItem() ?? 0 }}
                of {{ $products->total() }} products
            </span>

            {{ $products->links('pagination::bootstrap-5') }}

        </div>

    </div>

    <div class="text-center mt-4 summary-text">
        © {{ date('Y') }} Badminton Shop. All rights reserved.
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
