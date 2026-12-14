<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function selectRole(Request $request, string $role)
    {
        $normalizedRole = in_array($role, ['miner', 'admin'], true) ? $role : 'miner';
        $request->session()->put('selected_role', $normalizedRole);

        return redirect()->route('login', ['role' => $normalizedRole]);
    }

    public function showLogin(Request $request)
    {
        $selectedRole = in_array($request->query('role'), ['miner', 'admin'], true)
            ? $request->query('role')
            : $request->session()->get('selected_role', 'miner');

        return view('auth.login', compact('selectedRole'));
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
            if (!$this->authService->hasMatchingRole($user, $credentials['selected_role'])) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'This account does not have ' . $credentials['selected_role'] . ' access.',
                ])->withInput($request->only('email', 'selected_role'));
            }

            $request->session()->regenerate();
            $request->session()->forget('selected_role');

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

    public function showRegister(Request $request)
    {
        $selectedRole = in_array($request->query('role'), ['miner', 'admin'], true)
            ? $request->query('role')
            : $request->session()->get('selected_role', 'miner');

        return view('auth.register', compact('selectedRole'));
    }

    public function register(Request $request)
    {
        $role = $request->input('role') ?: $request->session()->get('selected_role', 'miner');
        $rawNationalId = $request->input('text_government_id_number');

        $request->merge([
            'phone_number'              => preg_replace('/\D/', '', (string) $request->input('phone_number')),
            'text_government_id_number' => $rawNationalId !== null && trim((string) $rawNationalId) !== ''
                ? trim((string) $rawNationalId)
                : null,
            'role'                      => $role,
        ]);

        $validated = $request->validate([
            'name'                      => 'required|string|max:255',
            'email'                     => 'required|string|email|max:255|unique:users',
            'phone_number'              => 'required|string|digits:11|unique:users',
            'password'                  => 'required|string|min:6|confirmed',
            'text_government_id_number' => 'required_unless:role,admin|nullable|string|min:16|max:16',
            'role'                      => 'nullable|in:miner,admin',
            'admin_code'                => 'nullable|string', // Optional secret code for multi-admin support
        ], [
            'phone_number.digits'                        => 'Phone number must be exactly 11 digits.',
            'text_government_id_number.required_unless'  => 'National ID number is required for resident/miner registration.',
            'text_government_id_number.min'              => 'National ID number must be exactly 16 characters.',
            'text_government_id_number.max'              => 'National ID number must be exactly 16 characters.',
            'password.confirmed'                         => 'Password confirmation does not match.',
        ]);

        $user = $this->authService->registerUser($validated);

        $request->session()->forget('selected_role');
        Auth::login($user);

        // Redirect based on assigned role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Admin account created successfully!');
        }

        return redirect('/dashboard')->with('success', 'Account created successfully!');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        $request->merge([
            'phone_number'              => preg_replace('/\D/', '', (string) $request->input('phone_number')),
            'text_government_id_number' => trim((string) $request->input('text_government_id_number')),
            'address'                   => trim((string) $request->input('address')),
        ]);

        $validated = $request->validate([
            'name'                      => 'required|string|max:255',
            'email'                     => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number'              => 'required|string|digits:11|unique:users,phone_number,' . $user->id,
            'birthdate'                 => 'nullable|date|before:today',
            'gender'                    => 'nullable|string|in:Female,Male,Prefer not to say',
            'address'                   => 'nullable|string|max:255',
            'text_government_id_number' => 'required|string|min:16|max:16',
        ], [
            'phone_number.digits'           => 'Phone number must be exactly 11 digits.',
            'birthdate.before'              => 'Birthdate must be a valid date in the past.',
            'text_government_id_number.min' => 'National ID number must be exactly 16 characters.',
            'text_government_id_number.max' => 'National ID number must be exactly 16 characters.',
        ]);

        $this->authService->updateUserProfile($user, $validated);

        return back()->with('success', 'Full profile updated successfully!');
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

        $decryptedId = $this->authService->decryptGovernmentId($user->text_government_id_number);

        return view('dashboard', compact('decryptedId'));
    }

    public function adminDashboard()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized access. Only administrators can access the admin dashboard.');
        }

        $data = $this->authService->getAdminDashboardData();

        return view('admin.dashboard', $data);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}