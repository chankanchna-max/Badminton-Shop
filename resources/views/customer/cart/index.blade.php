@php
    $imageUrl = fn ($path) => \Illuminate\Support\Str::startsWith($path ?? '', ['http://', 'https://'])
        ? $path
        : asset('storage/' . ltrim($path ?? '', '/'));

    $subtotal = $cart
        ? $cart->items->sum(fn($item) => $item->product->price * $item->quantity)
        : 0;

    $cartCount = $cart ? $cart->items->sum('quantity') : 0;
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | Badminton Shop</title>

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

        .btn-dark-custom {
            background: var(--black);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 600;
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
            border-color: var(--green);
            color: var(--green);
        }

        /* ================= PAGE HEADER ================= */

        .cart-page {
            padding: 55px 0 75px;
            min-height: 65vh;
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

        .cart-count {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 27px;
            height: 27px;
            padding: 0 8px;
            margin-left: 8px;
            border-radius: 30px;
            background: #e8f2ed;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
        }

        /* ================= ALERTS ================= */

        .custom-alert {
            border: none;
            border-radius: 8px;
            font-size: 13px;
        }

        /* ================= CART ITEM ================= */

        .cart-items-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: white;
            overflow: hidden;
        }

        .cart-card-header {
            padding: 20px 23px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-card-header h5 {
            font-size: 15px;
            font-weight: 700;
            margin: 0;
        }

        .cart-card-header span {
            color: var(--gray);
            font-size: 11px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 105px minmax(0, 1fr) 110px 145px 35px;
            align-items: center;
            gap: 18px;
            padding: 23px;
            border-bottom: 1px solid var(--border);
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-product-image {
            width: 105px;
            height: 105px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--light);
            border-radius: 9px;
            overflow: hidden;
        }

        .cart-product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
        }

        .cart-product-image .no-image {
            font-size: 30px;
            color: #a0aaa3;
        }

        .product-category {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .product-sku {
            color: var(--gray);
            font-size: 11px;
        }

        .item-price-label {
            color: var(--gray);
            font-size: 10px;
            margin-bottom: 5px;
        }

        .item-price {
            font-size: 14px;
            font-weight: 700;
        }

        /* ================= QUANTITY ================= */

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity-input {
            width: 65px;
            height: 36px;
            border: 1px solid var(--border);
            border-radius: 5px;
            padding: 5px;
            text-align: center;
            outline: none;
            font-size: 12px;
        }

        .quantity-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 2px rgba(23,107,80,.08);
        }

        .quantity-update {
            width: 35px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--green);
            border: none;
            border-radius: 5px;
            color: white;
            transition: .2s;
        }

        .quantity-update:hover {
            background: var(--green-dark);
        }

        .item-subtotal {
            font-size: 15px;
            font-weight: 800;
        }

        .remove-btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f1dede;
            border-radius: 6px;
            background: white;
            color: #c34242;
            transition: .2s;
        }

        .remove-btn:hover {
            background: #c34242;
            color: white;
            border-color: #c34242;
        }

        /* ================= CONTINUE SHOPPING ================= */

        .continue-shopping {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .continue-shopping:hover {
            color: var(--green-dark);
            gap: 12px;
        }

        /* ================= ORDER SUMMARY ================= */

        .summary-card {
            position: sticky;
            top: 100px;
            padding: 25px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
        }

        .summary-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 23px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 17px;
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
            margin-bottom: 22px;
        }

        .summary-total span {
            font-size: 14px;
            font-weight: 700;
        }

        .summary-total strong {
            color: var(--green);
            font-size: 23px;
            font-weight: 800;
        }

        .checkout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 14px 18px;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .checkout-btn:hover {
            background: var(--green-dark);
            color: white;
        }

        .clear-cart-btn {
            width: 100%;
            margin-top: 10px;
            padding: 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: white;
            color: #a34b4b;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .clear-cart-btn:hover {
            background: #fff4f4;
            border-color: #e8caca;
        }

        .payment-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 20px;
            padding: 13px;
            border-radius: 7px;
            background: var(--light);
            color: var(--gray);
            font-size: 10px;
            line-height: 1.7;
        }

        .payment-note i {
            color: var(--green);
            font-size: 15px;
        }

        /* ================= EMPTY CART ================= */

        .empty-cart {
            padding: 75px 20px;
            text-align: center;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #ffffff;
        }

        .empty-cart-icon {
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: #eaf2ed;
            color: var(--green);
            font-size: 38px;
        }

        .empty-cart h3 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .empty-cart p {
            color: var(--gray);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .empty-cart-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 13px 22px;
            background: var(--green);
            color: white;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .empty-cart-btn:hover {
            background: var(--green-dark);
            color: white;
        }

        /* ================= FOOTER ================= */

        footer {
            padding: 30px 0;
            border-top: 1px solid var(--border);
            background: white;
        }

        .footer-brand {
            font-size: 20px;
            font-weight: 800;
        }

        .footer-brand i,
        .footer-brand span {
            color: var(--green);
        }

        .footer-text {
            color: var(--gray);
            font-size: 11px;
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
            .cart-item {
                grid-template-columns: 85px minmax(0, 1fr) 100px 35px;
                gap: 13px;
            }

            .cart-product-image {
                width: 85px;
                height: 85px;
            }

            .quantity-area {
                grid-column: 2 / 3;
            }

            .subtotal-area {
                grid-column: 3 / 4;
            }

            .remove-area {
                grid-column: 4 / 5;
                grid-row: 1;
            }

            .summary-card {
                position: static;
            }
        }

        @media (max-width: 576px) {
            .cart-page {
                padding: 35px 0 50px;
            }

            .page-title {
                font-size: 29px;
            }

            .cart-card-header {
                padding: 17px;
            }

            .cart-item {
                grid-template-columns: 75px minmax(0, 1fr) 35px;
                gap: 12px;
                padding: 17px;
            }

            .cart-product-image {
                width: 75px;
                height: 75px;
                grid-row: 1;
            }

            .product-name {
                font-size: 12px;
            }

            .item-price {
                font-size: 12px;
            }

            .quantity-area {
                grid-column: 2 / 3;
            }

            .subtotal-area {
                grid-column: 2 / 3;
            }

            .remove-area {
                grid-column: 3 / 4;
                grid-row: 1;
            }

            .summary-card {
                padding: 20px;
            }

            .empty-cart {
                padding: 55px 15px;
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
                    <a class="nav-link" href="{{ route('shop.index') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop.index') }}">
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders.index') }}">
                        My Orders
                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-2">

                <a href="{{ route('profile.edit') }}" class="nav-link">
                    <i class="bi bi-person"></i>
                    Profile
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-outline-custom">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>

</nav>


{{-- ================= MAIN CONTENT ================= --}}

<main class="cart-page">

    <div class="container">

        {{-- PAGE HEADER --}}

        <div class="mb-4">

            <div class="page-label">
                YOUR SHOPPING BAG
            </div>

            <h1 class="page-title">
                Shopping Cart
                @if($cartCount > 0)
                    <span class="cart-count">{{ $cartCount }}</span>
                @endif
            </h1>

            <p class="page-description">
                Review your selected products before checkout.
            </p>

        </div>


        {{-- SUCCESS MESSAGE --}}

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show custom-alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>

        @endif


        {{-- ERROR MESSAGE --}}

        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show custom-alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>

        @endif


        {{-- VALIDATION ERRORS --}}

        @if($errors->any())

            <div class="alert alert-danger custom-alert">

                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

        @endif


        {{-- ================= CART HAS ITEMS ================= --}}

        @if($cart && $cart->items->count() > 0)

            <div class="row g-4">

                {{-- LEFT: CART ITEMS --}}

                <div class="col-lg-8">

                    <div class="cart-items-card">

                        <div class="cart-card-header">

                            <h5>
                                Cart Items
                            </h5>

                            <span>
                                {{ $cart->items->count() }} Products
                            </span>

                        </div>


                        @foreach($cart->items as $item)

                            <div class="cart-item">

                                {{-- PRODUCT IMAGE --}}

                                <div class="cart-product-image">

                                    @if($item->product->image)

                                        <img
                                            src="{{ $imageUrl($item->product->image) }}"
                                            alt="{{ $item->product->name }}"
                                        >

                                    @else

                                        <i class="bi bi-image no-image"></i>

                                    @endif

                                </div>


                                {{-- PRODUCT INFORMATION --}}

                                <div class="product-information">

                                    <div class="product-category">
                                        {{ $item->product->category->name ?? 'Badminton Equipment' }}
                                    </div>

                                    <div class="product-name">
                                        {{ $item->product->name }}
                                    </div>

                                    <div class="product-sku">
                                        SKU: {{ $item->product->sku ?? '-' }}
                                    </div>

                                    <div class="item-price-label mt-2">
                                        Unit Price
                                    </div>

                                    <div class="item-price">
                                        ${{ number_format($item->product->price, 2) }}
                                    </div>

                                </div>


                                {{-- QUANTITY UPDATE --}}

                                <div class="quantity-area">

                                    <div class="item-price-label">
                                        Quantity
                                    </div>

                                    <form
                                        action="{{ route('cart.update', $item->id) }}"
                                        method="POST"
                                        class="quantity-form">

                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item->quantity }}"
                                            min="1"
                                            max="{{ $item->product->stock }}"
                                            class="quantity-input"
                                            required
                                        >

                                        <button type="submit"
                                            class="quantity-update"
                                            title="Update quantity">

                                            <i class="bi bi-check-lg"></i>

                                        </button>

                                    </form>

                                </div>


                                {{-- SUBTOTAL --}}

                                <div class="subtotal-area">

                                    <div class="item-price-label">
                                        Subtotal
                                    </div>

                                    <div class="item-subtotal">
                                        ${{ number_format($item->product->price * $item->quantity, 2) }}
                                    </div>

                                </div>


                                {{-- REMOVE BUTTON --}}

                                <div class="remove-area">

                                    <form
                                        action="{{ route('cart.remove', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Remove this product from cart?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="remove-btn"
                                            title="Remove product">

                                            <i class="bi bi-trash3"></i>

                                        </button>

                                    </form>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    {{-- CONTINUE SHOPPING --}}

                    <div class="mt-4">

                        <a href="{{ route('shop.index') }}"
                           class="continue-shopping">

                            <i class="bi bi-arrow-left"></i>
                            Continue Shopping

                        </a>

                    </div>

                </div>


                {{-- RIGHT: ORDER SUMMARY --}}

                <div class="col-lg-4">

                    <div class="summary-card">

                        <h5 class="summary-title">
                            Order Summary
                        </h5>


                        <div class="summary-row">

                            <span>
                                Subtotal ({{ $cartCount }} items)
                            </span>

                            <strong>
                                ${{ number_format($subtotal, 2) }}
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>
                                Shipping
                            </span>

                            <span>
                                Calculated at checkout
                            </span>

                        </div>


                        <div class="summary-divider"></div>


                        <div class="summary-total">

                            <span>
                                Total
                            </span>

                            <strong>
                                ${{ number_format($subtotal, 2) }}
                            </strong>

                        </div>


                        {{-- CHECKOUT --}}

                        <a href="{{ route('checkout.index') }}"
                           class="checkout-btn">

                            Proceed to Checkout

                            <i class="bi bi-arrow-right"></i>

                        </a>


                        {{-- CLEAR CART --}}

                        <form
                            action="{{ route('cart.clear') }}"
                            method="POST"
                            onsubmit="return confirm('Clear all products from cart?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="clear-cart-btn">

                                <i class="bi bi-trash3 me-1"></i>
                                Clear Shopping Cart

                            </button>

                        </form>


                        {{-- PAYMENT INFORMATION --}}

                        <div class="payment-note">

                            <i class="bi bi-shield-check"></i>

                            <span>
                                Secure checkout. Payment options include
                                Cash on Delivery and QR Payment.
                            </span>

                        </div>

                    </div>

                </div>

            </div>


        {{-- ================= EMPTY CART ================= --}}

        @else

            <div class="empty-cart">

                <div class="empty-cart-icon">
                    <i class="bi bi-bag"></i>
                </div>

                <h3>Your Cart is Empty</h3>

                <p>
                    You haven't added any products to your cart yet.
                    Discover our badminton equipment and find your perfect gear.
                </p>

                <a href="{{ route('shop.index') }}" class="empty-cart-btn">

                    Start Shopping

                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>

        @endif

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

                <p class="footer-text mb-0 mt-2">
                    Your destination for quality badminton equipment.
                </p>

            </div>

            <a href="{{ route('shop.index') }}" class="continue-shopping">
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
