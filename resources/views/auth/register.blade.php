@extends('layouts.app')

@section('content')
@php
    $resolvedRole = old('role', $selectedRole ?? session('selected_role', 'miner'));
    $resolvedRole = in_array($resolvedRole, ['miner', 'admin'], true) ? $resolvedRole : 'miner';
    $isAdminSignup = $resolvedRole === 'admin';
@endphp

<div class="max-w-md mx-auto bg-white rounded-3xl p-8 border border-sage-200 shadow-sm my-8">
    <div class="mb-6">
        <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
            {{ $isAdminSignup ? 'Administrator Onboarding' : 'Member Onboarding' }}
        </span>
        <h2 class="text-2xl font-bold text-sage-800 mt-1.5 flex items-center gap-2">
            <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            <span>{{ $isAdminSignup ? 'Register as Administrator' : 'Register for LokalAlt' }}</span>
        </h2>
        <p class="text-xs text-gray-500 mt-1">
            {{ $isAdminSignup
                ? 'Enter your full name, email, 11-digit mobile number, and password to create an admin account.'
                : 'Use your 11-digit mobile number and 16-character National ID to register.' }}
        </p>
    </div>

    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="role" value="{{ $resolvedRole }}">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (11 Digits)</label>
            <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                   inputmode="numeric" pattern="\d{11}" minlength="11" maxlength="11"
                   oninput="this.value = this.value.replace(/\D/g, '').slice(0, 11);"
                   placeholder="09123456789" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        @unless($isAdminSignup)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">National ID Number (16 Chars, Encrypted)</label>
                <input type="text" name="text_government_id_number" value="{{ old('text_government_id_number') }}"
                       minlength="16" maxlength="16" placeholder="16-character National ID" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
            </div>
        @endunless

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <div class="relative">
                <input id="registerPassword" type="password" name="password" minlength="6" required
                       class="w-full px-4 py-2.5 pr-14 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
                <button type="button" onclick="toggleRegisterPassword('registerPassword', this)"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400 hover:text-sage-700">
                    Show
                </button>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <div class="relative">
                <input id="registerPasswordConfirmation" type="password" name="password_confirmation" minlength="6" required
                       class="w-full px-4 py-2.5 pr-14 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
                <button type="button" onclick="toggleRegisterPassword('registerPasswordConfirmation', this)"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400 hover:text-sage-700">
                    Show
                </button>
            </div>
        </div>

        <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-3 rounded-xl shadow-sm transition">
            {{ $isAdminSignup ? 'Create Admin Account' : 'Register Account' }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Already have an account? <a href="{{ route('login', ['role' => $resolvedRole]) }}" class="text-sage-700 hover:text-sage-800 font-semibold underline">Login here</a>
    </p>
</div>

<script>
function toggleRegisterPassword(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    if (btn) {
        btn.textContent = isHidden ? 'Hide' : 'Show';
    }
}
</script>
@endsection