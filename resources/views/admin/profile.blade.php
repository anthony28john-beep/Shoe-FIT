<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin Profile - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f6f4f1;
            font-family: "Inter", sans-serif;
        }

        .profile-container {
            max-width: 750px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            border: 1px solid #e8e1d6;
            box-shadow: 0 10px 22px rgba(0,0,0,0.06);
        }

        .profile-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-header h2 {
            color: #1a2a44;
            font-weight: 700;
        }

        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #d8c9a6;
            object-fit: cover;
            box-shadow: 0 6px 14px rgba(0,0,0,0.1);
        }

        .btn-custom {
            background-color: #d8c9a6;
            color: #1a2a44;
            font-weight: 600;
        }

        .btn-custom:hover {
            background-color: #c4b38e;
        }

        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c6a67;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="profile-container">

        <!-- HEADER -->
        <div class="profile-header">
            <img src="{{ $user->profileimage ? asset('images/profile/' . $user->profileimage) : '/images/default.png' }}"
                 class="profile-img mb-3" id="previewImage">

            <h2>Edit Admin Profile</h2>
            <p class="text-muted">{{ $user->email }}</p>
        </div>

        <!-- SUCCESS MSG -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- PROFILE FORM -->
        <form action="/admin/profile/update" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Full Name -->
            <div class="mb-3">
                <label class="form-label fw-bold">Full Name</label>
                <input type="text" name="fullname" class="form-control"
                       value="{{ $user->fullname ?? $user->name }}" required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ $user->email }}" required>
            </div>

            <!-- Profile Image -->
            <div class="mb-3">
                <label class="form-label fw-bold">Profile Image</label>
                <input type="file" name="profileimage" class="form-control" accept="image/*"
                       onchange="previewFile(event)">
            </div>

            <hr class="my-4">

            <h5 class="text-center mb-3" style="color:#1a2a44;">Change Password (Optional)</h5>

            <!-- Current Password -->
<div class="mb-3 position-relative">
    <label class="form-label fw-bold">Current Password</label>
    <input type="password" 
           name="current_password" 
           class="form-control" 
           id="current_password"
           autocomplete="new-password"
           placeholder="Enter current password">
    <i class="fa-solid password-toggle" onclick="togglePassword('current_password')"></i>
</div>

<!-- New Password -->
<div class="mb-3 position-relative">
    <label class="form-label fw-bold">New Password</label>
    <input type="password" 
           name="new_password" 
           class="form-control" 
           id="new_password"
           autocomplete="new-password"
           placeholder="Enter new password">
    <i class="fa-solid password-toggle" onclick="togglePassword('new_password')"></i>
</div>

<!-- Confirm New Password -->
<div class="mb-3 position-relative">
    <label class="form-label fw-bold">Confirm New Password</label>
    <input type="password" 
           name="new_password_confirmation" 
           class="form-control" 
           id="confirm_password"
           autocomplete="new-password"
           placeholder="Confirm new password">
    <i class="fa-solid password-toggle" onclick="togglePassword('confirm_password')"></i>
</div>


            <div class="text-center mt-4">
                <button class="btn btn-custom px-4 py-2">
                    <i class="fa-solid fa-save me-2"></i> Save Changes
                </button>
                <a href="/admin/dashboard" class="btn btn-secondary px-4 py-2 ms-2">Cancel</a>
            </div>

        </form>
    </div>

</div>

<script>
    function previewFile(event) {
        let reader = new FileReader();
        reader.onload = function(){
            document.getElementById('previewImage').src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function togglePassword(id) {
        let input = document.getElementById(id);
        input.type = input.type === "password" ? "text" : "password";
    }
</script>

</body>
</html>
