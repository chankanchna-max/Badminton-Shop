<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Management | Badminton Shop</title>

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
        }

        .total-badge {
            background: #EAF3EE;
            color: var(--green);
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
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
            padding: 15px 12px;
            vertical-align: middle;
            border-color: #F0F2F0;
            font-size: 13px;
        }

        .table tbody tr:hover { background: #FBFCFB; }

        .order-number {
            color: var(--green);
            font-weight: 700;
        }

        .customer-name {
            font-weight: 600;
            color: var(--text);
        }

        .muted-text {
            color: var(--muted);
            font-size: 12px;
        }

        .amount {
            font-weight: 700;
            color: var(--text);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pending {
            background: #FFF5DF;
            color: #A97716;
        }

        .status-confirmed {
            background: #E7F2F8;
            color: #31769B;
        }

        .status-shipping {
            background: #EAF0FC;
            color: #4265A7;
        }

        .status-delivered {
            background: #EAF4EE;
            color: var(--green);
        }

        .status-cancelled {
            background: #FCEFED;
            color: #C65B48;
        }

        .status-default {
            background: #F0F2F0;
            color: #68736D;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--green);
            text-decoration: none;
            font-size: 14px;
        }

        .action-btn:hover {
            background: #EAF3EE;
            color: var(--green-dark);
        }

        .empty-state {
            padding: 55px 15px !important;
            text-align: center;
            color: var(--muted);
        }

        .summary-text {
            color: var(--muted);
            font-size: 12px;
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

        <a href="{{ route('admin.orders.index') }}" class="side-link active">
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

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-title mb-1">Order Management</h1>
            <p class="page-subtitle mb-0">
                View and manage customer orders.
            </p>
        </div>

        <div class="d-flex gap-2 align-items-center flex-wrap">

            <span class="total-badge">
                <i class="bi bi-receipt me-1"></i>
                {{ $orders->total() }} Orders
            </span>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-light-custom">
                <i class="bi bi-arrow-left me-1"></i> Dashboard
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

    <!-- Error Message -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Orders Table -->
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

            <div>
                <h5 class="fw-bold mb-1">All Orders</h5>
                <p class="summary-text mb-0">
                    Customer order records and their current status.
                </p>
            </div>

            <span class="summary-text">
                Total: <strong class="text-dark">{{ $orders->total() }}</strong>
            </span>

        </div>

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total Amount</th>
                        <th>Order Status</th>
                        <th>Date</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        @php
                            $statusClasses = [
                                'pending' => 'status-pending',
                                'confirmed' => 'status-confirmed',
                                'shipping' => 'status-shipping',
                                'delivered' => 'status-delivered',
                                'cancelled' => 'status-cancelled',
                            ];
                        @endphp

                        <tr>

                            <td class="muted-text">
                                {{ $orders->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="order-number">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $order->customer_name }}
                                </span>
                            </td>

                            <td>
                                <span class="muted-text">
                                    {{ $order->phone }}
                                </span>
                            </td>

                            <td>
                                <span class="amount">
                                    ${{ number_format($order->total_amount, 2) }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClasses[$order->status] ?? 'status-default' }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <span class="muted-text">
                                    {{ $order->created_at->format('d M Y') }}
                                </span>
                            </td>

                            <td class="text-center">

                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="action-btn"
                                   title="View Order">
                                    <i class="bi bi-eye"></i>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">
                                <i class="bi bi-receipt fs-1 d-block mb-3"></i>
                                <h6 class="fw-bold">No Orders Found</h6>
                                <p class="mb-0">
                                    Customer orders will appear here.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

            <span class="summary-text">
                Showing {{ $orders->firstItem() ?? 0 }}
                to {{ $orders->lastItem() ?? 0 }}
                of {{ $orders->total() }} orders
            </span>

            {{ $orders->links('pagination::bootstrap-5') }}

        </div>

    </div>

    <div class="text-center mt-4 summary-text">
        © {{ date('Y') }} Badminton Shop. All rights reserved.
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
