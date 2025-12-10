<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // Show all non-admin users
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->get();

        return view('admin.users.index', [
            'users' => $users,
            'user' => auth()->user()
        ]);
    }

    // Update status (active / deactivated)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,deactivated'
        ]);

        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return redirect('/admin/users')->with('success', 'User status updated.');
    }
}
