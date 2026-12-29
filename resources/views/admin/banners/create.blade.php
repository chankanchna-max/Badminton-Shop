<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Banner | Badminton Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #176B50;
            --green-dark: #104B39;
            --bg: #F4F7F5;
            --text: #202522;
            --muted: #7A8580;
            --border: #E8ECE9;
        }

        * {
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text);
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
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
            color: var(--text);
            text-decoration: none;
            display: block;
            margin: 0 10px 38px;
        }

        .brand i {
            color: var(--green);
        }

        .sidebar-label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 0 12px 12px;
        }

        .sidebar .nav-link {
            color: #68736D;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .nav-link i {
            font-size: 17px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #EAF3EF;
            color: var(--green);
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .main-content {
            margin-left: 250px;
            padding: 38px 42px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
        }

        .card-heading {
            padding: 22px 25px;
            border-bottom: 1px solid var(--border);
        }

        .card-heading h5 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-body-custom {
            padding: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 13px;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
        }

        .form-text {
            color: var(--muted);
            font-size: 11px;
        }

        .btn-green {
            background: var(--green);
            color: #fff;
            border: 1px solid var(--green);
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: #fff;
        }

        .btn-light-custom {
            background: #fff;
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-light-custom:hover {
            background: #F4F7F5;
            color: var(--text);
        }

        .image-upload {
            border: 1px dashed #C9D5CE;
            background: #FAFCFB;
            border-radius: 10px;
            padding: 22px;
        }

        .upload-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #EAF3EF;
            color: var(--green);
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 12px;
        }

        #preview {
            max-width: 100%;
            max-height: 210px;
            object-fit: contain;
            border-radius: 8px;
            border: 1px solid var(--border);
            margin-top: 16px;
        }

        .alert {
            border: none;
            border-radius: 9px;
            font-size: 13px;
        }

        .required {
            color: #D64545;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin: 0 0 18px;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 4px;
            }

            .sidebar-bottom {
                position: static;
                margin-top: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 25px 18px;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 23px;
            }

            .card-body-custom {
                padding: 20px;
            }

            .sidebar nav {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="bi bi-bullseye"></i>
        Badminton<span style="color:var(--green)">.</span>
    </a>

    <div class="sidebar-label">MAIN MENU</div>

    <nav class="nav flex-column">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}" class="nav-link">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="{{ route('admin.products.index') }}" class="nav-link">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('admin.orders.index') }}" class="nav-link">
            <i class="bi bi-receipt"></i> Orders
        </a>

        <a href="{{ route('admin.stock.index') }}" class="nav-link">
            <i class="bi bi-boxes"></i> Stock Management
        </a>

        <a href="{{ route('admin.banners.index') }}" class="nav-link active">
            <i class="bi bi-images"></i> Banner Management
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}" class="nav-link">
            <i class="bi bi-house"></i> Back to Home
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

</aside>

<main class="main-content">

    <div class="mb-4">
        <a href="{{ route('admin.banners.index') }}"
           class="btn-light-custom d-inline-flex align-items-center gap-2 mb-3">
            <i class="bi bi-arrow-left"></i> Back to Banners
        </a>

        <h2 class="page-title mb-1">Create New Banner</h2>
        <p class="page-subtitle mb-0">
            Add a promotional banner to your homepage.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            @if($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-bold mb-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        Please check the following errors:
                    </div>

                    <ul class="mb-0 ps-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="content-card">

                <div class="card-heading">
                    <h5>Banner Information</h5>
                    <small class="text-muted">
                        Enter the details below to create a new banner.
                    </small>
                </div>

                <div class="card-body-custom">

                    <form action="{{ route('admin.banners.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <div class="mb-4">
                            <label class="form-label">
                                Banner Title <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}"
                                   placeholder="Enter banner title"
                                   required>

                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Banner Image <span class="required">*</span>
                            </label>

                            <div class="image-upload">

                                <div class="upload-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>

                                <div class="fw-semibold small mb-1">
                                    Upload banner image
                                </div>

                                <p class="text-muted small mb-3">
                                    Choose a clear image for your homepage banner.
                                </p>

                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept="image/png,image/jpeg,image/webp"
                                       required>

                                <div class="form-text mt-2">
                                    JPG, JPEG, PNG or WEBP. Maximum 2MB.
                                </div>

                                @error('image')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror

                                <div class="mt-2">
                                    <img id="preview"
                                         src="#"
                                         alt="Banner Preview"
                                         style="display:none;">
                                </div>

                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Banner Status <span class="required">*</span>
                            </label>

                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror"
                                    required>

                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <div class="form-text mt-2">
                                Active banners can be displayed on the homepage.
                            </div>
                        </div>

                        <hr style="border-color:var(--border)">

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn-green flex-fill">
                                <i class="bi bi-check-lg me-1"></i> Save Banner
                            </button>

                            <a href="{{ route('admin.banners.index') }}"
                               class="btn-light-custom text-center">
                                Cancel
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</main>

<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.src = '#';
            preview.style.display = 'none';
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
