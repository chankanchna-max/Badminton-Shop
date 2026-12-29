<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Badminton.</title>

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

        .register-wrapper {
            min-height: calc(100vh - 75px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 570px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 35px 38px;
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
            margin: 0 auto 18px;
        }

        .register-title {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .register-subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.1);
        }

        textarea.form-control {
            min-height: 85px;
            resize: vertical;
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

        .section-label {
            font-size: 11px;
            color: var(--green);
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        @media (max-width: 575px) {
            .register-card {
                padding: 28px 20px;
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

<!-- Register -->
<main class="register-wrapper">

    <div class="register-card">

        <div class="text-center mb-4">
            <div class="logo-icon">
                <i class="bi bi-person-plus"></i>
            </div>

            <h1 class="register-title">Create Your Account</h1>

            <p class="register-subtitle mb-0">
                Join Badminton Sports Shop and start shopping.
            </p>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="alert alert-danger small">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf

            <!-- Personal Information -->
            <div class="section-label">
                Personal Information
            </div>

            <div class="mb-3">
                <label class="form-label">Full Name <span class="text-danger">*</span></label>

                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name"
                       required>

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="example@email.com"
                               required>

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>

                        <input type="text"
                               name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}"
                               placeholder="Enter phone number">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>

                <textarea name="address"
                          class="form-control @error('address') is-invalid @enderror"
                          placeholder="Enter your address">{{ old('address') }}</textarea>

                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Select Role <span class="text-danger">*</span></label>

                <select name="role"
                        class="form-select @error('role') is-invalid @enderror"
                        required>

                    <option value="">Choose your account type</option>

                    <option value="customer"
                        {{ old('role') == 'customer' ? 'selected' : '' }}>
                        Customer
                    </option>

                    <option value="admin"
                        {{ old('role') == 'admin' ? 'selected' : '' }}>
                        Admin
                    </option>

                </select>

                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr style="border-color: var(--border);">

            <!-- Security Information -->
            <div class="section-label mt-4">
                Account Security
            </div>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>

                        <div class="input-group">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Create password"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('password', 'passwordIcon')">
                                <i class="bi bi-eye" id="passwordIcon"></i>
                            </button>
                        </div>

                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Confirm Password <span class="text-danger">*</span></label>

                        <div class="input-group">
                            <input type="password"
                                   name="password_confirmation"
                                   id="passwordConfirmation"
                                   class="form-control"
                                   placeholder="Confirm password"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('passwordConfirmation', 'confirmIcon')">
                                <i class="bi bi-eye" id="confirmIcon"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <button type="submit" class="btn btn-dark-custom w-100 mt-3">
                Create Account
                <i class="bi bi-arrow-right ms-2"></i>
            </button>

        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-0">
                Already have an account?
                <a href="{{ route('login') }}" class="register-link">
                    Login
                </a>
            </p>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Home
            </a>
        </div>

    </div>

</main>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
