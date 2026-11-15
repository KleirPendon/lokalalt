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
        if (auth()->user()->role === 'admin') {
            return back()->with('error', 'Administrators are restricted to monitoring mode only.');
        }

        $request->validate([
            'category'          => 'required|string|max:255',
            'other_category'    => 'nullable|required_if:category,Others|string|max:255',
            'skill_name'        => 'required|string|max:255',
            'proficiency_level' => 'required|string|max:255',
        ]);

        $category = $request->category === 'Others' ? $request->other_category : $request->category;

        auth()->user()->skills()->create([
            'category'          => $category,
            'skill_name'        => $request->skill_name,
            'proficiency_level' => $request->proficiency_level,
        ]);

        return back()->with('success', 'Alternative livelihood competency registered successfully!');
    }

    public function destroy($id)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $skill = Skill::findOrFail($id);
        } else {
            $skill = $user->skills()->findOrFail($id);
        }

        $skill->delete();

        return back()->with('success', 'Competency removed from registry.');
    }

    public function notifications()
    {
        $layout = auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        $notifications = Notification::latest()->get();
        
        return view('notifications', compact('layout', 'notifications'));
    }

    public function sendSmsAlert(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized action.');
        }

        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string|max:160',
        ]);

        Notification::create([
            'user_id' => auth()->id(), // Gi-record kinsang Admin ang nagpadala
            'title'   => $request->title,
            'message' => $request->message,
            'type'    => 'ANNOUNCEMENT',
        ]);

        $recipientsCount = User::where('role', 'miner')->count();

        return back()->with('success', 'Web Broadcast successfully dispatched to ' . $recipientsCount . ' community workers!');
    }

    public function destroyNotification($id)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized action.');
        }

        $notification = Notification::findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notice removed successfully!');
    }

    public function opportunities()
    {
        $layout = auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        $opportunities = Opportunity::latest()->get();

        return view('opportunities', compact('layout', 'opportunities'));
    }

    public function storeOpportunity(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized action.');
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
        if (auth()->user()->role !== 'admin') {
            return back()->with('error', 'Unauthorized action.');
        }

        $opportunity = Opportunity::findOrFail($id);
        $opportunity->delete();

        return back()->with('success', 'Opportunity removed successfully!');
    }

    // Gidugang: Para sa pag-handle sa pag-apply sa mga oportunidad
    public function applyOpportunity($id)
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return back()->with('error', 'Administrators are restricted from applying to opportunities.');
        }

        $opportunity = Opportunity::findOrFail($id);

        $existing = Application::where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->first();

        if ($existing) {
            return back()->with('error', 'You have already submitted an application for this opportunity.');
        }

        Application::create([
            'user_id' => $user->id,
            'opportunity_id' => $opportunity->id,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Successfully applied for ' . $opportunity->title . '! The municipal team will review your application.');
    }

    public function contact()
    {
        $layout = auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
        return view('contact', compact('layout'));
    }

    public function storeContact(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Contact::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Inquiry sent successfully to the municipal support team!');
    }

    public function adminInquiries()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        $layout = 'layouts.admin';
        $inquiries = Contact::with('user')->latest()->get();
        
        return view('admin.inquiries', compact('layout', 'inquiries'));
    }

    // Gidugang: Para sa CSV Export feature
    public function exportCsv()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard');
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
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Unauthorized action.');
        }

        $skills = Skill::with('user')->get();
        $totalMiners = User::where('role', 'miner')->count();
        $totalSkills = Skill::count();

        return view('admin.reports', compact('skills', 'totalMiners', 'totalSkills'));
    }
}