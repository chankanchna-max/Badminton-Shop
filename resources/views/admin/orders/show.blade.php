<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details | Badminton Shop</title>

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
            padding: 23px;
            box-shadow: 0 3px 12px rgba(20, 50, 35, .025);
            margin-bottom: 20px;
        }

        .card-heading {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .heading-icon {
            color: var(--green);
            margin-right: 8px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #F0F2F0;
            font-size: 13px;
        }

        .detail-row:last-child { border-bottom: none; }

        .detail-label { color: var(--muted); }

        .detail-value {
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }

        .order-number {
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
            padding: 13px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 13px;
            vertical-align: middle;
            border-color: #F0F2F0;
            font-size: 13px;
        }

        .total-box {
            background: #F8FAF8;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 18px;
            max-width: 330px;
            margin-left: auto;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 7px 0;
            font-size: 13px;
        }

        .grand-total {
            border-top: 1px solid var(--border);
            margin-top: 8px;
            padding-top: 14px;
            font-size: 17px;
            font-weight: 800;
            color: var(--green);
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

        .status-delivered,
        .status-paid {
            background: #EAF4EE;
            color: var(--green);
        }

        .status-cancelled,
        .status-rejected {
            background: #FCEFED;
            color: #C65B48;
        }

        .status-default {
            background: #F0F2F0;
            color: #68736D;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #39433D;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.08);
        }

        .btn-green {
            background: var(--green);
            color: #fff;
            border: 1px solid var(--green);
            border-radius: 8px;
            padding: 10px 15px;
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

        .payment-proof {
            max-width: 100%;
            width: 250px;
            max-height: 280px;
            object-fit: contain;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 5px;
            background: #F8FAF8;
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
            .content-card { padding: 17px; }
            .sidebar-menu { grid-template-columns: 1fr 1fr; }
            .total-box { max-width: 100%; }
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

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-title mb-1">Order Details</h1>
            <p class="page-subtitle mb-0">
                View customer information, products and payment details.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-light-custom">
                <i class="bi bi-arrow-left me-1"></i> Back to Orders
            </a>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-light-custom">
                <i class="bi bi-grid me-1"></i> Dashboard
            </a>
        </div>

    </div>

    <!-- Order Number -->
    <div class="d-flex align-items-center flex-wrap gap-2 mb-4">
        <span class="text-muted small">ORDER NUMBER</span>
        <span class="order-number">{{ $order->order_number }}</span>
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
            <div class="fw-bold mb-2">Please check the following errors:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- Left Column -->
        <div class="col-lg-8">

            <!-- Customer Information -->
            <div class="content-card">

                <h5 class="card-heading">
                    <i class="bi bi-person heading-icon"></i>
                    Customer Information
                </h5>

                <div class="detail-row">
                    <span class="detail-label">Customer Name</span>
                    <span class="detail-value">{{ $order->customer_name }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Phone Number</span>
                    <span class="detail-value">{{ $order->phone }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Shipping Address</span>
                    <span class="detail-value">{{ $order->shipping_address }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Order Date</span>
                    <span class="detail-value">
                        {{ $order->created_at->format('d M Y, h:i A') }}
                    </span>
                </div>

            </div>

            <!-- Order Items -->
            <div class="content-card">

                <h5 class="card-heading">
                    <i class="bi bi-bag heading-icon"></i>
                    Order Items
                </h5>

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($order->items as $item)

                                <tr>
                                    <td class="fw-semibold">
                                        {{ $item->product_name }}
                                    </td>

                                    <td>
                                        ${{ number_format($item->price, 2) }}
                                    </td>

                                    <td>{{ $item->quantity }}</td>

                                    <td class="fw-bold">
                                        ${{ number_format($item->subtotal, 2) }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- Order Total -->
                <div class="total-box mt-4">

                    <div class="total-row">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-semibold">
                            ${{ number_format($order->subtotal, 2) }}
                        </span>
                    </div>

                    <div class="total-row">
                        <span class="text-muted">Shipping Fee</span>
                        <span class="fw-semibold">
                            ${{ number_format($order->shipping_fee, 2) }}
                        </span>
                    </div>

                    <div class="total-row grand-total">
                        <span>Total</span>
                        <span>
                            ${{ number_format($order->total_amount, 2) }}
                        </span>
                    </div>

                </div>

            </div>

            <!-- Payment Information -->
            <div class="content-card">

                <h5 class="card-heading">
                    <i class="bi bi-credit-card heading-icon"></i>
                    Payment Information
                </h5>

                @if($order->payment)

                    <div class="detail-row">
                        <span class="detail-label">Payment Method</span>
                        <span class="detail-value">
                            {{ strtoupper($order->payment->payment_method) }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Payment Amount</span>
                        <span class="detail-value">
                            ${{ number_format($order->payment->amount, 2) }}
                        </span>
                    </div>

                    <div class="detail-row">
                        <span class="detail-label">Payment Status</span>
                        <span class="detail-value">
                            @php
                                $paymentStatusClasses = [
                                    'pending' => 'status-pending',
                                    'paid' => 'status-paid',
                                    'rejected' => 'status-rejected',
                                ];
                            @endphp

                            <span class="status-badge {{ $paymentStatusClasses[$order->payment->status] ?? 'status-default' }}">
                                {{ ucfirst($order->payment->status) }}
                            </span>
                        </span>
                    </div>

                    @if($order->payment->transaction_reference)

                        <div class="detail-row">
                            <span class="detail-label">Transaction Reference</span>
                            <span class="detail-value">
                                {{ $order->payment->transaction_reference }}
                            </span>
                        </div>

                    @endif

                    @if($order->payment->proof_image)

                        <div class="mt-4">
                            <label class="form-label d-block">Payment Proof</label>

                            <a href="{{ asset('storage/' . $order->payment->proof_image) }}"
                               target="_blank">
                                <img
                                    src="{{ asset('storage/' . $order->payment->proof_image) }}"
                                    alt="Payment Proof"
                                    class="payment-proof">
                            </a>

                            <p class="text-muted mt-2" style="font-size:11px;">
                                Click image to view full size.
                            </p>
                        </div>

                    @endif

                @else

                    <p class="text-muted mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        No payment record found.
                    </p>

                @endif

            </div>

        </div>

        <!-- Right Column -->
        <div class="col-lg-4">

            <!-- Update Order Status -->
            <div class="content-card">

                <h5 class="card-heading">
                    <i class="bi bi-arrow-repeat heading-icon"></i>
                    Update Order Status
                </h5>

                <div class="mb-3">
                    <label class="form-label">Current Status</label>

                    @php
                        $orderStatusClasses = [
                            'pending' => 'status-pending',
                            'confirmed' => 'status-confirmed',
                            'shipping' => 'status-shipping',
                            'delivered' => 'status-delivered',
                            'cancelled' => 'status-cancelled',
                        ];
                    @endphp

                    <div>
                        <span class="status-badge {{ $orderStatusClasses[$order->status] ?? 'status-default' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}"
                      method="POST">

                    @csrf
                    @method('PATCH')

                    <label class="form-label">Select New Status</label>

                    <select name="status" class="form-select mb-3" required>

                        <option value="pending"
                            {{ $order->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="confirmed"
                            {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                            Confirmed
                        </option>

                        <option value="shipping"
                            {{ $order->status == 'shipping' ? 'selected' : '' }}>
                            Shipping
                        </option>

                        <option value="delivered"
                            {{ $order->status == 'delivered' ? 'selected' : '' }}>
                            Delivered
                        </option>

                        <option value="cancelled"
                            {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                            Cancelled
                        </option>

                    </select>

                    <button type="submit" class="btn btn-green w-100">
                        <i class="bi bi-check-lg me-1"></i>
                        Update Order Status
                    </button>

                </form>

            </div>

            <!-- Update Payment Status -->
            <div class="content-card">

                <h5 class="card-heading">
                    <i class="bi bi-wallet2 heading-icon"></i>
                    Update Payment Status
                </h5>

                @if($order->payment)

                    <div class="mb-3">

                        <label class="form-label">Current Payment Status</label>

                        @php
                            $currentPaymentClass = $paymentStatusClasses[$order->payment->status] ?? 'status-default';
                        @endphp

                        <div>
                            <span class="status-badge {{ $currentPaymentClass }}">
                                {{ ucfirst($order->payment->status) }}
                            </span>
                        </div>

                    </div>

                    <form action="{{ route('admin.orders.updatePayment', $order->id) }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <label class="form-label">Select Payment Status</label>

                        <select name="status" class="form-select mb-3" required>

                            <option value="pending"
                                {{ $order->payment->status == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="paid"
                                {{ $order->payment->status == 'paid' ? 'selected' : '' }}>
                                Paid
                            </option>

                            <option value="rejected"
                                {{ $order->payment->status == 'rejected' ? 'selected' : '' }}>
                                Rejected
                            </option>

                        </select>

                        <button type="submit" class="btn btn-green w-100">
                            <i class="bi bi-check-lg me-1"></i>
                            Update Payment
                        </button>

                    </form>

                @else

                    <p class="text-muted mb-0" style="font-size:13px;">
                        <i class="bi bi-info-circle me-1"></i>
                        No payment record available.
                    </p>

                @endif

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
