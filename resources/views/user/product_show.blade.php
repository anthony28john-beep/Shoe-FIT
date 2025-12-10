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
            background-color: #f3efe7;
            font-family: "Inter", sans-serif;
        }

        /* NAVBAR (MATCHED FROM PRODUCTS PAGE) */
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

        /* PRODUCT IMAGE */
        .product-img-large {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 22px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            transition: 0.3s ease;
        }

        .product-img-large:hover {
            transform: scale(1.03);
        }

        /* STOCK BADGE */
        .stock-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 8px 16px;
            font-size: 15px;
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

        /* DESCRIPTION BOX */
        .desc-box {
            background: linear-gradient(135deg, #ffffff, #f7f4ee);
            border-radius: 20px;
            padding: 25px;
            border: 1px solid #e0dcd4;
            box-shadow: 0 6px 18px rgba(0,0,0,0.07);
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


<!-- PRODUCT DETAILS -->
<div class="container mt-5">

    <div class="row">

        <!-- IMAGE -->
        <div class="col-md-6">
            <div class="position-relative">
                <img src="{{ asset('storage/' . $product->image) }}" class="product-img-large" alt="Product">

                @if ($product->stock <= 0)
                    <span class="badge bg-danger stock-badge">OUT OF STOCK</span>
                @endif
            </div>
        </div>

        <!-- INFO -->
        <div class="col-md-6">

            <h2 class="fw-bold">{{ $product->name }}</h2>
            <p class="text-muted mb-1">Category: {{ $product->category }}</p>

            <h3 class="text-success fw-bold mt-3">
                ₱{{ number_format($product->price, 2) }}
            </h3>

            <!-- DESCRIPTION -->
            <div class="desc-box mt-4">
                <h5 class="fw-bold mb-2">Description</h5>
                <p class="mb-0">{{ $product->description }}</p>
            </div>

            <p class="mt-4">
                <strong>Stock:</strong>
                @if ($product->stock > 0)
                    <span class="text-success">{{ $product->stock }} available</span>
                @else
                    <span class="text-danger">Out of Stock</span>
                @endif
            </p>

            <div class="mt-4">
                @if ($product->stock <= 0)
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="fas fa-ban"></i> Out of Stock
                    </button>
                @else
                    <form action="/cart/add/{{ $product->id }}" method="POST">
                        @csrf
                        <button class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<footer>
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>
</body>
</html>
