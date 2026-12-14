@extends($layout ?? 'layouts.app')

@section('content')
@php
    $isAdmin = auth()->user()?->role === 'admin';
    $notices = $notifications ?? collect();
    $announcementCount = $notices->filter(fn ($n) => in_array(strtoupper($n->type ?? 'ANNOUNCEMENT'), ['ANNOUNCEMENT', 'SMS_BROADCAST'], true))->count();
    $applicationLogCount = $notices->filter(fn ($n) => strtoupper($n->type ?? '') === 'APPLICATION')->count();
@endphp

<div class="space-y-4">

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

    <!-- Page Header Banner -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                {{ $isAdmin ? 'Broadcast & Activity Center' : 'Community Feed' }}
            </span>
            <h1 class="text-xl font-bold text-sage-800 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                <span>Alerts &amp; Notifications</span>
            </h1>
            <p class="text-gray-500 text-xs mt-0.5">
                {{ $isAdmin
                    ? 'Dispatch community announcements and monitor livelihood application activity logs.'
                    : 'Stay updated with municipal livelihood announcements, training schedules, and alerts.' }}
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <span class="bg-sage-100 text-sage-800 font-bold text-xs px-3.5 py-2 rounded-xl">
                {{ $notices->count() }} {{ Str::plural('Notice', $notices->count()) }}
            </span>

            @if($isAdmin)
                <button type="button"
                        onclick="openAddAnnouncementModal()"
                        class="bg-sage-700 hover:bg-sage-800 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition inline-flex items-center gap-1.5">
                    <span>+</span>
                    <span>Add Announcement</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Recent Notices List with Filter Tabs -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
            <h3 class="text-sm font-bold text-sage-800">Recent Notices &amp; Announcements</h3>

            <!-- Filter Pills -->
            <div class="inline-flex items-center gap-1.5 bg-sage-50 p-1 rounded-xl border border-sage-200 self-start sm:self-auto">
                <button type="button" onclick="filterNotices('ALL', this)"
                        class="notice-filter-btn px-3 py-1 rounded-lg text-[11px] font-bold bg-sage-700 text-white shadow-xs transition">
                    All ({{ $notices->count() }})
                </button>
                <button type="button" onclick="filterNotices('ANNOUNCEMENT', this)"
                        class="notice-filter-btn px-3 py-1 rounded-lg text-[11px] font-semibold text-sage-700 hover:bg-sage-100 transition">
                    Announcements ({{ $announcementCount }})
                </button>
                <button type="button" onclick="filterNotices('APPLICATION', this)"
                        class="notice-filter-btn px-3 py-1 rounded-lg text-[11px] font-semibold text-sage-700 hover:bg-sage-100 transition">
                    Application Logs ({{ $applicationLogCount }})
                </button>
            </div>
        </div>

        <div id="noticesListContainer" class="space-y-3">
            @forelse($notices as $notice)
                @php
                    $noticeType = strtoupper($notice->type ?? 'ANNOUNCEMENT');
                    $badgeStyle = match($noticeType) {
                        'APPLICATION' => 'bg-sky-100 text-sky-800',
                        'ANNOUNCEMENT', 'SMS_BROADCAST' => 'bg-emerald-100 text-emerald-800',
                        default => 'bg-sage-200 text-sage-800',
                    };
                @endphp
                <div onclick="handleNoticeItemClick(event, this)"
                     data-notice-type="{{ $noticeType }}"
                     data-type='@json($noticeType)'
                     data-title='@json($notice->title ?? "Untitled Notice")'
                     data-message='@json($notice->message ?? "No message details.")'
                     data-relative-date='@json(optional($notice->created_at)->diffForHumans() ?? "")'
                     data-exact-date='@json(optional($notice->created_at)->format("M d, Y • h:i A") ?? "N/A")'
                     class="notice-item p-3.5 rounded-xl border border-sage-100 bg-sage-50/40 hover:bg-sage-50/90 hover:border-sage-300 cursor-pointer flex items-center justify-between gap-3 transition">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="{{ $badgeStyle }} text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">
                                {{ $noticeType }}
                            </span>
                            <span class="text-[10px] text-gray-400">{{ optional($notice->created_at)->diffForHumans() }}</span>
                        </div>
                        <h4 class="text-xs font-bold text-sage-900 mt-1">{{ $notice->title }}</h4>
                        <p class="text-[11px] text-gray-600 mt-0.5 line-clamp-2 whitespace-pre-line">{{ $notice->message }}</p>
                    </div>

                    @if($isAdmin)
                        <form onclick="event.stopPropagation();"
                              action="{{ route('notifications.destroy', $notice->id) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this notice?');"
                              class="shrink-0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2.5 py-1 bg-white border border-red-200 rounded-lg shadow-sm transition">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-xs text-gray-400 text-center py-6">No broadcast notices available yet.</p>
            @endforelse

            <p id="emptyFilterMessage" class="hidden text-xs text-gray-400 text-center py-6">
                No notices found under this filter.
            </p>
        </div>
    </div>

    <!-- Notice Details Modal -->
    <div id="noticeDetailModal"
         onclick="if (event.target === this) closeNoticeDetailModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span id="modalNoticeType" class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">ANNOUNCEMENT</span>
                    <h3 id="modalNoticeTitle" class="text-base font-bold text-sage-800 mt-1.5">Notice Title</h3>
                </div>
                <button type="button" onclick="closeNoticeDetailModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="p-3 rounded-xl bg-sage-50 border border-sage-100 text-xs flex items-center justify-between gap-2">
                <div>
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Posted On</p>
                    <p id="modalNoticeExactDate" class="font-semibold text-sage-800 mt-0.5">Date</p>
                </div>
                <span id="modalNoticeRelativeDate" class="text-[10px] text-gray-500">Time ago</span>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white space-y-1 text-xs">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Message Details</p>
                <p id="modalNoticeMessage" class="text-xs text-gray-700 leading-relaxed whitespace-pre-line pt-0.5">Message content</p>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeNoticeDetailModal()" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Admin Add Announcement Modal -->
    @if($isAdmin)
    <div id="addAnnouncementModal"
         onclick="if (event.target === this) closeAddAnnouncementModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-2.5">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-sage-600">Broadcast Center</span>
                    <h3 class="text-base font-bold text-sage-800 mt-0.5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                        </svg>
                        <span>Dispatch Web Announcement</span>
                    </h3>
                </div>
                <button type="button" onclick="closeAddAnnouncementModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <form action="{{ route('sms.send') }}" method="POST" class="space-y-3">
                @csrf

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Notice Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" maxlength="255"
                           placeholder="e.g., TESDA Organic Farming Certification" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Message Content</label>
                        <span id="noticeCharCount" class="text-[10px] font-semibold text-gray-400">0 / 250</span>
                    </div>
                    <textarea id="noticeMessageInput" name="message" rows="3" placeholder="Brief announcement description..." maxlength="250" required
                              oninput="updateNoticeCharCount()"
                              class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">{{ old('message') }}</textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAddAnnouncementModal()" class="px-3.5 py-2 rounded-xl border border-gray-300 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm">
                        Send Broadcast Notice
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>

