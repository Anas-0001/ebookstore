<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Show All Users
    public function index()
    {
       
         $users = User::where('email', '!=', env('ADMIN_EMAIL'))->get();
         return view('dashboard.user.index', compact('users'));
       
    }

    // Delete User
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->email === env('ADMIN_EMAIL')) {
            return redirect()->route('user.index')->with('error', 'Main Admin cannot be deleted!');
        }

        $user->delete();
        return redirect()->route('user.index')->with('success', 'User Deleted Successfully');
    }

    // Block / Unblock User
    public function toggleBlock($id)
    {
        $user = User::findOrFail($id);

        if ($user->email === env('ADMIN_EMAIL')) {
            return redirect()->route('user.index')->with('error', 'Main Admin cannot be blocked!');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $msg = $user->is_active ? 'User Unblocked Successfully' : 'User Blocked Successfully';
        return redirect()->route('user.index')->with('success', $msg);
    }

    // Role Change
    public function toggleRole($id)
    {
        $user = User::findOrFail($id);

        if ($user->email === env('ADMIN_EMAIL')) {
            return redirect()->route('user.index')->with('error', 'Main Admin role cannot be changed!');
        }

        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();
        return redirect()->route('user.index')->with('success', 'User Role Updated Successfully');
    }
}