<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AdminService
{
    public function getDashboardSummary(int $recentLimit = 5): array
    {
        $limit = max(1, $recentLimit);

        return [
            'totalUsers'  => User::count(),
            'totalMiners' => User::where('role', 'miner')->count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'recentUsers' => User::select(['id', 'name', 'email', 'phone_number', 'role', 'created_at'])
                ->latest()
                ->take($limit)
                ->get(),
        ];
    }

    public function getAllUsers(): Collection
    {
        return User::select(['id', 'name', 'email', 'phone_number', 'role', 'created_at'])
            ->latest()
            ->get();
    }
}