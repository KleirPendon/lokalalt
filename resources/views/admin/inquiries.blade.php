@extends('layouts.admin')

@section('content')
@php
    $inquiryList = $inquiries ?? collect();
@endphp

<div class="space-y-4">

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Banner (Consistent with Applications / Opportunities / Notifications) -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Support Desk</span>
            <h1 class="text-xl font-bold text-sage-800 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <span>Inquiries &amp; Support Messages</span>
            </h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Manage inquiries and support requests sent by miners through the contact form.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <span class="bg-sage-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm">
                {{ $inquiryList->count() }} {{ \Illuminate\Support\Str::plural('Inquiry', $inquiryList->count()) }}
            </span>
        </div>
    </div>

    <!-- Inquiries Table Card -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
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
                    @forelse($inquiryList as $inquiry)
                        @php
                            $formattedDate = optional($inquiry->created_at)->format('M d, Y • h:i A') ?? 'N/A';
                        @endphp
                        <tr onclick="openInquiryModal(this)"
                            data-name="{{ $inquiry->user->name ?? 'Unknown User' }}"
                            data-email="{{ $inquiry->user->email ?? 'N/A' }}"
                            data-phone="{{ $inquiry->user->phone_number ?? 'N/A' }}"
                            data-subject="{{ $inquiry->subject }}"
                            data-message="{{ $inquiry->message }}"
                            data-date="{{ $formattedDate }}"
                            class="hover:bg-sage-50/80 cursor-pointer transition">
                            <td class="py-3 px-3 font-bold text-sage-900">
                                <div>{{ $inquiry->user->name ?? 'Unknown User' }}</div>
                                <div class="text-[10px] text-gray-500 font-normal">{{ $inquiry->user->email ?? '' }}</div>
                            </td>
                            <td class="py-3 px-3 font-semibold text-sage-800">
                                <span class="bg-sage-100 text-sage-800 px-2 py-1 rounded-md text-[10px]">
                                    {{ $inquiry->subject }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-gray-600 max-w-md">
                                <p class="text-xs leading-relaxed line-clamp-2 whitespace-pre-line">{{ $inquiry->message }}</p>
                            </td>
                            <td class="py-3 px-3 text-gray-400 text-[10px]">
                                {{ $formattedDate }}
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

    <!-- Inquiry Details Modal -->
    <div id="inquiryDetailModal"
         onclick="if (event.target === this) closeInquiryModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Support Inquiry</span>
                    <h3 id="modalInquiryName" class="text-base font-bold text-sage-800 mt-1">Member Name</h3>
                    <p id="modalInquiryEmail" class="text-[11px] text-gray-500">email@example.com</p>
                </div>
                <button type="button" onclick="closeInquiryModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Phone Number</p>
                    <p id="modalInquiryPhone" class="font-semibold text-sage-800 mt-0.5">N/A</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Date Sent</p>
                    <p id="modalInquiryDate" class="font-semibold text-sage-800 mt-0.5">Date</p>
                </div>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white space-y-1.5 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Subject</p>
                    <span id="modalInquirySubject" class="bg-sage-100 text-sage-800 px-2 py-0.5 rounded-md text-[10px] font-semibold">Subject</span>
                </div>
                <p id="modalInquiryMessage" class="text-xs text-gray-700 leading-relaxed whitespace-pre-line pt-1">Message content</p>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeInquiryModal()" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function openInquiryModal(el) {
    const modal = document.getElementById('inquiryDetailModal');
    if (!modal || !el) return;

    document.getElementById('modalInquiryName').textContent = el.dataset.name || 'Unknown User';
    document.getElementById('modalInquiryEmail').textContent = el.dataset.email || 'N/A';
    document.getElementById('modalInquiryPhone').textContent = el.dataset.phone || 'N/A';
    document.getElementById('modalInquirySubject').textContent = el.dataset.subject || 'General Inquiry';
    document.getElementById('modalInquiryMessage').textContent = el.dataset.message || 'No details provided.';
    document.getElementById('modalInquiryDate').textContent = el.dataset.date || '';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeInquiryModal() {
    const modal = document.getElementById('inquiryDetailModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeInquiryModal();
    }
});
</script>
@endsection