<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
</head>
<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md">
    <h2 class="text-xl font-bold mb-4">Forgot Password</h2>

    @if(session('success'))
        <div class="bg-green-100 p-3 rounded mb-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 p-3 rounded mb-3">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <label>Email</label>
        <input type="email" name="email" class="w-full p-3 border rounded mb-4" required>

        <button class="w-full bg-blue-600 text-white py-2 rounded">Send Reset Link</button>
    </form>
</div>

</body>
</html>
