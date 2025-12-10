<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h3 class="mb-2">Email Verification</h3>
                <p>We sent a 6-digit OTP to <strong>{{ $email }}</strong>. Enter it below.</p>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('verify.otp') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <div class="mb-3">
                        <input type="text" name="otp" class="form-control text-center" maxlength="6" placeholder="Enter OTP" required>
                    </div>
                    <button class="btn btn-success w-100 mb-2">Verify OTP</button>
                </form>

                <form method="POST" action="{{ route('resend.otp') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <button class="btn btn-link">Resend OTP</button>
                </form>

                <a href="/login" class="d-block mt-2">Back to login</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

