@extends($layout ?? 'layouts.app')

@section('content')
@php
    $isAdmin = auth()->user()?->role === 'admin';
    $userApplications = $userApplications ?? collect();
    $userSkills = $userSkills ?? collect();
    $searchTerm = trim((string) request('search', ''));

    $filteredOpportunities = collect($opportunities ?? [])->when($searchTerm !== '', function ($collection) use ($searchTerm) {
        $needle = mb_strtolower($searchTerm);
        return $collection->filter(function ($opp) use ($needle) {
            $haystack = mb_strtolower(implode(' ', [
                (string) ($opp->title ?? ''),
                (string) ($opp->type ?? ''),
                (string) ($opp->description ?? ''),
                (string) ($opp->location ?? ''),
            ]));
            return str_contains($haystack, $needle);
        });
    });
@endphp

<div class="space-y-4">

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
            <h1 class="text-xl font-bold text-sage-800 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Livelihood Opportunities &amp; Training</span>
            </h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Explore alternative livelihood options, TESDA training programs, and local community cooperative projects.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <span class="bg-sage-100 text-sage-800 font-bold text-xs px-3.5 py-2 rounded-xl">
                {{ $filteredOpportunities->count() }} Active {{ Str::plural('Post', $filteredOpportunities->count()) }}
            </span>

            @if($isAdmin)
                <button type="button"
                        onclick="openAddOpportunityModal()"
                        class="bg-sage-700 hover:bg-sage-800 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition inline-flex items-center gap-1.5">
                    <span>+</span>
                    <span>Add Opportunity</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Search Bar -->
    <form action="{{ route('opportunities') }}" method="GET" class="flex items-center gap-2">
        <div class="relative flex-1 max-w-md">
            <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ $searchTerm }}" placeholder="Filter by title, program type, or location..."
                   class="w-full pl-10 pr-4 py-2 rounded-xl bg-white border border-sage-200 text-xs text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-sage-600 transition">
        </div>
        @if($searchTerm !== '')
            <a href="{{ route('opportunities') }}" class="px-3 py-2 rounded-xl bg-white border border-sage-200 text-xs font-semibold text-gray-600 hover:bg-sage-50 transition">
                Clear
            </a>
        @endif
    </form>

    <!-- Opportunities Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($filteredOpportunities as $opp)
            @php
                $existingApp = $userApplications[$opp->id] ?? null;
                $oppStatusLabel = $isAdmin
                    ? 'Admin View (Monitoring)'
                    : ($existingApp->status ?? 'Open for Application');
            @endphp
            <div onclick="handleOpportunityCardClick(event, this)"
                 data-id="{{ $opp->id }}"
                 data-type='@json($opp->type ?? "Opportunity")'
                 data-title='@json($opp->title ?? "Untitled Opportunity")'
                 data-description='@json($opp->description ?? "No description provided.")'
                 data-location='@json($opp->location ?? "N/A")'
                 data-status='@json($oppStatusLabel)'
                 data-date='@json(optional($opp->created_at)->format("M d, Y") ?? "N/A")'
                 class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-400 hover:bg-sage-50/30 cursor-pointer transition">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $opp->type }}</span>
                        @if($isAdmin)
                            <form onclick="event.stopPropagation();" action="{{ route('opportunities.destroy', $opp->id) }}" method="POST" onsubmit="return confirm('Delete this opportunity?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1 bg-white border border-red-200 rounded-lg shadow-sm">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                    <h3 class="text-sm font-bold text-sage-900 mt-2">{{ $opp->title }}</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed line-clamp-3">
                        {{ $opp->description }}
                    </p>
                </div>

                <div class="pt-3 border-t border-sage-100 flex items-center justify-between gap-2">
                    <span class="text-[11px] text-sage-700 font-semibold inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-sage-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $opp->location }}</span>
                    </span>

                    <div onclick="event.stopPropagation();" class="cursor-default">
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
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-8 border border-sage-200 text-center text-xs text-gray-400">
                {{ $searchTerm !== '' ? 'No opportunities matched "' . $searchTerm . '".' : 'No livelihood opportunities posted yet.' }}
            </div>
        @endforelse
    </div>

    <!-- Opportunity Details Modal -->
    <div id="opportunityDetailModal"
         onclick="if (event.target === this) closeOpportunityDetailModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span id="modalOppType" class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Program Type</span>
                    <h3 id="modalOppTitle" class="text-base font-bold text-sage-800 mt-1.5">Opportunity Title</h3>
                </div>
                <button type="button" onclick="closeOpportunityDetailModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Location / Venue</p>
                    <p id="modalOppLocation" class="font-semibold text-sage-800 mt-0.5">Location</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Status / Posted</p>
                    <p id="modalOppStatus" class="font-semibold text-sage-800 mt-0.5">Status</p>
                    <p id="modalOppDate" class="text-[10px] text-gray-400 mt-0.5">Date</p>
                </div>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white space-y-1 text-xs">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Program Overview</p>
                <p id="modalOppDescription" class="text-xs text-gray-700 leading-relaxed whitespace-pre-line pt-0.5">Description</p>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeOpportunityDetailModal()" class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Close
                </button>
                @if(!$isAdmin)
                    <button type="button"
                            id="modalOppApplyBtn"
                            onclick="triggerApplyFromDetailModal()"
                            class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                        Apply Now
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Admin Add Opportunity Modal -->
    @if($isAdmin)
    <div id="addOpportunityModal"
         onclick="if (event.target === this) closeAddOpportunityModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-2.5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-sage-600">Community Board</span>
                    <h3 class="text-base font-bold text-sage-800 mt-0.5">+ Post New Livelihood Opportunity</h3>
                </div>
                <button type="button" onclick="closeAddOpportunityModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('opportunities.store') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Opportunity Type / Tag</label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                        <option value="TESDA Program" {{ old('type') === 'TESDA Program' ? 'selected' : '' }}>TESDA Program</option>
                        <option value="LGU Micro-Job" {{ old('type') === 'LGU Micro-Job' ? 'selected' : '' }}>LGU Micro-Job</option>
                        <option value="Community Grant" {{ old('type') === 'Community Grant' ? 'selected' : '' }}>Community Grant</option>
                        <option value="Agricultural Advisory" {{ old('type') === 'Agricultural Advisory' ? 'selected' : '' }}>Agricultural Advisory</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g., Heavy Equipment Operator Training" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Description</label>
                    <textarea name="description" rows="3" placeholder="Brief description of the program or grant..." required
                              class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Location / Venue</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g., Surigao Municipal Hub" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAddOpportunityModal()" class="px-3.5 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm">
                        Publish Opportunity
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openAddOpportunityModal() {
        const modal = document.getElementById('addOpportunityModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAddOpportunityModal() {
        const modal = document.getElementById('addOpportunityModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }
    </script>
    @endif

    <!-- Miner Application Screening Modal -->
    @if(!$isAdmin)
    <div id="applyModal"
         onclick="if (event.target === this) closeApplyModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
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
                                <option value="{{ $skill->id }}" {{ (string) old('skill_id') === (string) $skill->id ? 'selected' : '' }}>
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
                            <option value="Available Immediately" {{ old('availability') === 'Available Immediately' ? 'selected' : '' }}>Available Immediately</option>
                            <option value="Needs Short Training First" {{ old('availability') === 'Needs Short Training First' ? 'selected' : '' }}>Needs Short Training First</option>
                            <option value="Flexible / Part-Time" {{ old('availability') === 'Flexible / Part-Time' ? 'selected' : '' }}>Flexible / Part-Time</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold text-gray-600 uppercase tracking-wider mb-1">
                            Motivation &amp; Relevant Experience (min. 15 characters)
                        </label>
                        <textarea name="motivation" rows="3" required minlength="15" maxlength="1000"
                                  placeholder="Share your experience or why you want to join this livelihood program..."
                                  class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">{{ old('motivation') }}</textarea>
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

<script>
let selectedOpportunityForApply = null;

function parseOppDatasetValue(rawValue, fallback) {
    if (!rawValue) return fallback;
    try {
        const parsed = JSON.parse(rawValue);
        return parsed ?? fallback;
    } catch (e) {
        return rawValue;
    }
}

function handleOpportunityCardClick(event, el) {
    const selection = window.getSelection ? window.getSelection().toString().trim() : '';
    if (selection.length > 0) return;

    openOpportunityDetailModal(el);
}

function openOpportunityDetailModal(el) {
    const modal = document.getElementById('opportunityDetailModal');
    if (!modal || !el) return;

    const oppId = el.dataset.id || null;
    const oppType = parseOppDatasetValue(el.dataset.type, 'Opportunity');
    const oppTitle = parseOppDatasetValue(el.dataset.title, 'Untitled Opportunity');
    const oppDescription = parseOppDatasetValue(el.dataset.description, 'No description provided.');
    const oppLocation = parseOppDatasetValue(el.dataset.location, 'N/A');
    const oppStatus = parseOppDatasetValue(el.dataset.status, 'Open for Application');
    const oppDate = parseOppDatasetValue(el.dataset.date, 'N/A');

    selectedOpportunityForApply = { id: oppId, title: oppTitle };

    document.getElementById('modalOppType').textContent = oppType;
    document.getElementById('modalOppTitle').textContent = oppTitle;
    document.getElementById('modalOppDescription').textContent = oppDescription;
    document.getElementById('modalOppLocation').textContent = oppLocation;
    document.getElementById('modalOppStatus').textContent = oppStatus;
    document.getElementById('modalOppDate').textContent = oppDate !== 'N/A' ? `Posted ${oppDate}` : '';

    const applyBtn = document.getElementById('modalOppApplyBtn');
    if (applyBtn) {
        const alreadyApplied = oppStatus !== 'Open for Application';
        applyBtn.classList.toggle('hidden', alreadyApplied);
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeOpportunityDetailModal() {
    const modal = document.getElementById('opportunityDetailModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function triggerApplyFromDetailModal() {
    const current = selectedOpportunityForApply;
    closeOpportunityDetailModal();
    if (current && current.id && typeof openApplyModal === 'function') {
        openApplyModal(current.id, current.title);
    }
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeOpportunityDetailModal();
        if (typeof closeApplyModal === 'function') closeApplyModal();
        if (typeof closeAddOpportunityModal === 'function') closeAddOpportunityModal();
    }
});
</script>
@endsection