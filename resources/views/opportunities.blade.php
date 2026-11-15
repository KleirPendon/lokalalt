@extends($layout ?? 'layouts.app')

@section('content')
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

    <!-- Header Banner -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Community Board</span>
            <h1 class="text-xl font-bold text-sage-800 mt-1">🌱 Livelihood Opportunities & Training</h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Explore alternative livelihood options, TESDA training programs, and local community cooperative projects.
            </p>
        </div>
        <span class="bg-sage-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm">
            {{ isset($opportunities) ? $opportunities->count() : 0 }} Active Posts
        </span>
    </div>

    <!-- Admin Post Opportunity Form (Only visible to Admins) -->
    @if(auth()->user()->role === 'admin')
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
        <h2 class="text-sm font-bold text-sage-800 flex items-center space-x-2">
            <span>➕</span>
            <span>Post New Livelihood Opportunity</span>
        </h2>
        <form action="{{ route('opportunities.store') }}" method="POST" class="space-y-3">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Opportunity Type / Tag</label>
                    <select name="type" required class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                        <option value="TESDA Program">TESDA Program</option>
                        <option value="LGU Micro-Job">LGU Micro-Job</option>
                        <option value="Community Grant">Community Grant</option>
                        <option value="Agricultural Advisory">Agricultural Advisory</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Title</label>
                    <input type="text" name="title" placeholder="e.g., Heavy Equipment Operator Training" required
                           class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Description</label>
                <textarea name="description" rows="2" placeholder="Brief description of the program or grant..." required
                          class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs"></textarea>
            </div>

            <div>
                <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Location / Venue</label>
                <input type="text" name="location" placeholder="e.g., Surigao Municipal Hub" required
                       class="w-full px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
            </div>

            <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-2.5 rounded-xl shadow-sm transition text-xs">
                Publish Opportunity
            </button>
        </form>
    </div>
    @endif

    <!-- Opportunities Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($opportunities ?? [] as $opp)
            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">{{ $opp->type }}</span>
                        @if(auth()->user()->role === 'admin')
                            <form action="{{ route('opportunities.destroy', $opp->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-semibold px-2 py-1 bg-white border border-red-200 rounded-lg shadow-sm">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">{{ $opp->title }}</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed">
                        {{ $opp->description }}
                    </p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 {{ $opp->location }}</span>
                    
                    @if(auth()->user()->role !== 'admin')
                        <form action="{{ route('opportunities.apply', $opp->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-sage-600 hover:bg-sage-700 text-white text-[11px] font-medium px-3 py-1.5 rounded-xl transition shadow-sm">
                                Apply Now
                            </button>
                        </form>
                    @else
                        <span class="text-[10px] text-gray-400 italic">Admin View (Monitoring)</span>
                    @endif
                </div>
            </div>
        @empty
            <!-- Fallback Static Cards kung wala pay database records -->
            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">TESDA Program</span>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">Agro-Forestry & Crop Production</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5">A comprehensive certification course covering sustainable organic farming and crop management.</p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 Surigao Hub</span>
                    <span class="text-[10px] text-gray-400 italic">Sample Post</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">LGU Micro-Job</span>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">Equipment Maintenance Co-op</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5">Transition heavy machinery skills into municipal infrastructure and maintenance operations.</p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 Municipal Center</span>
                    <span class="text-[10px] text-gray-400 italic">Sample Post</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm flex flex-col justify-between space-y-3 hover:border-sage-300 transition">
                <div>
                    <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Community Grant</span>
                    <h3 class="text-sm font-bold text-sage-800 mt-2">Small Business Start-Up Grant</h3>
                    <p class="text-[11px] text-gray-500 mt-1.5">Financial assistance and mentorship for launching local micro-businesses and cooperatives.</p>
                </div>
                <div class="pt-3 border-t border-sage-100 flex items-center justify-between">
                    <span class="text-[11px] text-sage-700 font-semibold">📍 Livelihood Desk</span>
                    <span class="text-[10px] text-gray-400 italic">Sample Post</span>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection