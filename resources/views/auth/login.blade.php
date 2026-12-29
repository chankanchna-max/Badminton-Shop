<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Badminton.</title>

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
            min-height: 100vh;
            background: var(--light);
            color: var(--dark);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        .navbar {
            background: white;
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

        .brand i,
        .brand span {
            color: var(--green);
        }

        .btn-dark-custom {
            background: var(--green);
            color: white;
            border: 1px solid var(--green);
            border-radius: 7px;
            padding: 11px 18px;
            font-size: 14px;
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

        .login-wrapper {
            min-height: calc(100vh - 75px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 38px;
            box-shadow: 0 8px 30px rgba(0,0,0,.035);
        }

        .logo-icon {
            width: 55px;
            height: 55px;
            background: #EAF3EE;
            color: var(--green);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin: 0 auto 20px;
        }

        .login-title {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .login-subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 12px 13px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.1);
        }

        .form-check-label {
            color: var(--muted);
            font-size: 13px;
        }

        .form-check-input:checked {
            background-color: var(--green);
            border-color: var(--green);
        }

        .register-link {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            color: var(--dark-green);
            text-decoration: underline;
        }

        .back-link {
            color: var(--muted);
            font-size: 13px;
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--green);
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">
            <i class="bi bi-bullseye"></i> Badminton<span>.</span>
        </a>

        <a href="{{ route('home') }}" class="btn btn-outline-custom">
            <i class="bi bi-house me-1"></i> Home
        </a>
    </div>
</nav>

<!-- Login -->
<main class="login-wrapper">

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="logo-icon">
                <i class="bi bi-bullseye"></i>
            </div>

            <h1 class="login-title">Welcome Back</h1>

            <p class="login-subtitle mb-0">
                Login to your Badminton account.
            </p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show small">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="alert alert-danger small">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="Enter your email"
                       required
                       autofocus>

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <div class="input-group">
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Enter your password"
                           required>

                    <button class="btn btn-outline-secondary"
                            type="button"
                            onclick="togglePassword()">
                        <i class="bi bi-eye" id="passwordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox"
                           name="remember"
                           value="1"
                           class="form-check-input"
                           id="remember">

                    <label class="form-check-label" for="remember">
                        Remember Me
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-dark-custom w-100">
                Login
                <i class="bi bi-arrow-right ms-2"></i>
            </button>

        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-0">
                Don't have an account?
                <a href="{{ route('register') }}" class="register-link">
                    Sign Up
                </a>
            </p>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Home
            </a>
        </div>

    </div>

</main>

<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('passwordIcon');

    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
