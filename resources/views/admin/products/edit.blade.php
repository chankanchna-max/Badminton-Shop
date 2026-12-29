<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Badminton Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #176B50;
            --green-dark: #104B39;
            --bg: #F4F7F5;
            --text: #202522;
            --muted: #7B8580;
            --border: #E8ECE9;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Archivo', 'Kantumruy Pro', sans-serif;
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
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 800;
            color: var(--text);
            text-decoration: none;
            padding: 0 10px;
            margin-bottom: 42px;
        }

        .brand i { color: var(--green); font-size: 25px; }
        .brand span { color: var(--green); }

        .menu-label {
            color: #A0A8A3;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 9px;
            color: #68736D;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .side-link i { font-size: 17px; }

        .side-link:hover,
        .side-link.active {
            background: #EAF3EE;
            color: var(--green);
        }

        .side-link.active { font-weight: 700; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid var(--border);
            padding-top: 18px;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
            min-height: 100vh;
        }

        .page-title {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.7px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(20, 50, 35, .025);
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #39433D;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 13px;
            color: var(--text);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(23,107,80,.08);
        }

        textarea.form-control { resize: vertical; }

        .required { color: #D65B4B; }

        .btn-green {
            background: var(--green);
            color: #fff;
            border: 1px solid var(--green);
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: #fff;
        }

        .btn-light-custom {
            background: #fff;
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            padding: 10px 17px;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-light-custom:hover {
            background: #F5F7F5;
            color: var(--green);
        }

        .form-section {
            border-bottom: 1px solid var(--border);
            padding-bottom: 23px;
            margin-bottom: 23px;
        }

        .image-upload {
            border: 1px dashed #CAD5CE;
            border-radius: 10px;
            padding: 20px;
            background: #FAFCFA;
        }

        .image-preview {
            width: 170px;
            height: 150px;
            object-fit: contain;
            border-radius: 9px;
            border: 1px solid var(--border);
            background: #F5F7F5;
            padding: 5px;
        }

        .upload-hint {
            font-size: 11px;
            color: var(--muted);
            margin-top: 8px;
        }

        .current-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .no-image {
            width: 170px;
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F5F7F5;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--muted);
            font-size: 12px;
        }

        .alert { border-radius: 9px; font-size: 13px; }

        .footer-text {
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .brand { margin-bottom: 18px; }

            .sidebar-menu {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }

            .menu-label { margin-top: 10px; }
            .sidebar-bottom { margin-top: 12px; }

            .main-content {
                margin-left: 0;
                padding: 22px 15px;
            }
        }

        @media (max-width: 576px) {
            .page-title { font-size: 23px; }
            .content-card { padding: 18px; }
            .sidebar-menu { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<aside class="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="brand">
        <i class="bi bi-bullseye"></i>
        Badminton<span>.</span>
    </a>

    <div class="menu-label">MAIN MENU</div>

    <nav class="sidebar-menu">

        <a href="{{ route('admin.dashboard') }}" class="side-link">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="{{ route('admin.categories.index') }}" class="side-link">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="{{ route('admin.products.index') }}" class="side-link active">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('admin.orders.index') }}" class="side-link">
            <i class="bi bi-receipt"></i> Orders
        </a>

        <a href="{{ route('admin.stock.index') }}" class="side-link">
            <i class="bi bi-boxes"></i> Stock Management
        </a>

        <a href="{{ route('admin.banners.index') }}" class="side-link">
            <i class="bi bi-images"></i> Banner Management
        </a>

    </nav>

    <div class="sidebar-bottom">

        <a href="{{ route('home') }}" class="side-link">
            <i class="bi bi-house"></i> Back to Home
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="side-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>

    </div>

</aside>

<!-- Main Content -->
<main class="main-content">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h1 class="page-title mb-1">Edit Product</h1>
            <p class="page-subtitle mb-0">
                Update your product information and inventory.
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="btn btn-light-custom">
            <i class="bi bi-arrow-left me-1"></i> Back to Products
        </a>

    </div>

    <!-- Validation Errors -->
    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle me-1"></i>
                Please check the following errors:
            </div>

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="content-card">

        <div class="mb-4">
            <h5 class="section-title mb-1">Product Information</h5>
            <p class="footer-text mb-0">
                Update the product details below.
            </p>
        </div>

        <form action="{{ route('admin.products.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="form-section">

                <h6 class="section-title mb-3">
                    <i class="bi bi-info-circle me-2" style="color:var(--green);"></i>
                    Basic Information
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Product Name <span class="required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $product->name) }}"
                               placeholder="Enter product name"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">SKU</label>

                        <input type="text"
                               name="sku"
                               class="form-control @error('sku') is-invalid @enderror"
                               value="{{ old('sku', $product->sku) }}"
                               placeholder="Enter product SKU">

                        @error('sku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Category <span class="required">*</span>
                        </label>

                        <select name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required>

                            <option value="">Select a category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">Description</label>

                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Write product description...">{{ old('description', $product->description) }}</textarea>

                    </div>

                </div>

            </div>

            <!-- Price and Stock -->
            <div class="form-section">

                <h6 class="section-title mb-3">
                    <i class="bi bi-currency-dollar me-2" style="color:var(--green);"></i>
                    Price & Inventory
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Price ($) <span class="required">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light border"
                                  style="font-size:13px;">$</span>

                            <input type="number"
                                   step="0.01"
                                   min="0"
                                   name="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $product->price) }}"
                                   placeholder="0.00"
                                   required>
                        </div>

                        @error('price')
                            <div class="text-danger mt-1" style="font-size:12px;">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Stock Quantity <span class="required">*</span>
                        </label>

                        <input type="number"
                               min="0"
                               name="stock"
                               class="form-control @error('stock') is-invalid @enderror"
                               value="{{ old('stock', $product->stock) }}"
                               placeholder="Enter stock quantity"
                               required>

                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

            </div>

            <!-- Product Image -->
            <div class="form-section">

                <h6 class="section-title mb-3">
                    <i class="bi bi-image me-2" style="color:var(--green);"></i>
                    Product Image
                </h6>

                <div class="image-upload">

                    <label class="form-label">Current Image</label>

                    <div class="mb-4">

                        @if($product->image)

                            <img id="preview"
                                 src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset('storage/' . ltrim($product->image, '/')) }}"
                                 alt="{{ $product->name }}"
                                 class="image-preview">

                            <div id="noImage" class="no-image d-none">
                                No Image
                            </div>

                        @else

                            <img id="preview"
                                 src="#"
                                 alt="Product Preview"
                                 class="image-preview d-none">

                            <div id="noImage" class="no-image">
                                <i class="bi bi-image me-2"></i> No Image
                            </div>

                        @endif

                    </div>

                    <label class="form-label">Choose New Image</label>

                    <input type="file"
                           name="image"
                           id="imageInput"
                           class="form-control @error('image') is-invalid @enderror"
                           accept="image/*">

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <p class="upload-hint">
                        <i class="bi bi-info-circle me-1"></i>
                        Leave this field empty to keep the current image.
                    </p>

                </div>

            </div>

            <!-- Status -->
            <div class="form-section">

                <h6 class="section-title mb-3">
                    <i class="bi bi-toggle-on me-2" style="color:var(--green);"></i>
                    Product Status
                </h6>

                <div class="row">

                    <div class="col-md-6 mb-2">

                        <label class="form-label">
                            Status <span class="required">*</span>
                        </label>

                        <select name="status" class="form-select" required>

                            <option value="1"
                                {{ old('status', $product->status) == 1 ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('status', $product->status) == 0 ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-2 flex-wrap">

                <a href="{{ route('admin.products.index') }}"
                   class="btn btn-light-custom">
                    Cancel
                </a>

                <button type="submit" class="btn btn-green">
                    <i class="bi bi-check-lg me-1"></i>
                    Update Product
                </button>

            </div>

        </form>

    </div>

    <div class="text-center mt-4 footer-text">
        © {{ date('Y') }} Badminton Shop. All rights reserved.
    </div>

</main>

<script>
document.getElementById('imageInput').addEventListener('change', function(event) {

    const file = event.target.files[0];
    const preview = document.getElementById('preview');
    const noImage = document.getElementById('noImage');

    if (file) {

        if (!file.type.startsWith('image/')) {
            this.value = '';
            alert('Please select a valid image file.');
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');

        if (noImage) {
            noImage.classList.add('d-none');
        }

    }

});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
