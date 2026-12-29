
@php
    $imageUrl = fn ($path) => \Illuminate\Support\Str::startsWith($path ?? '', ['http://', 'https://'])
        ? $path
        : asset('storage/' . ltrim($path ?? '', '/'));

    $hasBanners = isset($banners) && $banners->count() > 0;
    $isFiltered = request('category') || request('search');

    // Split banner title into two parts for the Hero heading
    $getHeroTitle = function ($title) {
        $title = trim($title ?? '');
        $position = strpos($title, '.');

        if ($position !== false) {
            return [
                'first' => trim(substr($title, 0, $position + 1)),
                'second' => trim(substr($title, $position + 1)),
            ];
        }

        return [
            'first' => $title,
            'second' => '',
        ];
    };

    $initialHeroTitle = $hasBanners
        ? $getHeroTitle($banners->first()->title)
        : ['first' => 'Play Better.', 'second' => 'Go Further.'];
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Badminton Shop | Premium Sports Equipment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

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

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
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
            margin: 0 8px;
        }

        .nav-link:hover {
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

        /* HERO SECTION */

        .hero-section {
            width: 100%;
            padding: 45px 0 65px;
            background: #ffffff;
        }

        .hero-layout {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            min-height: 490px;
            background: var(--light);
            overflow: hidden;
            border-radius: 16px;
        }

        .hero-visual {
            position: relative;
            width: 100%;
            min-height: 490px;
            background: #e5ebe7;
            overflow: hidden;
        }

        .hero-main-image {
            display: block;
            width: 100%;
            height: 490px;
            object-fit: cover;
            object-position: center;
            image-rendering: auto;
        }

        .hero-empty {
            width: 100%;
            height: 490px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8efeb;
            color: var(--green);
            font-size: 110px;
        }

        .hero-image-tag {
            position: absolute;
            bottom: 25px;
            left: 25px;
            z-index: 3;
            padding: 12px 17px;
            background: #ffffff;
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .hero-image-tag i {
            margin-right: 7px;
        }

        .hero-carousel-controls {
            position: absolute;
            right: 25px;
            bottom: 25px;
            z-index: 5;
            display: flex;
            gap: 8px;
        }

        .hero-carousel-controls button {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: #ffffff;
            color: var(--black);
            font-size: 17px;
            transition: all 0.25s ease;
        }

        .hero-carousel-controls button:hover {
            background: var(--green);
            color: #ffffff;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 55px 45px;
            background: var(--light);
        }

        .hero-eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .hero-eyebrow span {
            width: 25px;
            height: 2px;
            background: var(--green);
        }

        .hero-content h1 {
            margin-bottom: 25px;
            color: var(--black);
            font-size: clamp(42px, 4.5vw, 65px);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -3px;
        }

        .hero-content h1 span {
            display: block;
            color: var(--green);
        }

        .hero-description {
            max-width: 390px;
            margin-bottom: 30px;
            color: var(--gray);
            font-size: 14px;
            line-height: 1.9;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            width: fit-content;
            padding: 15px 20px;
            background: var(--green);
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .hero-cta:hover {
            background: var(--green-dark);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .hero-cta i {
            font-size: 17px;
        }

        .hero-bottom {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 55px;
            color: #89918b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .hero-divider {
            width: 35px;
            height: 1px;
            background: var(--green);
        }

        /* SECTION HEADER */

        .section {
            padding: 35px 0 65px;
        }

        .section-label {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 13px;
        }

        /* SEARCH */

        .search-box {
            display: flex;
            width: 330px;
            max-width: 100%;
            border: 1px solid var(--border);
            border-radius: 7px;
            overflow: hidden;
        }

        .search-box input {
            border: none;
            outline: none;
            box-shadow: none;
            padding: 12px 14px;
            font-size: 12px;
        }

        .search-box button {
            background: var(--green);
            color: white;
            border: none;
            padding: 0 17px;
        }

        .search-box button:hover {
            background: var(--green-dark);
        }

        /* CATEGORY */

        .category-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        .category-link {
            border: 1px solid var(--border);
            padding: 10px 17px;
            border-radius: 30px;
            color: #555e58;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .category-link:hover,
        .category-link.active {
            background: var(--green);
            color: white;
            border-color: var(--green);
        }

        /* PRODUCT CARD */

        .product-card {
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
            background: white;
            transition: .25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,.07);
        }

        .product-image-wrap {
            position: relative;
            background: #f5f7f6;
            height: 230px;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .35s;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .stock-label {
            position: absolute;
            top: 12px;
            left: 12px;
            background: white;
            color: var(--green);
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
        }

        .stock-label.out {
            color: #b42318;
        }

        .product-info {
            padding: 17px;
        }

        .product-category {
            color: var(--green);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 700;
            margin: 9px 0 15px;
            min-height: 35px;
            line-height: 1.4;
        }

        .product-price {
            font-size: 17px;
            font-weight: 800;
            color: var(--black);
        }

        .view-btn {
            border: 1px solid var(--border);
            border-radius: 5px;
            padding: 8px 11px;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .view-btn:hover {
            background: var(--green);
            color: white;
            border-color: var(--green);
        }

        /* SERVICES */

        .service-section {
            background: var(--light);
            padding: 38px 0;
        }

        .service-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .service-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            color: var(--green);
            font-size: 20px;
        }

        .service-item h6 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .service-item p {
            font-size: 11px;
            color: var(--gray);
            margin: 0;
        }

        /* FOOTER */

        footer {
            padding: 45px 0 20px;
            border-top: 1px solid var(--border);
        }

        .footer-brand {
            font-size: 22px;
            font-weight: 800;
        }

        .footer-brand i,
        .footer-brand span {
            color: var(--green);
        }

        .footer-text {
            color: var(--gray);
            font-size: 12px;
            line-height: 1.8;
            max-width: 350px;
        }

        .footer-title {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .footer-link {
            display: block;
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 11px;
        }

        .footer-link:hover {
            color: var(--green);
        }

        .copyright {
            border-top: 1px solid var(--border);
            margin-top: 30px;
            padding-top: 20px;
            color: var(--gray);
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .hero-layout {
                grid-template-columns: 1fr;
            }

            .hero-visual {
                min-height: 350px;
            }

            .hero-main-image {
                height: 350px;
            }

            .hero-empty {
                height: 350px;
            }

            .hero-content {
                padding: 45px 35px;
            }

            .hero-content h1 {
                font-size: 48px;
            }

            .hero-bottom {
                margin-top: 35px;
            }
        }

        @media (max-width: 576px) {
            .hero-section {
                padding: 20px 0 40px;
            }

            .hero-layout {
                border-radius: 10px;
            }

            .hero-visual {
                min-height: 250px;
            }

            .hero-main-image {
                height: 250px;
            }

            .hero-empty {
                height: 250px;
            }

            .hero-content {
                padding: 35px 22px;
            }

            .hero-content h1 {
                font-size: 42px;
                letter-spacing: -2px;
            }

            .hero-description {
                font-size: 13px;
            }

            .hero-image-tag {
                left: 15px;
                bottom: 15px;
                font-size: 9px;
            }

            .hero-carousel-controls {
                right: 15px;
                bottom: 15px;
            }

            .product-image-wrap {
                height: 170px;
            }

            .product-info {
                padding: 12px;
            }

            .product-price {
                font-size: 14px;
            }

            .view-btn {
                padding: 7px 8px;
                font-size: 10px;
            }

            .section-title {
                font-size: 24px;
            }

            .search-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

{{-- NAVBAR --}}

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
                    <a class="nav-link" href="#products">
                        Shop
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#services">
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

                        <a href="{{ route('orders.index') }}" class="nav-link">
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


{{-- HERO SECTION --}}

<section class="hero-section">
    <div class="container">

        <div class="hero-layout">

            {{-- HERO IMAGE --}}

            <div class="hero-visual">

                @if($hasBanners)

                    <div id="bannerCarousel"
                         class="carousel slide"
                         data-bs-ride="carousel"
                         data-bs-interval="5000">

                        <div class="carousel-inner">

                            @foreach($banners as $key => $banner)

                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}"
                                     data-title="{{ $banner->title }}">

                                    <img
                                        src="{{ $imageUrl($banner->image) }}"
                                        class="hero-main-image"
                                        alt="{{ $banner->title }}"
                                    >

                                </div>

                            @endforeach

                        </div>

                        @if($banners->count() > 1)

                            <div class="hero-carousel-controls">

                                <button type="button"
                                    data-bs-target="#bannerCarousel"
                                    data-bs-slide="prev"
                                    aria-label="Previous banner">

                                    <i class="bi bi-arrow-left"></i>
                                </button>

                                <button type="button"
                                    data-bs-target="#bannerCarousel"
                                    data-bs-slide="next"
                                    aria-label="Next banner">

                                    <i class="bi bi-arrow-right"></i>
                                </button>

                            </div>

                        @endif

                    </div>

                @else

                    <div class="hero-empty">
                        <i class="bi bi-trophy"></i>
                    </div>

                @endif

                <div class="hero-image-tag">
                    <i class="bi bi-lightning-charge-fill"></i>
                    PLAY YOUR BEST GAME
                </div>

            </div>


            {{-- HERO CONTENT --}}

            <div class="hero-content">

                <div class="hero-eyebrow">
                    <span></span>
                    BADMINTON EQUIPMENT STORE
                </div>

                <h1 id="heroTitle">
                    <span id="heroTitleFirst">{{ $initialHeroTitle['first'] }}</span>
                    <span id="heroTitleSecond">{{ $initialHeroTitle['second'] }}</span>
                </h1>

                <p class="hero-description">
                    Everything you need to elevate your badminton game.
                    Explore quality rackets, shoes, shuttlecocks and
                    accessories made for every player.
                </p>

                <a href="#products" class="hero-cta">
                    <span>Explore Products</span>
                    <i class="bi bi-arrow-up-right"></i>
                </a>

                <div class="hero-bottom">
                    <div class="hero-divider"></div>
                    <span>GEAR UP. GET OUT. PLAY.</span>
                </div>

            </div>

        </div>

    </div>
</section>


{{-- PRODUCT SECTION --}}

<section class="section" id="products">
    <div class="container">

        <div class="row align-items-end g-3">

            <div class="col-md-7">

                <div class="section-label">
                    OUR COLLECTION
                </div>

                <h2 class="section-title">
                    Shop Equipment
                </h2>

                <p class="section-subtitle mb-0">
                    Find the right equipment for your game.
                </p>

            </div>

            <div class="col-md-5">

                <form action="{{ route('shop.index') }}"
                      method="GET"
                      class="search-box ms-md-auto">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search products..."
                        value="{{ request('search') }}"
                    >

                    @if(request('category'))
                        <input type="hidden"
                               name="category"
                               value="{{ request('category') }}">
                    @endif

                    <button type="submit" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>

                </form>

            </div>

        </div>


        {{-- CATEGORY FILTER --}}

        <div class="category-list">

            <a href="{{ route('shop.index', request()->except(['category', 'page'])) }}"
               class="category-link {{ !request('category') ? 'active' : '' }}">
                All Products
            </a>

            @foreach($categories as $category)

                <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                   class="category-link {{ request('category') == $category->id ? 'active' : '' }}">

                    {{ $category->name }}

                </a>

            @endforeach

        </div>


        {{-- PRODUCT COUNT --}}

        <div class="d-flex justify-content-between align-items-center mb-4">

            <span class="text-secondary small">
                Showing {{ $products->count() }}
                of {{ $products->total() }} products
            </span>

            @if($isFiltered)

                <a href="{{ route('shop.index') }}"
                   class="small text-success fw-semibold">

                    Clear Filters
                    <i class="bi bi-x-circle"></i>

                </a>

            @endif

        </div>


        {{-- PRODUCT GRID --}}

        <div class="row g-4">

            @forelse($products as $product)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="product-card">

                        <a href="{{ route('shop.show', $product->id) }}">

                            <div class="product-image-wrap">

                                <img
                                    src="{{ $imageUrl($product->image) }}"
                                    class="product-image"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >

                                @if($product->stock > 0)

                                    <span class="stock-label">
                                        IN STOCK
                                    </span>

                                @else

                                    <span class="stock-label out">
                                        OUT OF STOCK
                                    </span>

                                @endif

                            </div>

                        </a>


                        <div class="product-info">

                            <div class="product-category">
                                {{ $product->category->name ?? 'Equipment' }}
                            </div>

                            <h6 class="product-name">
                                {{ $product->name }}
                            </h6>

                            <div class="d-flex justify-content-between align-items-center gap-2">

                                <div class="product-price">
                                    ${{ number_format($product->price, 2) }}
                                </div>

                                <a href="{{ route('shop.show', $product->id) }}"
                                   class="view-btn">

                                    View
                                    <i class="bi bi-arrow-up-right"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center py-5">

                    <i class="bi bi-search display-4 text-secondary"></i>

                    <h5 class="mt-3 fw-bold">
                        No products found
                    </h5>

                    <p class="text-secondary">
                        Try searching with another keyword.
                    </p>

                    <a href="{{ route('shop.index') }}" class="btn btn-dark-custom">
                        View All Products
                    </a>

                </div>

            @endforelse

        </div>


        {{-- PAGINATION --}}

        @if($products->hasPages())

            <div class="d-flex justify-content-center mt-5">
                {{ $products->fragment('products')->links('pagination::bootstrap-5') }}
            </div>

        @endif

    </div>
</section>


{{-- SERVICES --}}

<section class="service-section" id="services">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">

                <div class="service-item">

                    <div class="service-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <div>
                        <h6>Reliable Delivery</h6>
                        <p>Convenient delivery to your door.</p>
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="service-item">

                    <div class="service-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>
                        <h6>Quality Equipment</h6>
                        <p>Selected badminton equipment.</p>
                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="service-item">

                    <div class="service-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>

                    <div>
                        <h6>Easy Payment</h6>
                        <p>Cash on Delivery and QR Payment.</p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>


{{-- FOOTER --}}

<footer>
    <div class="container">

        <div class="row g-4">

            <div class="col-md-5">

                <div class="footer-brand">
                    <i class="bi bi-bullseye"></i>
                    Badminton<span>.</span>
                </div>

                <p class="footer-text mt-3">
                    Your destination for quality badminton equipment.
                    Find your gear and take your game to the next level.
                </p>

            </div>


            <div class="col-6 col-md-3">

                <h6 class="footer-title">
                    Quick Links
                </h6>

                <a href="{{ route('home') }}" class="footer-link">
                    Home
                </a>

                <a href="#products" class="footer-link">
                    Shop
                </a>

                <a href="#services" class="footer-link">
                    Our Services
                </a>

            </div>


            <div class="col-6 col-md-4">

                <h6 class="footer-title">
                    Customer Support
                </h6>

                @auth

                    @if(auth()->user()->role === 'admin')

                        <a href="{{ route('admin.dashboard') }}" class="footer-link">
                            Admin Dashboard
                        </a>

                    @else

                        <a href="{{ route('orders.index') }}" class="footer-link">
                            My Orders
                        </a>

                        <a href="{{ route('profile.edit') }}" class="footer-link">
                            My Profile
                        </a>

                    @endif

                @else

                    <a href="{{ route('login') }}" class="footer-link">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="footer-link">
                        Create Account
                    </a>

                @endauth

            </div>

        </div>


        <div class="copyright text-center">
            © {{ date('Y') }} Badminton Shop. All rights reserved.
        </div>

    </div>
</footer>


{{-- JAVASCRIPT --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const bannerCarousel = document.getElementById('bannerCarousel');

        const firstTitle = document.getElementById('heroTitleFirst');
        const secondTitle = document.getElementById('heroTitleSecond');

        // Update Hero Title using active Banner title
        function updateHeroTitle() {

            if (!bannerCarousel || !firstTitle || !secondTitle) {
                return;
            }

            const activeBanner = bannerCarousel.querySelector('.carousel-item.active');

            if (!activeBanner) {
                return;
            }

            const title = activeBanner.dataset.title || '';

            const dotIndex = title.indexOf('.');

            if (dotIndex !== -1) {

                firstTitle.textContent = title.substring(0, dotIndex + 1);
                secondTitle.textContent = title.substring(dotIndex + 1).trim();

            } else {

                firstTitle.textContent = title;
                secondTitle.textContent = '';

            }
        }

        if (bannerCarousel) {

            // Show first banner title immediately
            updateHeroTitle();

            // Update title after each slide transition
            bannerCarousel.addEventListener('slid.bs.carousel', function () {
                updateHeroTitle();
            });

            // Initialize Bootstrap carousel
            new bootstrap.Carousel(bannerCarousel, {
                interval: 5000,
                ride: 'carousel',
                pause: 'hover',
                wrap: true
            });

        }

    });
</script>

</body>
</html>
