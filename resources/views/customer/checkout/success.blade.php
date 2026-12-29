@php
    $isCOD = $order->payment->payment_method == 'cod';
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order Successful | Badminton Shop</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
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

        /* NAVBAR */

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
        }

        .nav-link:hover {
            color: var(--green);
        }

        .nav-button {
            padding: 9px 15px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--black);
        }

        .nav-button:hover {
            border-color: var(--green);
            color: var(--green);
        }

        /* MAIN PAGE */

        .success-page {
            padding: 55px 0 75px;
            min-height: 75vh;
        }

        .success-container {
            max-width: 850px;
            margin: auto;
        }

        .success-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
        }

        /* SUCCESS HEADER */

        .success-header {
            text-align: center;
            padding: 45px 25px 35px;
            background: #f4f8f5;
            border-bottom: 1px solid var(--border);
        }

        .success-icon {
            width: 76px;
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #dceee3;
            color: var(--green);
            font-size: 37px;
        }

        .success-label {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .success-header h1 {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 10px;
        }

        .success-header p {
            color: var(--gray);
            font-size: 13px;
            margin: 0;
        }

        /* CONTENT */

        .success-body {
            padding: 30px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        /* ORDER INFORMATION */

        .order-information {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: #ffffff;
            margin-bottom: 30px;
        }

        .info-label {
            color: var(--gray);
            font-size: 10px;
            margin-bottom: 7px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 700;
            word-break: break-word;
        }

        .order-number {
            color: var(--green);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            background: #fff4d9;
            color: #946b13;
            font-size: 10px;
            font-weight: 700;
        }

        /* ORDER ITEMS */

        .order-items {
            border: 1px solid var(--border);
            border-radius: 9px;
            overflow: hidden;
        }

        .order-items-header {
            padding: 17px 20px;
            background: var(--light);
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-items-header h5 {
            font-size: 13px;
            font-weight: 800;
            margin: 0;
        }

        .order-items-header span {
            color: var(--gray);
            font-size: 10px;
        }

        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 17px 20px;
            border-bottom: 1px solid var(--border);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .item-detail {
            color: var(--gray);
            font-size: 10px;
        }

        .item-subtotal {
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* ORDER SUMMARY */

        .order-summary {
            max-width: 350px;
            margin-left: auto;
            padding-top: 25px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 15px;
            color: var(--gray);
            font-size: 12px;
        }

        .summary-row strong {
            color: var(--black);
            font-weight: 700;
        }

        .summary-divider {
            border-top: 1px solid var(--border);
            margin: 20px 0;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-total span {
            font-size: 14px;
            font-weight: 700;
        }

        .summary-total strong {
            color: var(--green);
            font-size: 24px;
            font-weight: 800;
        }

        /* PAYMENT MESSAGE */

        .payment-message {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px;
            margin-top: 30px;
            border-radius: 8px;
            background: #f0f6f2;
            border: 1px solid #dcebe1;
        }

        .payment-message-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dceee3;
            border-radius: 7px;
            color: var(--green);
            font-size: 17px;
        }

        .payment-message h6 {
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .payment-message p {
            color: var(--gray);
            font-size: 11px;
            line-height: 1.7;
            margin: 0;
        }

        /* BUTTONS */

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 23px;
            background: var(--green);
            color: #ffffff;
            border: 1px solid var(--green);
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--green-dark);
            border-color: var(--green-dark);
            color: white;
        }

        .btn-secondary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 23px;
            background: #ffffff;
            color: var(--black);
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-secondary-custom:hover {
            border-color: var(--green);
            color: var(--green);
        }

        /* FOOTER */

        footer {
            padding: 30px 0;
            border-top: 1px solid var(--border);
        }

        .footer-brand {
            font-size: 20px;
            font-weight: 800;
        }

        .footer-brand i,
        .footer-brand span {
            color: var(--green);
        }

        .footer-bottom {
            border-top: 1px solid var(--border);
            margin-top: 22px;
            padding-top: 18px;
            color: var(--gray);
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 576px) {
            .success-page {
                padding: 30px 0 50px;
            }

            .success-header {
                padding: 35px 18px;
            }

            .success-header h1 {
                font-size: 24px;
            }

            .success-body {
                padding: 18px;
            }

            .order-information {
                gap: 17px 10px;
                padding: 16px;
            }

            .order-item {
                padding: 15px;
            }

            .item-name {
                font-size: 11px;
            }

            .item-subtotal {
                font-size: 11px;
            }

            .order-summary {
                max-width: 100%;
            }

            .summary-total strong {
                font-size: 21px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons a {
                width: 100%;
            }
        }
    </style>
</head>

<body>

{{-- ================= NAVBAR ================= --}}

<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

        <a href="{{ route('shop.index') }}" class="navbar-brand brand">
            <i class="bi bi-bullseye"></i>
            Badminton<span>.</span>
        </a>

        <div class="d-flex align-items-center gap-3">

            <a href="{{ route('shop.index') }}" class="nav-link">
                Home
            </a>

            <a href="{{ route('orders.index') }}" class="nav-button">
                <i class="bi bi-receipt me-1"></i>
                My Orders
            </a>

        </div>

    </div>

</nav>


{{-- ================= SUCCESS CONTENT ================= --}}

<main class="success-page">

    <div class="container">

        <div class="success-container">

            <div class="success-card">


                {{-- SUCCESS HEADER --}}

                <div class="success-header">

                    <div class="success-icon">
                        <i class="bi bi-check-lg"></i>
                    </div>

                    <div class="success-label">
                        ORDER CONFIRMATION
                    </div>

                    <h1>Order Placed Successfully!</h1>

                    <p>
                        Thank you for shopping with Badminton Shop.
                        Your order has been received.
                    </p>

                    @if(session('success'))

                        <div class="alert alert-success mt-3 mb-0">
                            {{ session('success') }}
                        </div>

                    @endif

                </div>


                {{-- SUCCESS BODY --}}

                <div class="success-body">


                    {{-- ORDER INFORMATION --}}

                    <h5 class="section-title">
                        Order Information
                    </h5>

                    <div class="order-information">

                        <div>

                            <div class="info-label">
                                Order Number
                            </div>

                            <div class="info-value order-number">
                                {{ $order->order_number }}
                            </div>

                        </div>


                        <div>

                            <div class="info-label">
                                Order Date
                            </div>

                            <div class="info-value">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </div>

                        </div>


                        <div>

                            <div class="info-label">
                                Order Status
                            </div>

                            <div>
                                <span class="status-badge">
                                    <i class="bi bi-clock"></i>
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>

                        </div>


                        <div>

                            <div class="info-label">
                                Payment Method
                            </div>

                            <div class="info-value">

                                @if($isCOD)

                                    <i class="bi bi-cash-stack text-success me-1"></i>
                                    Cash on Delivery

                                @else

                                    <i class="bi bi-qr-code text-success me-1"></i>
                                    QR Payment

                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- ORDER ITEMS --}}

                    <h5 class="section-title">
                        Order Items
                    </h5>

                    <div class="order-items">

                        <div class="order-items-header">

                            <h5>
                                Your Products
                            </h5>

                            <span>
                                {{ $order->items->count() }} Products
                            </span>

                        </div>


                        @foreach($order->items as $item)

                            <div class="order-item">

                                <div>

                                    <div class="item-name">
                                        {{ $item->product_name }}
                                    </div>

                                    <div class="item-detail">
                                        ${{ number_format($item->price, 2) }}
                                        × {{ $item->quantity }}
                                    </div>

                                </div>

                                <div class="item-subtotal">
                                    ${{ number_format($item->subtotal, 2) }}
                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- ORDER SUMMARY --}}

                    <div class="order-summary">

                        <div class="summary-row">

                            <span>Subtotal</span>

                            <strong>
                                ${{ number_format($order->subtotal, 2) }}
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>Shipping Fee</span>

                            <strong>
                                ${{ number_format($order->shipping_fee, 2) }}
                            </strong>

                        </div>


                        <div class="summary-divider"></div>


                        <div class="summary-total">

                            <span>Total Amount</span>

                            <strong>
                                ${{ number_format($order->total_amount, 2) }}
                            </strong>

                        </div>

                    </div>


                    {{-- PAYMENT INSTRUCTIONS --}}

                    <div class="payment-message">

                        <div class="payment-message-icon">

                            @if($isCOD)
                                <i class="bi bi-cash-stack"></i>
                            @else
                                <i class="bi bi-qr-code-scan"></i>
                            @endif

                        </div>

                        <div>

                            @if($isCOD)

                                <h6>Cash on Delivery</h6>

                                <p>
                                    Your order has been placed successfully.
                                    Please prepare the payment when your order arrives.
                                </p>

                            @else

                                <h6>QR Payment</h6>

                                <p>
                                    Your order is pending payment verification.
                                    Please follow the QR payment instructions provided by the shop.
                                </p>

                            @endif

                        </div>

                    </div>


                    {{-- ACTION BUTTONS --}}

                    <div class="action-buttons">

                        <a href="{{ route('shop.index') }}"
                           class="btn-primary-custom">

                            <i class="bi bi-shop"></i>
                            Continue Shopping

                        </a>

                        <a href="{{ route('orders.index') }}"
                           class="btn-secondary-custom">

                            <i class="bi bi-receipt"></i>
                            View My Orders

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>


{{-- ================= FOOTER ================= --}}

<footer>

    <div class="container">

        <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-center gap-3">

            <div>

                <div class="footer-brand">
                    <i class="bi bi-bullseye"></i>
                    Badminton<span>.</span>
                </div>

                <small class="text-secondary">
                    Your destination for quality badminton equipment.
                </small>

            </div>

            <a href="{{ route('shop.index') }}"
               class="text-success fw-semibold small">

                Continue Shopping
                <i class="bi bi-arrow-up-right"></i>

            </a>

        </div>

        <div class="footer-bottom text-center">

            © {{ date('Y') }} Badminton Shop. All rights reserved.

        </div>

    </div>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
