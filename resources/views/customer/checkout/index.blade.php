@php
    $imageUrl = fn ($path) => \Illuminate\Support\Str::startsWith($path ?? '', ['http://', 'https://'])
        ? $path
        : asset('storage/' . ltrim($path ?? '', '/'));

    $cartCount = $cart->items->sum('quantity');
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout | Badminton Shop</title>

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
            color: #454d48;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link:hover {
            color: var(--green);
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
            border-color: var(--green);
            color: var(--green);
        }

        /* ================= PAGE ================= */

        .checkout-page {
            padding: 50px 0 75px;
            min-height: 70vh;
        }

        .page-label {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .page-title {
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.5px;
            margin-bottom: 8px;
        }

        .page-description {
            color: var(--gray);
            font-size: 13px;
        }

        /* ================= CHECKOUT STEPS ================= */

        .checkout-progress {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 25px;
            margin-bottom: 35px;
        }

        .progress-step {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray);
            font-size: 11px;
            font-weight: 600;
        }

        .progress-step.active {
            color: var(--green);
        }

        .step-number {
            width: 27px;
            height: 27px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--light);
            color: var(--gray);
            font-size: 11px;
            font-weight: 700;
        }

        .progress-step.active .step-number {
            background: var(--green);
            color: white;
        }

        .progress-line {
            width: 45px;
            height: 1px;
            background: var(--border);
        }

        /* ================= FORM CARD ================= */

        .checkout-card {
            border: 1px solid var(--border);
            border-radius: 11px;
            background: #ffffff;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .checkout-card-body {
            padding: 25px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 17px;
            border-bottom: 1px solid var(--border);
        }

        .section-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ed;
            color: var(--green);
            border-radius: 7px;
            font-size: 17px;
        }

        .section-heading h5 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .section-heading p {
            color: var(--gray);
            font-size: 10px;
            margin: 4px 0 0;
        }

        /* ================= INPUTS ================= */

        .form-label {
            color: var(--black);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .required-star {
            color: #d34c4c;
        }

        .form-control {
            min-height: 45px;
            padding: 11px 13px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-family: inherit;
            font-size: 12px;
            color: var(--black);
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.08) !important;
        }

        textarea.form-control {
            min-height: auto;
            resize: vertical;
        }

        .form-control::placeholder {
            color: #a2aaa5;
        }

        /* ================= PAYMENT ================= */

        .payment-option {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: all .2s ease;
            margin-bottom: 12px;
        }

        .payment-option:hover {
            border-color: #9ab9a9;
            background: #fafcfb;
        }

        .payment-option:has(input:checked) {
            border: 1.5px solid var(--green);
            background: #f1f7f3;
        }

        .payment-option input {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            accent-color: var(--green);
            cursor: pointer;
        }

        .payment-icon {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f3f2;
            color: var(--green);
            border-radius: 7px;
            font-size: 20px;
        }

        .payment-option:has(input:checked) .payment-icon {
            background: #e1eee6;
        }

        .payment-name {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .payment-description {
            color: var(--gray);
            font-size: 10px;
            line-height: 1.5;
        }

        .payment-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px;
            border-radius: 7px;
            background: var(--light);
            color: var(--gray);
            font-size: 10px;
            line-height: 1.7;
        }

        .payment-info i {
            color: var(--green);
            font-size: 15px;
        }

        /* ================= ORDER SUMMARY ================= */

        .summary-card {
            position: sticky;
            top: 100px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: white;
            overflow: hidden;
        }

        .summary-header {
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
        }

        .summary-header h5 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .summary-header p {
            font-size: 10px;
            color: var(--gray);
            margin: 5px 0 0;
        }

        .summary-body {
            padding: 22px;
        }

        .order-product {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .order-product:last-of-type {
            margin-bottom: 0;
        }

        .order-product-image {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light);
            border-radius: 7px;
            overflow: hidden;
        }

        .order-product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 5px;
        }

        .order-product-image i {
            color: var(--green);
            font-size: 23px;
        }

        .order-product-name {
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
            margin-bottom: 5px;
        }

        .order-product-quantity {
            color: var(--gray);
            font-size: 10px;
        }

        .order-product-price {
            margin-left: auto;
            white-space: nowrap;
            font-size: 11px;
            font-weight: 700;
        }

        .summary-divider {
            border-top: 1px solid var(--border);
            margin: 20px 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
            color: var(--gray);
            font-size: 11px;
        }

        .summary-row strong {
            color: var(--black);
            font-weight: 700;
        }

        .summary-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .summary-total span {
            font-size: 13px;
            font-weight: 700;
        }

        .summary-total strong {
            color: var(--green);
            font-size: 23px;
            font-weight: 800;
        }

        /* ================= PLACE ORDER ================= */

        .place-order-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 15px 18px;
            border: none;
            border-radius: 6px;
            background: var(--green);
            color: white;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .place-order-btn:hover {
            background: var(--green-dark);
            color: white;
        }

        .back-cart-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            color: var(--black);
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .back-cart-btn:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .secure-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 18px;
            color: var(--gray);
            font-size: 10px;
            line-height: 1.7;
        }

        .secure-note i {
            color: var(--green);
            font-size: 15px;
        }

        /* ================= FOOTER ================= */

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

        /* ================= RESPONSIVE ================= */

        @media (max-width: 991px) {
            .summary-card {
                position: static;
            }
        }

        @media (max-width: 576px) {
            .checkout-page {
                padding: 35px 0 50px;
            }

            .page-title {
                font-size: 29px;
            }

            .checkout-card-body {
                padding: 19px;
            }

            .summary-body {
                padding: 18px;
            }

            .checkout-progress {
                gap: 7px;
            }

            .progress-line {
                width: 20px;
            }

            .progress-step {
                font-size: 9px;
            }

            .progress-step .step-number {
                width: 24px;
                height: 24px;
            }
        }
    </style>
