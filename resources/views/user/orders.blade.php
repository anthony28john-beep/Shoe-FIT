<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3efe7;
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

        /* PAGE TITLE */
        .page-title {
            font-size: 36px;
            font-weight: 800;
            color: #1a2a44;
        }

        /* CARD WRAPPER */
        .orders-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            border: 1px solid #e4dbcb;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        table thead th {
            background: #1a2a44;
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
        }

        table tbody tr {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        table tbody td {
            padding: 16px;
            vertical-align: middle;
            font-size: 15px;
        }

        /* BUTTONS */
        .btn-view {
            background: #1a2a44;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
        }
        .btn-view:hover { background: #152236; }

        .btn-feedback {
            background: #28a745;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
        }
        .btn-feedback:hover { background: #1c7c33; }

        .btn-cancel {
            background: #dc3545;
            color: white;
            padding: 6px 14px;
            border-radius: 10px;
        }
        .btn-cancel:hover { background: #b02a37; }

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
            <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="/cart">Cart</a></li>
            <li class="nav-item"><a class="nav-link active" href="/orders">Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
        </ul>

        <!-- Profile -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">

            
                <a class="nav-link dropdown-toggle fw-semibold" href="#" id="profileMenu" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user"></i> {{  Auth::user()->fullname }}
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

    <h2 class="page-title mb-4">📦 My Orders</h2>

    <div class="orders-card">

        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>₱{{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->created_at->format('Y-m-d') }}</td>

                    <td>

                        <!-- View Order -->
                        <a href="/orders/{{ $order->id }}" class="btn btn-view">
                            View
                        </a>

                        <!-- Leave Feedback -->
                        @if($order->status === 'Completed')
                            <a href="/feedback/create/{{ $order->id }}" class="btn btn-feedback">
                                Feedback
                            </a>
                        @endif

                        <!-- Cancel Order -->
                        @if(in_array($order->status, ['Pending','Processing','To Ship','Placed','Paid']))
                            <form action="/orders/{{ $order->id }}/cancel" method="POST" style="display:inline-block;">
                                @csrf
                                <button class="btn btn-cancel"
                                        onclick="return confirm('Cancel this order?');">
                                    Cancel
                                </button>
                            </form>
                        @endif

                    </td>
                </tr>
            @endforeach
            </tbody>

        </table>

    </div>
</div>

<footer>
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
