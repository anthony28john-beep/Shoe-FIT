<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - ShoeFIT</title>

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

        /* HEADER */
        .header-box {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        .header-box h1 {
            font-size: 42px;
            font-weight: 800;
            color: #1a2a44;
        }

        .header-box p {
            font-size: 18px;
            color: #444;
            margin-top: 10px;
        }

        /* SECTIONS */
        .info-section {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .info-section h3 {
            font-weight: 700;
            color: #1a2a44;
        }

        .info-section p,
        .info-section ul li {
            font-size: 16px;
            color: #444;
        }

        /* TEAM CARDS */
        .profile-card {
            background: white;
            color: #333;
            border-radius: 18px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }

        .profile-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.22);
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: auto;
            background-size: cover;
            background-position: center;
        }

        .name {
            font-size: 22px;
            font-weight: 700;
            margin-top: 10px;
        }

        .role {
            font-size: 15px;
            font-weight: 600;
            color: #777;
        }

        .desc {
            font-size: 14px;
            margin-top: 10px;
            color: #555;
        }

        footer {
            background-color: #1a2a44;
            color: white;
            text-align: center;
            padding: 18px;
            margin-top: 50px;
        }
        /* Animations */
.animate-fade {
    opacity: 0;
    animation: fadeIn 1.2s forwards;
}

.animate-slide-up {
    opacity: 0;
    transform: translateY(30px);
    animation: slideUp 1.2s forwards;
}

.team-animate {
    opacity: 0;
    transform: scale(0.9);
    animation: popIn 1s forwards;
}

.delay-2 { animation-delay: 0.3s; }
.delay-4 { animation-delay: 0.6s; }

@keyframes fadeIn {
    to { opacity: 1; }
}

@keyframes slideUp {
    to { opacity: 1; transform: translateY(0); }
}

@keyframes popIn {
    to { opacity: 1; transform: scale(1); }
}

    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom">
    <a class="navbar-brand" href="/dashboard">
        <img src="/images/ShoeFIT.png" alt="ShoeFIT Logo">
    </a>

    <button class="navbar-toggler bg-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">

        <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link" href="/dashboard">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/products">Products</a></li>
            <li class="nav-item"><a class="nav-link" href="/cart">Cart</a></li>
            <li class="nav-item"><a class="nav-link" href="/orders">Orders</a></li>
            <li class="nav-item"><a class="nav-link" href="/about">About Us</a></li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle fw-semibold" href="#" id="profileMenu" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user"></i> {{ Auth::user()->fullname }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="/profile">Profile</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>

    </div>
</nav>

<!-- ABOUT CONTENT -->
<div class="container py-5">

    <!-- HEADER -->
    <div class="header-box text-center mb-5 animate-fade">
        <h1>About ShoeFIT</h1>
        <p>ShoeFIT is built to bring a clean, premium, and convenient shoe-shopping experience straight to your fingertips.</p>
    </div>

    <!-- Mission & Vision -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="info-section animate-slide-up">
                <div class="d-flex align-items-center mb-2">
                    <i class="fa-solid fa-bullseye text-primary me-2 fs-4"></i>
                    <h3>Our Mission</h3>
                </div>
                <p>To redefine digital footwear shopping by offering a seamless and personalized online experience enhanced by smart UI and modern tech.</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-section animate-slide-up delay-2">
                <div class="d-flex align-items-center mb-2">
                    <i class="fa-solid fa-eye text-primary me-2 fs-4"></i>
                    <h3>Our Vision</h3>
                </div>
                <p>To become the most trusted online shoe platform — delivering comfort, style, and confidence for every step you take.</p>
            </div>
        </div>

    </div>

    <!-- WHY SHOEFIT -->
    <div class="info-section animate-fade mb-4">
        <div class="d-flex align-items-center mb-3">
            <i class="fa-solid fa-star text-warning me-2 fs-4"></i>
            <h3>What Makes ShoeFIT Different?</h3>
        </div>

        <div class="row g-3">
            <div class="col-md-4"><li><strong>Smart & Clean UI</strong> – Easy, modern, and intuitive navigation.</li></div>
            <div class="col-md-4"><li><strong>Personalized Shopping</strong> – Tailored suggestions for your style.</li></div>
            <div class="col-md-4"><li><strong>Secure Checkout</strong> – PayPal + encrypted transactions.</li></div>
            <div class="col-md-4"><li><strong>Fully Responsive</strong> – Smooth experience across all devices.</li></div>
            <div class="col-md-4"><li><strong>Real-Time Tracking</strong> – Live updates from order to delivery.</li></div>
            <div class="col-md-4"><li><strong>Customer-First</strong> – Everything designed with YOU in mind.</li></div>
        </div>
    </div>

    <!-- VALUES -->
    <div class="info-section animate-slide-up mb-5">
        <div class="d-flex align-items-center mb-3">
            <i class="fa-solid fa-heart text-danger me-2 fs-4"></i>
            <h3>Our Core Values</h3>
        </div>
        <ul>
            <li><strong>Quality:</strong> Premium, durable, and comfortable footwear.</li>
            <li><strong>Innovation:</strong> Constant evolution for a better experience.</li>
            <li><strong>Customer Satisfaction:</strong> A smooth, enjoyable journey for every user.</li>
            <li><strong>Trust:</strong> Transparent, secure, and reliable service.</li>
        </ul>
    </div>

    <!-- TEAM -->
    <h3 class="fw-bold mt-4 mb-4 text-center animate-fade" style="color:#1a2a44;">Meet the Team</h3>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="profile-card team-animate">
                <div class="profile-img" style="background-image:url('/images/Anthony.jpg');"></div>
                <div class="name">Anthony John Trinidad</div>
                <div class="role">Lead Developer</div>
                <p class="desc">Manages backend logic, architecture, and smooth system performance.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="profile-card team-animate delay-2">
                <div class="profile-img"  style="background-image:url('/images/Nacis.jpeg');"></div>
                <div class="name">John Paul Nacis</div>
                <div class="role">Coder</div>
                <p class="desc">Ensures optimal performance and clean code both on mobile and desktop.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="profile-card team-animate delay-4">
                <div class="profile-img" style="background-image:url('/images/Maala.jpg');"></div>
                <div class="name">Joshua Maala</div>
                <div class="role">UI/UX Designer</div>
                <p class="desc">Shapes the modern visual feel and branding of the ShoeFIT platform.</p>
            </div>
        </div>
    </div>

</div>


<footer>
    © {{ date('Y') }} ShoeFIT — All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
