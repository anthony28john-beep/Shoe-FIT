<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Review - Admin | ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1;
            font-family: "Inter", sans-serif;
        }

        /* Navbar styling */
        .admin-navbar {
            background: #faf7f1;
            border-bottom: 1px solid #e8e1d6;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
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
            transition: 0.25s;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        /* Card styling */
        .admin-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.06);
            padding: 30px;
            border: 1px solid #e8e1d6;
        }

        .rating-star {
            color: #f7b731;
            font-size: 18px;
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
                <li class="nav-item mx-2"><a href="/admin/feedback" class="nav-link active">Feedback</a></li>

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
<div class="container my-5">
    
    <div class="admin-card">

        <h2 class="fw-bold mb-4">
            <i class="fa-solid fa-comments me-2"></i> User Feedback Review
        </h2>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Product</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($feedbacks as $fb)
                    <tr>
                        <td>{{ $fb->id }}</td>
                        <td>{{ $fb->user->fullname ?? 'Unknown User' }}</td>
                        <td>{{ $fb->product->name ?? 'Unknown Product' }}</td>

                        <td>
                            @for($i = 1; $i <= $fb->rating; $i++)
                                <span class="rating-star">★</span>
                            @endfor
                            @for($i = $fb->rating + 1; $i <= 5; $i++)
                                <span class="rating-star" style="color:#ccc">★</span>
                            @endfor
                        </td>

                        <td>{{ $fb->comment }}</td>
                        <td>#{{ $fb->order_id }}</td>
                        <td>{{ $fb->created_at->format('M d, Y') }}</td>

                        <td>
                            <form action="{{ route('admin.feedback.destroy', $fb->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Delete this feedback?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                    @if($feedbacks->count() === 0)
                    <tr>
                        <td colspan="8" class="text-center text-muted p-4">No feedback submitted yet.</td>
                    </tr>
                    @endif

                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer>
    © {{ date('Y') }} ShoeFIT — Admin Panel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
