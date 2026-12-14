<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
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

        return compact(
            'layout',
            'opportunities',
            'userApplications',
            'userSkills'
        );
    }

    public function getAdminApplications(): Collection
    {
        return Application::with(['user', 'opportunity', 'skill'])->latest()->get();
    }

    public function createOpportunity(array $data): Opportunity
    {
        return Opportunity::create([
            'type'        => trim((string) $data['type']),
            'title'       => trim((string) $data['title']),
            'description' => trim((string) $data['description']),
            'location'    => trim((string) $data['location']),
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

        $opportunity = Opportunity::findOrFail($opportunityId);

        return DB::transaction(function () use ($user, $opportunity, $data) {
            $skill = $user->skills()->lockForUpdate()->find($data['skill_id']);
            if (!$skill) {
                throw new InvalidArgumentException('Selected skill does not belong to your account.');
            }

            $alreadyApplied = Application::where('user_id', $user->id)
                ->where('opportunity_id', $opportunity->id)
                ->lockForUpdate()
                ->exists();

            if ($alreadyApplied) {
                throw new RuntimeException('You have already submitted an application for this opportunity.');
            }

            $application = Application::create([
                'user_id'        => $user->id,
                'opportunity_id' => $opportunity->id,
                'skill_id'       => $skill->id,
                'availability'   => trim((string) $data['availability']),
                'motivation'     => trim((string) $data['motivation']),
                'status'         => 'Pending',
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title'   => 'Application Submitted: ' . $opportunity->title,
                'message' => 'Your application for "' . $opportunity->title . '" using "' . $skill->skill_name . '" (' . $application->availability . ') is now Pending review.',
                'type'    => 'APPLICATION',
            ]);

            return $application;
        });
    }

    public function updateApplicationStatus(int $adminId, int $applicationId, array $data): Application
    {
        return DB::transaction(function () use ($adminId, $applicationId, $data) {
            $application = Application::with(['user', 'opportunity'])->lockForUpdate()->findOrFail($applicationId);
            $cleanRemarks = isset($data['admin_remarks']) && trim((string) $data['admin_remarks']) !== ''
                ? trim((string) $data['admin_remarks'])
                : null;

            $application->update([
                'status'        => trim((string) $data['status']),
                'admin_remarks' => $cleanRemarks,
            ]);

            $applicantName = $application->user->name ?? 'Applicant';
            $opportunityTitle = $application->opportunity->title ?? 'Livelihood Opportunity';
            $statusLabel = $application->status;

            // Notify the applicant so they see updates in their Web Alerts
            if ($application->user_id) {
                Notification::create([
                    'user_id' => $application->user_id,
                    'title'   => 'Application ' . $statusLabel . ': ' . $opportunityTitle,
                    'message' => 'Your application for "' . $opportunityTitle . '" is now ' . $statusLabel . ($cleanRemarks ? ' — Remarks: ' . $cleanRemarks : '.'),
                    'type'    => 'APPLICATION',
                ]);
            }

            // Also log/notify the admin who updated it if different from applicant
            if ($adminId && $adminId !== $application->user_id) {
                Notification::create([
                    'user_id' => $adminId,
                    'title'   => 'Updated Application (' . $statusLabel . '): ' . $opportunityTitle,
                    'message' => $applicantName . '\'s application for "' . $opportunityTitle . '" was marked as ' . $statusLabel . '.',
                    'type'    => 'APPLICATION',
                ]);
            }

            return $application;
        });
    }
}