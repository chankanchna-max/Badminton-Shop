<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard | Badminton.</title>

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

        .nav-link {
            color: #505A54;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 12px !important;
        }

        .nav-link:hover,
        .nav-link.active {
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

        .dashboard {
            padding: 55px 0 80px;
        }

        .welcome-label {
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .welcome-title {
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 800;
            letter-spacing: -1.2px;
            margin-top: 10px;
        }

        .welcome-description {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .welcome-card {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 32px;
            margin-top: 30px;
        }

        .welcome-icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: #E1EFE8;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 20px;
        }

        .welcome-card h4 {
            font-size: 21px;
            font-weight: 700;
        }

        .welcome-card p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        .section-title {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .quick-card {
            height: 100%;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 23px;
            text-decoration: none;
            color: var(--dark);
            display: block;
            transition: .2s ease;
        }

        .quick-card:hover {
            border-color: var(--green);
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(0,0,0,.05);
            color: var(--dark);
        }

        .quick-icon {
            width: 45px;
            height: 45px;
            border-radius: 9px;
            background: var(--light);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 18px;
        }

        .quick-card h6 {
            font-weight: 700;
            font-size: 15px;
            margin-bottom: 7px;
        }

        .quick-card p {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 15px;
        }

        .quick-arrow {
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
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

            .navbar .d-flex {
                padding-top: 10px;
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
                    <a class="nav-link" href="{{ route('shop.index') }}">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop.index') }}#services">Our Services</a>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="{{ route('cart.index') }}" class="btn btn-outline-custom">
                    <i class="bi bi-bag"></i> Cart
                </a>

                <a href="{{ route('orders.index') }}" class="nav-link">
                    My Orders
                </a>

                <a href="{{ route('profile.edit') }}" class="nav-link">
                    Profile
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-dark-custom">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Dashboard -->
<main class="dashboard">
    <div class="container">

        <div>
            <span class="welcome-label">Customer Dashboard</span>

            <h1 class="welcome-title">
                Welcome back, {{ auth()->user()->name }}!
            </h1>

            <p class="welcome-description">
                Manage your account and explore your badminton equipment.
            </p>
        </div>

        <!-- Welcome Card -->
        <div class="welcome-card">
            <div class="welcome-icon">
                <i class="bi bi-person-check"></i>
            </div>

            <h4>Welcome to Badminton.</h4>

            <p>
                Thank you for being part of our badminton community.
                Find your favorite equipment and enjoy your shopping experience.
            </p>

            <a href="{{ route('shop.index') }}" class="btn btn-dark-custom mt-4">
                Explore Products
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>

        <!-- Quick Links -->
        <section class="mt-5">

            <h2 class="section-title mb-4">Quick Access</h2>

            <div class="row g-4">

                <div class="col-6 col-lg-3">
                    <a href="{{ route('shop.index') }}" class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-shop"></i>
                        </div>

                        <h6>Shop Products</h6>
                        <p>Explore badminton equipment.</p>

                        <span class="quick-arrow">
                            Browse Shop <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ route('cart.index') }}" class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-bag"></i>
                        </div>

                        <h6>My Cart</h6>
                        <p>Review your selected products.</p>

                        <span class="quick-arrow">
                            View Cart <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ route('orders.index') }}" class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>

                        <h6>My Orders</h6>
                        <p>Check your order history.</p>

                        <span class="quick-arrow">
                            View Orders <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

                <div class="col-6 col-lg-3">
                    <a href="{{ route('profile.edit') }}" class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-person"></i>
                        </div>

                        <h6>My Profile</h6>
                        <p>Update your personal information.</p>

                        <span class="quick-arrow">
                            Edit Profile <i class="bi bi-arrow-right"></i>
                        </span>
                    </a>
                </div>

            </div>
        </section>

    </div>
</main>

<!-- Footer -->
<footer>
    <div class="container text-center">
        <small>
            © {{ date('Y') }} Badminton. All rights reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
