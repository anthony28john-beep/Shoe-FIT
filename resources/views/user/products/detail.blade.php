<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f5f2;
            font-family: "Inter", sans-serif;
        }

        .navbar {
            background-color: #1a2a44 !important;
        }

        .navbar a {
            color: white !important;
            font-weight: 500;
        }

        .product-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn-primary {
            background-color: #1a2a44;
            border: none;
        }

        .btn-primary:hover {
            background-color: #27395a;
        }

        .back-btn {
            font-size: 16px;
            margin-bottom: 20px;
            display: inline-block;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">ShoeFIT</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="/dashboard">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="/products">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="/cart">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="/orders">Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold" href="#" data-bs-toggle="dropdown">
                        {{ $user->fullname ?? $user->name ?? 'User' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/profile">Profile</a></li>
                        <li>
                            <form action="/logout" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>


<!-- PRODUCT DETAILS -->
<div class="container mt-4">

    <a href="/products" class="back-btn text-decoration-none text-dark">
        <i class="fa-solid fa-arrow-left"></i> Back to Products
    </a>

    <div class="row g-4">
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $product->image) }}" class="product-img" alt="Product Image">
        </div>

        <div class="col-md-6">
            <h2 class="fw-bold">{{ $product->name }}</h2>

            <p class="text-muted mb-2">Category: {{ $product->category }}</p>

            <p class="fw-bold fs-3 text-success">
                ₱{{ number_format($product->price, 2) }}
            </p>

            <p class="text-secondary">{{ $product->description }}</p>

            <form action="/cart/add/{{ $product->id }}" method="POST">
                @csrf
                <button class="btn btn-primary btn-lg mt-3">
                    <i class="fa-solid fa-cart-plus"></i> Add to Cart
                </button>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
