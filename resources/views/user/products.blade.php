<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3efe7;
            font-family: "Inter", sans-serif;
        }

        /* NAVBAR (FROM DASHBOARD) */
        .navbar-custom {
            background-color: #f1ece3;
            border-bottom: 1px solid #d0c7b9;
            padding: 12px 20px;
        }

        .navbar-brand img {
            height: 60px;
        }

        .navbar-custom .nav-link {
            color: #1a2a44 !important;
            font-weight: 600;
            padding: 8px 15px;
        }

        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
            background: #e0d8ca;
            border-radius: 10px;
        }

        .navbar-custom .dropdown-menu {
            border-radius: 12px;
        }

        /* ✨ ENHANCED PRODUCT CARD */
        .product-card {
            background: linear-gradient(135deg, #ffffff, #f7f4ee);
            border-radius: 22px;
            padding: 20px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.10);
            transition: 0.25s ease-in-out;
            overflow: hidden;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.18);
        }

        /* IMAGE */
        .product-img-container {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            transition: 0.35s ease-in-out;
        }

        .product-card:hover .product-img {
            transform: scale(1.08);
        }

        /* STOCK BADGE */
        .stock-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 10px;
            font-weight: 700;
        }

        /* BUTTONS */
        .btn-primary {
            background-color: #1a2a44;
            border: none;
        }

        .btn-primary:hover {
            background-color: #27395a;
        }

        .btn-outline-primary {
            border-radius: 10px;
            border-width: 2px;
            color: #1a2a44;
            border-color: #1a2a44;
        }

        .btn-outline-primary:hover {
            background-color: #1a2a44;
            color: white;
        }

        .product-name {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .price-tag {
            font-size: 1.4rem;
            color: #198754;
            font-weight: 700;
        }

        #floatingMessage {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 15px 25px;
    background: #198754;
    color: white;
    border-radius: 10px;
    z-index: 9999;
    animation: fadeInOut 3s ease forwards;
    font-weight: 600;
}

@keyframes fadeInOut {
    0% { opacity: 0; transform: translateY(-20px); }
    10% { opacity: 1; transform: translateY(0); }
    90% { opacity: 1; }
    100% { opacity: 0; transform: translateY(-20px); }
}
footer {
            background-color: #1a2a44;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 50px;
        }

    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <a class="navbar-brand" href="/dashboard">
        <img src="/images/ShoeFIT.png" alt="ShoeFIT Logo">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

        <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="/dashboard">Home</a></li>
            <li class="nav-item"><a class="nav-link active" href="/products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="/cart">Cart</a></li>
            <li class="nav-item"><a class="nav-link" href="/orders">Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
        </ul>

        <!-- USER DROPDOWN -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle fw-semibold" href="#" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user"></i> {{ $user->fullname ?? $user->name ?? 'User' }}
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
</nav>

<!-- PAGE TITLE -->
<div class="container mt-4">
    <h2 class="fw-bold mb-4 text-center">Available Products</h2>

    <div class="row g-4">

        @forelse ($products as $product)
        <div class="col-md-4">
            <div class="product-card {{ $product->stock <= 0 ? 'opacity-50' : '' }}">

                <!-- IMAGE -->
                <div class="product-img-container mb-3">
                    <img src="{{ asset('storage/' . $product->image) }}" class="product-img" alt="Product">

                    @if ($product->stock <= 0)
                    <span class="badge bg-danger stock-badge">OUT OF STOCK</span>
                    @endif
                </div>

                <!-- NAME + CATEGORY -->
                <h5 class="product-name">{{ $product->name }}</h5>
                <p class="text-muted mb-1">Category: {{ $product->category }}</p>

                <!-- PRICE -->
                <p class="price-tag">₱{{ number_format($product->price, 2) }}</p>

                <!-- BUTTONS -->
                <div class="d-flex justify-content-between">

                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-eye"></i> View
                    </a>

                    @if ($product->stock <= 0)
                    <button class="btn btn-secondary btn-sm" disabled>
                        <i class="fas fa-ban"></i> Out of Stock
                    </button>
                    @else
                    <form action="/cart/add/{{ $product->id }}" method="POST">
                        @csrf
                        <button class="btn btn-primary btn-sm">
                            <i class="fas fa-cart-plus"></i> Add
                        </button>
                    </form>
                    @endif

                </div>

            </div>
        </div>

        @empty
        <h4 class="text-center text-muted">No products available.</h4>
        @endforelse

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@if(session('success'))
<div id="floatingMessage" class="alert alert-success shadow-lg">
    {{ session('success') }}
</div>
@endif

<footer>
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>

</body>

</html>
