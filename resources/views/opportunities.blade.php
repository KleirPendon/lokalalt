@extends($layout ?? 'layouts.app')

@section('content')
@php
    $isAdmin = auth()->user()->role === 'admin';
    $userApplications = $userApplications ?? collect();
    $userSkills = $userSkills ?? collect();
    $applications = $applications ?? collect();
@endphp

<div class="space-y-4">

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Header Banner -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Community Board</span>
            <h1 class="text-xl font-bold text-sage-800 mt-1">🌱 Livelihood Opportunities & Training</h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Explore alternative livelihood options, TESDA training programs, and local community cooperative projects.
            </p>
        </div>
        <span class="bg-sage-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm">
            {{ isset($opportunities) ? $opportunities->count() : 0 }} Active Posts
        </span>
    </div>

    <!-- Admin Post Opportunity Form (Only visible to Admins) -->
    @if($isAdmin)
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
        <h2 class="text-sm font-bold text-sage-800 flex items-center space-x-2">
            <span>➕</span>
            <span>Post New Livelihood Opportunity</span>
        </h2>
        <form action="{{ route('opportunities.store') }}" method="POST" class="space-y-3">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Opportunity Type / Tag</label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                        <option value="TESDA Program">TESDA Program</option>
                        <option value="LGU Micro-Job">LGU Micro-Job</option>
                        <option value="Community Grant">Community Grant</option>
                        <option value="Agricultural Advisory">Agricultural Advisory</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Title</label>
                    <input type="text" name="title" placeholder="e.g., Heavy Equipment Operator Training" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Description</label>
                <textarea name="description" rows="2" placeholder="Brief description of the program or grant..." required
                          class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs"></textarea>
            </div>

            <div>
                <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Location / Venue</label>
                <input type="text" name="location" placeholder="e.g., Surigao Municipal Hub" required
                       class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
            </div>

            <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-2.5 rounded-xl shadow-sm transition text-xs">
                Publish Opportunity
            </button>
        </form>
    </div>
    @endif

    <!-- Opportunities Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($opportunities ?? [] as $opp)
            @php
                $existingApp = $userApplications[$opp->id] ?? null;
            @endphp
            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $opp->type }}</span>
                        @if($isAdmin)
                            <form action="{{ route('opportunities.destroy', $opp->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1 bg-white border border-red-200 rounded-lg shadow-sm">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">{{ $opp->title }}</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed">
                        {{ $opp->description }}
                    </p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 {{ $opp->location }}</span>

                    @if(!$isAdmin)
                        @if($existingApp)
                            @php
                                $badgeClass = match($existingApp->status) {
                                    'Approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'Rejected' => 'bg-red-100 text-red-800 border-red-200',
                                    default    => 'bg-amber-100 text-amber-800 border-amber-200',
                                };
                            @endphp
                            <span class="text-[10px] font-bold px-2.5 py-1 rounded-full border {{ $badgeClass }}">
                                {{ $existingApp->status }}
                            </span>
                        @else
                            <button type="button"
                                    onclick="openApplyModal({{ $opp->id }}, @js($opp->title))"
                                    class="bg-sage-600 hover:bg-sage-700 text-white text-[11px] font-medium px-3 py-1.5 rounded-xl transition shadow-sm">
                                Apply Now
                            </button>
                        @endif
                    @else
                        <span class="text-[10px] text-gray-400 italic">Admin View (Monitoring)</span>
                    @endif
                </div>
            </div>
        @empty
            <!-- Fallback Static Cards kung wala pay database records -->
            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">TESDA Program</span>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">Agro-Forestry & Crop Production</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5">A comprehensive certification course covering sustainable organic farming and crop management.</p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 Surigao Hub</span>
                    <span class="text-[10px] text-gray-400 italic">Sample Post</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">LGU Micro-Job</span>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">Equipment Maintenance Co-op</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5">Transition heavy machinery skills into municipal infrastructure and maintenance operations.</p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 Municipal Center</span>
                    <span class="text-[10px] text-gray-400 italic">Sample Post</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Community Grant</span>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">Small Business Start-Up Grant</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5">Financial assistance and mentorship for launching local micro-businesses and cooperatives.</p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 Livelihood Desk</span>
                    <span class="text-[10px] text-gray-400 italic">Sample Post</span>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Admin Opportunity Applications Review Queue -->
    @if($isAdmin)
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-sm font-bold text-sage-800">📋 Submitted Opportunity Applications</h2>
                <p class="text-[11px] text-gray-500">Review resident screening details and approve or reject applications.</p>
            </div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-1 rounded-full">
                {{ $applications->count() }} Total
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                        <th class="py-2 px-2.5 font-bold">Applicant</th>
                        <th class="py-2 px-2.5 font-bold">Opportunity</th>
                        <th class="py-2 px-2.5 font-bold">Competency &amp; Availability</th>
                        <th class="py-2 px-2.5 font-bold">Motivation / Experience</th>
                        <th class="py-2 px-2.5 font-bold">Status</th>
                        <th class="py-2 px-2.5 font-bold text-center">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-sage-50/60 transition">
                            <td class="py-2.5 px-2.5 font-bold text-gray-800">
                                {{ $app->user->name ?? 'Unknown User' }}
                                <div class="text-[10px] font-normal text-gray-400">{{ $app->user->phone_number ?? '' }}</div>
                            </td>
                            <td class="py-2.5 px-2.5 font-semibold text-sage-800">
                                {{ $app->opportunity->title ?? 'Program Removed' }}
                            </td>
                            <td class="py-2.5 px-2.5 text-[11px] text-gray-700">
                                <div class="font-semibold">{{ $app->skill->skill_name ?? 'N/A' }}</div>
                                <div class="text-[10px] text-gray-500">{{ $app->availability ?? 'N/A' }}</div>
                            </td>
                            <td class="py-2.5 px-2.5 text-[11px] text-gray-600 max-w-xs">
                                {{ $app->motivation ?? 'No details provided.' }}
                            </td>
                            <td class="py-2.5 px-2.5">
                                @php
                                    $statusStyle = match($app->status) {
                                        'Approved' => 'bg-emerald-100 text-emerald-800',
                                        'Rejected' => 'bg-red-100 text-red-800',
                                        default    => 'bg-amber-100 text-amber-800',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $statusStyle }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td class="py-2.5 px-2.5 text-center whitespace-nowrap">
                                <form action="{{ route('admin.applications.status', $app->id) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="Approved">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-semibold px-2.5 py-1 rounded-md transition">
                                        Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.applications.status', $app->id) }}" method="POST" class="inline ml-1">
                                    @csrf
                                    <input type="hidden" name="status" value="Rejected">
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-[10px] font-semibold px-2.5 py-1 rounded-md transition">
                                        Reject
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-6 text-gray-400 text-xs">
                                No opportunity applications submitted yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Miner Application Screening Modal -->
    @if(!$isAdmin)
    <div id="applyModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-2.5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-sage-600">Application Screening Form</span>
                    <h3 id="applyModalTitle" class="text-base font-bold text-sage-800 mt-0.5">Apply for Opportunity</h3>
                </div>
                <button type="button" onclick="closeApplyModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            @if($userSkills->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 p-3 rounded-xl text-xs space-y-2">
                    <p class="font-semibold">You have no registered competencies yet.</p>
                    <p>Please register at least one skill in your Competency Registry before applying so the municipal team can review your profile.</p>
                    <a href="{{ route('registry') }}" class="inline-block mt-1 px-3 py-1.5 rounded-lg bg-sage-700 text-white font-semibold text-[11px]">
                        Go to Skills Registry
                    </a>
                </div>
            @else
                <form id="applyOpportunityForm" method="POST" action="" class="space-y-3">
                    @csrf

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 uppercase tracking-wider mb-1">
                            Supporting Competency
                        </label>
                        <select name="skill_id" required class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                            @foreach($userSkills as $skill)
                                <option value="{{ $skill->id }}">
                                    {{ $skill->skill_name }} ({{ $skill->category }} - {{ $skill->proficiency_level }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 uppercase tracking-wider mb-1">
                            Availability
                        </label>
                        <select name="availability" required class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                            <option value="Available Immediately">Available Immediately</option>
                            <option value="Needs Short Training First">Needs Short Training First</option>
                            <option value="Flexible / Part-Time">Flexible / Part-Time</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 uppercase tracking-wider mb-1">
                            Motivation &amp; Relevant Experience (min. 15 characters)
                        </label>
                        <textarea name="motivation" rows="3" required minlength="15" maxlength="1000"
                                  placeholder="Share your experience or why you want to join this livelihood program..."
                                  class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeApplyModal()" class="px-3.5 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm">
                            Submit Application
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
    function openApplyModal(opportunityId, title) {
        const modal = document.getElementById('applyModal');
        const form = document.getElementById('applyOpportunityForm');
        const modalTitle = document.getElementById('applyModalTitle');

        if (form) {
            form.action = `/opportunities/${opportunityId}/apply`;
        }
        if (modalTitle) {
            modalTitle.textContent = `Apply: ${title}`;
        }
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeApplyModal() {
        const modal = document.getElementById('applyModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
    </script>
    @endif

</div>
@endsection