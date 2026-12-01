<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class OpportunityService
{
    public function getOpportunitiesData(User $user): array
    {
        $layout = $user->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        $opportunities = Opportunity::latest()->get();

        $userApplications = $user->role === 'miner'
            ? Application::where('user_id', $user->id)->get()->keyBy('opportunity_id')
            : collect();

        $userSkills = $user->role === 'miner'
            ? $user->skills()->latest()->get()
            : collect();

        $applications = $user->role === 'admin'
            ? Application::with(['user', 'opportunity', 'skill'])->latest()->get()
            : collect();

        return compact(
            'layout',
            'opportunities',
            'userApplications',
            'userSkills',
            'applications'
        );
    }

    public function createOpportunity(array $data): Opportunity
    {
        return Opportunity::create([
            'type'        => $data['type'],
            'title'       => $data['title'],
            'description' => $data['description'],
            'location'    => $data['location'],
        ]);
    }

    public function deleteOpportunity(int $id): void
    {
        $opportunity = Opportunity::findOrFail($id);
        $opportunity->delete();
    }

    public function submitApplication(User $user, int $opportunityId, array $data): Application
    {
        if ($user->skills()->count() === 0) {
            throw new RuntimeException('Please register at least one skill in your Competency Registry before applying.');
        }

        $skill = $user->skills()->find($data['skill_id']);
        if (!$skill) {
            throw new InvalidArgumentException('Selected skill does not belong to your account.');
        }

        $opportunity = Opportunity::findOrFail($opportunityId);

        $existing = Application::where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->first();

        if ($existing) {
            throw new RuntimeException('You have already submitted an application for this opportunity.');
        }

        return DB::transaction(function () use ($user, $opportunity, $skill, $data) {
            $application = Application::create([
                'user_id'        => $user->id,
                'opportunity_id' => $opportunity->id,
                'skill_id'       => $skill->id,
                'availability'   => $data['availability'],
                'motivation'     => $data['motivation'],
                'status'         => 'Pending',
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title'   => 'New Application: ' . $opportunity->title,
                'message' => $user->name . ' applied for "' . $opportunity->title . '" using skill "' . $skill->skill_name . '" (' . $data['availability'] . ').',
                'type'    => 'APPLICATION',
            ]);

            return $application;
        });
    }

    public function updateApplicationStatus(int $adminId, int $applicationId, array $data): Application
    {
        return DB::transaction(function () use ($adminId, $applicationId, $data) {
            $application = Application::with(['user', 'opportunity'])->findOrFail($applicationId);

            $application->update([
                'status'        => $data['status'],
                'admin_remarks' => $data['admin_remarks'] ?? null,
            ]);

            $applicantName = $application->user->name ?? 'Applicant';
            $opportunityTitle = $application->opportunity->title ?? 'Livelihood Opportunity';

            Notification::create([
                'user_id' => $adminId,
                'title'   => 'Application ' . $data['status'] . ': ' . $opportunityTitle,
                'message' => $applicantName . '\'s application for "' . $opportunityTitle . '" was ' . $data['status'] . '.',
                'type'    => 'APPLICATION',
            ]);

            return $application;
        });
    }
}