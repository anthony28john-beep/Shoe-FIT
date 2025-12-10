<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - ShoeFIT Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1; /* dirty white */
            font-family: "Inter", sans-serif;
        }

        /* Navbar styling (copied from dashboard) */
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

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: #d8c9a6; /* khaki */
            color: #1a2a44 !important;
        }

        .navbar-brand img {
            height: 55px !important;
            transition: 0.25s ease;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        /* Cards (same as dashboard stats cards) */
        .admin-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
            border: 1px solid #e8e1d6;
            transition: 0.25s ease;
        }

        .admin-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 26px rgba(0,0,0,0.08);
        }

        .status-active { color: green; font-weight: 700; }
        .status-deactivated { color: red; font-weight: 700; }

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
                    <a href="/admin/users" class="nav-link active">User Management</a>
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

                    <li class="px-3 py-2 text-center">
                        <strong>{{ $user->fullname ?? $user->name ?? 'Admin' }}</strong><br>
                        <small class="text-muted">{{ $user->email ?? 'admin@example.com' }}</small>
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

        <h2 class="fw-bold mb-4">User Management</h2>

        <table class="table table-bordered table-striped">
            <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Status</th>
                <th width="180">Action</th>
            </tr>
            </thead>

            <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->fullname ?? $u->name }}</td>
                    <td>{{ $u->email }}</td>

                    <td>
                        @if($u->status == 'active')
                            <span class="status-active">Activated</span>
                        @else
                            <span class="status-deactivated">Deactivated</span>
                        @endif
                    </td>

                    <td>
                        <form action="/admin/users/{{ $u->id }}/status" method="POST">
                            @csrf

                            <select name="status" class="form-select form-select-sm d-inline w-auto">
                                <option value="active" {{ $u->status == 'active' ? 'selected' : '' }}>Activate</option>
                                <option value="deactivated" {{ $u->status == 'deactivated' ? 'selected' : '' }}>Deactivate</option>
                            </select>

                            <button class="btn btn-primary btn-sm mt-1">
                                <i class="fa-solid fa-check"></i> Save
                            </button>

                        </form>
                    </td>

                </tr>
            @endforeach
            </tbody>

        </table>

    </div>
</div>

<footer>
    © {{ date('Y') }} ShoeFIT — Admin Panel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
