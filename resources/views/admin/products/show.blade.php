<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | Badminton Shop</title>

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

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(20, 50, 35, .025);
        }

        .product-image-box {
            background: #F7F9F7;
            border: 1px solid var(--border);
            border-radius: 12px;
            min-height: 370px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .product-image {
            width: 100%;
            max-height: 350px;
            object-fit: contain;
        }

        .no-image {
            text-align: center;
            color: #A0AAA4;
        }

        .no-image i {
            font-size: 55px;
            display: block;
            margin-bottom: 12px;
        }

        .product-name {
            font-size: 27px;
            font-weight: 800;
            line-height: 1.3;
        }

        .product-price {
            color: var(--green);
            font-size: 27px;
            font-weight: 800;
        }

        .detail-section {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            margin-top: 20px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #F0F2F0;
            font-size: 13px;
        }

        .detail-label { color: var(--muted); }
        .detail-value { font-weight: 600; text-align: right; }

        .status-active {
            background: #EAF4EE;
            color: var(--green);
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-inactive {
            background: #FCEFED;
            color: #C65B48;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-low {
            color: #C65B48;
            background: #FDF0ED;
            padding: 5px 9px;
            border-radius: 6px;
        }

        .stock-normal {
            color: var(--green);
            background: #EAF4EE;
            padding: 5px 9px;
            border-radius: 6px;
        }

        .description-box {
            background: #F8FAF8;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 16px;
            color: #56615A;
            font-size: 13px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .btn-green {
            background: var(--green);
            color: #fff;
            border: 1px solid var(--green);
            border-radius: 8px;
            padding: 10px 18px;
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
            padding: 10px 17px;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-light-custom:hover {
            background: #F5F7F5;
            color: var(--green);
        }

        .footer-text {
            color: var(--muted);
            font-size: 12px;
        }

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
            .content-card { padding: 18px; }
            .sidebar-menu { grid-template-columns: 1fr 1fr; }
            .product-image-box { min-height: 260px; }
            .product-name { font-size: 22px; }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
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
            <button type="submit"
                    class="side-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </div>

</aside>

<!-- Main Content -->
<main class="main-content">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-title mb-1">Product Details</h1>
            <p class="page-subtitle mb-0">
                View complete information about this product.
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom">
            <i class="bi bi-arrow-left me-1"></i> Back to Products
        </a>

    </div>

    <!-- Product Details -->
    <div class="content-card">

        <div class="row g-4">

            <!-- Product Image -->
            <div class="col-lg-5">

                <div class="product-image-box">

                    @if($product->image)

                        <img
                            src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . ltrim($product->image, '/')) }}"
                            alt="{{ $product->name }}"
                            class="product-image"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('d-none');">

                        <div class="no-image d-none">
                            <i class="bi bi-image"></i>
                            <span>Image Not Available</span>
                        </div>

                    @else

                        <div class="no-image">
                            <i class="bi bi-image"></i>
                            <span>No Image Available</span>
                        </div>

                    @endif

                </div>

            </div>

            <!-- Product Information -->
            <div class="col-lg-7">

                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">

                    <div>
                        <p class="text-muted small mb-2">
                            PRODUCT #{{ $product->id }}
                        </p>

                        <h2 class="product-name mb-2">
                            {{ $product->name }}
                        </h2>
                    </div>

                    @if($product->status)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif

                </div>

                <div class="product-price mb-3">
                    ${{ number_format($product->price, 2) }}
                </div>

                <div class="detail-section">

                    <h6 class="fw-bold mb-2">Product Information</h6>

                    <div class="detail-item">
                        <span class="detail-label">SKU</span>
                        <span class="detail-value">{{ $product->sku ?? '-' }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Category</span>
                        <span class="detail-value">
                            {{ $product->category->name ?? '-' }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Price</span>
                        <span class="detail-value">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Stock Quantity</span>
                        <span class="detail-value">
                            @if($product->stock <= 5)
                                <span class="stock-low">{{ $product->stock }} units</span>
                            @else
                                <span class="stock-normal">{{ $product->stock }} units</span>
                            @endif
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Status</span>
                        <span class="detail-value">
                            @if($product->status)
                                <span class="status-active">Active</span>
                            @else
                                <span class="status-inactive">Inactive</span>
                            @endif
                        </span>
                    </div>

                </div>

                <!-- Description -->
                <div class="detail-section">

                    <h6 class="fw-bold mb-3">Description</h6>

                    <div class="description-box">
                        {{ $product->description ?? 'No description available.' }}
                    </div>

                </div>

                <!-- Actions -->
                <div class="d-flex flex-wrap gap-2 mt-4">

                    <a href="{{ route('admin.products.edit', $product->id) }}"
                       class="btn btn-green">
                        <i class="bi bi-pencil me-1"></i> Edit Product
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-light-custom">
                        <i class="bi bi-arrow-left me-1"></i> Back to Products
                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="text-center mt-4 footer-text">
        © {{ date('Y') }} Badminton Shop. All rights reserved.
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
