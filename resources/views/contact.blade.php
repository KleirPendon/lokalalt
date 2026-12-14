@extends($layout ?? 'layouts.app')

@section('content')
@php
    $isAdmin = auth()->user()?->role === 'admin';
@endphp

<div class="max-w-2xl mx-auto pt-3 sm:pt-4 pb-6 space-y-4">

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="bg-white rounded-2xl p-6 sm:p-7 border border-sage-200 shadow-sm space-y-5">
        <div class="border-b border-sage-100 pb-4">
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Support Desk</span>
            <h1 class="text-xl sm:text-2xl font-bold text-sage-800 mt-1.5 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <span>Contact &amp; Livelihood Support</span>
            </h1>
            <p class="text-gray-500 text-xs mt-1 leading-relaxed">
                Have questions about skill registration, TESDA verification, or livelihood transition assistance? Reach out to the municipal support team.
            </p>
        </div>

        @if($isAdmin)
            <div class="bg-sage-50 border border-sage-200 rounded-xl p-4 text-xs text-sage-800 flex items-center justify-between gap-3">
                <span>Administrator accounts manage incoming community inquiries rather than submitting resident tickets.</span>
                <a href="{{ route('admin.inquiries.index') }}" class="shrink-0 px-3.5 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white font-semibold transition">
                    Open Support Log
                </a>
            </div>
        @else
            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Subject</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" maxlength="255"
                           placeholder="e.g., Assistance with TESDA Skill Verification" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Message / Inquiry</label>
                    <textarea name="message" rows="4" maxlength="1000"
                              placeholder="Describe your question or request..." required
                              class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-semibold py-2.5 rounded-xl shadow-sm transition text-xs">
                    Send Inquiry
                </button>
            </form>
        @endif

        <!-- Compact Helpdesk Note -->
        <div class="pt-3 border-t border-sage-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-[11px] text-gray-500">
            <span class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-sage-600 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Municipal Support Hours: Mon &ndash; Fri, 8:00 AM &ndash; 5:00 PM</span>
            </span>
            <span class="text-sage-700 font-semibold">Logged under {{ auth()->user()->name ?? 'User' }}</span>
        </div>
    </div>

</div>
@endsection