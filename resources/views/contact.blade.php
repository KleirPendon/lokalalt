@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-3xl p-8 border border-sage-200 shadow-sm space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-sage-800">📞 Contact & Livelihood Support</h1>
        <p class="text-gray-600 text-sm mt-1">
            Have questions about skill registration or livelihood transition assistance? Reach out to the municipal support team.
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-2xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Subject</label>
            <input type="text" name="subject" placeholder="e.g., Assistance with TESDA Skill Verification" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Message / Inquiry</label>
            <textarea name="message" rows="4" placeholder="Describe your question or request..." required
                      class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-sm"></textarea>
        </div>

        <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-3 rounded-xl shadow-sm transition text-sm">
            Send Inquiry
        </button>
    </form>
</div>
@endsection