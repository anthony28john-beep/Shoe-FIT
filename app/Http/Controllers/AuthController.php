<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
    use Illuminate\Support\Facades\Auth; // ← add this at the top
class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'birthday' => 'required|date|before:today',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $otp = rand(100000, 999999);

        $user = User::create([
            'fullname' => $request->fullname,
            'birthday' => $request->birthday,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
            'otp'      => $otp,
            'otp_expires_at' => now()->addMinutes(10),
            'status'   => 'active',
        ]);

        Mail::to($user->email)->send(new OtpMail($otp));

        return redirect()->route('verify.otp.page', ['email' => $user->email])
            ->with('success', 'We have sent an OTP to your email.');
    }

    public function showOtpPage(Request $request)
    {
        return view('auth.verify-otp', ['email' => $request->email]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if ((string)$user->otp !== (string)$request->otp) {
            return back()->with('error', 'Invalid OTP.');
        }

        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->with('error', 'Your OTP has expired.');
        }

        $user->update([
            'email_verified_at' => now(),
            'otp' => null,
            'otp_expires_at' => null
        ]);

        return redirect('/login')->with('success', 'Email verified successfully!');
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) return back()->with('error', 'User not found.');
        if ($user->email_verified_at) return back()->with('error', 'Already verified.');

        $otp = str_pad((string)rand(0, 999999), 6, '0', STR_PAD_LEFT);

        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        Mail::to($user->email)->send(new OtpMail($otp));

        return back()->with('success', 'A new OTP has been sent to your email.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid credentials');
        }

        if (!$user->email_verified_at) {
            return redirect()->route('verify.otp.page', ['email' => $user->email])
                ->with('error', 'Verify your email first.');
        }

        // 🔥 Block login if account is deactivated
        if ($user->status === 'deactivated') {
            return back()->with('error', 'Your account has been deactivated. Contact support.');
        }

    



// 👉 Log user into Laravel Auth properly
Auth::login($user);

// 👉 Store your custom session values if you want
session([
    'user_id' => $user->id,
    'user_role' => $user->role,
]);

// Redirect based on role
return $user->role === 'admin'
    ? redirect()->route('admin.dashboard')
    : redirect()->route('dashboard');

    }

    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }

    public function adminDashboard()
    {
        $id = Session::get('user_id');
        $role = Session::get('user_role');

        if (!$id || $role !== 'admin') {
            return redirect('/login')->with('error', 'Access denied');
        }

        $user = User::find($id);

        // 🔥 Block dashboard access if deactivated
        if ($user->status === 'deactivated') {
            Session::flush();
            return redirect('/login')->with('error', 'Your account is deactivated.');
        }

        return view('admin.dashboard', compact('user'));
    }

    public function userDashboard()
    {
        $id = Session::get('user_id');
        $role = Session::get('user_role');

        if (!$id || $role !== 'user') {
            return redirect('/login')->with('error', 'Access denied');
        }

        $user = User::find($id);

        if ($user->status === 'deactivated') {
            Session::flush();
            return redirect('/login')->with('error', 'Your account is deactivated.');
        }

        return view('user.dashboard', compact('user'));
    }
}
