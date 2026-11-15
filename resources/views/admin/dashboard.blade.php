@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <!-- Header Section -->
    <div class="bg-white p-6 rounded-3xl border border-sage-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-sage-800">Administrator Control Center</h1>
            <p class="text-gray-600 text-xs mt-1">Overview of community member accounts, roles, registered livelihood competencies, and support inquiries.</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Gidugang nga Quick Access Button padulong sa Inquiries -->
            <a href="{{ route('admin.inquiries.index') }}" class="px-4 py-2.5 bg-sage-700 hover:bg-sage-800 text-white font-semibold rounded-xl text-xs transition shadow-sm flex items-center gap-2">
                <span>📥</span> View Inquiries
            </a>
        </div>
    </div>

    <!-- Compact Metrics Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Total Accounts</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $users->count() }}</h3>
        </div>
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Active Miners</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $totalMiners ?? 0 }}</h3>
        </div>
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Administrators</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $totalAdmins ?? 0 }}</h3>
        </div>
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Registered Skills</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $totalSkills ?? 0 }}</h3>
        </div>
    </div>

    <!-- Community Member Records Table -->
    <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm space-y-3">
        <div>
            <h3 class="text-sm font-bold text-sage-800">Community Member Skills & Records</h3>
            <p class="text-[11px] text-gray-500">Track what skills each community member has registered into the alternative livelihood database.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                        <th class="py-2 px-2.5 font-bold">Member Name</th>
                        <th class="py-2 px-2.5 font-bold">Email / Phone</th>
                        <th class="py-2 px-2.5 font-bold">Skill Category</th>
                        <th class="py-2 px-2.5 font-bold">Registered Skill</th>
                        <th class="py-2 px-2.5 font-bold">Proficiency</th>
                        <th class="py-2 px-2.5 font-bold">System Role</th>
                        <th class="py-2 px-2.5 font-bold text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse($skills as $skill)
                        <tr class="hover:bg-sage-50/60 transition">
                            <td class="py-2 px-2.5 font-bold text-gray-800">{{ $skill->user->name ?? 'Unknown User' }}</td>
                            <td class="py-2 px-2.5 text-[10px] text-gray-600">
                                <div>{{ $skill->user->email ?? 'N/A' }}</div>
                                <div class="text-gray-400 text-[9px]">{{ $skill->user->phone_number ?? '' }}</div>
                            </td>
                            <td class="py-2 px-2.5">
                                <span class="bg-sage-100 text-sage-800 px-2 py-0.5 rounded-md text-[10px] font-semibold">
                                    {{ $skill->category }}
                                </span>
                            </td>
                            <td class="py-2 px-2.5 font-semibold text-gray-800">{{ $skill->skill_name }}</td>
                            <td class="py-2 px-2.5">
                                <span class="bg-white border border-sage-200 text-sage-700 px-1.5 py-0.5 rounded-md text-[10px]">
                                    {{ $skill->proficiency_level }}
                                </span>
                            </td>
                            <td class="py-2 px-2.5">
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold {{ optional($skill->user)->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst(optional($skill->user)->role ?? 'miner') }}
                                </span>
                            </td>
                            <td class="py-2 px-2.5 text-center">
                                @if($skill->user)
                                    <form action="{{ route('admin.users.toggleRole', $skill->user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-sage-600 hover:bg-sage-700 text-white text-[10px] font-semibold px-2 py-0.5 rounded-md shadow-sm transition">
                                            Toggle Role
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-400 text-xs">
                                No skills have been registered by community members yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection