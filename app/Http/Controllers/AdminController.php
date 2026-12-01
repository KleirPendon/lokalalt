<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $totalUsers = User::count();
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'recentUsers'));
    }

    public function users()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function toggleRole(User $user)
    {
        $authUser = Auth::user();

        if (!$authUser || $authUser->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        // Panalipdan ang admin nga dili ma-demote ang iyang kaugalingong account
        if ($user->id === $authUser->id) {
            return back()->with('error', 'You cannot change your own role.');
        }

        // I-toggle ang role
        $user->role = $user->role === 'admin' ? 'miner' : 'admin';
        $user->save();

        return back()->with('success', "User role successfully updated to " . ucfirst($user->role) . ".");
    }
}