@extends('layouts.admin')

@section('content')
@php
    $reportSkills = $skills ?? collect();
@endphp

<div class="space-y-4">

    <!-- Header Banner (Consistent with Applications / Inquiries / Opportunities) -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3 print:hidden">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Official Summaries</span>
            <h1 class="text-xl font-bold text-sage-800 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
                <span>System Reports &amp; Analytics</span>
            </h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Generate and export official registry summaries for municipal planning and decision-making.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.export.csv') }}"
               class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-xs transition shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Export CSV</span>
            </a>

            <button type="button" onclick="window.print()"
                    class="px-4 py-2 bg-sage-700 hover:bg-sage-800 text-white font-semibold rounded-xl text-xs transition shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Print / Save as PDF</span>
            </button>
        </div>
    </div>

    <!-- Printable Report Container -->
    <div class="bg-white rounded-2xl p-6 border border-sage-200 shadow-sm space-y-6">
        <div class="border-b border-gray-200 pb-4 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-sage-900">LokalAlt Livelihood Transition &amp; Skills Report</h2>
                <p class="text-xs text-gray-500">Generated on: {{ date('F d, Y • h:i A') }}</p>
            </div>
            <div class="text-right">
                <span class="text-xs font-bold text-sage-700 bg-sage-100 px-3 py-1 rounded-full">Official Summary</span>
            </div>
        </div>

        <!-- Summary Metrics -->
        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-sage-50 rounded-xl border border-sage-200">
                <p class="text-[10px] font-bold text-gray-500 uppercase">Total Registered Miners</p>
                <h3 class="text-xl font-bold text-sage-800">{{ $totalMiners ?? 0 }}</h3>
            </div>
            <div class="p-4 bg-sage-50 rounded-xl border border-sage-200">
                <p class="text-[10px] font-bold text-gray-500 uppercase">Total Registered Skills</p>
                <h3 class="text-xl font-bold text-sage-800">{{ $totalSkills ?? 0 }}</h3>
            </div>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                        <th class="py-2.5 px-3 font-bold">Member Name</th>
                        <th class="py-2.5 px-3 font-bold">Skill Category</th>
                        <th class="py-2.5 px-3 font-bold">Registered Skill</th>
                        <th class="py-2.5 px-3 font-bold">Proficiency</th>
                        <th class="py-2.5 px-3 font-bold">Date Registered</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse($reportSkills as $skill)
                        @php
                            $registeredDate = optional($skill->created_at)->format('M d, Y') ?? 'N/A';
                        @endphp
                        <tr onclick="openMinerModal(this)"
                            data-name="{{ $skill->user->name ?? 'Unknown' }}"
                            data-email="{{ $skill->user->email ?? 'N/A' }}"
                            data-phone="{{ $skill->user->phone_number ?: 'N/A' }}"
                            data-role="{{ ucfirst($skill->user->role ?? 'miner') }}"
                            data-category="{{ $skill->category }}"
                            data-skill="{{ $skill->skill_name }}"
                            data-proficiency="{{ $skill->proficiency_level }}"
                            data-date="{{ $registeredDate }}"
                            class="hover:bg-sage-50/80 cursor-pointer transition">
                            <td class="py-3 px-3 font-bold text-sage-900">{{ $skill->user->name ?? 'Unknown' }}</td>
                            <td class="py-3 px-3 text-sage-700 font-semibold">{{ $skill->category }}</td>
                            <td class="py-3 px-3 text-gray-800">{{ $skill->skill_name }}</td>
                            <td class="py-3 px-3 text-gray-700">{{ $skill->proficiency_level }}</td>
                            <td class="py-3 px-3 text-gray-500 text-[10px]">{{ $registeredDate }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-400 text-xs">No records found for reporting.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Miner Profile & Skill Detail Modal -->
    <div id="minerDetailModal"
         onclick="if (event.target === this) closeMinerModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4 print:hidden">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Member Record</span>
                    <h3 id="modalMinerName" class="text-base font-bold text-sage-800 mt-1">Member Name</h3>
                    <p id="modalMinerEmail" class="text-[11px] text-gray-500">email@example.com</p>
                </div>
                <button type="button" onclick="closeMinerModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Phone Number</p>
                    <p id="modalMinerPhone" class="font-semibold text-sage-800 mt-0.5">N/A</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Account Role</p>
                    <p id="modalMinerRole" class="font-semibold text-sage-800 mt-0.5">Miner</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Skill Category</p>
                    <p id="modalSkillCategory" class="font-semibold text-sage-800 mt-0.5">N/A</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Proficiency</p>
                    <p id="modalSkillProficiency" class="font-semibold text-sage-800 mt-0.5">N/A</p>
                </div>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white flex items-center justify-between text-xs">
                <div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Registered Competency</p>
                    <p id="modalSkillName" class="font-bold text-sage-800 mt-0.5">Skill Name</p>
                </div>
                <span id="modalSkillDate" class="text-[10px] text-gray-400">Date</span>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeMinerModal()" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function openMinerModal(el) {
    const modal = document.getElementById('minerDetailModal');
    if (!modal || !el) return;

    document.getElementById('modalMinerName').textContent = el.dataset.name || 'Unknown';
    document.getElementById('modalMinerEmail').textContent = el.dataset.email || 'N/A';
    document.getElementById('modalMinerPhone').textContent = el.dataset.phone || 'N/A';
    document.getElementById('modalMinerRole').textContent = el.dataset.role || 'Miner';
    document.getElementById('modalSkillCategory').textContent = el.dataset.category || 'N/A';
    document.getElementById('modalSkillProficiency').textContent = el.dataset.proficiency || 'N/A';
    document.getElementById('modalSkillName').textContent = el.dataset.skill || 'N/A';
    document.getElementById('modalSkillDate').textContent = el.dataset.date || '';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeMinerModal() {
    const modal = document.getElementById('minerDetailModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeMinerModal();
    }
});
</script>
@endsection