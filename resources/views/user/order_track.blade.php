<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order - ShoeFIT</title>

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

        /* ORDER CONTAINER */
        .order-box {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.10);
            margin-bottom: 25px;
        }

        .item-box {
            border-radius: 15px;
            padding: 18px;
            background: #faf7f1;
            border: 1px solid #e2dccc;
            margin-bottom: 15px;
        }

        .back-btn {
            background: #1a2a44;
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
        }

        .back-btn:hover {
            background: #0f1a2d;
        }
        footer {
            background-color: #1a2a44;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 50px;
        }
    </style>

    @php
        use Illuminate\Support\Facades\Auth;
    @endphp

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

        <!-- PROFILE DROPDOWN -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle fw-semibold" href="#" id="profileMenu" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user"></i> {{ Auth::user()->fullname }}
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
<div class="container py-5">

    <div class="order-box">

        <h2 class="fw-bold mb-3">Order #{{ $order->order_number }}</h2>

        <div class="mb-4 p-3 rounded" style="background:#f1ece3;">
            <p class="mb-1"><strong>Status:</strong> {{ $order->status }}</p>
            <p class="mb-1"><strong>Total Price:</strong> ₱{{ number_format($order->total, 2) }}</p>
            <p class="mb-0"><strong>Date Ordered:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
        </div>

        <h4 class="fw-bold mb-3">Items</h4>

        @foreach($order->items as $item)
            <div class="item-box">
                <p class="fw-bold mb-1">{{ $item->name }}</p>
                <p class="mb-1">Quantity: {{ $item->quantity }}</p>
                <p class="mb-0">Price: ₱{{ number_format($item->price, 2) }}</p>
            </div>
        @endforeach

        <div class="mt-4">
            <a href="{{ route('user.orders') }}" class="back-btn">
                ← Back to Orders
            </a>
        </div>

    </div>

</div>

<footer class="text-center py-3" style="background:#1a2a44; color:white;">
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
