@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto mt-10">

    <!-- STEP 1: Role Selection Screen -->
    <div id="role-choice-screen" class="{{ old('selected_role') ? 'hidden' : '' }}">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-sage-800">Welcome to LokalAlt</h2>
            <p class="text-sm text-gray-600 mt-1">Choose how you want to enter the system</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <!-- User / Resident Card (value = miner) -->
            <button type="button" onclick="openLoginForm('miner')"
                    class="bg-white rounded-3xl p-7 border border-sage-200 hover:border-sage-600 hover:shadow-md transition text-left group">
                <div class="w-12 h-12 rounded-2xl bg-sage-100 text-sage-700 flex items-center justify-center text-2xl mb-4 group-hover:bg-sage-600 group-hover:text-white transition">
                    👤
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
                <div class="w-12 h-12 rounded-2xl bg-sage-100 text-sage-700 flex items-center justify-center text-2xl mb-4 group-hover:bg-sage-600 group-hover:text-white transition">
                    🛡️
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
    <div id="login-form-screen" class="max-w-md mx-auto bg-white rounded-3xl p-8 border border-sage-200 shadow-sm {{ old('selected_role') ? '' : 'hidden' }}">
        <button type="button" onclick="backToRoleChoice()"
                class="text-xs font-semibold text-sage-600 hover:text-sage-800 mb-4 inline-flex items-center gap-1">
            &larr; Change Role
        </button>

        <h2 id="login-heading" class="text-2xl font-bold text-sage-800 mb-1">
            {{ old('selected_role') === 'admin' ? 'Admin Sign In' : 'User Sign In' }}
        </h2>
        <p id="login-subheading" class="text-xs text-gray-500 mb-6">
            {{ old('selected_role') === 'admin' ? 'Enter your administrator credentials.' : 'Sign in to your LokalAlt resident account.' }}
        </p>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="selected_role" id="selected_role" value="{{ old('selected_role', 'miner') }}">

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
                {{ old('selected_role') === 'admin' ? 'Log In as Admin' : 'Log In as User' }}
            </button>
        </form>

        <p id="register-prompt" class="mt-6 text-center text-sm text-gray-600 {{ old('selected_role') === 'admin' ? 'hidden' : '' }}">
            Don't have an account? <a href="{{ route('register') }}" class="text-sage-700 hover:text-sage-800 font-semibold underline">Register here</a>
        </p>
    </div>

</div>

<script>
function openLoginForm(role) {
    document.getElementById('selected_role').value = role;
    document.getElementById('role-choice-screen').classList.add('hidden');
    document.getElementById('login-form-screen').classList.remove('hidden');

    const heading = document.getElementById('login-heading');
    const subheading = document.getElementById('login-subheading');
    const submitBtn = document.getElementById('submit-btn');
    const registerPrompt = document.getElementById('register-prompt');

    if (role === 'admin') {
        heading.textContent = 'Admin Sign In';
        subheading.textContent = 'Enter your administrator credentials.';
        submitBtn.textContent = 'Log In as Admin';
        registerPrompt.classList.add('hidden');
    } else {
        heading.textContent = 'User Sign In';
        subheading.textContent = 'Sign in to your LokalAlt resident account.';
        submitBtn.textContent = 'Log In as User';
        registerPrompt.classList.remove('hidden');
    }
}

function backToRoleChoice() {
    document.getElementById('login-form-screen').classList.add('hidden');
    document.getElementById('role-choice-screen').classList.remove('hidden');
}
</script>
@endsection