<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Total Sales - Admin Dashboard | ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1;
            font-family: "Inter", sans-serif;
        }

        /* Navbar styling - copied from dashboard */
        .admin-navbar {
            background: #faf7f1;
            border-bottom: 1px solid #e8e1d6;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .navbar-nav .nav-link {
            font-weight: 600;
            padding: 8px 18px !important;
            border-radius: 10px;
            transition: 0.25s ease;
            color: #2a2a2a !important;
        }

        .navbar-nav .nav-link:hover {
            background: #d8c9a6;
            color: #1a2a44 !important;
        }

        .navbar-brand img {
            height: 55px !important;
            transition: 0.25s ease;
        }
        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        /* Main Admin Card */
        .admin-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
            border: 1px solid #e8e1d6;
        }

        .admin-card h2 {
            color: #1a2a44;
        }

        /* Stat Boxes */
        .stat-box {
            background: #ffffff;
            padding: 20px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            text-align: center;
            border: 1px solid #e8e1d6;
            transition: 0.25s ease;
        }

        .stat-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 26px rgba(0,0,0,0.08);
        }

        .stat-icon {
            background: #d8c9a6;
            padding: 15px;
            border-radius: 14px;
            font-size: 26px;
            color: #1a2a44;
            margin-bottom: 12px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
        }

        footer {
            background-color: #1a2a44;
            color: white;
            padding: 18px 0;
            text-align: center;
            margin-top: 50px;
            letter-spacing: .5px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg admin-navbar">
    <div class="container">

        <a class="navbar-brand fw-bold d-flex align-items-center" href="/admin/dashboard">
            <img src="/images/ShoeFIT.png" class="me-2">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">

            <ul class="navbar-nav mx-auto">

                <li class="nav-item mx-2">
                    <a href="/admin/products" class="nav-link">Products</a>
                </li>

                <li class="nav-item mx-2">
                    <a href="/admin/orders" class="nav-link">Orders</a>
                </li>

                <li class="nav-item mx-2">
                    <a href="/admin/users" class="nav-link">User Management</a>
                </li>

                <li class="nav-item mx-2">
                    <a href="/admin/sales" class="nav-link">Total Sales</a>
                </li>

                <li class="nav-item mx-2">
                    <a href="/admin/feedback" class="nav-link">Feedback</a>
                </li>

            </ul>

            <div class="dropdown">
                <button class="btn btn-light border rounded-circle dropdown-toggle shadow-sm"
                        style="width:48px; height:48px;" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">

                    @php
    $admin = Auth::user();
@endphp

<li class="px-3 py-2 text-center">
    <strong>{{ $admin->fullname ?? $admin->name ?? 'Admin' }}</strong><br>
    <small class="text-muted">{{ $admin->email ?? 'admin@example.com' }}</small>
</li>


                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item" href="/admin/profile">
                            <i class="fa-solid fa-user-gear me-2"></i> Edit Profile
                        </a>
                    </li>

                    <li>
                        <form action="/logout" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container py-5">

    <div class="admin-card">

        <h2 class="fw-bold mb-4"><i class="fa-solid fa-chart-line me-2"></i>Total Sales</h2>

        <!-- STATS BOXES -->
        <div class="row mb-4">

            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fa-solid fa-peso-sign"></i></div>
                    <h4>₱{{ number_format($totalSales, 2) }}</h4>
                    <p class="text-muted mb-0">Total Revenue</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fa-solid fa-box-open"></i></div>
                    <h4>₱{{ number_format($totalProductsValue, 2) }}</h4>
                    <p class="text-muted mb-0">Total Product Value</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <h4>{{ $totalCompletedOrders }}</h4>
                    <p class="text-muted mb-0">Orders Completed</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fa-solid fa-calendar-day"></i></div>
                    <h4>₱{{ number_format($todaySales, 2) }}</h4>
                    <p class="text-muted mb-0">Today's Revenue</p>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fa-solid fa-calendar"></i></div>
                    <h4>₱{{ number_format($monthSales, 2) }}</h4>
                    <p class="text-muted mb-0">This Month</p>
                </div>
            </div>

        </div>

        <!-- SALES TABLE -->
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
                </thead>

                <tbody>
                @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user->fullname ?? 'Unknown' }}</td>
                        <td>₱{{ number_format($order->total, 2) }}</td>
                        <td>{{ $order->status }}</td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>

<footer>
    © {{ date('Y') }} ShoeFIT — Admin Panel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
