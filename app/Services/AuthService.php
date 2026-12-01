<?php

namespace App\Services;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function hasMatchingRole(User $user, string $selectedRole): bool
    {
        return $user->role === $selectedRole;
    }

    public function resolveRegistrationRole(?string $adminCode): string
    {
        if (!empty($adminCode) && $adminCode === 'AdminSecret2026') {
            return 'admin';
        }

        return 'miner';
    }

    public function registerUser(array $data): User
    {
        $role = $this->resolveRegistrationRole($data['admin_code'] ?? null);

        return User::create([
            'name'                      => $data['name'],
            'email'                     => $data['email'],
            'phone_number'              => $data['phone_number'],
            'password'                  => Hash::make($data['password']),
            'role'                      => $role,
            'text_government_id_number' => Crypt::encryptString($data['text_government_id_number']),
        ]);
    }

    public function decryptGovernmentId(?string $encryptedId): string
    {
        if (!$encryptedId) {
            return 'N/A';
        }

        try {
            return Crypt::decryptString($encryptedId);
        } catch (\Throwable $e) {
            return 'Decryption Error';
        }
    }

    public function getAdminDashboardData(): array
    {
        $users = User::all();
        $skills = Skill::with('user')->get();

        $groupedByCategory = $skills->groupBy(function ($skill) {
            return $skill->category ?: 'Uncategorized';
        })->map->count();

        $groupedByProficiency = $skills->groupBy(function ($skill) {
            return $skill->proficiency_level ?: ($skill->proficiency ?: 'Unspecified');
        })->map->count();

        return [
            'users'                  => $users,
            'skills'                 => $skills,
            'totalAccounts'          => $users->count(),
            'totalMiners'            => $users->where('role', 'miner')->count(),
            'totalAdmins'            => $users->where('role', 'admin')->count(),
            'totalSkills'            => $skills->count(),
            'chartCategories'        => $groupedByCategory->keys()->values(),
            'chartCategoryCounts'    => $groupedByCategory->values(),
            'chartProficiencies'     => $groupedByProficiency->keys()->values(),
            'chartProficiencyCounts' => $groupedByProficiency->values(),
        ];
    }
}