<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Badminton Sports Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="/">🏸 Badminton Shop</a>

    <div class="ms-auto d-flex gap-2">
        @guest
            <a href="{{ route('login') }}" class="btn btn-outline-light">
                Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-warning">
                Register
            </a>
        @else
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-warning">
                    Admin Dashboard
                </a>
            @else
                <a href="{{ route('customer.dashboard') }}"
                   class="btn btn-warning">
                    My Account
                </a>
            @endif
        @endguest
    </div>
</nav>

<div class="container text-center py-5">
    <h1 class="display-4 fw-bold">
        Badminton Sports Equipment
    </h1>

    <p class="lead text-muted">
        Everything You Need for Your Badminton Game.
    </p>

    <a href="{{ route('register') }}" class="btn btn-dark btn-lg">
        Join Us
    </a>
</div>

</body>
</html>
