
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} | Badminton.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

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
            background: #fff;
            color: var(--dark);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        .navbar {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 17px 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: -1px;
        }

        .brand i {
            color: var(--green);
            margin-right: 5px;
        }

        .brand span {
            color: var(--green);
        }

        .navbar .nav-link {
            color: #505A54;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 12px !important;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--green);
        }

        .btn-dark-custom {
            background: var(--green);
            color: white;
            border: 1px solid var(--green);
            border-radius: 7px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-dark-custom:hover {
            background: var(--dark-green);
            border-color: var(--dark-green);
            color: white;
        }

        .btn-outline-custom {
            border: 1px solid var(--border);
            color: var(--dark);
            border-radius: 7px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-outline-custom:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .breadcrumb {
            font-size: 13px;
        }

        .breadcrumb a {
            color: var(--muted);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            color: var(--green);
        }

        .product-section {
            padding: 35px 0 65px;
        }

        .product-image-wrap {
            background: var(--light);
            border-radius: 14px;
            min-height: 440px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .product-image {
            width: 100%;
            height: 400px;
            object-fit: contain;
        }

        .no-image {
            width: 100%;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            background: var(--light);
            border-radius: 12px;
        }

        .category-label {
            display: inline-block;
            color: var(--green);
            background: #EAF3EE;
            padding: 7px 13px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .product-title {
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 800;
            letter-spacing: -1.2px;
            line-height: 1.2;
        }

        .sku {
            color: var(--muted);
            font-size: 13px;
        }

        .product-price {
            color: var(--green);
            font-size: 32px;
            font-weight: 800;
            margin: 22px 0;
        }

        .info-divider {
            border-color: var(--border);
            opacity: 1;
            margin: 22px 0;
        }

        .availability {
            font-size: 14px;
            font-weight: 600;
        }

        .stock-badge {
            color: var(--green);
            background: #EAF3EE;
            border-radius: 5px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .out-badge {
            color: #B42318;
            background: #FEECEB;
            border-radius: 5px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .description-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .description-text {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            white-space: pre-line;
        }

        .quantity-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .quantity-control {
            width: 150px;
        }

        .quantity-control .btn {
            border-color: var(--border);
            color: var(--dark);
            background: white;
        }

        .quantity-control .form-control {
            border-color: var(--border);
            font-weight: 700;
        }

        .quantity-control .form-control:focus {
            box-shadow: none;
            border-color: var(--green);
        }

        .related-section {
            padding: 45px 0 75px;
            background: var(--light);
        }

        .section-title {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .section-subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .related-card {
            height: 100%;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            transition: .2s ease;
        }

        .related-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,.06);
        }

        .related-image {
            width: 100%;
            height: 190px;
            object-fit: contain;
            padding: 15px;
            background: #fff;
        }

        .related-info {
            padding: 17px;
        }

        .related-category {
            font-size: 11px;
            color: var(--muted);
        }

        .related-name {
            font-size: 14px;
            font-weight: 700;
            min-height: 40px;
            margin-top: 8px;
        }

        .related-price {
            color: var(--green);
            font-size: 17px;
            font-weight: 800;
        }

        footer {
            background: white;
            border-top: 1px solid var(--border);
            padding: 25px 0;
        }

        footer small {
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 991px) {
            .navbar .navbar-nav {
                align-items: flex-start !important;
                padding-top: 15px;
            }
        }

        @media (max-width: 767px) {
            .product-image-wrap {
                min-height: 300px;
            }

            .product-image,
            .no-image {
                height: 300px;
            }

            .product-section {
                padding-top: 20px;
            }

            .product-price {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<!-- Homepage Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="brand" href="{{ route('home') }}">
            <i class="bi bi-bullseye"></i> Badminton<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('shop.index') }}">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop.index') }}#services">Our Services</a>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-custom">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-dark-custom">
                        Sign Up
                    </a>
                @else

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-custom">
                            <i class="bi bi-grid"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-custom">
                            <i class="bi bi-bag"></i> Cart
                        </a>

                        <a href="{{ route('orders.index') }}" class="nav-link">
                            My Orders
                        </a>

                        <a href="{{ route('profile.edit') }}" class="nav-link">
                            Profile
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-dark-custom">
                            Logout
                        </button>
                    </form>
                @endguest

            </div>
        </div>
    </div>
</nav>

<main class="product-section">
    <div class="container">

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('shop.index') }}">Shop</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $product->name }}
                </li>
            </ol>
        </nav>

        <!-- Product Details -->
        <div class="row g-5 align-items-start">

            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="product-image-wrap">

                    @if($product->image)
                        <img
                            src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . ltrim($product->image, '/')) }}"
                            alt="{{ $product->name }}"
                            class="product-image"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                        <div class="no-image" style="display:none;">
                            <div class="text-center">
                                <i class="bi bi-image fs-1"></i>
                                <p class="mb-0 mt-2">No Image Available</p>
                            </div>
                        </div>
                    @else
                        <div class="no-image">
                            <div class="text-center">
                                <i class="bi bi-image fs-1"></i>
                                <p class="mb-0 mt-2">No Image Available</p>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            <!-- Product Information -->
            <div class="col-lg-6">

                <span class="category-label">
                    {{ $product->category->name ?? 'Uncategorized' }}
                </span>

                <h1 class="product-title">
                    {{ $product->name }}
                </h1>

                <p class="sku mt-3">
                    <i class="bi bi-upc-scan me-1"></i>
                    SKU: {{ $product->sku ?? 'N/A' }}
                </p>

                <div class="product-price">
                    ${{ number_format($product->price, 2) }}
                </div>

                <hr class="info-divider">

                <!-- Availability -->
                <div class="availability mb-4">
                    Availability:

                    @if($product->stock > 0)
                        <span class="stock-badge ms-2">In Stock</span>
                        <span class="text-muted ms-2 fw-normal">
                            {{ $product->stock }} available
                        </span>
                    @else
                        <span class="out-badge ms-2">Out of Stock</span>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h5 class="description-title">Product Description</h5>

                    <p class="description-text">
                        {{ $product->description ?? 'No description available.' }}
                    </p>
                </div>

                <hr class="info-divider">

                <!-- Quantity -->
                <div class="mb-4">
                    <label class="quantity-label d-block">Quantity</label>

                    <div class="input-group quantity-control">
                        <button type="button" class="btn"
                                onclick="changeQuantity(-1)">
                            <i class="bi bi-dash"></i>
                        </button>

                        <input type="number"
                               id="quantity"
                               class="form-control text-center"
                               value="1"
                               min="1"
                               max="{{ max(1, $product->stock) }}"
                               readonly>

                        <button type="button" class="btn"
                                onclick="changeQuantity(1)">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>

                <!-- Add to Cart -->
                @if($product->stock > 0)

                    @auth
                        @if(auth()->user()->role === 'customer')

                            <form action="{{ route('cart.add', $product->id) }}"
                                  method="POST">
                                @csrf

                                <input type="hidden"
                                       name="quantity"
                                       id="cartQuantity"
                                       value="1">

                                <button type="submit" class="btn btn-dark-custom btn-lg px-4">
                                    <i class="bi bi-bag-plus me-2"></i>
                                    Add to Cart
                                </button>
                            </form>

                        @else
                            <button class="btn btn-outline-custom btn-lg" disabled>
                                Customer Account Required
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark-custom btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login to Add to Cart
                        </a>
                    @endauth

                @else
                    <button class="btn btn-outline-custom btn-lg" disabled>
                        Out of Stock
                    </button>
                @endif

                <a href="{{ route('shop.index') }}" class="btn btn-outline-custom btn-lg ms-1 mt-2">
                    <i class="bi bi-arrow-left me-2"></i>
                    Continue Shopping
                </a>

                <div class="mt-4 text-muted small">
                    <i class="bi bi-shield-check me-2"></i>
                    Quality badminton equipment for every player.
                </div>

            </div>
        </div>

    </div>
