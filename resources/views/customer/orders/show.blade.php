
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Details | Badminton Shop</title>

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

        .page-section {
            padding: 45px 0 75px;
        }

        .breadcrumb-custom {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 25px;
        }

        .breadcrumb-custom a {
            color: var(--green);
            font-weight: 600;
        }

        .page-label {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .page-description {
            color: var(--gray);
            font-size: 13px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--green);
            color: var(--green);
            border-radius: 6px;
            padding: 10px 16px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-back:hover {
            background: var(--green);
            color: white;
        }

        /* ================= CARDS ================= */

        .detail-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            overflow: hidden;
        }

        .detail-card .card-body {
            padding: 25px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .info-label {
            display: block;
            color: var(--gray);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .info-value {
            color: var(--black);
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        /* ================= STATUS ================= */

        .status-badge {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff4d9;
            color: #946200;
        }

        .status-processing {
            background: #e4f1fa;
            color: #17618b;
        }

        .status-completed {
            background: #e2f3e9;
            color: #176b50;
        }

        .status-cancelled {
            background: #fce8e8;
            color: #b42318;
        }

        .status-default {
            background: #f0f1f2;
            color: #59616a;
        }

        .payment-status {
            display: inline-block;
            background: #fff4d9;
            color: #946200;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        /* ================= PRODUCTS TABLE ================= */

        .product-table {
            margin-bottom: 0;
            min-width: 600px;
        }

        .product-table thead th {
            background: var(--light);
            color: #626d66;
            border-bottom: 1px solid var(--border);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            padding: 15px;
            white-space: nowrap;
        }

        .product-table tbody td {
            padding: 17px 15px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
            font-size: 13px;
        }

        .product-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: contain;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: white;
            padding: 4px;
            flex-shrink: 0;
        }

        .product-placeholder {
            width: 65px;
            height: 65px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            flex-shrink: 0;
        }

        .product-name {
            font-size: 13px;
            font-weight: 600;
            color: var(--black);
        }

        /* ================= SUMMARY ================= */

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
            font-size: 13px;
        }

        .summary-label {
            color: var(--gray);
        }

        .summary-value {
            color: var(--black);
            font-weight: 600;
        }

        .summary-total {
            border-top: 1px solid var(--border);
            padding-top: 20px;
            margin-top: 5px;
        }

        .total-price {
            color: var(--green);
            font-size: 24px;
            font-weight: 800;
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
            .page-section {
                padding: 30px 0 55px;
            }

            .page-title {
                font-size: 27px;
            }

            .detail-card .card-body {
                padding: 20px;
            }

            .header-actions {
                width: 100%;
                margin-top: 15px;
            }

            .header-actions a {
                width: 100%;
                justify-content: center;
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


    <!-- ================= ORDER DETAILS ================= -->

    <section class="page-section">

        <div class="container">

            <!-- Breadcrumb -->

            <div class="breadcrumb-custom">
                <a href="{{ route('orders.index') }}">My Orders</a>
                <span class="mx-2">/</span>
                <span>Order Details</span>
            </div>


            <!-- Page Heading -->

            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                <div>

                    <div class="page-label">
                        ORDER INFORMATION
                    </div>

                    <h1 class="page-title">
                        Order Details
                    </h1>

                    <p class="page-description mb-0">
                        Order Number: {{ $order->order_number }}
                    </p>

                </div>

                <div class="header-actions">
                    <a href="{{ route('orders.index') }}" class="btn-back">
                        <i class="bi bi-arrow-left"></i>
                        Back to Orders
                    </a>
                </div>

            </div>


            @php
                $statusClasses = [
                    'pending' => 'status-pending',
                    'processing' => 'status-processing',
                    'completed' => 'status-completed',
                    'cancelled' => 'status-cancelled',
                ];

                $statusClass = $statusClasses[$order->status] ?? 'status-default';
            @endphp


            <!-- Order Information -->

            <div class="detail-card mb-4">

                <div class="card-body">

                    <h5 class="section-title">
                        <i class="bi bi-receipt me-2 text-success"></i>
                        Order Information
                    </h5>

                    <div class="row g-4">

                        <div class="col-6 col-md-3">
                            <span class="info-label">Order Number</span>
                            <div class="info-value">
                                {{ $order->order_number }}
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <span class="info-label">Order Date</span>
                            <div class="info-value">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <span class="info-label">Order Status</span>

                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        <div class="col-6 col-md-3">
                            <span class="info-label">Payment Method</span>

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

                    </div>

                </div>

            </div>


            <!-- Delivery Information -->

            <div class="detail-card mb-4">

                <div class="card-body">

                    <h5 class="section-title">
                        <i class="bi bi-truck me-2 text-success"></i>
                        Delivery Information
                    </h5>

                    <div class="row g-4">

                        <div class="col-md-4">
                            <span class="info-label">Customer Name</span>
                            <div class="info-value">
                                {{ $order->customer_name }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <span class="info-label">Phone Number</span>
                            <div class="info-value">
                                {{ $order->phone }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <span class="info-label">Shipping Address</span>
                            <div class="info-value">
                                {{ $order->shipping_address }}
                            </div>
                        </div>

                        @if($order->notes)

                            <div class="col-12">
                                <span class="info-label">Order Notes</span>
                                <div class="info-value">
                                    {{ $order->notes }}
                                </div>
                            </div>

                        @endif

                    </div>

                </div>

            </div>


            <!-- Order Items -->

            <div class="detail-card mb-4">

                <div class="card-body">

                    <h5 class="section-title">
                        <i class="bi bi-bag me-2 text-success"></i>
                        Order Items
                    </h5>

                    <div class="table-responsive">

                        <table class="table product-table align-middle">

                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($order->items as $item)

                                    <tr>

                                        <td>
                                            <div class="d-flex align-items-center gap-3">

                                                @if($item->product && $item->product->image)

                                                    <img
                                                        src="{{ \Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . ltrim($item->product->image, '/')) }}"
                                                        class="product-image"
                                                        alt="{{ $item->product_name }}">

                                                @else

                                                    <div class="product-placeholder">
                                                        <i class="bi bi-trophy text-success"></i>
                                                    </div>

                                                @endif

                                                <span class="product-name">
                                                    {{ $item->product_name }}
                                                </span>

                                            </div>
                                        </td>

                                        <td>
                                            ${{ number_format($item->price, 2) }}
                                        </td>

                                        <td>
                                            {{ $item->quantity }}
                                        </td>

                                        <td class="text-end fw-bold">
                                            ${{ number_format($item->subtotal, 2) }}
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            <!-- Payment and Summary -->

            <div class="row g-4">

                <!-- Payment Information -->

                <div class="col-lg-6">

                    <div class="detail-card h-100">

                        <div class="card-body">

                            <h5 class="section-title">
                                <i class="bi bi-credit-card me-2 text-success"></i>
                                Payment Information
                            </h5>

                            <div class="mb-4">

                                <span class="info-label">
                                    Payment Method
                                </span>

                                <div class="info-value">

                                    {{ $order->payment
                                        ? ($order->payment->payment_method == 'cod'
                                            ? 'Cash on Delivery'
                                            : 'QR Payment')
                                        : '-' }}

                                </div>

                            </div>

                            <div>

                                <span class="info-label">
                                    Payment Status
                                </span>

                                @if($order->payment)

                                    <span class="payment-status">
                                        {{ ucfirst($order->payment->status) }}
                                    </span>

                                @else

                                    <span class="text-muted small">-</span>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Order Summary -->

                <div class="col-lg-6">

                    <div class="detail-card h-100">

                        <div class="card-body">

                            <h5 class="section-title">
                                <i class="bi bi-calculator me-2 text-success"></i>
                                Order Summary
                            </h5>

                            <div class="summary-row">

                                <span class="summary-label">
                                    Subtotal
                                </span>

                                <span class="summary-value">
                                    ${{ number_format($order->subtotal, 2) }}
                                </span>

                            </div>

                            <div class="summary-row">

                                <span class="summary-label">
                                    Shipping Fee
                                </span>

                                <span class="summary-value">
                                    ${{ number_format($order->shipping_fee, 2) }}
                                </span>

                            </div>

                            <div class="summary-row summary-total mb-0">

                                <strong>
                                    Total Amount
                                </strong>

                                <span class="total-price">
                                    ${{ number_format($order->total_amount, 2) }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Back Button -->

            <div class="mt-4">

                <a href="{{ route('orders.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Back to My Orders
                </a>

            </div>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer>

        <div class="container text-center">

            <p class="copyright mb-0">
                © {{ date('Y') }} Badminton Shop. All rights reserved.
            </p>

        </div>

    </footer>


    <!-- Bootstrap JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
