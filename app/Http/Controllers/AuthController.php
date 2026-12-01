<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;
use App\Models\Skill;

class AuthController extends Controller 
{
    public function showLogin() 
    {
        return view('auth.login');
    }

    public function login(Request $request) 
    {
        $credentials = $request->validate([
            'email'         => 'required|email',
            'password'      => 'required',
            'selected_role' => 'required|in:miner,admin',
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            // Ensure the selected login role matches the user's actual role in the database
            if ($user->role !== $credentials['selected_role']) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'This account does not have ' . $credentials['selected_role'] . ' access.',
                ])->withInput($request->only('email', 'selected_role'));
            }

            $request->session()->regenerate();
            
            // Redirect admins to admin panel and regular miners to user dashboard
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials provided.',
        ])->withInput($request->only('email', 'selected_role'));
    }

    public function showRegister() 
    {
        return view('auth.register');
    }

    public function register(Request $request) 
    {
        $validated = $request->validate([
            'name'                      => 'required|string|max:255',
            'email'                     => 'required|string|email|max:255|unique:users',
            'phone_number'              => 'required|string|unique:users',
            'password'                  => 'required|string|min:6',
            'text_government_id_number' => 'required|string',
            'admin_code'                => 'nullable|string' // Optional secret code for multi-admin support
        ]);

        // Check if the correct secret admin code was entered
        $role = 'miner';
        if (!empty($validated['admin_code']) && $validated['admin_code'] === 'AdminSecret2026') {
            $role = 'admin';
        }

        $user = User::create([
            'name'                      => $validated['name'],
            'email'                     => $validated['email'],
            'phone_number'              => $validated['phone_number'],
            'password'                  => Hash::make($validated['password']), // Lab 3: Password Hashing
            'role'                      => $role,                              // Automatically assigned admin or miner
            'text_government_id_number' => Crypt::encryptString($validated['text_government_id_number']), // Lab 5: AES Encryption
        ]);

        Auth::login($user);

        // Redirect based on assigned role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Admin account created successfully!');
        }

        return redirect('/dashboard')->with('success', 'Account created successfully!');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        // Block admins from accessing the regular user/miner dashboard with 403 Forbidden
        if ($user->role === 'admin') {
            abort(403, 'Unauthorized access. Administrators cannot access the user dashboard.');
        }

        $decryptedId = 'N/A';

        // Decrypt the Government ID for display on the regular user dashboard card
        if ($user->text_government_id_number) {
            try {
                $decryptedId = Crypt::decryptString($user->text_government_id_number);
            } catch (\Exception $e) {
                $decryptedId = 'Decryption Error';
            }
        }

        return view('dashboard', compact('decryptedId'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can access the admin dashboard.');
        }

        // Fetch all users and all registered skills across the platform for admin overview
        $users = User::all();
        $skills = Skill::with('user')->get();

        $totalAccounts = $users->count();
        $totalMiners   = $users->where('role', 'miner')->count();
        $totalAdmins   = $users->where('role', 'admin')->count();
        $totalSkills   = $skills->count();

        // Group skills by category for the bar chart
        $groupedByCategory = $skills->groupBy(function ($skill) {
            return $skill->category ?: 'Uncategorized';
        })->map->count();

        $chartCategories     = $groupedByCategory->keys()->values();
        $chartCategoryCounts = $groupedByCategory->values();

        // Group skills by proficiency level if needed for additional breakdown
        $groupedByProficiency = $skills->groupBy(function ($skill) {
            return $skill->proficiency ?: 'Unspecified';
        })->map->count();

        $chartProficiencies     = $groupedByProficiency->keys()->values();
        $chartProficiencyCounts = $groupedByProficiency->values();

        return view('admin.dashboard', compact(
            'users',
            'skills',
            'totalAccounts',
            'totalMiners',
            'totalAdmins',
            'totalSkills',
            'chartCategories',
            'chartCategoryCounts',
            'chartProficiencies',
            'chartProficiencyCounts'
        ));
    }

    public function logout(Request $request) 
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}