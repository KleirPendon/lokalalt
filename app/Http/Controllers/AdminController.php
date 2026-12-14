<?php

namespace App\Http\Controllers;

use App\Services\AdminService;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct(
        protected AdminService $adminService
    ) {}

    public function index()
    {
        $this->authorizeAdmin();

        $summary = $this->adminService->getDashboardSummary();

        return view('admin.dashboard', [
            'totalUsers'  => $summary['totalUsers'] ?? 0,
            'totalMiners' => $summary['totalMiners'] ?? 0,
            'totalAdmins' => $summary['totalAdmins'] ?? 0,
            'recentUsers' => $summary['recentUsers'] ?? collect(),
        ]);
    }

    public function users()
    {
        $this->authorizeAdmin();

        $users = $this->adminService->getAllUsers();

        return view('admin.users', compact('users'));
    }

    private function authorizeAdmin(): void
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
    }
}