<script>
function parseNoticeDatasetValue(rawValue, fallback) {
    if (!rawValue) return fallback;
    try {
        const parsed = JSON.parse(rawValue);
        return parsed ?? fallback;
    } catch (e) {
        return rawValue;
    }
}

function handleNoticeItemClick(event, el) {
    const selection = window.getSelection ? window.getSelection().toString().trim() : '';
    if (selection.length > 0) return;

    openNoticeDetailModal(el);
}

function openNoticeDetailModal(el) {
    const modal = document.getElementById('noticeDetailModal');
    if (!modal || !el) return;

    const type = parseNoticeDatasetValue(el.dataset.type, 'ANNOUNCEMENT');
    const title = parseNoticeDatasetValue(el.dataset.title, 'Untitled Notice');
    const message = parseNoticeDatasetValue(el.dataset.message, 'No message details.');
    const relativeDate = parseNoticeDatasetValue(el.dataset.relativeDate, '');
    const exactDate = parseNoticeDatasetValue(el.dataset.exactDate, 'N/A');

    const badge = document.getElementById('modalNoticeType');
    if (badge) {
        badge.textContent = type;
        badge.className = 'text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider ' + (
            type === 'APPLICATION' ? 'bg-sky-100 text-sky-800' :
            (type === 'ANNOUNCEMENT' || type === 'SMS_BROADCAST') ? 'bg-emerald-100 text-emerald-800' :
            'bg-sage-100 text-sage-800'
        );
    }

    document.getElementById('modalNoticeTitle').textContent = title;
    document.getElementById('modalNoticeMessage').textContent = message;
    document.getElementById('modalNoticeExactDate').textContent = exactDate;
    document.getElementById('modalNoticeRelativeDate').textContent = relativeDate;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeNoticeDetailModal() {
    const modal = document.getElementById('noticeDetailModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function openAddAnnouncementModal() {
    const modal = document.getElementById('addAnnouncementModal');
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        updateNoticeCharCount();
    }
}

function closeAddAnnouncementModal() {
    const modal = document.getElementById('addAnnouncementModal');
    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function updateNoticeCharCount() {
    const input = document.getElementById('noticeMessageInput');
    const counter = document.getElementById('noticeCharCount');
    if (!input || !counter) return;

    const len = input.value.length;
    counter.textContent = `${len} / 250`;
    counter.classList.toggle('text-amber-600', len >= 220);
    counter.classList.toggle('text-gray-400', len < 220);
}

function filterNotices(type, clickedBtn) {
    const items = document.querySelectorAll('.notice-item');
    const buttons = document.querySelectorAll('.notice-filter-btn');
    const emptyMsg = document.getElementById('emptyFilterMessage');

    buttons.forEach(btn => {
        btn.classList.remove('bg-sage-700', 'text-white', 'font-bold', 'shadow-xs');
        btn.classList.add('text-sage-700', 'hover:bg-sage-100', 'font-semibold');
    });

    if (clickedBtn) {
        clickedBtn.classList.remove('text-sage-700', 'hover:bg-sage-100', 'font-semibold');
        clickedBtn.classList.add('bg-sage-700', 'text-white', 'font-bold', 'shadow-xs');
    }

    let visibleCount = 0;
    items.forEach(item => {
        const itemType = item.getAttribute('data-notice-type');
        const matches = type === 'ALL'
            || (type === 'ANNOUNCEMENT' && (itemType === 'ANNOUNCEMENT' || itemType === 'SMS_BROADCAST'))
            || itemType === type;

        item.classList.toggle('hidden', !matches);
        if (matches) visibleCount++;
    });

    if (emptyMsg) {
        emptyMsg.classList.toggle('hidden', items.length === 0 || visibleCount > 0);
    }
}

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
        closeNoticeDetailModal();
        closeAddAnnouncementModal();
    }
});
</script>
@endsection