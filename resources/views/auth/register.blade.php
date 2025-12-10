<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f7f5f2;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }

        .card-custom {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
            padding: 40px;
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
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Footer */
        footer {
            background-color: #1a2a44;
            color: white;
            padding: 18px 0;
            text-align: center;
            margin-top: 40px;
            font-size: 14px;
        }

    </style>
</head>

<body>

    <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; padding-top: 40px; padding-bottom: 40px;">

        <div class="card-custom w-100" style="max-width: 450px;">
            <h2 class="text-center mb-2">Create Account</h2>
            <p class="text-center mb-4" style="font-size: 0.9rem;">
                Join ShoeFIT and enjoy personalized recommendations.
            </p>

            @if ($errors->any())
                <div class="bg-danger-subtle text-danger p-3 rounded mb-4 text-sm">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="fullname" class="form-control p-3 rounded"
                           placeholder="First Middle Surname" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Birthday</label>
                    <input type="date" name="birthday" class="form-control p-3 rounded" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control p-3 rounded"
                           placeholder="example@mail.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control p-3 rounded"
                           placeholder="********" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control p-3 rounded"
                           placeholder="********" required>
                </div>

                <button class="btn btn-primary w-100 py-2 fw-semibold rounded">
                    Create Account
                </button>
            </form>

            <p class="mt-4 text-center">
                Already have an account?
                <a href="{{ route('login') }}" class="fw-semibold">Sign in</a>
            </p>
        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} ShoeFIT — All Rights Reserved.
    </footer>

</body>
</html>
