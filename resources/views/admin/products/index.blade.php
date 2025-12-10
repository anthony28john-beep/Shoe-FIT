<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Products - ShoeFIT</title>

    <!-- Bootstrap -->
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

        /* Page Title */
        .page-title {
            text-align: center;
            color: #1a2a44;
            font-weight: 700;
            padding: 20px;
            margin-top: 20px;
            border-radius: 16px;
            background: #faf7f1;
            border: 1px solid #e8e1d6;
            box-shadow: 0 6px 16px rgba(0,0,0,0.05);
        }

        /* Container box */
        .container-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            margin: 30px auto;
            width: 95%;
            border: 1px solid #e8e1d6;
            box-shadow: 0px 12px 28px rgba(0,0,0,0.06);
        }

        /* Buttons */
        .btn-khaki {
            background: #d8c9a6;
            color: #1a2a44;
            font-weight: 600;
            padding: 10px 16px;
            border-radius: 10px;
            transition: 0.25s;
            border: none;
        }
        .btn-khaki:hover {
            background: #c4b388;
            color: #0f182a;
        }

        .btn-gray {
            background: #7a7a7a;
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-gray:hover {
            background: #5e5e5e;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        table th {
            background: #d8c9a6;
            color: #1a2a44;
            padding: 14px;
            text-align: center;
            font-weight: 700;
            border-bottom: 2px solid #cabea8;
        }

        table td {
            padding: 12px;
            vertical-align: middle;
            text-align: center;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        tr:hover {
            background: #faf7f1;
            transition: 0.3s ease;
        }

        img {
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .edit-btn {
            background: #d8c9a6;
            color: #1a2a44;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
        }

        .edit-btn:hover {
            background: #c4b388;
        }

        .delete-btn {
            background: #d9534f;
            color: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
        }

        .delete-btn:hover {
            background: #c9302c;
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

                <li class="nav-item mx-2"><a href="/admin/products" class="nav-link">Products</a></li>
                <li class="nav-item mx-2"><a href="/admin/orders" class="nav-link">Orders</a></li>
                <li class="nav-item mx-2"><a href="/admin/users" class="nav-link">User Management</a></li>
                <li class="nav-item mx-2"><a href="/admin/sales" class="nav-link">Total Sales</a></li>
                <li class="nav-item mx-2"><a href="/admin/feedback" class="nav-link">Feedback</a></li>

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

                    <li><a class="dropdown-item" href="/admin/profile"><i class="fa-solid fa-user-gear me-2"></i> Edit Profile</a></li>

                    <li>
                        <form action="/logout" method="POST">@csrf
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

<!-- PAGE TITLE -->
<h2 class="page-title">Product List</h2>

<!-- MAIN CONTAINER -->
<div class="container-box">

    <!-- BUTTONS -->
    <a href="{{ url('/admin/dashboard') }}" class="btn-gray me-2">← Back</a>

    <a class="btn-khaki" href="{{ route('admin.products.create') }}">+ Add New Product</a>

    <br><br>

    <!-- TABLE -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Cat</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Image</th>
            <th>Action</th>
        </tr>

        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category }}</td>
            <td>₱{{ number_format($p->price, 2) }}</td>
            <td>{{ $p->stock }}</td>
            <td>
                @if ($p->image)
                    <img src="{{ asset('storage/' . $p->image) }}" width="60">
                @else
                    No Image
                @endif
            </td>
            <td>
                <a class="edit-btn" href="{{ route('admin.products.edit', $p->id) }}">Edit</a>

                <form action="{{ route('admin.products.destroy', $p->id) }}" 
                      method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="delete-btn" onclick="return confirm('Delete this product?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

<footer>
    © {{ date('Y') }} ShoeFIT — Admin Panel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