</main>

<!-- Related Products -->
@if($relatedProducts->count() > 0)
<section class="related-section">
    <div class="container">

        <div class="mb-4">
            <h2 class="section-title">Related Products</h2>
            <p class="section-subtitle">
                You may also like these products.
            </p>
        </div>

        <div class="row g-4">

            @foreach($relatedProducts as $related)
                <div class="col-6 col-md-4 col-lg-3">

                    <div class="related-card">

                        @if($related->image)
                            <img
                                src="{{ \Illuminate\Support\Str::startsWith($related->image, ['http://', 'https://']) ? $related->image : asset('storage/' . ltrim($related->image, '/')) }}"
                                class="related-image"
                                alt="{{ $related->name }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                            <div class="related-image align-items-center justify-content-center text-muted"
                                 style="display:none;">
                                No Image
                            </div>
                        @else
                            <div class="related-image d-flex align-items-center justify-content-center text-muted">
                                No Image
                            </div>
                        @endif

                        <div class="related-info">

                            <small class="related-category">
                                {{ $related->category->name ?? 'Uncategorized' }}
                            </small>

                            <h6 class="related-name">
                                {{ $related->name }}
                            </h6>

                            <div class="related-price mb-3">
                                ${{ number_format($related->price, 2) }}
                            </div>

                            <a href="{{ route('shop.show', $related->id) }}"
                               class="btn btn-outline-custom w-100">
                                View Details
                                <i class="bi bi-arrow-right ms-1"></i>
                            </a>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
</section>
@endif

<!-- Footer -->
<footer>
    <div class="container text-center">
        <small>
            © {{ date('Y') }} Badminton. All rights reserved.
        </small>
    </div>
</footer>

<script>
function changeQuantity(amount) {
    const quantity = document.getElementById('quantity');

    const min = parseInt(quantity.min);
    const max = parseInt(quantity.max);

    let value = parseInt(quantity.value);

    value += amount;

    if (value < min) value = min;
    if (value > max) value = max;

    quantity.value = value;

    const cartQuantity = document.getElementById('cartQuantity');

    if (cartQuantity) {
        cartQuantity.value = value;
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
