@extends($layout ?? 'layouts.app')

@section('content')
<div class="space-y-4">

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Admin Post Notice Form (Only visible to Admins) -->
    @if(auth()->user()->role === 'admin')
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
        <h2 class="text-sm font-bold text-sage-800 flex items-center space-x-2">
            <span>📢</span>
            <span>Dispatch Web Announcement</span>
        </h2>
        <form action="{{ route('sms.send') }}" method="POST" class="space-y-3">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Notice Title</label>
                    <input type="text" name="title" placeholder="e.g., TESDA Organic Farming Certification" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Message Content</label>
                    <input type="text" name="message" placeholder="Brief announcement description..." maxlength="160" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>
            </div>
            <button type="submit" class="bg-sage-600 hover:bg-sage-700 text-white font-medium px-4 py-2 rounded-xl text-xs shadow-sm transition">
                Send Broadcast Notice
            </button>
        </form>
    </div>
    @endif

    <!-- Recent Notices List -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
        <h3 class="text-sm font-bold text-sage-800">Recent Notices & Announcements</h3>
        
        <div class="space-y-3">
            @forelse($notifications ?? [] as $notice)
                <div class="p-3.5 rounded-xl border border-sage-100 bg-sage-50/40 flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="bg-sage-200 text-sage-800 text-[9px] font-bold px-2 py-0.5 rounded-full uppercase">{{ $notice->type ?? 'NOTICE' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $notice->created_at->diffForHumans() }}</span>
                        </div>
                        <h4 class="text-xs font-bold text-sage-800 mt-1">{{ $notice->title }}</h4>
                        <p class="text-[11px] text-gray-600 mt-0.5">{{ $notice->message }}</p>
                    </div>

                    @if(auth()->user()->role === 'admin')
                        <form action="{{ route('notifications.destroy', $notice->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1 bg-white border border-red-200 rounded-lg shadow-sm">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-xs text-gray-400 text-center py-4">No broadcast notices available yet.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection