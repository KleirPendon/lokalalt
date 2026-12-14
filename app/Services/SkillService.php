<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\Notification;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Crypt;

class SkillService
{
    public function getDashboardData(User $user): array
    {
        $decryptedId = 'N/A';

        try {
            if (!empty($user->text_government_id_number)) {
                $decryptedId = Crypt::decryptString($user->text_government_id_number);
            }
        } catch (\Throwable $e) {
            $decryptedId = 'Decryption Error';
        }

        return [
            'skills'      => $user->skills()->latest()->get(),
            'decryptedId' => $decryptedId,
        ];
    }

    public function getRegistryData(User $user): array
    {
        if ($user->role === 'admin') {
            return [
                'skills' => Skill::with('user:id,name,email,phone_number,role')->latest()->get(),
                'layout' => 'layouts.admin',
            ];
        }

        return [
            'skills' => $user->skills()->latest()->get(),
            'layout' => 'layouts.app',
        ];
    }

    public function createSkill(User $user, array $data): Skill
    {
        $rawCategory = trim((string) ($data['category'] ?? ''));
        $category = $rawCategory === 'Others'
            ? trim((string) ($data['other_category'] ?? 'Others'))
            : $rawCategory;

        return $user->skills()->create([
            'category'          => $category,
            'skill_name'        => trim((string) $data['skill_name']),
            'proficiency_level' => trim((string) $data['proficiency_level']),
        ]);
    }

    public function deleteSkill(User $user, int $id): void
    {
        $skill = $user->role === 'admin'
            ? Skill::findOrFail($id)
            : $user->skills()->findOrFail($id);

        $skill->delete();
    }

    public function getNotifications(User $user): array
    {
        return [
            'layout'        => $user->role === 'admin' ? 'layouts.admin' : 'layouts.app',
            'notifications' => Notification::latest()->get(),
        ];
    }

    public function sendBroadcast(int $adminId, array $data): int
    {
        Notification::create([
            'user_id' => $adminId,
            'title'   => trim((string) $data['title']),
            'message' => trim((string) $data['message']),
            'type'    => 'ANNOUNCEMENT',
        ]);

        return User::where('role', 'miner')->count();
    }

    public function deleteNotification(int $id): void
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();
    }

    public function createInquiry(int $userId, array $data): Contact
    {
        return Contact::create([
            'user_id' => $userId,
            'subject' => trim((string) $data['subject']),
            'message' => trim((string) $data['message']),
        ]);
    }

    public function getInquiries(): Collection
    {
        return Contact::with('user:id,name,email,phone_number,role')->latest()->get();
    }

    public function getCsvExportData(): array
    {
        $skills = Skill::with('user:id,name,email')->latest()->get();
        $rows = [];

        foreach ($skills as $skill) {
            $rows[] = [
                $this->sanitizeCsvValue($skill->user->name ?? 'Unknown'),
                $this->sanitizeCsvValue($skill->user->email ?? 'N/A'),
                $this->sanitizeCsvValue($skill->category),
                $this->sanitizeCsvValue($skill->skill_name),
                $this->sanitizeCsvValue($skill->proficiency_level),
                $skill->created_at ? $skill->created_at->format('Y-m-d H:i') : '',
            ];
        }

        return [
            'fileName' => 'lokalalt_skills_registry_' . date('Y-m-d') . '.csv',
            'headers'  => ['Member Name', 'Email', 'Skill Category', 'Registered Skill', 'Proficiency Level', 'Date Registered'],
            'rows'     => $rows,
        ];
    }

    public function getReportsSummary(): array
    {
        return [
            'skills'      => Skill::with('user:id,name,email,role')->latest()->get(),
            'totalMiners' => User::where('role', 'miner')->count(),
            'totalSkills' => Skill::count(),
        ];
    }

    private function sanitizeCsvValue(mixed $value): string
    {
        $string = (string) $value;

        if ($string !== '' && preg_match('/^[=+\-@\t\r]/', $string)) {
            return "'" . $string;
        }

        return $string;
    }
}