</head>

<body>

{{-- ================= NAVBAR ================= --}}

<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

        <a class="navbar-brand brand" href="{{ route('shop.index') }}">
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
                    <a href="{{ route('shop.index') }}" class="nav-link">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('shop.index') }}" class="nav-link">
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('orders.index') }}" class="nav-link">
                        My Orders
                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-3">

                <a href="{{ route('profile.edit') }}" class="nav-link">
                    <i class="bi bi-person"></i>
                    Profile
                </a>

                <a href="{{ route('cart.index') }}" class="btn btn-outline-custom">
                    <i class="bi bi-bag"></i>
                    Cart
                </a>

            </div>

        </div>

    </div>

</nav>


{{-- ================= CHECKOUT CONTENT ================= --}}

<main class="checkout-page">

    <div class="container">

        {{-- PAGE HEADER --}}

        <div>

            <div class="page-label">
                ALMOST THERE
            </div>

            <h1 class="page-title">
                Checkout
            </h1>

            <p class="page-description">
                Complete your information to place your order.
            </p>

        </div>


        {{-- CHECKOUT PROGRESS --}}

        <div class="checkout-progress">

            <div class="progress-step">
                <span class="step-number">
                    <i class="bi bi-check-lg"></i>
                </span>
                Cart
            </div>

            <div class="progress-line"></div>

            <div class="progress-step active">
                <span class="step-number">2</span>
                Checkout
            </div>

            <div class="progress-line"></div>

            <div class="progress-step">
                <span class="step-number">3</span>
                Complete
            </div>

        </div>


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>

        @endif


        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="alert alert-danger">

                <strong>Please check the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- CHECKOUT FORM --}}

        <form action="{{ route('checkout.store') }}" method="POST">

            @csrf

            <div class="row g-4">


                {{-- ================= LEFT COLUMN ================= --}}

                <div class="col-lg-7">


                    {{-- CUSTOMER INFORMATION --}}

                    <div class="checkout-card">

                        <div class="checkout-card-body">

                            <div class="section-heading">

                                <div class="section-icon">
                                    <i class="bi bi-person"></i>
                                </div>

                                <div>
                                    <h5>Customer Information</h5>
                                    <p>Enter your contact and delivery details.</p>
                                </div>

                            </div>


                            {{-- FULL NAME --}}

                            <div class="mb-4">

                                <label class="form-label">
                                    Full Name
                                    <span class="required-star">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    class="form-control"
                                    value="{{ old('customer_name', auth()->user()->name) }}"
                                    placeholder="Enter your full name"
                                    required
                                >

                            </div>


                            {{-- PHONE --}}

                            <div class="mb-4">

                                <label class="form-label">
                                    Phone Number
                                    <span class="required-star">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone', auth()->user()->phone) }}"
                                    placeholder="Enter your phone number"
                                    required
                                >

                            </div>


                            {{-- SHIPPING ADDRESS --}}

                            <div class="mb-4">

                                <label class="form-label">
                                    Shipping Address
                                    <span class="required-star">*</span>
                                </label>

                                <textarea
                                    name="shipping_address"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Enter your complete delivery address"
                                    required>{{ old('shipping_address', auth()->user()->address) }}</textarea>

                            </div>


                            {{-- ORDER NOTES --}}

                            <div>

                                <label class="form-label">
                                    Order Notes
                                    <span class="text-muted fw-normal">(Optional)</span>
                                </label>

                                <textarea
                                    name="notes"
                                    class="form-control"
                                    rows="3"
                                    placeholder="Any special instructions?">{{ old('notes') }}</textarea>

                            </div>

                        </div>

                    </div>


                    {{-- PAYMENT METHOD --}}

                    <div class="checkout-card">

                        <div class="checkout-card-body">

                            <div class="section-heading">

                                <div class="section-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>

                                <div>
                                    <h5>Payment Method</h5>
                                    <p>Choose how you want to pay for your order.</p>
                                </div>

                            </div>


                            {{-- CASH ON DELIVERY --}}

                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cod"
                                    {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}
                                    required
                                >

                                <div class="payment-icon">
                                    <i class="bi bi-cash-stack"></i>
                                </div>

                                <div>

                                    <div class="payment-name">
                                        Cash on Delivery (COD)
                                    </div>

                                    <div class="payment-description">
                                        Pay when your order arrives at your door.
                                    </div>

                                </div>

                            </label>


                            {{-- QR PAYMENT --}}

                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="qr"
                                    {{ old('payment_method') == 'qr' ? 'checked' : '' }}
                                    required
                                >

                                <div class="payment-icon">
                                    <i class="bi bi-qr-code-scan"></i>
                                </div>

                                <div>

                                    <div class="payment-name">
                                        QR Payment
                                    </div>

                                    <div class="payment-description">
                                        Pay by scanning a QR code.
                                    </div>

                                </div>

                            </label>


                            {{-- PAYMENT INFORMATION --}}

                            <div class="payment-info mt-3">

                                <i class="bi bi-info-circle-fill"></i>

                                <span>
                                    <strong>QR Payment:</strong>
                                    QR payment instructions will be shown after
                                    the order is placed. Your order will remain
                                    pending until payment is verified.
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ================= RIGHT COLUMN ================= --}}

                <div class="col-lg-5">

                    <div class="summary-card">

                        <div class="summary-header">

                            <h5>Your Order</h5>

                            <p>
                                {{ $cartCount }} items in your shopping bag
                            </p>

                        </div>


                        <div class="summary-body">


                            {{-- ORDER PRODUCTS --}}

                            <div class="order-products">

                                @foreach($cart->items as $item)

                                    <div class="order-product">

                                        {{-- PRODUCT IMAGE --}}

                                        <div class="order-product-image">

                                            @if($item->product->image)

                                                <img
                                                    src="{{ $imageUrl($item->product->image) }}"
                                                    alt="{{ $item->product->name }}"
                                                >

                                            @else

                                                <i class="bi bi-image"></i>

                                            @endif

                                        </div>


                                        {{-- PRODUCT DETAILS --}}

                                        <div class="flex-grow-1">

                                            <div class="order-product-name">
                                                {{ $item->product->name }}
                                            </div>

                                            <div class="order-product-quantity">

                                                ${{ number_format($item->product->price, 2) }}
                                                × {{ $item->quantity }}

                                            </div>

                                        </div>


                                        {{-- PRODUCT SUBTOTAL --}}

                                        <div class="order-product-price">

                                            ${{ number_format($item->product->price * $item->quantity, 2) }}

                                        </div>

                                    </div>

                                @endforeach

                            </div>


                            <div class="summary-divider"></div>


                            {{-- SUBTOTAL --}}

                            <div class="summary-row">

                                <span>Subtotal</span>

                                <strong>
                                    ${{ number_format($subtotal, 2) }}
                                </strong>

                            </div>


                            {{-- SHIPPING FEE --}}

                            <div class="summary-row">

                                <span>Shipping Fee</span>

                                <strong>
                                    ${{ number_format($shippingFee, 2) }}
                                </strong>

                            </div>


                            <div class="summary-divider"></div>


                            {{-- TOTAL --}}

                            <div class="summary-total">

                                <span>Total</span>

                                <strong>
                                    ${{ number_format($total, 2) }}
                                </strong>

                            </div>


                            {{-- PLACE ORDER --}}

                            <button type="submit" class="place-order-btn">

                                Place Order

                                <i class="bi bi-arrow-right"></i>

                            </button>


                            {{-- BACK TO CART --}}

                            <a href="{{ route('cart.index') }}"
                               class="back-cart-btn">

                                <i class="bi bi-arrow-left"></i>
                                Back to Cart

                            </a>


                            {{-- SECURITY NOTE --}}

                            <div class="secure-note">

                                <i class="bi bi-shield-check"></i>

                                <span>
                                    Please review your order details before
                                    placing your order. Your order information
                                    will be processed securely.
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </form>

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


{{-- ================= JAVASCRIPT ================= --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
