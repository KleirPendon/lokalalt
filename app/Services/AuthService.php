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

    public function resolveRegistrationRole(?string $selectedRole = null, ?string $adminCode = null): string
    {
        if (in_array($selectedRole, ['admin', 'miner'], true)) {
            return $selectedRole;
        }

        if (!empty($adminCode) && trim((string) $adminCode) === 'AdminSecret2026') {
            return 'admin';
        }

        return 'miner';
    }

    public function registerUser(array $data): User
    {
        $role = $this->resolveRegistrationRole(
            $data['role'] ?? null,
            $data['admin_code'] ?? null
        );
        $cleanPhone = preg_replace('/\D/', '', (string) ($data['phone_number'] ?? ''));
        $cleanNationalId = trim((string) ($data['text_government_id_number'] ?? ''));

        return User::create([
            'name'                      => trim((string) $data['name']),
            'email'                     => strtolower(trim((string) $data['email'])),
            'phone_number'              => $cleanPhone,
            'password'                  => Hash::make($data['password']),
            'role'                      => $role,
            'text_government_id_number' => $cleanNationalId !== ''
                ? Crypt::encryptString($cleanNationalId)
                : null,
        ]);
    }

    public function updateUserProfile(User $user, array $data): User
    {
        $cleanPhone = preg_replace('/\D/', '', (string) ($data['phone_number'] ?? $user->phone_number));
        $cleanNationalId = trim((string) ($data['text_government_id_number'] ?? ''));

        $gender = isset($data['gender']) && trim((string) $data['gender']) !== ''
            ? trim((string) $data['gender'])
            : null;

        $address = isset($data['address']) && trim((string) $data['address']) !== ''
            ? trim((string) $data['address'])
            : null;

        $birthdate = !empty($data['birthdate'])
            ? $data['birthdate']
            : null;

        $payload = [
            'name'         => trim((string) $data['name']),
            'email'        => strtolower(trim((string) $data['email'])),
            'phone_number' => $cleanPhone,
            'birthdate'    => $birthdate,
            'gender'       => $gender,
            'address'      => $address,
        ];

        if ($cleanNationalId !== '') {
            $payload['text_government_id_number'] = Crypt::encryptString($cleanNationalId);
        }

        $user->update($payload);

        return $user->fresh();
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
        $users = User::select('id', 'role')->get();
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