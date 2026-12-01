@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $skills = $user->skills ?? collect();
    $skillCount = $skills->count();
@endphp

<div class="max-w-5xl mx-auto space-y-8">

    <!-- 1. Top Search & Quick Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form action="{{ route('opportunities') }}" method="GET" class="relative flex-1 max-w-md">
            <svg class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" placeholder="Search livelihood programs or skills..."
                   class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-white border border-sage-200 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-sage-600 transition">
        </form>

        <div class="flex items-center gap-3 self-end sm:self-auto">
            <a href="{{ route('registry') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-sage-700 hover:bg-sage-800 text-white text-sm font-semibold shadow-sm transition">
                <span>+ Add Skill</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- 2. Featured Welcome Banner (Inspired by the Hero Banner) -->
    <div class="rounded-3xl bg-gradient-to-r from-sage-700 via-sage-600 to-emerald-700 text-white p-7 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="space-y-3 max-w-xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-medium tracking-wide">
                <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                <span>Verified {{ ucfirst($user->role) }} &bull; AES-256 Protected</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                Welcome back, {{ $user->name }}!
            </h1>

            <p class="text-sm text-sage-100 leading-relaxed">
                You currently have <strong class="text-white">{{ $skillCount }} {{ Str::plural('competency', $skillCount) }}</strong> registered.
                Review your livelihood transition steps, check active alerts, or explore new local programs.
            </p>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ route('opportunities') }}"
                   class="px-5 py-2.5 rounded-xl bg-white text-sage-800 hover:bg-sage-50 text-xs sm:text-sm font-bold shadow-sm transition">
                    Explore Programs
                </a>
                <button type="button" onclick="toggleIdVisibility()"
                        class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs sm:text-sm font-medium transition">
                    <span id="id-banner-label">ID: {{ $decryptedId }}</span> &bull; <span id="toggle-id-btn" class="underline">Hide</span>
                </button>
            </div>
        </div>

        <!-- Compact Member Summary Panel inside Banner -->
        <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-5 min-w-[240px] space-y-2.5 text-xs">
            <div class="flex items-center justify-between border-b border-white/15 pb-2">
                <span class="uppercase tracking-wider text-sage-100 font-semibold">Member Profile</span>
                <span class="px-2 py-0.5 rounded-md bg-emerald-400/20 text-emerald-200 font-semibold">Active</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200">Email</span>
                <span class="font-medium text-white truncate">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200">Phone</span>
                <span class="font-medium text-white">{{ $user->phone_number ?? 'N/A' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200">Status</span>
                <span class="font-semibold text-emerald-200">{{ $skillCount > 0 ? 'In Progress' : 'Getting Started' }}</span>
            </div>
        </div>
    </div>

    <!-- 3. Horizontal Category / Quick Focus Strip (Inspired by "You Need to Hire" Tiles) -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-sage-800">Livelihood &amp; Registry Focus</h2>
            <a href="{{ route('registry') }}"
               class="px-3.5 py-1.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold transition">
                View All
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Tile 1: Agriculture -->
            <a href="{{ route('registry') }}" class="bg-white rounded-2xl p-5 border border-sage-100 hover:border-sage-400 hover:shadow-sm transition text-center group">
                <div class="w-11 h-11 mx-auto rounded-xl bg-emerald-600 text-white flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-sage-800">Farming &amp; Agri</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $skillCount }} {{ Str::plural('Skill', $skillCount) }}</p>
            </a>

            <!-- Tile 2: Technical & Trades -->
            <a href="{{ route('registry') }}" class="bg-white rounded-2xl p-5 border border-sage-100 hover:border-sage-400 hover:shadow-sm transition text-center">
                <div class="w-11 h-11 mx-auto rounded-xl bg-amber-500 text-white flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-sage-800">Vocational Trade</p>
                <p class="text-xs text-gray-400 mt-0.5">TESDA Tracks</p>
            </a>

            <!-- Tile 3: Opportunities -->
            <a href="{{ route('opportunities') }}" class="bg-white rounded-2xl p-5 border border-sage-100 hover:border-sage-400 hover:shadow-sm transition text-center">
                <div class="w-11 h-11 mx-auto rounded-xl bg-sage-700 text-white flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-sage-800">Opportunities</p>
                <p class="text-xs text-gray-400 mt-0.5">Open Placements</p>
            </a>

            <!-- Tile 4: Notifications -->
            <a href="{{ route('notifications') }}" class="bg-white rounded-2xl p-5 border border-sage-100 hover:border-sage-400 hover:shadow-sm transition text-center">
                <div class="w-11 h-11 mx-auto rounded-xl bg-sky-600 text-white flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-sage-800">Web Alerts</p>
                <p class="text-xs text-gray-400 mt-0.5">Active Updates</p>
            </a>

            <!-- Tile 5: Support & Contact -->
            <a href="{{ route('contact') }}" class="bg-white rounded-2xl p-5 border border-sage-100 hover:border-sage-400 hover:shadow-sm transition text-center">
                <div class="w-11 h-11 mx-auto rounded-xl bg-purple-600 text-white flex items-center justify-center mb-3 shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </div>
                <p class="text-sm font-bold text-sage-800">Support Desk</p>
                <p class="text-xs text-gray-400 mt-0.5">Send Inquiry</p>
            </a>
        </div>
    </div>

    <!-- 4. Clean Progress Table (Inspired by "Recruitment Progress" Table) -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-lg font-bold text-sage-800">Transition &amp; Competency Progress</h2>
            <a href="{{ route('registry') }}"
               class="px-3.5 py-1.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold transition">
                View All
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-sage-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-xs font-medium text-gray-400">
                        <th class="py-3.5 px-6">Competency / Milestone</th>
                        <th class="py-3.5 px-6">Category / Stage</th>
                        <th class="py-3.5 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($skills as $skill)
                        <tr class="hover:bg-sage-50/70 transition">
                            <td class="py-4 px-6 font-semibold text-sage-800">
                                {{ $skill->skill_name ?? $skill->name ?? 'Registered Competency' }}
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                {{ $skill->category ?? 'Livelihood Registry' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-sage-800">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    {{ $skill->proficiency ?? 'Verified' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="hover:bg-sage-50/70 transition">
                            <td class="py-4 px-6 font-semibold text-sage-800">Step 1: Register Competencies</td>
                            <td class="py-4 px-6 text-gray-600">Skills &amp; Livelihood Profile</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-amber-700">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    Pending Action
                                </span>
                            </td>
                        </tr>
                    @endforelse

                    <tr class="hover:bg-sage-50/70 transition">
                        <td class="py-4 px-6 font-semibold text-sage-800">Step 2: Monitor Web Alerts</td>
                        <td class="py-4 px-6 text-gray-600">Notifications &amp; Announcements</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-sage-800">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                Active Alerts
                            </span>
                        </td>
                    </tr>

                    <tr class="hover:bg-sage-50/70 transition">
                        <td class="py-4 px-6 font-semibold text-sage-800">Step 3: Apply for Placement</td>
                        <td class="py-4 px-6 text-gray-600">Co-ops, Municipal &amp; TESDA Grants</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-sage-800">
                                <span class="w-2 h-2 rounded-full bg-sage-600"></span>
                                {{ $skillCount > 0 ? 'In Progress' : 'Upcoming' }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
let idVisible = true;
const realId = @json($decryptedId);

function toggleIdVisibility() {
    const label = document.getElementById('id-banner-label');
    const btn = document.getElementById('toggle-id-btn');
    idVisible = !idVisible;
    label.textContent = idVisible ? `ID: ${realId}` : 'ID: ••••••••';
    btn.textContent = idVisible ? 'Hide' : 'Show';
}
</script>
@endsection