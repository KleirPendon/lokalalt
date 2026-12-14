@extends('layouts.app')

@section('content')
@php
    $user = auth()->user();
    $skills = $user->skills ?? collect();
    $skillCount = $skills->count();
    $transitionStatus = $skillCount > 0 ? 'In Progress' : 'Getting Started';
    $step3Status = $skillCount > 0 ? 'In Progress' : 'Upcoming';

    $userAddress = $user->address ?: 'Not specified';
    $userGender = $user->gender ?: 'Not specified';
    $userAge = $user->birthdate ? \Carbon\Carbon::parse($user->birthdate)->age . ' yrs old' : 'Not specified';
    $userBirthdateFormatted = $user->birthdate ? \Carbon\Carbon::parse($user->birthdate)->format('M d, Y') : 'Not specified';
    $userBirthdateInput = $user->birthdate ? \Carbon\Carbon::parse($user->birthdate)->format('Y-m-d') : '';

    $initials = collect(explode(' ', trim((string) $user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('') ?: 'LA';
@endphp

<div class="max-w-5xl mx-auto pt-3 sm:pt-4 pb-6 space-y-7">

    <!-- Flash / Validation Feedback -->
    @if(session('success'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- 1. Top Search & Quick Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <form action="{{ route('opportunities') }}" method="GET" class="relative flex-1 max-w-md">
            <svg class="w-4 h-4 text-gray-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search livelihood programs or skills..."
                   class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-white border border-sage-200 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-sage-600 transition">
        </form>

        <div class="flex items-center gap-3 self-end sm:self-auto">
            <a href="{{ route('registry') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-2xl bg-sage-700 hover:bg-sage-800 text-white text-sm font-semibold shadow-sm transition">
                <span>+ Add Skill</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- 2. Featured Welcome Banner -->
    <div class="scroll-mt-24 rounded-3xl bg-gradient-to-r from-sage-700 via-sage-600 to-emerald-700 text-white p-7 sm:p-8 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="space-y-3 max-w-xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-medium tracking-wide">
                <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                <span>Verified {{ ucfirst($user->role) }} &bull; Official Registry</span>
            </div>

            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center text-base font-bold tracking-wider shrink-0">
                    {{ $initials }}
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                        Welcome back, {{ $user->name }}!
                    </h1>
                    <p class="text-xs text-sage-100 mt-0.5">
                        {{ $userAddress }}
                    </p>
                </div>
            </div>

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
                <button type="button" onclick="openProfileModal(false)"
                        class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-medium transition">
                    Full Profile
                </button>
            </div>
        </div>

        <!-- Compact Member Summary Panel inside Banner -->
        <div class="bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-5 w-full lg:w-[290px] shrink-0 space-y-2.5 text-xs">
            <div class="flex items-center justify-between border-b border-white/15 pb-2">
                <span class="uppercase tracking-wider text-sage-100 font-semibold">Member Profile</span>
                <span class="px-2 py-0.5 rounded-md bg-emerald-400/20 text-emerald-200 font-semibold">Active</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200 shrink-0">Email</span>
                <span class="font-medium text-white truncate">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200 shrink-0">Phone</span>
                <span class="font-medium text-white">{{ $user->phone_number ?? 'N/A' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200 shrink-0">Age &amp; Gender</span>
                <span class="font-medium text-white text-right">
                    {{ $user->birthdate ? \Carbon\Carbon::parse($user->birthdate)->age . ' yrs' : 'N/A' }}
                    &bull;
                    {{ $user->gender ?: 'N/A' }}
                </span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-sage-200 shrink-0">Address</span>
                <span class="font-medium text-white text-right truncate max-w-[175px]" title="{{ $userAddress }}">{{ $userAddress }}</span>
            </div>
            <div class="flex justify-between gap-3 pt-1 border-t border-white/10">
                <span class="text-sage-200 shrink-0">Transition Status</span>
                <span class="font-semibold text-emerald-200">{{ $transitionStatus }}</span>
            </div>
        </div>
    </div>

    <!-- 3. Horizontal Category / Quick Focus Strip -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-sage-800">Livelihood &amp; Registry Focus</h2>
            <a href="{{ route('registry') }}"
               class="px-3.5 py-1.5 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold transition">
                Open Registry
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <!-- Tile 1: Agriculture -->
            <a href="{{ route('registry') }}" class="bg-white rounded-2xl p-5 border border-sage-100 hover:border-sage-400 hover:shadow-sm transition text-center">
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

    <!-- 4. Clean Progress Table -->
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
                        @php
                            $skillTitle = $skill->skill_name ?? $skill->name ?? 'Registered Competency';
                            $skillCategory = $skill->category ?? 'Livelihood Registry';
                            $skillStatus = $skill->proficiency_level ?? $skill->proficiency ?? 'Verified';
                            $skillDate = optional($skill->created_at)->format('M d, Y') ?? 'N/A';
                            $skillNote = 'Registered competency in your livelihood profile on ' . $skillDate . '.';
                        @endphp
                        <tr onclick="openProgressModal(this)"
                            data-title="{{ $skillTitle }}"
                            data-category="{{ $skillCategory }}"
                            data-status="{{ $skillStatus }}"
                            data-note="{{ $skillNote }}"
                            data-link="{{ route('registry') }}"
                            data-cta="Go to Registry"
                            class="hover:bg-sage-50/80 cursor-pointer transition">
                            <td class="py-4 px-6 font-semibold text-sage-900">
                                {{ $skillTitle }}
                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                {{ $skillCategory }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-sage-800">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    {{ $skillStatus }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr onclick="openProgressModal(this)"
                            data-title="Step 1: Register Competencies"
                            data-category="Skills & Livelihood Profile"
                            data-status="Pending Action"
                            data-note="Add your existing skills or alternative livelihood interests in the Competency Registry to get started."
                            data-link="{{ route('registry') }}"
                            data-cta="Add Competency"
                            class="hover:bg-sage-50/80 cursor-pointer transition">
                            <td class="py-4 px-6 font-semibold text-sage-900">Step 1: Register Competencies</td>
                            <td class="py-4 px-6 text-gray-600">Skills &amp; Livelihood Profile</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-amber-700">
                                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                    Pending Action
                                </span>
                            </td>
                        </tr>
                    @endforelse

                    <tr onclick="openProgressModal(this)"
                        data-title="Step 2: Monitor Web Alerts"
                        data-category="Notifications & Announcements"
                        data-status="Active Alerts"
                        data-note="Check municipal notices, training schedules, and application updates on the Alerts & Notifications page."
                        data-link="{{ route('notifications') }}"
                        data-cta="View Alerts"
                        class="hover:bg-sage-50/80 cursor-pointer transition">
                        <td class="py-4 px-6 font-semibold text-sage-900">Step 2: Monitor Web Alerts</td>
                        <td class="py-4 px-6 text-gray-600">Notifications &amp; Announcements</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-sage-800">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                Active Alerts
                            </span>
                        </td>
                    </tr>

                    <tr onclick="openProgressModal(this)"
                        data-title="Step 3: Apply for Placement"
                        data-category="Co-ops, Municipal & TESDA Grants"
                        data-status="{{ $step3Status }}"
                        data-note="Browse available livelihood opportunities, training programs, and cooperative placements."
                        data-link="{{ route('opportunities') }}"
                        data-cta="Explore Programs"
                        class="hover:bg-sage-50/80 cursor-pointer transition">
                        <td class="py-4 px-6 font-semibold text-sage-900">Step 3: Apply for Placement</td>
                        <td class="py-4 px-6 text-gray-600">Co-ops, Municipal &amp; TESDA Grants</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-sage-800">
                                <span class="w-2 h-2 rounded-full bg-sage-600"></span>
                                {{ $step3Status }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Full Member Profile & Edit Modal -->
    <div id="memberProfileModal"
         onclick="if (event.target === this) closeProfileModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4 max-h-[90vh] overflow-y-auto">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-sage-100 text-sage-800 flex items-center justify-center text-sm font-bold">
                        {{ $initials }}
                    </div>
                    <div>
                        <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Full Profile</span>
                        <h3 class="text-base font-bold text-sage-800 mt-1">{{ $user->name }}</h3>
                    </div>
                </div>
                <button type="button" onclick="closeProfileModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <!-- View Mode -->
            <div id="profileViewMode" class="space-y-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">Role &amp; Status</span>
                    <span class="font-semibold text-sage-800">{{ ucfirst($user->role) }} &bull; {{ $transitionStatus }}</span>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">Age &amp; Birthdate</span>
                    <span class="font-semibold text-sage-800">{{ $userAge }} ({{ $userBirthdateFormatted }})</span>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">Gender</span>
                    <span class="font-semibold text-sage-800">{{ $userGender }}</span>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">Email Address</span>
                    <span class="font-semibold text-sage-800 truncate">{{ $user->email }}</span>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">Phone Number</span>
                    <span class="font-semibold text-sage-800">{{ $user->phone_number ?? 'N/A' }}</span>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">Address</span>
                    <span class="font-semibold text-sage-800 text-right">{{ $userAddress }}</span>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 flex justify-between gap-3">
                    <span class="text-gray-500 font-medium">National ID</span>
                    <span class="font-semibold text-sage-800">{{ $decryptedId ?? 'N/A' }}</span>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleProfileEdit(true)"
                            class="px-4 py-2 rounded-xl bg-sage-100 hover:bg-sage-200 text-sage-800 text-xs font-semibold transition">
                        Edit Profile
                    </button>
                    <button type="button" onclick="closeProfileModal()"
                            class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                        Close
                    </button>
                </div>
            </div>

            <!-- Edit Mode (All Profile Fields) -->
            <form id="profileEditForm" action="{{ route('profile.update') }}" method="POST" class="hidden space-y-3 text-xs">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name"
                           value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email"
                           value="{{ old('email', $user->email) }}" required
                           class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Phone Number (11 Digits)</label>
                        <input type="text" name="phone_number"
                               value="{{ old('phone_number', $user->phone_number) }}"
                               inputmode="numeric" pattern="\d{11}" minlength="11" maxlength="11"
                               oninput="this.value = this.value.replace(/\D/g, '').slice(0, 11);"
                               required
                               class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">National ID (16 Chars)</label>
                        <input type="text" name="text_government_id_number"
                               value="{{ old('text_government_id_number', $decryptedId !== 'N/A' ? $decryptedId : '') }}"
                               minlength="16" maxlength="16" required
                               class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Birthdate</label>
                        <input type="date" name="birthdate"
                               value="{{ old('birthdate', $userBirthdateInput) }}"
                               max="{{ date('Y-m-d', strtotime('-1 day')) }}"
                               class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                    </div>

                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Gender</label>
                        @php $currentGender = old('gender', $user->gender); @endphp
                        <select name="gender"
                                class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                            <option value="">Not specified</option>
                            <option value="Female" {{ $currentGender === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Male" {{ $currentGender === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Prefer not to say" {{ $currentGender === 'Prefer not to say' ? 'selected' : '' }}>Prefer not to say</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Address</label>
                    <input type="text" name="address"
                           value="{{ old('address', $user->address) }}"
                           placeholder="e.g., Brgy. Poblacion, Municipality, Province"
                           class="w-full px-3.5 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="toggleProfileEdit(false)"
                            class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Progress / Milestone Detail Modal -->
    <div id="progressDetailModal"
         onclick="if (event.target === this) closeProgressModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Transition Milestone</span>
                    <h3 id="modalProgressTitle" class="text-base font-bold text-sage-800 mt-1.5">Milestone Title</h3>
                </div>
                <button type="button" onclick="closeProgressModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Category / Stage</p>
                    <p id="modalProgressCategory" class="font-semibold text-sage-800 mt-0.5">Category</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Current Status</p>
                    <p id="modalProgressStatus" class="font-semibold text-sage-800 mt-0.5">Status</p>
                </div>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white text-xs">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Details &amp; Next Step</p>
                <p id="modalProgressNote" class="text-xs text-gray-700 leading-relaxed mt-1">Details</p>
            </div>

            <div class="flex justify-end gap-2 pt-1">
                <button type="button" onclick="closeProgressModal()" class="px-4 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Close
                </button>
                <a id="modalProgressLink" href="{{ route('registry') }}"
                   class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Open Section
                </a>
            </div>
        </div>
    </div>

</div>

<script>
let idVisible = true;
const realId = @json($decryptedId ?? 'N/A');

function toggleIdVisibility() {
    const label = document.getElementById('id-banner-label');
    const btn = document.getElementById('toggle-id-btn');
    if (!label || !btn) return;
    idVisible = !idVisible;
    label.textContent = idVisible ? `ID: ${realId}` : 'ID: ••••••••';
    btn.textContent = idVisible ? 'Hide' : 'Show';
}

function toggleProfileEdit(isEditing) {
    const viewMode = document.getElementById('profileViewMode');
    const editForm = document.getElementById('profileEditForm');
    if (!viewMode || !editForm) return;

    if (isEditing) {
        viewMode.classList.add('hidden');
        editForm.classList.remove('hidden');
    } else {
        editForm.classList.add('hidden');
        viewMode.classList.remove('hidden');
    }
}

function openProfileModal(startEditing = false) {
    const modal = document.getElementById('memberProfileModal');
    if (!modal) return;
    toggleProfileEdit(Boolean(startEditing));
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeProfileModal() {
    const modal = document.getElementById('memberProfileModal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openProgressModal(el) {
    const modal = document.getElementById('progressDetailModal');
    if (!modal || !el) return;

    document.getElementById('modalProgressTitle').textContent = el.dataset.title || 'Milestone';
    document.getElementById('modalProgressCategory').textContent = el.dataset.category || 'General';
    document.getElementById('modalProgressStatus').textContent = el.dataset.status || 'Active';
    document.getElementById('modalProgressNote').textContent = el.dataset.note || '';

    const linkEl = document.getElementById('modalProgressLink');
    if (linkEl) {
        linkEl.href = el.dataset.link || '{{ route('registry') }}';
        linkEl.textContent = el.dataset.cta || 'Open Section';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeProgressModal() {
    const modal = document.getElementById('progressDetailModal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeProfileModal();
        closeProgressModal();
    }
});
</script>
@endsection