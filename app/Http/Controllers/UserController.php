<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class UserController extends Controller
{
   public function update(Request $request)
{
    $validated = $request->validate([
        'fullname'      => 'required|string|max:255',
        'email'         => 'required|email|max:255',
        'birthday'      => 'nullable|date',
        'profileimage'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

        // Password validation
        'current_password' => 'nullable',
        'new_password' => 'nullable|min:6|confirmed',
    ]);

    $user = Auth::user();

    // =============================
    // IMAGE UPLOAD
    // =============================
    if ($request->hasFile('profileimage')) {

        // Delete old image if exists
        if ($user->profileimage && file_exists(public_path('images/profile/' . $user->profileimage))) {
            unlink(public_path('images/profile/' . $user->profileimage));
        }

        $file = $request->file('profileimage');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/profile'), $filename);

        $user->profileimage = $filename;
    }

    // =============================
    // BASIC FIELDS UPDATE
    // =============================
    $user->fullname = $validated['fullname'];
    $user->email = $validated['email'];
    $user->birthday = $validated['birthday'] ?? $user->birthday;

    // =============================
    // PASSWORD UPDATE
    // =============================
    if ($request->filled('current_password') || $request->filled('new_password')) {

        // Check if current password matches
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        // Cannot change without new password
        if (!$request->filled('new_password')) {
            return back()->with('error', 'Please enter a new password.');
        }

        // Update password
        $user->password = Hash::make($request->new_password);
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully!');
}


public function updateAdminProfile(Request $request)
{
    $user = auth()->user();

    // Validate
    $request->validate([
    'fullname' => 'required|string|max:255',
    'email' => 'required|email|max:255',

    // profile image
    'profileimage' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

    // password
    'current_password' => 'required',
    'new_password' => 'nullable|min:6|confirmed',
]);


    // Update name & email
    $user->fullname = $request->fullname;
    $user->email = $request->email;

    // Handle profile image upload
    if ($request->hasFile('profileimage')) {
        $file = $request->file('profileimage');
        $filename = time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images/profile'), $filename);
        $user->profileimage = $filename;
    }

    // Handle password change
    if ($request->current_password && $request->new_password) {
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->password = Hash::make($request->new_password);
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully!');
}

}
