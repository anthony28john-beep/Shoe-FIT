<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders List - ShoeFIT Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1; /* dirty white */
            font-family: "Inter", sans-serif;
        }

        /* Navbar styling */
        .admin-navbar {
            background: #faf7f1; /* lighter dirty white */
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
            background: #d8c9a6; /* khaki */
            color: #1a2a44 !important;
        }

        .navbar-brand img {
            height: 55px !important;
            transition: 0.25s;
        }
        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        /* Card wrapper */
        .admin-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
            border: 1px solid #e8e1d6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background: #d8c9a6;
        }

        th {
            padding: 12px;
            color: #1a1a1a;
            font-weight: 600;
        }

        td {
            padding: 12px;
            background: #faf9f4;
            border-bottom: 1px solid #ebe4d8;
        }

        tr:hover td {
            background: #f1ede4;
        }

        /* Edit Button */
        .btn-edit {
            background: #b8a780;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.2s;
        }
        .btn-edit:hover {
            background: #9e926d;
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

<!-- MAIN CONTENT -->
<div class="container my-5">

    <div class="admin-card">

        <h3 class="mb-3" style="color:#1a2a44; font-weight:700;">
            Order Tracker Management
        </h3>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Order Number</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->name ?? 'N/A' }}</td>
                    <td>${{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : 'N/A' }}</td>

                    <td>
                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn-edit">
                            Edit
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:20px; color:#6d6b67;">
                        No orders found.
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>

    </div>

</div>

<!-- FOOTER -->
<footer>
    © {{ date('Y') }} ShoeFIT — Admin Panel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
