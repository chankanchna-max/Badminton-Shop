<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Badminton.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
            margin: 0;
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

        /* Main Content */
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

        .admin-badge {
            background: #EAF3EE;
            color: var(--green);
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        /* Statistics */
        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 21px;
            height: 100%;
            transition: .2s;
        }

        .stat-card:hover {
            border-color: #B8D5C5;
            transform: translateY(-2px);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .icon-green {
            background: #EAF3EE;
            color: var(--green);
        }

        .icon-blue {
            background: #EAF1FA;
            color: #4778B8;
        }

        .icon-orange {
            background: #FFF3E5;
            color: #D88A27;
        }

        .icon-purple {
            background: #F1ECFA;
            color: #8062B4;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            margin: 17px 0 0;
            letter-spacing: -.7px;
        }

        .revenue-card {
            background: var(--green);
            border-radius: 10px;
            padding: 23px;
            color: white;
        }

        .revenue-card .stat-label {
            color: #D8EAE1;
        }

        .revenue-card .stat-number {
            font-size: 30px;
        }

        .revenue-icon {
            background: rgba(255,255,255,.15);
            color: white;
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 20px;
        }

        /* Content Cards */
        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 23px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 12px;
        }

        /* Order Status */
        .status-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 17px 10px;
            text-align: center;
            height: 100%;
        }

        .status-count {
            font-size: 25px;
            font-weight: 800;
            margin: 12px 0 0;
        }

        .status-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 6px 9px;
            border-radius: 5px;
        }

        .status-pending {
            background: #FFF3D6;
            color: #A8750B;
        }

        .status-confirmed {
            background: #E5F1FA;
            color: #3174A8;
        }

        .status-shipping {
            background: #E9EDFF;
            color: #5369B4;
        }

        .status-delivered {
            background: #E5F4EA;
            color: #287C49;
        }

        .status-cancelled {
            background: #FDE9E7;
            color: #BD4035;
        }

        /* Chart */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* Table */
        .table {
            margin-bottom: 0;
            white-space: nowrap;
        }

        .table thead th {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 14px 12px;
            background: #FAFBFA;
            border-bottom: 1px solid var(--border);
        }

        .table tbody td {
            color: #4D5851;
            font-size: 12px;
            padding: 15px 12px;
            vertical-align: middle;
            border-color: var(--border);
        }

        .order-number {
            color: var(--green);
            font-weight: 700;
        }

        .customer-name {
            color: var(--dark);
            font-weight: 600;
        }

        .payment-badge {
            font-size: 10px;
            font-weight: 700;
            border-radius: 5px;
            padding: 6px 9px;
        }

        .btn-view {
            background: #EAF3EE;
            color: var(--green);
            border: 0;
            border-radius: 5px;
            padding: 7px 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-view:hover {
            background: var(--green);
            color: white;
        }

        .btn-all {
            background: var(--green);
            color: white;
            border: 0;
            border-radius: 6px;
            padding: 9px 14px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-all:hover {
            background: var(--dark-green);
            color: white;
        }

        .main-footer {
            color: var(--muted);
            font-size: 11px;
            padding-top: 25px;
            text-align: center;
        }

        /* Responsive */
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
            .page-title {
                font-size: 22px;
            }

            .main-content {
                padding: 22px 13px;
            }

            .content-card {
                padding: 16px;
            }

            .stat-number {
                font-size: 23px;
            }

            .sidebar-menu {
                grid-template-columns: 1fr 1fr;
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

                <a href="{{ route('admin.dashboard') }}" class="menu-link active">
                    <i class="bi bi-grid"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}" class="menu-link">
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
                    <h1 class="page-title mb-1">Dashboard Overview</h1>
                    <p class="page-subtitle mb-0">
                        Welcome back, {{ auth()->user()->name }}. Here's your shop performance.
                    </p>
                </div>

                <span class="admin-badge">
                    <i class="bi bi-shield-check me-1"></i>
                    Administrator
                </span>

            </div>

            <!-- Statistics -->
            <div class="row g-3 mb-4">

                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Total Products</span>
                            <div class="stat-icon icon-green">
                                <i class="bi bi-box-seam"></i>
                            </div>
                        </div>

                        <h3 class="stat-number">
                            {{ number_format($totalProducts) }}
                        </h3>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Total Categories</span>
                            <div class="stat-icon icon-blue">
                                <i class="bi bi-tags"></i>
                            </div>
                        </div>

                        <h3 class="stat-number">
                            {{ number_format($totalCategories) }}
                        </h3>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Total Orders</span>
                            <div class="stat-icon icon-orange">
                                <i class="bi bi-receipt"></i>
                            </div>
                        </div>

                        <h3 class="stat-number">
                            {{ number_format($totalOrders) }}
                        </h3>
                    </div>
                </div>

                <div class="col-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Total Customers</span>
                            <div class="stat-icon icon-purple">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>

                        <h3 class="stat-number">
                            {{ number_format($totalCustomers) }}
                        </h3>
                    </div>
                </div>

                <div class="col-12">
                    <div class="revenue-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="stat-label">
                                    Total Revenue (Paid Payments)
                                </div>

                                <h3 class="stat-number">
                                    ${{ number_format($totalRevenue, 2) }}
                                </h3>
                            </div>

                            <div class="revenue-icon">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Order Status -->
            <div class="content-card mb-4">

                <div class="mb-4">
                    <h5 class="section-title">Order Status Summary</h5>
                    <p class="section-subtitle mb-0">
                        Overview of your current order statuses.
                    </p>
                </div>

                @php
                    $statuses = [
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'shipping' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger'
                    ];

                    $statusClasses = [
                        'pending' => 'status-pending',
                        'confirmed' => 'status-confirmed',
                        'shipping' => 'status-shipping',
                        'delivered' => 'status-delivered',
                        'cancelled' => 'status-cancelled'
                    ];
                @endphp

                <div class="row g-3">

                    @foreach($statuses as $status => $color)

                        <div class="col-6 col-md">
                            <div class="status-card">

                                <span class="status-badge {{ $statusClasses[$status] }}">
                                    {{ ucfirst($status) }}
                                </span>

                                <h4 class="status-count">
                                    {{ $orderStatuses[$status] ?? 0 }}
                                </h4>

                            </div>
                        </div>

                    @endforeach

                </div>
            </div>

            <!-- Sales Chart -->
            <div class="content-card mb-4">

                <div class="mb-4">
                    <h5 class="section-title">Sales Overview</h5>
                    <p class="section-subtitle mb-0">
                        Revenue performance over the last 6 months.
                    </p>
                </div>

                <div class="chart-container">
                    <canvas id="salesChart"></canvas>
                </div>

            </div>

            <!-- Recent Orders -->
            <div class="content-card">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                    <div>
                        <h5 class="section-title">Recent Orders</h5>
                        <p class="section-subtitle mb-0">
                            Latest customer orders.
                        </p>
                    </div>

                    <a href="{{ route('admin.orders.index') }}" class="btn-all">
                        View All Orders
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Total Amount</th>
                                <th>Order Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentOrders as $order)

                                <tr>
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

                                    <td class="fw-bold">
                                        ${{ number_format($order->total_amount, 2) }}
                                    </td>

                                    <td>
                                        @php
                                            $orderColor = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'shipping' => 'primary',
                                                'delivered' => 'success',
                                                'cancelled' => 'danger'
                                            ][$order->status] ?? 'secondary';
                                        @endphp

                                        <span class="badge text-bg-{{ $orderColor }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($order->payment)

                                            <span class="payment-badge
                                                {{ $order->payment->status == 'paid'
                                                    ? 'status-delivered'
                                                    : ($order->payment->status == 'rejected'
                                                        ? 'status-cancelled'
                                                        : 'status-pending') }}">

                                                {{ ucfirst($order->payment->status) }}

                                            </span>

                                        @else
                                            <span class="badge bg-secondary">
                                                No Payment
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="btn-view">
                                            View
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        No orders found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

            <div class="main-footer">
                © {{ date('Y') }} Badminton. All rights reserved.
            </div>

        </main>

    </div>
</div>

<!-- Sales Chart Script -->
<script>
    const labels = @json($chartLabels);
    const salesData = @json($chartData);

    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: labels,

            datasets: [{
                label: 'Revenue ($)',
                data: salesData,
                backgroundColor: '#176B50',
                hoverBackgroundColor: '#104B39',
                borderRadius: 6,
                maxBarThickness: 45
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#E8ECE9'
                    },
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                },

                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 11
                        }
                    }
                }
            },

            plugins: {
                legend: {
                    display: true,
                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>
