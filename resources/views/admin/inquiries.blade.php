@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <!-- Header Card (Parehas sa Dashboard Overview Card Layout) -->
    <div class="bg-white p-6 rounded-3xl border border-sage-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-sage-800">Inquiries & Support Messages</h1>
            <p class="text-gray-600 text-xs mt-1">Manage inquiries and support requests sent by miners through the contact form.</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2.5 bg-sage-100 hover:bg-sage-200 text-sage-800 font-semibold rounded-xl text-xs transition shadow-sm flex items-center gap-2">
                <span>←</span> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Inquiries Table Card -->
    <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm space-y-3">
        <div>
            <h3 class="text-sm font-bold text-sage-800">Community Support Log</h3>
            <p class="text-[11px] text-gray-500">Review all submitted contact forms from community members.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                        <th class="py-2.5 px-3 font-bold">Miner Name</th>
                        <th class="py-2.5 px-3 font-bold">Subject</th>
                        <th class="py-2.5 px-3 font-bold">Inquiry Details</th>
                        <th class="py-2.5 px-3 font-bold">Date Sent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse($inquiries as $inquiry)
                        <tr class="hover:bg-sage-50/60 transition">
                            <td class="py-3 px-3 font-bold text-gray-800">
                                <div>{{ $inquiry->user->name ?? 'Unknown User' }}</div>
                                <div class="text-[10px] text-gray-500 font-normal">{{ $inquiry->user->email ?? '' }}</div>
                            </td>
                            <td class="py-3 px-3 font-semibold text-sage-800">
                                <span class="bg-sage-100 text-sage-800 px-2 py-1 rounded-md text-[10px]">
                                    {{ $inquiry->subject }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-gray-600 max-w-md">
                                <p class="text-xs leading-relaxed whitespace-pre-line">{{ $inquiry->message }}</p>
                            </td>
                            <td class="py-3 px-3 text-gray-400 text-[10px]">
                                {{ $inquiry->created_at->format('M d, Y • h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-400 text-xs">
                                No inquiries received yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection