<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AdminService
{
    public function getDashboardSummary(int $recentLimit = 5): array
    {
        return [
            'totalUsers'  => User::count(),
            'recentUsers' => User::latest()->take($recentLimit)->get(),
        ];
    }

    public function getAllUsers(): Collection
    {
        return User::all();
    }
}