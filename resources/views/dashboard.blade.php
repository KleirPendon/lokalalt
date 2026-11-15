@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Top Compact Welcome & Security Banner -->
    <div class="bg-white rounded-3xl p-8 border border-sage-200 shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-8 space-y-3">
            <div class="inline-flex items-center space-x-2 bg-sage-100 text-sage-700 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider">
                <span>Verified Transition Member</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-bold tracking-tight text-sage-800">
                Welcome back, {{ auth()->user()->name }}!
            </h1>
            <p class="text-gray-600 text-sm leading-relaxed">
                Manage your alternative livelihood competencies, review your secure encryption records, and track community opportunities.
            </p>
            <div class="flex flex-wrap gap-6 pt-2 text-xs text-gray-500 font-medium">
                <div>Email: <span class="text-gray-700">{{ auth()->user()->email }}</span></div>
                <div>Phone: <span class="text-gray-700">{{ auth()->user()->phone_number }}</span></div>
                <div>Role: <span class="text-sage-700 capitalize font-semibold">{{ auth()->user()->role }}</span></div>
            </div>
        </div>

        <!-- AES-256 Security Verification Box -->
        <div class="lg:col-span-4 bg-sage-50 rounded-2xl p-5 border border-sage-200 flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-sage-700 uppercase tracking-wider">AES-256 Encrypted ID</span>
                <span class="bg-emerald-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg shadow-sm">Secure</span>
            </div>
            <div class="font-mono text-sm text-gray-700 bg-white px-3 py-2 rounded-xl border border-sage-200">
                {{ $decryptedId ?? 'Encrypted Record' }}
            </div>
            <p class="text-[11px] text-gray-500">Institutional compliance data protection active.</p>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-sage-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-sage-100 flex items-center justify-center text-sage-700 text-xl font-bold">
                🛠️
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Registered Skills</p>
                <h3 class="text-2xl font-bold text-sage-800 mt-0.5">{{ auth()->user()->skills ? auth()->user()->skills->count() : 0 }} Competencies</h3>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-sage-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-sage-100 flex items-center justify-center text-sage-700 text-xl font-bold">
                📱
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Web Notifications</p>
                <h3 class="text-2xl font-bold text-sage-800 mt-0.5">Active Alerts</h3>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-sage-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-sage-100 flex items-center justify-center text-sage-700 text-xl font-bold">
                🌱
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Transition Status</p>
                <h3 class="text-2xl font-bold text-sage-800 mt-0.5">In Progress</h3>
            </div>
        </div>
    </div>

    <!-- Transition Roadmap -->
    <div class="bg-white rounded-3xl p-8 border border-sage-200 shadow-sm space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-sage-800">Your Livelihood Transition Roadmap</h2>
                <p class="text-xs text-gray-500 mt-0.5">Follow these steps to transition securely into legal sustainable employment.</p>
            </div>
            <a href="{{ route('registry') }}" class="text-xs font-bold text-sage-700 hover:underline">Manage Registry &rarr;</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-5 bg-sage-50 rounded-2xl border border-sage-200 space-y-2">
                <span class="text-xs font-bold text-sage-600 bg-white px-2.5 py-1 rounded-lg border border-sage-200">Step 1</span>
                <h3 class="font-bold text-sage-800 text-base">Register Competencies</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Input your trade skills, equipment expertise, or farming capabilities into the secure registry.
                </p>
            </div>

            <div class="p-5 bg-sage-50 rounded-2xl border border-sage-200 space-y-2">
                <span class="text-xs font-bold text-sage-600 bg-white px-2.5 py-1 rounded-lg border border-sage-200">Step 2</span>
                <h3 class="font-bold text-sage-800 text-base">Web Notifications</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Receive dynamic updates directly on your dashboard for matching livelihood opportunities.
                </p>
            </div>

            <div class="p-5 bg-sage-50 rounded-2xl border border-sage-200 space-y-2">
                <span class="text-xs font-bold text-sage-600 bg-white px-2.5 py-1 rounded-lg border border-sage-200">Step 3</span>
                <h3 class="font-bold text-sage-800 text-base">Placement & Support</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Connect directly with local agricultural co-ops, municipal projects, and TESDA training grants.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection