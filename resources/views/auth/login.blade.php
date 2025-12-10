<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ShoeFIT</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f5f2;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .login-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            padding: 35px;
        }

        .btn-primary {
            background-color: #1a2a44;
            border: none;
        }

        .btn-primary:hover {
            background-color: #263553;
        }

        a {
            color: #1a2a44;
        }

        a:hover {
            text-decoration: underline;
        }

        footer {
            background-color: #1a2a44;
            color: white;
            padding: 18px 0;
            text-align: center;
            font-size: 14px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; padding: 40px 10px;">

        <div class="col-md-5">
            <div class="login-card">

                <h3 class="text-center fw-bold mb-2">Welcome Back 👟</h3>
                <p class="text-center text-muted mb-4" style="font-size: 0.9rem;">
                    Sign in to continue to <strong>ShoeFIT</strong>
                </p>

                {{-- Alerts --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" 
                               name="email" 
                               class="form-control p-3 rounded"
                               placeholder="Enter your email"
                               value="{{ old('email') }}" 
                               required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" 
                               name="password" 
                               class="form-control p-3 rounded"
                               placeholder="Enter your password" 
                               required>
                    </div>

                    {{-- Forgot Password --}}
                    <div class="d-flex justify-content-end mb-3">
                        <a href="{{ route('password.request') }}" 
                           style="font-size: 0.85rem;">
                            Forgot your password?
                        </a>
                    </div>

                    {{-- Login Button --}}
                    <button class="btn btn-primary w-100 py-2 fw-semibold rounded">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                    </button>
                </form>

                {{-- Divider --}}
                <div class="text-center my-3 text-muted">OR</div>

                {{-- Register --}}
                <div class="text-center">
                    <p class="text-muted mb-0" style="font-size: 0.9rem;">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="fw-semibold">
                            Create one
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

    {{-- FOOTER --}}
    <footer>
        © {{ date('Y') }} ShoeFIT — All Rights Reserved.
    </footer>

</body>
</html>
