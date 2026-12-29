
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Orders | Badminton Shop</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #176b50;
            --green-dark: #104b39;
            --black: #202522;
            --gray: #737c76;
            --light: #f4f7f5;
            --border: #e8ece9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
            background: #ffffff;
            color: var(--black);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 17px 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--black);
        }

        .brand i,
        .brand span {
            color: var(--green);
        }

        .nav-link {
            font-size: 13px;
            font-weight: 600;
            color: #454d48;
            margin: 0 8px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--green);
        }

        .btn-dark-custom {
            background: var(--black);
            color: white;
            border-radius: 6px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 600;
            border: none;
        }

        .btn-dark-custom:hover {
            background: var(--green);
            color: white;
        }

        .btn-outline-custom {
            border: 1px solid var(--border);
            color: var(--black);
            border-radius: 6px;
            padding: 9px 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-outline-custom:hover {
            background: var(--light);
            color: var(--green);
        }

        /* ================= PAGE HEADER ================= */

        .orders-section {
            background: #ffffff;
            min-height: 75vh;
            padding: 55px 0 80px;
        }

        .page-label {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .page-title {
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1.2px;
            margin-bottom: 9px;
        }

        .page-description {
            color: var(--gray);
            font-size: 13px;
        }

        .btn-continue {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            border: 1px solid var(--green);
            color: var(--green);
            border-radius: 6px;
            padding: 11px 17px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-continue:hover {
            background: var(--green);
            color: white;
        }

        /* ================= ORDER CARD ================= */

        .order-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 18px;
            transition: .25s ease;
        }

        .order-card:hover {
            border-color: #c8d9d0;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .04);
        }

        .order-card-body {
            padding: 25px;
        }

        .info-label {
            color: #858d88;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .order-number {
            color: var(--black);
            font-size: 14px;
            font-weight: 700;
            word-break: break-word;
        }

        .order-date {
            color: var(--gray);
            font-size: 11px;
            margin-top: 7px;
        }

        .info-value {
            color: var(--black);
            font-size: 13px;
            font-weight: 600;
        }

        .order-total {
            color: var(--green);
            font-size: 19px;
            font-weight: 800;
        }

        .order-divider {
            border-top: 1px solid var(--border);
            margin: 22px 0;
        }

        /* ================= STATUS ================= */

        .status-badge {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff4d9;
            color: #9a6700;
        }

        .status-processing {
            background: #e4f1fa;
            color: #17618c;
        }

        .status-completed {
            background: #e4f3ea;
            color: #176b50;
        }

        .status-cancelled {
            background: #fce8e8;
            color: #b42318;
        }

        .status-default {
            background: #f0f1f2;
            color: #5d6460;
        }

        /* ================= VIEW BUTTON ================= */

        .btn-view {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--green);
            color: #ffffff;
            border-radius: 6px;
            padding: 12px 18px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-view:hover {
            background: var(--green-dark);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* ================= EMPTY STATE ================= */

        .empty-card {
            background: var(--light);
            border-radius: 12px;
            padding: 75px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            background: #ffffff;
            color: var(--green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: auto;
        }

        .empty-card h4 {
            font-size: 21px;
            font-weight: 800;
            margin-top: 22px;
        }

        .empty-card p {
            color: var(--gray);
            font-size: 13px;
            line-height: 1.8;
            margin: 10px 0 22px;
        }

        /* ================= PAGINATION ================= */

        .pagination {
            gap: 5px;
        }

        .pagination .page-link {
            border: 1px solid var(--border);
            border-radius: 5px !important;
            color: var(--green);
            font-size: 12px;
            padding: 9px 13px;
        }

        .pagination .active .page-link {
            background: var(--green);
            border-color: var(--green);
            color: white;
        }

        /* ================= FOOTER ================= */

        footer {
            padding: 25px 0;
            border-top: 1px solid var(--border);
        }

        .copyright {
            color: var(--gray);
            font-size: 11px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 768px) {
            .orders-section {
                padding: 35px 0 55px;
            }

            .page-title {
                font-size: 28px;
            }

            .order-card-body {
                padding: 20px;
            }

            .btn-view {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <nav class="navbar navbar-expand-lg sticky-top">

        <div class="container">

            <a class="navbar-brand brand" href="{{ route('home') }}">
                <i class="bi bi-bullseye"></i>
                Badminton<span>.</span>
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop.index') }}#products">
                            Shop
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('shop.index') }}#services">
                            Our Services
                        </a>
                    </li>

                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap">

                    @auth

                        @if(auth()->user()->role === 'admin')

                            <a href="{{ route('admin.dashboard') }}"
                               class="btn btn-dark-custom">

                                <i class="bi bi-speedometer2"></i>
                                Dashboard

                            </a>

                        @else

                            <a href="{{ route('cart.index') }}" class="nav-link">
                                <i class="bi bi-bag"></i>
                                Cart
                            </a>

                            <a href="{{ route('orders.index') }}" class="nav-link active">
                                My Orders
                            </a>

                            <a href="{{ route('profile.edit') }}" class="nav-link">
                                <i class="bi bi-person"></i>
                                Profile
                            </a>

                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="btn btn-outline-custom">
                                Logout
                            </button>
                        </form>

                    @else

                        <a href="{{ route('login') }}" class="nav-link">
                            Login
                        </a>

                        <a href="{{ route('register') }}" class="btn btn-dark-custom">
                            Sign Up
                        </a>

                    @endauth

                </div>

            </div>

        </div>

    </nav>


    <!-- ================= MY ORDERS ================= -->

    <section class="orders-section">

        <div class="container">

            <!-- Page Heading -->

            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">

                <div>
                    <div class="page-label">
                        YOUR ACCOUNT
                    </div>

                    <h1 class="page-title">
                        My Orders
                    </h1>

                    <p class="page-description mb-0">
                        View your purchases and keep track of your orders.
                    </p>
                </div>

                <a href="{{ route('shop.index') }}" class="btn-continue">
                    <i class="bi bi-arrow-left"></i>
                    Continue Shopping
                </a>

            </div>


            <!-- Success Message -->

            @if(session('success'))

                <div class="alert alert-success alert-dismissible fade show rounded-3">
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
                </div>

            @endif


            <!-- Error Message -->

            @if(session('error'))

                <div class="alert alert-danger alert-dismissible fade show rounded-3">
                    {{ session('error') }}

                    <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
                </div>

            @endif


            <!-- Orders List -->

            @forelse($orders as $order)

                <div class="order-card">

                    <div class="order-card-body">

                        <!-- Order Header -->

                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">

                            <div>

                                <div class="info-label">
                                    Order Number
                                </div>

                                <div class="order-number">
                                    {{ $order->order_number }}
                                </div>

                                <div class="order-date">
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </div>

                            </div>


                            <!-- Order Status -->

                            @php
                                $statusClasses = [
                                    'pending' => 'status-pending',
                                    'processing' => 'status-processing',
                                    'completed' => 'status-completed',
                                    'cancelled' => 'status-cancelled',
                                ];

                                $statusClass = $statusClasses[$order->status] ?? 'status-default';
                            @endphp

                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst($order->status) }}
                            </span>

                        </div>


                        <div class="order-divider"></div>


                        <!-- Order Information -->

                        <div class="row g-4 align-items-center">

                            <!-- Items -->

                            <div class="col-6 col-md-3">

                                <div class="info-label">
                                    Items
                                </div>

                                <div class="info-value">
                                    {{ $order->items_count }} Products
                                </div>

                            </div>


                            <!-- Payment Method -->

                            <div class="col-6 col-md-3">

                                <div class="info-label">
                                    Payment Method
                                </div>

                                <div class="info-value">

                                    @if($order->payment)

                                        {{ $order->payment->payment_method == 'cod'
                                            ? 'Cash on Delivery'
                                            : 'QR Payment' }}

                                    @else

                                        -

                                    @endif

                                </div>

                            </div>


                            <!-- Total Amount -->

                            <div class="col-6 col-md-3">

                                <div class="info-label">
                                    Total Amount
                                </div>

                                <div class="order-total">
                                    ${{ number_format($order->total_amount, 2) }}
                                </div>

                            </div>


                            <!-- View Details -->

                            <div class="col-6 col-md-3">

                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="btn-view w-100">

                                    View Details
                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <!-- Empty Orders -->

                <div class="empty-card">

                    <div class="empty-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <h4>No Orders Yet</h4>

                    <p>
                        You haven't placed any orders yet.<br>
                        Explore our badminton equipment and find what you need.
                    </p>

                    <a href="{{ route('shop.index') }}" class="btn-view">
                        Start Shopping
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            @endforelse


            <!-- Pagination -->

            @if($orders->hasPages())

                <div class="d-flex justify-content-center mt-5">

                    {{ $orders->links('pagination::bootstrap-5') }}

                </div>

            @endif


            <!-- Showing Orders -->

            @if($orders->total() > 0)

                <div class="text-center mt-3">

                    <small class="text-secondary">
                        Showing {{ $orders->firstItem() ?? 0 }}
                        to {{ $orders->lastItem() ?? 0 }}
                        of {{ $orders->total() }} orders
                    </small>

                </div>

            @endif

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer>

        <div class="container">

            <div class="text-center copyright">
                © {{ date('Y') }} Badminton Shop. All rights reserved.
            </div>

        </div>

    </footer>


    <!-- Bootstrap JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
