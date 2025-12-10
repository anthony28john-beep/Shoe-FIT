<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - ShoeFIT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #d4c19c, #e9ddc7, #c9b487);
            background-size: cover;
            font-family: "Poppins", sans-serif;
        }

        .profile-card {
            background: #fff;
            border-radius: 18px;
            padding: 35px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: transform .3s ease;
            border: 1px solid #d1c7a3;
        }

        .profile-card:hover {
            transform: translateY(-5px);
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #c4b083;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        h3 {
            font-weight: 700;
            color: #5b4b2e;
        }

        .btn-primary {
            background-color: #b59763;
            border-color: #b59763;
            padding: 10px 25px;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #a28554;
        }

        .card {
            border-radius: 15px;
            border: 1px solid #cbb892;
            background: #fffdf6;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        .card h5 {
            color: #5c4a28;
            font-weight: 700;
        }

        .modal-content {
            border-radius: 15px;
            border: 1px solid #c7b48c;
        }

        .modal-header {
            background: #e7d8b5;
            border-bottom: none;
        }

        .modal-title {
            font-weight: 700;
            color: #5b4b2e;
        }

        label {
            font-weight: 600;
            color: #4a3c23;
        }

        input.form-control {
            border-radius: 10px;
            border: 1px solid #c3b18b;
        }

        .btn-success {
            background-color: #8f7a52;
            border-color: #8f7a52;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 20px;
        }

        .btn-success:hover {
            background-color: #7a6843;
        }

        .btn-secondary {
            border-radius: 20px;
        }
    </style>
</head>

<body>
    <!-- BACK BUTTON -->
<div class="container mt-4">
    <a href="/dashboard" 
       class="btn btn-light shadow-sm px-4 py-2"
       style="
            border-radius: 25px;
            background-color: #e7d8b5;
            color: #4a3c23;
            font-weight: 600;
            border: 1px solid #c3b18b;
            transition: 0.3s;
       "
       onmouseover="this.style.backgroundColor='#d8c79d'"
       onmouseout="this.style.backgroundColor='#e7d8b5'">
        ← Back
    </a>
</div>


<div class="container mt-5">

    <!-- Profile Header Card -->
    <div class="profile-card col-md-6 mx-auto text-center">

        <img 
            src="{{ Auth::user()->profileimage ? asset('images/profile/' . Auth::user()->profileimage) : asset('images/default-profile.png') }}"
            class="profile-pic"
            alt="Profile Image">

        <h3 class="mt-3">{{ Auth::user()->fullname }}</h3>
        <p class="text-muted">{{ Auth::user()->email }}</p>

        <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#editProfileModal">
            ✏ Edit Profile
        </button>
    </div>

    <!-- User Details Card -->
    <div class="col-md-6 mx-auto mt-4">
        <div class="card p-4">
            <h5>User Information</h5>
            <hr>

            <p><strong>Full Name:</strong> {{ Auth::user()->fullname }}</p>
            <p><strong>Birthday:</strong> {{ Auth::user()->birthday }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Status:</strong> {{ Auth::user()->status }}</p>
            <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
        </div>
    </div>

</div>


<!-- Edit Profile MODAL -->
<div class="modal fade" id="editProfileModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Update Profile</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Profile Image</label>
                        <input type="file" class="form-control" name="profileimage">
                    </div>

                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" class="form-control" name="fullname" value="{{ Auth::user()->fullname }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Birthday</label>
                        <input type="date" class="form-control" name="birthday" value="{{ Auth::user()->birthday }}">
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" value="{{ Auth::user()->email }}" required>
                    </div>

                    <hr class="my-3">

                    <h6 class="text-primary fw-bold">Change Password</h6>

                    <div class="mb-3">
                        <label>Current Password</label>
                        <input type="password" class="form-control" name="current_password" placeholder="Enter current password">
                    </div>

                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" class="form-control" name="new_password" placeholder="Enter new password">
                    </div>

                    <div class="mb-3">
                        <label>Confirm New Password</label>
                        <input type="password" class="form-control" name="new_password_confirmation" placeholder="Confirm new password">
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" type="submit">Save Changes</button>
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
