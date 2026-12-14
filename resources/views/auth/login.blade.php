@extends('layouts.app')

@section('content')
@php
    $activeRole = old('selected_role')
        ?? (in_array(request('role'), ['miner', 'admin'], true) ? request('role') : null)
        ?? session('selected_role');
    $showForm = filled(old('selected_role')) || in_array(request('role'), ['miner', 'admin'], true);
    $currentRole = in_array($activeRole, ['miner', 'admin'], true) ? $activeRole : 'miner';
@endphp

<div class="max-w-xl mx-auto mt-10">

    <!-- STEP 1: Role Selection Screen -->
    <div id="role-choice-screen" class="{{ $showForm ? 'hidden' : '' }}">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-sage-800">Welcome to LokalAlt</h2>
            <p class="text-sm text-gray-600 mt-1">Choose how you want to enter the system</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- User / Resident Card (value = miner) -->
            <button type="button" onclick="openLoginForm('miner')"
                    class="bg-white rounded-3xl p-7 border border-sage-200 hover:border-sage-600 hover:shadow-md transition text-left group">
                <div class="w-12 h-12 rounded-2xl bg-sage-100 text-sage-700 flex items-center justify-center mb-4 group-hover:bg-sage-600 group-hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-sage-800">User / Resident</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Access your profile, skills registry, and livelihood opportunities.
                </p>
                <span class="inline-block mt-4 text-xs font-semibold text-sage-700 group-hover:translate-x-1 transition">
                    Continue as User &rarr;
                </span>
            </button>

            <!-- Admin Card (value = admin) -->
            <button type="button" onclick="openLoginForm('admin')"
                    class="bg-white rounded-3xl p-7 border border-sage-200 hover:border-sage-600 hover:shadow-md transition text-left group">
                <div class="w-12 h-12 rounded-2xl bg-sage-100 text-sage-700 flex items-center justify-center mb-4 group-hover:bg-sage-600 group-hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-sage-800">Administrator</h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Manage community records, postings, and system analytics.
                </p>
                <span class="inline-block mt-4 text-xs font-semibold text-sage-700 group-hover:translate-x-1 transition">
                    Continue as Admin &rarr;
                </span>
            </button>
        </div>
    </div>

    <!-- STEP 2: Login Form Card -->
    <div id="login-form-screen" class="max-w-md mx-auto bg-white rounded-3xl p-8 border border-sage-200 shadow-sm {{ $showForm ? '' : 'hidden' }}">
        <button type="button" onclick="backToRoleChoice()"
                class="text-xs font-semibold text-sage-600 hover:text-sage-800 mb-4 inline-flex items-center gap-1">
            &larr; Change Role
        </button>

        <h2 id="login-heading" class="text-2xl font-bold text-sage-800 mb-1">
            {{ $currentRole === 'admin' ? 'Admin Sign In' : 'User Sign In' }}
        </h2>
        <p id="login-subheading" class="text-xs text-gray-500 mb-6">
            {{ $currentRole === 'admin' ? 'Enter your administrator credentials.' : 'Sign in to your LokalAlt resident account.' }}
        </p>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="selected_role" id="selected_role" value="{{ $currentRole }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
            </div>

            <button type="submit" id="submit-btn"
                    class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-3 rounded-xl shadow-sm transition">
                {{ $currentRole === 'admin' ? 'Log In as Admin' : 'Log In as User' }}
            </button>
        </form>

        <p id="register-prompt" class="mt-6 text-center text-sm text-gray-600">
            <span id="register-label">
                {{ $currentRole === 'admin' ? "Need an administrator account?" : "Don't have an account?" }}
            </span>
            <a id="register-link"
               href="{{ route('register', ['role' => $currentRole]) }}"
               class="text-sage-700 hover:text-sage-800 font-semibold underline">
                {{ $currentRole === 'admin' ? 'Register as Admin' : 'Register here' }}
            </a>
        </p>
    </div>

</div>

<script>
const selectRoleUrlTemplate = @json(route('auth.select', ['role' => '__ROLE__']));
const registerUrlTemplate = @json(route('register', ['role' => '__ROLE__']));

function persistSelectedRole(role) {
    const url = selectRoleUrlTemplate.replace('__ROLE__', encodeURIComponent(role));
    if (window.fetch) {
        fetch(url, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).catch(() => {});
    }
}

function openLoginForm(role) {
    const normalizedRole = role === 'admin' ? 'admin' : 'miner';
    persistSelectedRole(normalizedRole);

    document.getElementById('selected_role').value = normalizedRole;
    document.getElementById('role-choice-screen').classList.add('hidden');
    document.getElementById('login-form-screen').classList.remove('hidden');

    const heading = document.getElementById('login-heading');
    const subheading = document.getElementById('login-subheading');
    const submitBtn = document.getElementById('submit-btn');
    const registerLabel = document.getElementById('register-label');
    const registerLink = document.getElementById('register-link');

    registerLink.href = registerUrlTemplate.replace('__ROLE__', encodeURIComponent(normalizedRole));

    if (normalizedRole === 'admin') {
        heading.textContent = 'Admin Sign In';
        subheading.textContent = 'Enter your administrator credentials.';
        submitBtn.textContent = 'Log In as Admin';
        registerLabel.textContent = 'Need an administrator account? ';
        registerLink.textContent = 'Register as Admin';
    } else {
        heading.textContent = 'User Sign In';
        subheading.textContent = 'Sign in to your LokalAlt resident account.';
        submitBtn.textContent = 'Log In as User';
        registerLabel.textContent = "Don't have an account? ";
        registerLink.textContent = 'Register here';
    }
}

function backToRoleChoice() {
    document.getElementById('login-form-screen').classList.add('hidden');
    document.getElementById('role-choice-screen').classList.remove('hidden');
}
</script>
@endsection