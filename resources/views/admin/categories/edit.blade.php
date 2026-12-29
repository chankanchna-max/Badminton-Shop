<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category | Badminton Admin</title>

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
            background: var(--light);
            color: var(--dark);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
        }

        .sidebar {
            background: #fff;
            border-right: 1px solid var(--border);
            min-height: 100vh;
            padding: 28px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: -1px;
            display: block;
            margin: 0 5px 35px;
        }

        .brand i,
        .brand span {
            color: var(--green);
        }

        .sidebar-label {
            color: #A0A9A3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar a.menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #68736C;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 7px;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar a.menu-link i {
            font-size: 17px;
        }

        .sidebar a.menu-link:hover,
        .sidebar a.menu-link.active {
            background: #EAF3EE;
            color: var(--green);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .admin-profile {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 12px;
            margin-bottom: 15px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #DDECE3;
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .admin-name {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-role {
            color: var(--muted);
            font-size: 10px;
        }

        .logout-btn {
            background: #FFF1F0;
            color: #C0392B;
            border: 0;
            border-radius: 7px;
            width: 100%;
            padding: 11px;
            font-size: 13px;
            font-weight: 600;
            text-align: left;
        }

        .logout-btn:hover {
            background: #FDE3E1;
        }

        .main-content {
            padding: 35px;
        }

        .page-title {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 28px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 12px 13px;
            font-size: 13px;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .image-box {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 170px;
        }

        .image-box img {
            max-width: 100%;
            max-height: 190px;
            object-fit: contain;
            border-radius: 7px;
        }

        .no-image {
            color: var(--muted);
            font-size: 12px;
            text-align: center;
        }

        .no-image i {
            display: block;
            font-size: 30px;
            margin-bottom: 8px;
            color: #A0AAA4;
        }

        .image-note {
            font-size: 11px;
            color: var(--muted);
        }

        .btn-save {
            background: var(--green);
            color: white;
            border: 1px solid var(--green);
            border-radius: 7px;
            padding: 11px 19px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: var(--dark-green);
            border-color: var(--dark-green);
            color: white;
        }

        .btn-cancel {
            background: white;
            color: var(--dark);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 11px 19px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-cancel:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .required {
            color: #D14343;
        }

        .main-footer {
            color: var(--muted);
            font-size: 11px;
            padding-top: 25px;
            text-align: center;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                height: auto;
                min-height: auto;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .sidebar a.menu-link {
                margin-bottom: 0;
                padding: 10px;
                font-size: 12px;
            }

            .sidebar-bottom {
                margin-top: 20px;
            }

            .main-content {
                padding: 25px 18px;
            }
        }

        @media (max-width: 575px) {
            .main-content {
                padding: 22px 13px;
            }

            .content-card {
                padding: 19px;
            }

            .page-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row g-0">

        <!-- Sidebar -->
        <aside class="col-lg-2 sidebar">

            <a href="{{ route('admin.dashboard') }}" class="brand">
                <i class="bi bi-bullseye"></i> Badminton<span>.</span>
            </a>

            <div class="sidebar-label">Main Menu</div>

            <nav class="sidebar-menu">

                <a href="{{ route('admin.dashboard') }}" class="menu-link">
                    <i class="bi bi-grid"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}" class="menu-link active">
                    <i class="bi bi-tags"></i>
                    Categories
                </a>

                <a href="{{ route('admin.products.index') }}" class="menu-link">
                    <i class="bi bi-box-seam"></i>
                    Products
                </a>

                <a href="{{ route('admin.orders.index') }}" class="menu-link">
                    <i class="bi bi-receipt"></i>
                    Orders
                </a>

                <a href="{{ route('admin.stock.index') }}" class="menu-link">
                    <i class="bi bi-boxes"></i>
                    Stock Management
                </a>

                <a href="{{ route('admin.banners.index') }}" class="menu-link">
                    <i class="bi bi-images"></i>
                    Banner Management
                </a>

            </nav>

            <div class="sidebar-bottom">

                <div class="admin-profile d-flex align-items-center gap-2">
                    <div class="admin-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="overflow-hidden">
                        <div class="admin-name text-truncate">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="admin-role">Administrator</div>
                    </div>
                </div>

                <a href="{{ route('home') }}" class="menu-link">
                    <i class="bi bi-house"></i>
                    Back to Home
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="bi bi-box-arrow-right me-2"></i>
                        Logout
                    </button>
                </form>

            </div>

        </aside>

        <!-- Main Content -->
        <main class="col-lg-10 main-content">

            <!-- Header -->
            <div class="mb-4">

                <div class="d-flex align-items-center gap-2 mb-2">
                    <a href="{{ route('admin.categories.index') }}"
                       class="text-decoration-none text-muted small">
                        Categories
                    </a>

                    <i class="bi bi-chevron-right text-muted small"></i>

                    <span class="small" style="color: var(--green);">
                        Edit
                    </span>
                </div>

                <h1 class="page-title mb-1">Edit Category</h1>

                <p class="page-subtitle mb-0">
                    Update category information and image.
                </p>

            </div>

            <!-- Validation Errors -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small">
                    <strong>Please check the following errors:</strong>

                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Edit Form -->
            <div class="content-card">

                <div class="mb-4">
                    <h5 class="section-title mb-1">Category Information</h5>
                    <p class="section-description mb-0">
                        Edit the details of this category.
                    </p>
                </div>

                <form action="{{ route('admin.categories.update', $category->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <!-- Category Details -->
                        <div class="col-md-8">

                            <div class="mb-4">
                                <label class="form-label">
                                    Category Name <span class="required">*</span>
                                </label>

                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $category->name) }}"
                                       placeholder="Enter category name"
                                       required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Description</label>

                                <textarea name="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="5"
                                          placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>

                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <!-- Image Management -->
                        <div class="col-md-4">

                            <div class="mb-3">
                                <label class="form-label">Current Image</label>

                                <div class="image-box">

                                    @if($category->image)

                                        <img
                                            src="{{ \Illuminate\Support\Str::startsWith($category->image, ['http://', 'https://'])
                                                ? $category->image
                                                : asset('storage/' . ltrim($category->image, '/')) }}"
                                            alt="{{ $category->name }}"
                                            id="currentImage"
                                            onerror="this.style.display='none'; document.getElementById('currentImageFallback').classList.remove('d-none');">

                                        <div id="currentImageFallback" class="no-image d-none">
                                            <i class="bi bi-image"></i>
                                            Image unavailable
                                        </div>

                                    @else

                                        <div class="no-image">
                                            <i class="bi bi-image"></i>
                                            No image uploaded
                                        </div>

                                    @endif

                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Change Image</label>

                                <input type="file"
                                       name="image"
                                       id="image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept="image/*">

                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="image-note d-block mt-2">
                                    Choose a new image only if you want to replace the current one.
                                </small>
                            </div>

                            <!-- New Image Preview -->
                            <div id="previewContainer" class="image-box d-none mt-3">
                                <img id="preview" src="" alt="New Image Preview">
                            </div>

                        </div>

                    </div>

                    <hr class="my-4" style="border-color: var(--border);">

                    <!-- Buttons -->
                    <div class="d-flex flex-wrap gap-2">

                        <button type="submit" class="btn-save">
                            <i class="bi bi-check2-circle me-1"></i>
                            Update Category
                        </button>

                        <a href="{{ route('admin.categories.index') }}"
                           class="btn-cancel">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

            <div class="main-footer">
                © {{ date('Y') }} Badminton. All rights reserved.
            </div>

        </main>

    </div>
</div>

<script>
document.getElementById('image').addEventListener('change', function(event) {

    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('previewContainer');

    if (file) {
        preview.src = URL.createObjectURL(file);
        previewContainer.classList.remove('d-none');
    } else {
        preview.src = '';
        previewContainer.classList.add('d-none');
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
