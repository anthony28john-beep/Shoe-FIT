<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Reset Password</h2>

    @if(session('error'))
        <div class="bg-red-100 p-3 rounded mb-3">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <label>Email</label>
        <input type="email" name="email" class="w-full p-3 border rounded mb-3" required>

        <label>New Password</label>
        <input type="password" name="password" class="w-full p-3 border rounded mb-3" required>

        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="w-full p-3 border rounded mb-4" required>

        <button class="w-full bg-blue-600 text-white py-2 rounded">Reset Password</button>
    </form>
</div>

</body>
</html>
