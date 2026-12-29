<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock In / Out | Badminton Shop</title>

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
            color: #39433D;
            margin-bottom: 8px;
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
            padding: 11px 17px;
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
            padding: 10px 16px;
            font-size: 13px;
        }

        .btn-light-custom:hover {
            background: #F5F7F5;
            color: var(--green);
        }

        .stock-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #F2F7F3;
            border: 1px solid #E1EDE4;
            border-radius: 8px;
            padding: 11px 13px;
            margin-top: 10px;
            color: var(--green);
            font-size: 12px;
            font-weight: 600;
        }

        .stock-info i { font-size: 16px; }

        .movement-card {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 12px;
            background: #fff;
        }

        .movement-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 19px;
        }

        .movement-in {
            background: #EAF4EE;
            color: var(--green);
        }

        .movement-out {
            background: #FCEFED;
            color: #C65B48;
        }

        .movement-text strong {
            display: block;
            font-size: 13px;
        }

        .movement-text small {
            color: var(--muted);
            font-size: 11px;
        }

        .alert {
            border-radius: 9px;
            font-size: 13px;
        }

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

        <a href="{{ route('admin.products.index') }}" class="side-link">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="{{ route('admin.orders.index') }}" class="side-link">
            <i class="bi bi-receipt"></i> Orders
        </a>

        <a href="{{ route('admin.stock.index') }}" class="side-link active">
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
            <h1 class="page-title mb-1">Stock In / Out</h1>
            <p class="page-subtitle mb-0">
                Record product inventory movements.
            </p>
        </div>

        <a href="{{ route('admin.stock.index') }}" class="btn btn-light-custom">
            <i class="bi bi-arrow-left me-1"></i> Back to Stock
        </a>

    </div>

    <div class="row justify-content-center">

        <div class="col-xl-8 col-lg-9">

            <div class="content-card">

                <div class="mb-4">
                    <h5 class="section-title mb-1">
                        <i class="bi bi-boxes me-2" style="color:var(--green);"></i>
                        Stock Movement Information
                    </h5>

                    <p class="footer-text mb-0">
                        Select a product and record stock quantity changes.
                    </p>
                </div>

                <!-- Validation Errors -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        <div class="fw-bold mb-2">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            Please check the following:
                        </div>

                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.stock.store') }}" method="POST">
                    @csrf

                    <!-- Product -->
                    <div class="mb-4">

                        <label class="form-label">
                            Select Product <span class="required">*</span>
                        </label>

                        <select name="product_id"
                                id="product_id"
                                class="form-select @error('product_id') is-invalid @enderror"
                                required>

                            <option value="">Choose a product</option>

                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-stock="{{ $product->stock }}"
                                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (Stock: {{ $product->stock }})
                                </option>
                            @endforeach

                        </select>

                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="stock-info">
                            <i class="bi bi-box-seam"></i>
                            <span id="currentStock">Current Stock: -</span>
                        </div>

                    </div>

                    <!-- Movement Type -->
                    <div class="mb-4">

                        <label class="form-label">
                            Movement Type <span class="required">*</span>
                        </label>

                        <select name="type"
                                id="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required>

                            <option value="">Select movement type</option>

                            <option value="in" {{ old('type') === 'in' ? 'selected' : '' }}>
                                Stock In (+)
                            </option>

                            <option value="out" {{ old('type') === 'out' ? 'selected' : '' }}>
                                Stock Out (-)
                            </option>

                        </select>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <!-- Movement Preview -->
                    <div class="row g-3 mb-4">

                        <div class="col-md-6">
                            <div class="movement-card">
                                <div class="movement-icon movement-in">
                                    <i class="bi bi-arrow-down-left"></i>
                                </div>

                                <div class="movement-text">
                                    <strong>Stock In</strong>
                                    <small>Add products to inventory.</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="movement-card">
                                <div class="movement-icon movement-out">
                                    <i class="bi bi-arrow-up-right"></i>
                                </div>

                                <div class="movement-text">
                                    <strong>Stock Out</strong>
                                    <small>Remove products from inventory.</small>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Quantity -->
                    <div class="mb-4">

                        <label class="form-label">
                            Quantity <span class="required">*</span>
                        </label>

                        <input type="number"
                               name="quantity"
                               class="form-control @error('quantity') is-invalid @enderror"
                               min="1"
                               value="{{ old('quantity') }}"
                               placeholder="Enter quantity"
                               required>

                        @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <!-- Note -->
                    <div class="mb-4">

                        <label class="form-label">Note (Optional)</label>

                        <textarea name="note"
                                  class="form-control @error('note') is-invalid @enderror"
                                  rows="3"
                                  placeholder="Enter reason or description...">{{ old('note') }}</textarea>

                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-2 flex-wrap pt-3 border-top">

                        <button type="submit" class="btn btn-green flex-fill">
                            <i class="bi bi-check-lg me-1"></i>
                            Save Stock Movement
                        </button>

                        <a href="{{ route('admin.stock.index') }}"
                           class="btn btn-light-custom">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="text-center mt-4 footer-text">
        © {{ date('Y') }} Badminton Shop. All rights reserved.
    </div>

</main>

<script>
    const productSelect = document.getElementById('product_id');
    const currentStock = document.getElementById('currentStock');

    function showCurrentStock() {
        const selected = productSelect.options[productSelect.selectedIndex];

        if (selected && selected.value !== '') {
            currentStock.textContent =
                'Current Stock: ' + selected.dataset.stock;
        } else {
            currentStock.textContent = 'Current Stock: -';
        }
    }

    productSelect.addEventListener('change', showCurrentStock);

    showCurrentStock();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
