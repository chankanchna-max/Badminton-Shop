
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Management | Badminton Shop</title>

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
            padding: 24px;
            box-shadow: 0 3px 12px rgba(20, 50, 35, .025);
            margin-bottom: 22px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 12px;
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

        .btn-light-custom:hover {
            background: #F5F7F5;
            color: var(--green);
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

        .product-name {
            color: var(--text);
            font-weight: 600;
        }

        .muted-text {
            color: var(--muted);
            font-size: 12px;
        }

        .stock-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-out {
            background: #FCEFED;
            color: #C65B48;
        }

        .stock-low {
            background: #FFF5DF;
            color: #A97716;
        }

        .stock-normal {
            background: #EAF4EE;
            color: var(--green);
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
            background: #F0F2F0;
            color: #68736D;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .movement-in {
            background: #EAF4EE;
            color: var(--green);
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        .movement-out {
            background: #FCEFED;
            color: #C65B48;
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        .quantity-in { color: var(--green); font-weight: 700; }
        .quantity-out { color: #C65B48; font-weight: 700; }

        .empty-state {
            padding: 45px 15px !important;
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

        .summary-text {
            color: var(--muted);
            font-size: 12px;
        }

        .alert { border-radius: 9px; font-size: 13px; }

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
            .content-card { padding: 15px; }
            .sidebar-menu { grid-template-columns: 1fr 1fr; }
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

        <a href="{{ route('admin.products.index') }}" class="side-link">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('admin.orders.index') }}" class="side-link">
            <i class="bi bi-receipt"></i> Orders
        </a>

        <a href="{{ route('admin.stock.index') }}" class="side-link active">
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
            <h1 class="page-title mb-1">Stock Management</h1>
            <p class="page-subtitle mb-0">
                Manage product inventory and stock movement history.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="{{ route('admin.dashboard') }}" class="btn btn-light-custom">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
            </a>

            <a href="{{ route('admin.stock.create') }}" class="btn btn-green">
                <i class="bi bi-plus-lg me-1"></i> Stock In / Out
            </a>

        </div>

    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Current Product Stock -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h5 class="section-title mb-1">
                    <i class="bi bi-box-seam me-2" style="color:var(--green);"></i>
                    Current Product Stock
                </h5>

                <p class="section-subtitle mb-0">
                    Monitor available product quantities.
                </p>
            </div>

            <span class="summary-text">
                Total Products: <strong class="text-dark">{{ $products->total() }}</strong>
            </span>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Current Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            <td class="muted-text">
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="product-name">
                                    {{ $product->name }}
                                </span>
                            </td>

                            <td>
                                <span class="muted-text">
                                    {{ $product->category->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td class="fw-semibold">
                                ${{ number_format($product->price, 2) }}
                            </td>

                            <td>

                                @if($product->stock <= 0)

                                    <span class="stock-badge stock-out">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Out of Stock
                                    </span>

                                @elseif($product->stock <= 5)

                                    <span class="stock-badge stock-low">
                                        <i class="bi bi-exclamation-circle me-1"></i>
                                        {{ $product->stock }} - Low Stock
                                    </span>

                                @else

                                    <span class="stock-badge stock-normal">
                                        <i class="bi bi-check-circle me-1"></i>
                                        {{ $product->stock }} In Stock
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

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-box-seam fs-1 d-block mb-3"></i>
                                <h6 class="fw-bold">No Products Found</h6>
                                <p class="mb-0">Products will appear here.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <span class="summary-text">
                Showing {{ $products->firstItem() ?? 0 }}
                to {{ $products->lastItem() ?? 0 }}
                of {{ $products->total() }} products
            </span>

            {{ $products->links('pagination::bootstrap-5') }}

        </div>

    </div>

    <!-- Stock Movement History -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h5 class="section-title mb-1">
                    <i class="bi bi-clock-history me-2" style="color:var(--green);"></i>
                    Stock Movement History
                </h5>

                <p class="section-subtitle mb-0">
                    Track all stock in and stock out transactions.
                </p>
            </div>

            <span class="summary-text">
                Total Records: <strong class="text-dark">{{ $movements->total() }}</strong>
            </span>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Note</th>
                        <th>Admin</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($movements as $movement)

                        <tr>

                            <td class="muted-text">
                                {{ $movements->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="product-name">
                                    {{ $movement->product->name ?? 'Deleted Product' }}
                                </span>
                            </td>

                            <td>
                                @if($movement->type === 'in')
                                    <span class="movement-in">
                                        <i class="bi bi-arrow-down-left me-1"></i>
                                        Stock In
                                    </span>
                                @else
                                    <span class="movement-out">
                                        <i class="bi bi-arrow-up-right me-1"></i>
                                        Stock Out
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($movement->type === 'in')
                                    <span class="quantity-in">
                                        +{{ $movement->quantity }}
                                    </span>
                                @else
                                    <span class="quantity-out">
                                        -{{ $movement->quantity }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="muted-text">
                                    {{ $movement->note ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="muted-text">
                                    {{ $movement->user->name ?? 'N/A' }}
                                </span>
                            </td>

                            <td>
                                <span class="muted-text">
                                    {{ $movement->created_at->format('d M Y, h:i A') }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="bi bi-clock-history fs-1 d-block mb-3"></i>
                                <h6 class="fw-bold">No Stock History Yet</h6>
                                <p class="mb-0">
                                    Stock transactions will appear here.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <span class="summary-text">
                Showing {{ $movements->firstItem() ?? 0 }}
                to {{ $movements->lastItem() ?? 0 }}
                of {{ $movements->total() }} records
            </span>

            {{ $movements->links('pagination::bootstrap-5') }}

        </div>

    </div>

    <div class="text-center mt-4 footer-text">
        © {{ date('Y') }} Badminton Shop. All rights reserved.
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
