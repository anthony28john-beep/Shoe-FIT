<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3efe7; /* dirty white / khaki theme */
            font-family: "Inter", sans-serif;
        }

        /* NAVBAR */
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

        .navbar-custom .nav-link:hover {
            background: #e0d8ca;
            border-radius: 10px;
        }

        .navbar-custom .dropdown-menu {
            border-radius: 12px;
        }

        /* HERO BANNER */
        .hero-banner {
            background: url('/images/banner-shoes1.png') center/cover no-repeat;
            height: 260px;
            border-radius: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            padding-left: 40px;
            color: black;
        }

        .hero-banner h2 {
            color: white;
            font-size: 38px;
            font-weight: 800;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }

        /* FEATURE CARDS */
        .feature-card {
            background-color: #fff;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: 0.2s ease-in-out;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }

        /* CATEGORY ICONS */
        .category {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: 0.2s ease;
        }

        .category:hover {
            background: #e9e2d6;
            transform: translateY(-4px);
        }

        .category i {
            font-size: 30px;
            color: #1a2a44;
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

        <!-- CENTER NAV -->
        <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="/dashboard">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="/cart">Cart</a></li>
            <li class="nav-item"><a class="nav-link" href="/orders">Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
        </ul>

        <!-- RIGHT PROFILE DROPDOWN -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle fw-semibold" href="#" id="profileMenu" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user"></i> {{ $user->fullname }}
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

<!-- MAIN CONTENT -->
<div class="container py-4">

    <!-- HERO BANNER -->
    <div class="hero-banner mb-4">
        <div>
            <h2>Step Into Comfort & Style</h2>
            <p class="fs-5">Find the perfect shoes made just for you.</p>
        </div>
    </div>

    <!-- FEATURE SHORTCUTS -->
    <h4 class="fw-bold mb-3">Quick Access</h4>
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <a href="/products" class="text-decoration-none text-dark">
                <div class="feature-card">
                    <i class="fa-solid fa-box-open fa-2x mb-3"></i>
                    <h5>Browse Products</h5>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="/cart" class="text-decoration-none text-dark">
                <div class="feature-card">
                    <i class="fa-solid fa-shopping-cart fa-2x mb-3"></i>
                    <h5>Your Cart</h5>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="/orders" class="text-decoration-none text-dark">
                <div class="feature-card">
                    <i class="fa-solid fa-truck fa-2x mb-3"></i>
                    <h5>Track Orders</h5>
                </div>
            </a>
        </div>
    </div>

    <!-- CATEGORIES -->
    <h4 class="fw-bold mb-3">Categories</h4>
    <div class="row g-3 mb-5">

        <div class="col-6 col-md-3">
            <a href="/products?category=mens" class="text-decoration-none text-dark">
                <div class="category">
                    <i class="fa-solid fa-person"></i>
                    <p class="mt-2 fw-semibold">Men's Shoes</p>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="/products?category=womens" class="text-decoration-none text-dark">
                <div class="category">
                    <i class="fa-solid fa-person-dress"></i>
                    <p class="mt-2 fw-semibold">Women's Shoes</p>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="/products?category=sneakers" class="text-decoration-none text-dark">
                <div class="category">
                    <i class="fa-solid fa-shoe-prints"></i>
                    <p class="mt-2 fw-semibold">Sneakers</p>
                </div>
            </a>
        </div>

        <div class="col-6 col-md-3">
            <a href="/products?category=sandals" class="text-decoration-none text-dark">
                <div class="category">
                    <i class="fa-solid fa-person-walking"></i>
                    <p class="mt-2 fw-semibold">Sandals</p>
                </div>
            </a>
        </div>

    </div>

</div>

<footer>
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
