@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <!-- Header Card -->
    <div class="bg-white p-6 rounded-3xl border border-sage-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-sage-800">System Reports & Analytics</h1>
            <p class="text-gray-600 text-xs mt-1">Generate and export official registry summaries for municipal planning and decision-making.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.export.csv') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-xl text-xs transition shadow-sm flex items-center gap-2">
                <span>📊</span> Export CSV
            </a>
            <button onclick="window.print()" class="px-4 py-2.5 bg-sage-700 hover:bg-sage-800 text-white font-semibold rounded-xl text-xs transition shadow-sm flex items-center gap-2">
                <span>📄</span> Print / Save as PDF
            </button>
        </div>
    </div>

    <!-- Printable Report Container -->
    <div class="bg-white rounded-2xl p-6 border border-sage-200 shadow-sm space-y-6">
        <div class="border-b border-gray-200 pb-4 flex justify-between items-center">
            <div>
                <h2 class="text-lg font-bold text-sage-900">LokalAlt Livelihood Transition & Skills Report</h2>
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
                <h3 class="text-xl font-bold text-sage-800">{{ $totalMiners }}</h3>
            </div>
            <div class="p-4 bg-sage-50 rounded-xl border border-sage-200">
                <p class="text-[10px] font-bold text-gray-500 uppercase">Total Registered Skills</p>
                <h3 class="text-xl font-bold text-sage-800">{{ $totalSkills }}</h3>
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
                    @forelse($skills as $skill)
                        <tr class="hover:bg-sage-50/60">
                            <td class="py-3 px-3 font-bold text-gray-800">{{ $skill->user->name ?? 'Unknown' }}</td>
                            <td class="py-3 px-3 text-sage-700 font-semibold">{{ $skill->category }}</td>
                            <td class="py-3 px-3 text-gray-800">{{ $skill->skill_name }}</td>
                            <td class="py-3 px-3">{{ $skill->proficiency_level }}</td>
                            <td class="py-3 px-3 text-gray-500 text-[10px]">{{ $skill->created_at->format('M d, Y') }}</td>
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

</div>
@endsection