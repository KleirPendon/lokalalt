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
        $decryptedId = null;

        try {
            if ($user->text_government_id_number) {
                $decryptedId = Crypt::decryptString($user->text_government_id_number);
            }
        } catch (\Throwable $e) {
            $decryptedId = $user->text_government_id_number;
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
                'skills' => Skill::with('user')->latest()->get(),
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
        $category = $data['category'] === 'Others'
            ? $data['other_category']
            : $data['category'];

        return $user->skills()->create([
            'category'          => $category,
            'skill_name'        => $data['skill_name'],
            'proficiency_level' => $data['proficiency_level'],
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
            'title'   => $data['title'],
            'message' => $data['message'],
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
            'subject' => $data['subject'],
            'message' => $data['message'],
        ]);
    }

    public function getInquiries(): Collection
    {
        return Contact::with('user')->latest()->get();
    }

    public function getCsvExportData(): array
    {
        $skills = Skill::with('user')->get();
        $rows = [];

        foreach ($skills as $skill) {
            $rows[] = [
                $skill->user->name ?? 'Unknown',
                $skill->user->email ?? 'N/A',
                $skill->category,
                $skill->skill_name,
                $skill->proficiency_level,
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
            'skills'      => Skill::with('user')->get(),
            'totalMiners' => User::where('role', 'miner')->count(),
            'totalSkills' => Skill::count(),
        ];
    }
}