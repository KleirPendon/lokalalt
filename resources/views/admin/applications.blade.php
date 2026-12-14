@extends('layouts.admin')

@section('content')
@php
    $applicationList = $applications ?? collect();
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

    <!-- Header Banner -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Screening Queue</span>
            <h1 class="text-xl font-bold text-sage-800 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <span>Submitted Opportunity Applications</span>
            </h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Review community member screening details and approve or reject livelihood program applications.
            </p>
        </div>
        <span class="bg-sage-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm">
            {{ $applicationList->count() }} Total
        </span>
    </div>

    <!-- Applications Table -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                        <th class="py-2.5 px-3 font-bold">Applicant</th>
                        <th class="py-2.5 px-3 font-bold">Opportunity</th>
                        <th class="py-2.5 px-3 font-bold">Competency &amp; Availability</th>
                        <th class="py-2.5 px-3 font-bold">Motivation / Experience</th>
                        <th class="py-2.5 px-3 font-bold">Status</th>
                        <th class="py-2.5 px-3 font-bold text-center">Decision</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse($applicationList as $app)
                        @php
                            $statusStyle = match($app->status) {
                                'Approved' => 'bg-emerald-100 text-emerald-800',
                                'Rejected' => 'bg-red-100 text-red-800',
                                default    => 'bg-amber-100 text-amber-800',
                            };
                            $competencyLabel = isset($app->skill) && $app->skill
                                ? trim($app->skill->skill_name . (!empty($app->skill->proficiency_level) ? ' (' . $app->skill->proficiency_level . ')' : ''))
                                : 'N/A';
                        @endphp
                        <tr onclick="handleApplicationRowClick(event, this)"
                            data-applicant='@json($app->user->name ?? "Unknown User")'
                            data-phone='@json($app->user->phone_number ?? "N/A")'
                            data-email='@json($app->user->email ?? "N/A")'
                            data-opportunity='@json($app->opportunity->title ?? "Program Removed")'
                            data-competency='@json($competencyLabel)'
                            data-availability='@json($app->availability ?? "N/A")'
                            data-motivation='@json($app->motivation ?? "No details provided.")'
                            data-status='@json($app->status ?? "Pending")'
                            data-date='@json(optional($app->created_at)->format("M d, Y • h:i A") ?? "N/A")'
                            class="hover:bg-sage-50/80 cursor-pointer transition">
                            <td class="py-3 px-3 font-bold text-sage-900">
                                {{ $app->user->name ?? 'Unknown User' }}
                                <div class="text-[10px] font-normal text-gray-400">{{ $app->user->phone_number ?? '' }}</div>
                            </td>
                            <td class="py-3 px-3 font-semibold text-sage-800">
                                {{ $app->opportunity->title ?? 'Program Removed' }}
                            </td>
                            <td class="py-3 px-3 text-[11px] text-gray-700">
                                <div class="font-semibold">{{ $app->skill->skill_name ?? 'N/A' }}</div>
                                <div class="text-[10px] text-gray-500">{{ $app->availability ?? 'N/A' }}</div>
                            </td>
                            <td class="py-3 px-3 text-[11px] text-gray-600 max-w-xs">
                                <p class="line-clamp-2 whitespace-pre-line">{{ $app->motivation ?? 'No details provided.' }}</p>
                            </td>
                            <td class="py-3 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $statusStyle }}">
                                    {{ $app->status }}
                                </span>
                            </td>
                            <td onclick="event.stopPropagation();" class="py-3 px-3 text-center whitespace-nowrap cursor-default">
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
                            <td colspan="6" class="text-center py-8 text-gray-400 text-xs">
                                No opportunity applications submitted yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Application Screening Details Modal -->
    <div id="applicationDetailModal"
         onclick="if (event.target === this) closeApplicationModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Application Screening</span>
                    <h3 id="modalAppApplicant" class="text-base font-bold text-sage-800 mt-1">Applicant Name</h3>
                    <p id="modalAppContact" class="text-[11px] text-gray-500">Contact details</p>
                </div>
                <button type="button" onclick="closeApplicationModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Opportunity</p>
                    <p id="modalAppOpportunity" class="font-semibold text-sage-800 mt-0.5">Opportunity Title</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Availability</p>
                    <p id="modalAppAvailability" class="font-semibold text-sage-800 mt-0.5">Availability</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Supporting Competency</p>
                    <p id="modalAppCompetency" class="font-semibold text-sage-800 mt-0.5">N/A</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Application Status</p>
                    <div class="mt-1">
                        <span id="modalAppStatus" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
                    </div>
                </div>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white space-y-1 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Motivation &amp; Experience</p>
                    <span id="modalAppDate" class="text-[10px] text-gray-400">Date</span>
                </div>
                <p id="modalAppMotivation" class="text-xs text-gray-700 leading-relaxed whitespace-pre-line pt-0.5">No details provided.</p>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeApplicationModal()" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function parseDatasetValue(rawValue, fallback) {
    if (!rawValue) return fallback;
    try {
        const parsed = JSON.parse(rawValue);
        return parsed ?? fallback;
    } catch (e) {
        return rawValue;
    }
}

function handleApplicationRowClick(event, el) {
    const selection = window.getSelection ? window.getSelection().toString().trim() : '';
    if (selection.length > 0) return;

    openApplicationModal(el);
}

function openApplicationModal(el) {
    const modal = document.getElementById('applicationDetailModal');
    if (!modal || !el) return;

    const applicant = parseDatasetValue(el.dataset.applicant, 'Unknown User');
    const phone = parseDatasetValue(el.dataset.phone, 'N/A');
    const email = parseDatasetValue(el.dataset.email, 'N/A');
    const opportunity = parseDatasetValue(el.dataset.opportunity, 'Program Removed');
    const competency = parseDatasetValue(el.dataset.competency, 'N/A');
    const availability = parseDatasetValue(el.dataset.availability, 'N/A');
    const motivation = parseDatasetValue(el.dataset.motivation, 'No details provided.');
    const status = parseDatasetValue(el.dataset.status, 'Pending');
    const date = parseDatasetValue(el.dataset.date, 'N/A');
    const statusBadge = document.getElementById('modalAppStatus');

    document.getElementById('modalAppApplicant').textContent = applicant;
    document.getElementById('modalAppContact').textContent = `${phone} • ${email}`;
    document.getElementById('modalAppOpportunity').textContent = opportunity;
    document.getElementById('modalAppAvailability').textContent = availability;
    document.getElementById('modalAppCompetency').textContent = competency;
    document.getElementById('modalAppMotivation').textContent = motivation;
    document.getElementById('modalAppDate').textContent = date;

    if (statusBadge) {
        statusBadge.textContent = status;
        statusBadge.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold ' + (
            status === 'Approved' ? 'bg-emerald-100 text-emerald-800' :
            status === 'Rejected' ? 'bg-red-100 text-red-800' :
            'bg-amber-100 text-amber-800'
        );
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeApplicationModal() {
    const modal = document.getElementById('applicationDetailModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeApplicationModal();
    }
});
</script>
@endsection