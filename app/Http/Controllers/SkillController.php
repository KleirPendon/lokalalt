<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use App\Models\User;
use App\Models\Skill;
use App\Models\Notification;
use App\Models\Opportunity;
use App\Models\Contact;
use App\Models\Application;

class SkillController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        $decryptedId = null;
        try {
            if ($user->text_government_id_number) {
                $decryptedId = Crypt::decryptString($user->text_government_id_number);
            }
        } catch (\Exception $e) {
            $decryptedId = $user->text_government_id_number;
        }

        $skills = $user->skills()->latest()->get();

        return view('dashboard', compact('skills', 'decryptedId'));
    }

    public function registry()
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        if ($user->role === 'admin') {
            $skills = Skill::with('user')->latest()->get();
            return view('registry', [
                'skills' => $skills,
                'layout' => 'layouts.admin'
            ]);
        }

        $skills = $user->skills()->latest()->get();
        return view('registry', [
            'skills' => $skills,
            'layout' => 'layouts.app'
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user || $user->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot register miner skills.');
        }

        $request->validate([
            'category'          => 'required|string|max:255',
            'other_category'    => 'nullable|required_if:category,Others|string|max:255',
            'skill_name'        => 'required|string|max:255',
            'proficiency_level' => 'required|string|max:255',
        ]);

        $category = $request->category === 'Others' ? $request->other_category : $request->category;

        $user->skills()->create([
            'category'          => $category,
            'skill_name'        => $request->skill_name,
            'proficiency_level' => $request->proficiency_level,
        ]);

        return back()->with('success', 'Alternative livelihood competency registered successfully!');
    }

    public function destroy($id)
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        $skill = Skill::findOrFail($id);

        if ($user->role !== 'admin' && $skill->user_id !== $user->id) {
            abort(403, 'Unauthorized action. You can only delete your own skill.');
        }

        $skill->delete();

        return back()->with('success', 'Competency removed from registry.');
    }

    public function notifications()
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        $layout = $user->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        $notifications = Notification::latest()->get();

        return view('notifications', compact('layout', 'notifications'));
    }

    public function sendSmsAlert(Request $request)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can send broadcasts.');
        }

        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string|max:160',
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title'   => $request->title,
            'message' => $request->message,
            'type'    => 'ANNOUNCEMENT',
        ]);

        $recipientsCount = User::where('role', 'miner')->count();

        return back()->with('success', 'Web Broadcast successfully dispatched to ' . $recipientsCount . ' community workers!');
    }

    public function destroyNotification($id)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can delete notifications.');
        }

        $notification = Notification::findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notice removed successfully!');
    }

    public function opportunities()
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        $layout = $user->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        $opportunities = Opportunity::latest()->get();

        // Miner: existing applications (keyed by opportunity_id) & registered skills for modal selection
        $userApplications = $user->role === 'miner'
            ? Application::where('user_id', $user->id)->get()->keyBy('opportunity_id')
            : collect();

        $userSkills = $user->role === 'miner'
            ? $user->skills()->latest()->get()
            : collect();

        // Admin: all submitted applications for review queue
        $applications = $user->role === 'admin'
            ? Application::with(['user', 'opportunity', 'skill'])->latest()->get()
            : collect();

        return view('opportunities', compact(
            'layout',
            'opportunities',
            'userApplications',
            'userSkills',
            'applications'
        ));
    }

    public function storeOpportunity(Request $request)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can publish opportunities.');
        }

        $request->validate([
            'type'        => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
        ]);

        Opportunity::create([
            'type'        => $request->type,
            'title'       => $request->title,
            'description' => $request->description,
            'location'    => $request->location,
        ]);

        return back()->with('success', 'Livelihood opportunity published successfully!');
    }

    public function destroyOpportunity($id)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can delete opportunities.');
        }

        $opportunity = Opportunity::findOrFail($id);
        $opportunity->delete();

        return back()->with('success', 'Opportunity removed successfully!');
    }

    // Miner submits screening form from modal instead of one-click direct apply
    public function applyOpportunity(Request $request, $id)
    {
        $user = auth()->user();

        if (!$user || $user->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot apply to opportunities.');
        }

        if ($user->skills()->count() === 0) {
            return back()->with('error', 'Please register at least one skill in your Competency Registry before applying.');
        }

        $validated = $request->validate([
            'skill_id'     => 'required|exists:skills,id',
            'availability' => 'required|string|max:100',
            'motivation'   => 'required|string|min:15|max:1000',
        ]);

        $skill = $user->skills()->findOrFail($validated['skill_id']);
        $opportunity = Opportunity::findOrFail($id);

        $existing = Application::where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already submitted an application for this opportunity.');
        }

        Application::create([
            'user_id'        => $user->id,
            'opportunity_id' => $opportunity->id,
            'skill_id'       => $skill->id,
            'availability'   => $validated['availability'],
            'motivation'     => $validated['motivation'],
            'status'         => 'Pending',
        ]);

        // Notify when someone applies to an opportunity
        Notification::create([
            'user_id' => $user->id,
            'title'   => 'New Application: ' . $opportunity->title,
            'message' => $user->name . ' applied for "' . $opportunity->title . '" using skill "' . $skill->skill_name . '" (' . $validated['availability'] . ').',
            'type'    => 'APPLICATION',
        ]);

        return back()->with('success', 'Application submitted for ' . $opportunity->title . '! Please wait for municipal review.');
    }

    // Admin approves or rejects a miner's application
    public function updateApplicationStatus(Request $request, $id)
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can update application status.');
        }

        $validated = $request->validate([
            'status'        => 'required|in:Approved,Rejected',
            'admin_remarks' => 'nullable|string|max:255',
        ]);

        $application = Application::with(['user', 'opportunity'])->findOrFail($id);

        $application->update([
            'status'        => $validated['status'],
            'admin_remarks' => $validated['admin_remarks'] ?? null,
        ]);

        $applicantName = $application->user->name ?? 'Applicant';
        $opportunityTitle = $application->opportunity->title ?? 'Livelihood Opportunity';

        // Notify when an application is Approved or Rejected
        Notification::create([
            'user_id' => $user->id,
            'title'   => 'Application ' . $validated['status'] . ': ' . $opportunityTitle,
            'message' => $applicantName . '\'s application for "' . $opportunityTitle . '" was ' . $validated['status'] . '.',
            'type'    => 'APPLICATION',
        ]);

        return back()->with('success', 'Application marked as ' . $validated['status'] . '!');
    }

    public function contact()
    {
        $user = auth()->user();

        if (!$user) {
            abort(403, 'Unauthorized access.');
        }

        $layout = $user->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        return view('contact', compact('layout'));
    }

    public function storeContact(Request $request)
    {
        $user = auth()->user();

        if (!$user || $user->role === 'admin') {
            abort(403, 'Unauthorized action. Administrators cannot submit miner inquiries.');
        }

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Contact::create([
            'user_id' => $user->id,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Inquiry sent successfully to the municipal support team!');
    }

    public function adminInquiries()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can view inquiries.');
        }

        $layout = 'layouts.admin';
        $inquiries = Contact::with('user')->latest()->get();

        return view('admin.inquiries', compact('layout', 'inquiries'));
    }

    // Gidugang: Para sa CSV Export feature
    public function exportCsv()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can export CSV.');
        }

        $fileName = 'lokalalt_skills_registry_' . date('Y-m-d') . '.csv';
        $skills = Skill::with('user')->get();

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($skills) {
            $file = fopen('php://output', 'w');

            // CSV Headers
            fputcsv($file, ['Member Name', 'Email', 'Skill Category', 'Registered Skill', 'Proficiency Level', 'Date Registered']);

            // CSV Rows
            foreach ($skills as $skill) {
                fputcsv($file, [
                    $skill->user->name ?? 'Unknown',
                    $skill->user->email ?? 'N/A',
                    $skill->category,
                    $skill->skill_name,
                    $skill->proficiency_level,
                    $skill->created_at->format('Y-m-d H:i')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Gidugang: Para sa Printable Reports & PDF view
    public function reportsIndex()
    {
        $user = auth()->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'Unauthorized action. Only administrators can view reports.');
        }

        $skills = Skill::with('user')->get();
        $totalMiners = User::where('role', 'miner')->count();
        $totalSkills = Skill::count();

        return view('admin.reports', compact('skills', 'totalMiners', 'totalSkills'));
    }
}