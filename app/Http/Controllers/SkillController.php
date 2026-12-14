<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OpportunityService;
use App\Services\SkillService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use RuntimeException;

class SkillController extends Controller
{
    public function __construct(
        protected SkillService $skillService,
        protected OpportunityService $opportunityService
    ) {}

    public function index()
    {
        $user = $this->requireUser();
        $data = $this->skillService->getDashboardData($user);

        return view('dashboard', $data);
    }

    public function registry()
    {
        $user = $this->requireUser();
        $data = $this->skillService->getRegistryData($user);

        return view('registry', $data);
    }

    public function store(Request $request)
    {
        $user = $this->requireUser();

        if ($user->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot register miner skills.');
        }

        $validated = $request->validate([
            'category'          => 'required|string|max:255',
            'other_category'    => 'nullable|required_if:category,Others|string|max:255',
            'skill_name'        => 'required|string|max:255',
            'proficiency_level' => 'required|string|max:255',
        ]);

        $this->skillService->createSkill($user, $validated);

        return back()->with('success', 'Alternative livelihood competency registered successfully!');
    }

    public function destroy($id)
    {
        $user = $this->requireUser();

        if ($user->role !== 'admin' && !$user->skills()->whereKey($id)->exists()) {
            abort(403, 'Unauthorized action. You can only delete your own skill.');
        }

        $this->skillService->deleteSkill($user, (int) $id);

        return back()->with('success', 'Competency removed from registry.');
    }

    public function notifications()
    {
        $user = $this->requireUser();
        $data = $this->skillService->getNotifications($user);

        return view('notifications', $data);
    }

    public function sendSmsAlert(Request $request)
    {
        $user = $this->requireAdmin();

        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string|max:250',
        ]);

        $recipientsCount = $this->skillService->sendBroadcast($user->id, $validated);

        return back()->with('success', 'Web Broadcast successfully dispatched to ' . $recipientsCount . ' community workers!');
    }

    public function destroyNotification($id)
    {
        $this->requireAdmin();
        $this->skillService->deleteNotification((int) $id);

        return back()->with('success', 'Notice removed successfully!');
    }

    public function opportunities()
    {
        $user = $this->requireUser();
        $data = $this->opportunityService->getOpportunitiesData($user);

        return view('opportunities', $data);
    }

    public function storeOpportunity(Request $request)
    {
        $this->requireAdmin();

        $validated = $request->validate([
            'type'        => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
        ]);

        $this->opportunityService->createOpportunity($validated);

        return back()->with('success', 'Livelihood opportunity published successfully!');
    }

    public function destroyOpportunity($id)
    {
        $this->requireAdmin();
        $this->opportunityService->deleteOpportunity((int) $id);

        return back()->with('success', 'Opportunity removed successfully!');
    }

    // Miner submits screening form from modal instead of one-click direct apply
    public function applyOpportunity(Request $request, $id)
    {
        $user = $this->requireUser();

        if ($user->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot apply to opportunities.');
        }

        $validated = $request->validate([
            'skill_id'     => [
                'required',
                Rule::exists('skills', 'id')->where(fn ($query) => $query->where('user_id', $user->id)),
            ],
            'availability' => 'required|string|max:100',
            'motivation'   => 'required|string|min:15|max:1000',
        ], [
            'skill_id.exists' => 'Please select a valid skill registered under your account.',
        ]);

        try {
            $application = $this->opportunityService->submitApplication($user, (int) $id, $validated);
            $opportunityTitle = $application->opportunity->title ?? 'the opportunity';

            return back()->with('success', 'Application submitted for ' . $opportunityTitle . '! Please wait for municipal review.');
        } catch (RuntimeException|InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function adminApplications()
    {
        $this->requireAdmin();

        $layout = 'layouts.admin';
        $applications = $this->opportunityService->getAdminApplications();

        return view('admin.applications', compact('layout', 'applications'));
    }

    // Admin approves or rejects a miner's application
    public function updateApplicationStatus(Request $request, $id)
    {
        $user = $this->requireAdmin();

        $validated = $request->validate([
            'status'        => 'required|in:Approved,Rejected',
            'admin_remarks' => 'nullable|string|max:255',
        ]);

        try {
            $this->opportunityService->updateApplicationStatus($user->id, (int) $id, $validated);

            return back()->with('success', 'Application marked as ' . $validated['status'] . '!');
        } catch (RuntimeException|InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function contact()
    {
        $user = $this->requireUser();
        $layout = $user->role === 'admin' ? 'layouts.admin' : 'layouts.app';

        return view('contact', compact('layout'));
    }

    public function storeContact(Request $request)
    {
        $user = $this->requireUser();

        if ($user->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot submit miner inquiries.');
        }

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $this->skillService->createInquiry($user->id, $validated);

        return back()->with('success', 'Inquiry sent successfully to the municipal support team!');
    }

    public function adminInquiries()
    {
        $this->requireAdmin();

        $layout = 'layouts.admin';
        $inquiries = $this->skillService->getInquiries();

        return view('admin.inquiries', compact('layout', 'inquiries'));
    }

    // CSV Export feature
    public function exportCsv()
    {
        $this->requireAdmin();

        $export = $this->skillService->getCsvExportData();

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $export['fileName'] . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($export) {
            $file = fopen('php://output', 'w');

            fputcsv($file, $export['headers'], ',', '"', '\\');

            foreach ($export['rows'] as $row) {
                fputcsv($file, $row, ',', '"', '\\');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Printable Reports & PDF view
    public function reportsIndex()
    {
        $this->requireAdmin();
        $data = $this->skillService->getReportsSummary();

        return view('admin.reports', $data);
    }

    private function requireUser(): User
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        return $user;
    }

    private function requireAdmin(): User
    {
        $user = $this->requireUser();

        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can perform this action.');
        }

        return $user;
    }
}