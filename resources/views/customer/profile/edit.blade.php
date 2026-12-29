
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Badminton Shop</title>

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

        /* ================= PROFILE PAGE ================= */

        .profile-section {
            max-width: 1100px;
            margin: 55px auto 75px;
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

        /* ================= PROFILE CARD ================= */

        .profile-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
        }

        .profile-sidebar {
            background: var(--light);
            padding: 40px 25px;
            height: 100%;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--green);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 38px;
            font-weight: 800;
            margin: 0 auto 20px;
            border: 5px solid white;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .06);
        }

        .profile-sidebar h5 {
            font-size: 17px;
            font-weight: 800;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .profile-email {
            text-align: center;
            color: var(--gray);
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .sidebar-line {
            border-color: var(--border);
            margin: 28px 0;
        }

        .sidebar-info {
            font-size: 12px;
            color: #535d56;
            margin-bottom: 20px;
            overflow-wrap: anywhere;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .sidebar-info i {
            color: var(--green);
            font-size: 16px;
        }

        .account-label {
            display: inline-block;
            background: #e2f0e9;
            color: var(--green);
            border-radius: 30px;
            padding: 7px 13px;
            font-size: 10px;
            font-weight: 700;
        }

        /* ================= FORM ================= */

        .profile-form {
            padding: 35px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .section-description {
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 25px;
            line-height: 1.7;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 13px;
            color: var(--black);
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23, 107, 80, .08);
        }

        .input-group .form-control {
            border-radius: 7px 0 0 7px;
        }

        .input-group .btn {
            border-radius: 0 7px 7px 0;
        }

        textarea.form-control {
            resize: vertical;
        }

        .btn-save {
            background: var(--green);
            color: white;
            border: 1px solid var(--green);
            padding: 12px 22px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-save:hover {
            background: var(--green-dark);
            color: white;
            transform: translateY(-2px);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            color: var(--black);
            border: 1px solid var(--border);
            padding: 11px 17px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: var(--light);
            color: var(--green);
        }

        .alert {
            font-size: 13px;
            border-radius: 7px;
        }

        .form-divider {
            border-color: var(--border);
            margin: 35px 0;
        }

        /* ================= PASSWORD ================= */

        .password-heading-icon {
            color: var(--green);
            font-size: 19px;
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

        @media (max-width: 767px) {
            .profile-section {
                margin: 30px 12px 50px;
            }

            .profile-sidebar {
                padding: 30px 20px;
            }

            .profile-form {
                padding: 25px 20px;
            }

            .page-title {
                font-size: 27px;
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

                            <a href="{{ route('orders.index') }}" class="nav-link">
                                My Orders
                            </a>

                            <a href="{{ route('profile.edit') }}" class="nav-link active">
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


    <!-- ================= PROFILE SECTION ================= -->

    <div class="container profile-section">

        <!-- Heading -->

        <div class="mb-4">

            <div class="page-label">
                YOUR ACCOUNT
            </div>

            <h1 class="page-title">
                My Profile
            </h1>

            <p class="page-description mb-0">
                Manage your personal information and account security.
            </p>

        </div>


        <div class="profile-card">

            <div class="row g-0">

                <!-- Profile Sidebar -->

                <div class="col-md-4">

                    <div class="profile-sidebar">

                        <div class="avatar">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <h5>
                            {{ $user->name }}
                        </h5>

                        <p class="profile-email mb-3">
                            {{ $user->email }}
                        </p>

                        <div class="text-center">
                            <span class="account-label">
                                <i class="bi bi-person-check me-1"></i>
                                CUSTOMER ACCOUNT
                            </span>
                        </div>

                        <hr class="sidebar-line">

                        <div class="sidebar-info">
                            <i class="bi bi-person"></i>
                            <span>Customer Account</span>
                        </div>

                        <div class="sidebar-info">
                            <i class="bi bi-envelope"></i>
                            <span>{{ $user->email }}</span>
                        </div>

                        <div class="sidebar-info">
                            <i class="bi bi-telephone"></i>
                            <span>{{ $user->phone ?: 'No phone number' }}</span>
                        </div>

                        <div class="sidebar-info">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ $user->address ?: 'No address provided' }}</span>
                        </div>

                        <hr class="sidebar-line">

                        <div class="text-center">
                            <small class="text-secondary">
                                Welcome to Badminton Shop
                            </small>
                        </div>

                    </div>

                </div>


                <!-- Profile Forms -->

                <div class="col-md-8">

                    <div class="profile-form">

                        <!-- Personal Information -->

                        <h5 class="section-title">
                            Personal Information
                        </h5>

                        <p class="section-description">
                            Update your account information below.
                        </p>


                        @if(session('success'))

                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ session('success') }}
                            </div>

                        @endif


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


                        <form action="{{ route('profile.update') }}" method="POST">

                            @csrf
                            @method('PUT')

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Full Name
                                    </label>

                                    <input type="text"
                                        name="name"
                                        class="form-control"
                                        value="{{ old('name', $user->name) }}"
                                        placeholder="Enter your name"
                                        required>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Email Address
                                    </label>

                                    <input type="email"
                                        name="email"
                                        class="form-control"
                                        value="{{ old('email', $user->email) }}"
                                        placeholder="Enter your email"
                                        required>

                                </div>


                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Phone Number
                                    </label>

                                    <input type="text"
                                        name="phone"
                                        class="form-control"
                                        value="{{ old('phone', $user->phone) }}"
                                        placeholder="Enter your phone">

                                </div>


                                <div class="col-12 mb-4">

                                    <label class="form-label">
                                        Address
                                    </label>

                                    <textarea name="address"
                                        class="form-control"
                                        rows="4"
                                        placeholder="Enter your address">{{ old('address', $user->address) }}</textarea>

                                </div>

                            </div>


                            <div class="d-flex flex-wrap justify-content-between gap-3">

                                <a href="{{ route('home') }}" class="btn-back">
                                    <i class="bi bi-arrow-left"></i>
                                    Back to Home
                                </a>

                                <button type="submit" class="btn-save">
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Save Changes
                                </button>

                            </div>

                        </form>


                        <!-- Change Password -->

                        <hr class="form-divider">


                        <h5 class="section-title">
                            <i class="bi bi-shield-lock password-heading-icon me-2"></i>
                            Change Password
                        </h5>

                        <p class="section-description">
                            Keep your account secure by updating your password.
                        </p>


                        @if(session('password_success'))

                            <div class="alert alert-success">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ session('password_success') }}
                            </div>

                        @endif


                        @if($errors->has('current_password') || $errors->has('password'))

                            <div class="alert alert-danger">

                                <ul class="mb-0">

                                    @foreach($errors->get('current_password') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                    @foreach($errors->get('password') as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach

                                </ul>

                            </div>

                        @endif


                        <form action="{{ route('profile.password.update') }}" method="POST">

                            @csrf
                            @method('PUT')


                            <!-- Current Password -->

                            <div class="mb-3">

                                <label class="form-label">
                                    Current Password
                                </label>

                                <div class="input-group">

                                    <input type="password"
                                        name="current_password"
                                        id="current_password"
                                        class="form-control"
                                        placeholder="Enter current password"
                                        required>

                                    <button class="btn btn-outline-secondary"
                                        type="button"
                                        onclick="togglePassword('current_password', this)">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>


                            <!-- New Password -->

                            <div class="mb-3">

                                <label class="form-label">
                                    New Password
                                </label>

                                <div class="input-group">

                                    <input type="password"
                                        name="password"
                                        id="password"
                                        class="form-control"
                                        placeholder="Minimum 8 characters"
                                        required>

                                    <button class="btn btn-outline-secondary"
                                        type="button"
                                        onclick="togglePassword('password', this)">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>


                            <!-- Confirm Password -->

                            <div class="mb-4">

                                <label class="form-label">
                                    Confirm New Password
                                </label>

                                <div class="input-group">

                                    <input type="password"
                                        name="password_confirmation"
                                        id="password_confirmation"
                                        class="form-control"
                                        placeholder="Confirm new password"
                                        required>

                                    <button class="btn btn-outline-secondary"
                                        type="button"
                                        onclick="togglePassword('password_confirmation', this)">

                                        <i class="bi bi-eye"></i>

                                    </button>

                                </div>

                            </div>


                            <button type="submit" class="btn-save">
                                <i class="bi bi-shield-check me-1"></i>
                                Update Password
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================= FOOTER ================= -->

    <footer>

        <div class="container text-center">

            <p class="copyright mb-0">
                © {{ date('Y') }} Badminton Shop. All rights reserved.
            </p>

        </div>

    </footer>


    <!-- JavaScript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === 'password') {

                input.type = 'text';

                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');

            } else {

                input.type = 'password';

                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');

            }
        }
    </script>

</body>
</html>
