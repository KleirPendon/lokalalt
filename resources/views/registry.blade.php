@extends($layout ?? 'layouts.app')

@section('content')
@php
    $isAdmin = auth()->user()?->role === 'admin';
    $skillItems = $skills ?? collect();
    $oldCategory = old('category', '');
    $oldProficiency = old('proficiency_level', 'Beginner');
@endphp

@if($isAdmin)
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

    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-2.5 rounded-xl text-xs font-semibold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Header Banner (Matched sizing with Applications / Inquiries / Opportunities / Reports) -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-3">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Skills Inventory</span>
            <h1 class="text-xl font-bold text-sage-800 mt-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                <span>Community Registered Skills</span>
            </h1>
            <p class="text-gray-500 text-xs mt-0.5">
                Monitor and manage all livelihood competencies registered by community members.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            <span class="bg-sage-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm">
                {{ $skillItems->count() }} Total Registered
            </span>
        </div>
    </div>

    <!-- Skills Table Card (Full-width & same table sizing as other admin pages) -->
    <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm space-y-3">
        <div>
            <h3 class="text-sm font-bold text-sage-800">Competency Records Log</h3>
            <p class="text-[11px] text-gray-500">Click any row to inspect member contact details and registration timestamp.</p>
        </div>

        @if($skillItems->isEmpty())
            <div class="text-center py-8 bg-sage-50/50 rounded-xl border border-dashed border-sage-200">
                <h3 class="text-xs font-bold text-sage-800 mb-1">No skills registered in inventory</h3>
                <p class="text-gray-500 text-xs">Community members have not registered any skills yet.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                            <th class="py-2.5 px-3 font-bold">ID</th>
                            <th class="py-2.5 px-3 font-bold">Skill Name</th>
                            <th class="py-2.5 px-3 font-bold">Category</th>
                            <th class="py-2.5 px-3 font-bold">Proficiency</th>
                            <th class="py-2.5 px-3 font-bold">Registered Member</th>
                            <th class="py-2.5 px-3 font-bold text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sage-100">
                        @foreach($skillItems as $skill)
                            <tr onclick="handleSkillRowClick(event, this)"
                                data-id="{{ $skill->id }}"
                                data-skill="{{ $skill->skill_name ?? 'N/A' }}"
                                data-category="{{ $skill->category ?? 'N/A' }}"
                                data-proficiency="{{ $skill->proficiency_level ?? 'N/A' }}"
                                data-member="{{ $skill->user->name ?? 'Unknown User' }}"
                                data-email="{{ $skill->user->email ?? 'N/A' }}"
                                data-phone="{{ $skill->user->phone_number ?? 'N/A' }}"
                                data-date="{{ optional($skill->created_at)->format('M d, Y • h:i A') ?? 'N/A' }}"
                                class="hover:bg-sage-50/80 cursor-pointer transition">
                                <td class="py-3 px-3 font-mono text-gray-500">#{{ $skill->id }}</td>
                                <td class="py-3 px-3 font-bold text-sage-900">{{ $skill->skill_name }}</td>
                                <td class="py-3 px-3">
                                    <span class="bg-sage-100 text-sage-800 px-2 py-1 rounded-md font-semibold text-[10px]">
                                        {{ $skill->category }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="bg-white border border-sage-200 text-sage-700 px-2 py-0.5 rounded-md text-[10px]">
                                        {{ $skill->proficiency_level }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 font-semibold text-sage-700">
                                    {{ $skill->user->name ?? 'Unknown User' }}
                                </td>
                                <td onclick="event.stopPropagation();" class="py-3 px-3 text-center whitespace-nowrap cursor-default">
                                    <form action="{{ route('skills.destroy', $skill->id) }}" method="POST"
                                          onsubmit="return confirm('Delete this registered skill?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-[10px] font-semibold px-2.5 py-1 rounded-md transition">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Admin Skill & Member Detail Modal -->
    <div id="skillDetailModal"
         onclick="if (event.target === this) closeSkillDetailModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span id="modalSkillId" class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Skill #</span>
                    <h3 id="modalSkillName" class="text-base font-bold text-sage-800 mt-1.5">Skill Name</h3>
                    <p id="modalSkillCategory" class="text-[11px] text-sage-700 font-semibold">Category</p>
                </div>
                <button type="button" onclick="closeSkillDetailModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Registered Member</p>
                    <p id="modalSkillMember" class="font-semibold text-sage-800 mt-0.5">Member Name</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Proficiency Level</p>
                    <p id="modalSkillProficiency" class="font-semibold text-sage-800 mt-0.5">Proficiency</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Email Address</p>
                    <p id="modalSkillEmail" class="font-semibold text-sage-800 mt-0.5 break-all">N/A</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Phone Number</p>
                    <p id="modalSkillPhone" class="font-semibold text-sage-800 mt-0.5">N/A</p>
                </div>
            </div>

            <div class="p-3 rounded-xl border border-sage-100 bg-white flex items-center justify-between text-xs">
                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Date Registered</p>
                <span id="modalSkillRegisteredDate" class="text-[11px] font-semibold text-gray-700">Date</span>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeSkillDetailModal()" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>
@else
<div class="max-w-5xl mx-auto pt-3 sm:pt-4 pb-6 space-y-6">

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

    <!-- Regular User (Miner) Header Banner -->
    <div class="bg-white rounded-2xl p-6 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <span class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Skills Inventory</span>
            <h1 class="text-xl sm:text-2xl font-bold text-sage-800 mt-1.5 flex items-center gap-2">
                <svg class="w-5 h-5 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
                <span>Alternative Livelihood Competency Registry</span>
            </h1>
            <p class="text-gray-500 text-xs mt-1">Manage, review, and track all your registered technical proficiencies and alternative livelihood qualifications.</p>
        </div>
        <span class="bg-sage-600 text-white font-bold text-xs px-4 py-2 rounded-xl shadow-sm shrink-0">
            {{ $skillItems->count() }} Total Registered
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Add New Skill Form -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 border border-sage-200 shadow-sm lg:sticky lg:top-24">
            <h2 class="text-base font-bold text-sage-800 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-sage-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add New Skill</span>
            </h2>
            <form action="{{ route('skills.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Sector / Category</label>
                    <select name="category" id="categorySelect" required onchange="toggleOtherCategory(this.value)"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                        <option value="">Select Livelihood Sector</option>
                        <option value="Agriculture & Agro-Forestry" {{ $oldCategory === 'Agriculture & Agro-Forestry' ? 'selected' : '' }}>Agriculture &amp; Agro-Forestry</option>
                        <option value="Heavy Equipment & Machinery" {{ $oldCategory === 'Heavy Equipment & Machinery' ? 'selected' : '' }}>Heavy Equipment &amp; Machinery</option>
                        <option value="Aquaculture & Fishing" {{ $oldCategory === 'Aquaculture & Fishing' ? 'selected' : '' }}>Aquaculture &amp; Fishing</option>
                        <option value="Eco-Tourism & Handicrafts" {{ $oldCategory === 'Eco-Tourism & Handicrafts' ? 'selected' : '' }}>Eco-Tourism &amp; Handicrafts</option>
                        <option value="Construction & Civil Works" {{ $oldCategory === 'Construction & Civil Works' ? 'selected' : '' }}>Construction &amp; Civil Works</option>
                        <option value="Others" {{ $oldCategory === 'Others' ? 'selected' : '' }}>Others (Specify)</option>
                    </select>
                </div>

                <div id="otherCategoryDiv" class="{{ $oldCategory === 'Others' ? '' : 'hidden' }}">
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Specify Other Sector</label>
                    <input type="text" name="other_category" id="otherCategoryInput"
                           value="{{ old('other_category') }}"
                           placeholder="e.g., Renewable Energy, Small Business"
                           {{ $oldCategory === 'Others' ? 'required' : '' }}
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Specific Skill Name</label>
                    <input type="text" name="skill_name" value="{{ old('skill_name') }}"
                           placeholder="e.g., Organic Farming, Excavator Operator" required
                           class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs">
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Proficiency Level</label>
                    <select name="proficiency_level" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-xs bg-white">
                        <option value="Beginner" {{ $oldProficiency === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                        <option value="Intermediate" {{ $oldProficiency === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                        <option value="Expert/Certified" {{ $oldProficiency === 'Expert/Certified' ? 'selected' : '' }}>Expert / Certified</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-semibold py-2.5 rounded-xl shadow-sm transition text-xs">
                    Register Competency
                </button>
            </form>
        </div>

        <!-- Verified Competencies Cards -->
        <div class="lg:col-span-8 bg-white rounded-2xl p-6 border border-sage-200 shadow-sm">
            <div class="flex items-center justify-between mb-5 pb-3 border-b border-sage-100">
                <h2 class="text-base font-bold text-sage-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Verified Competencies</span>
                </h2>
                <span class="text-[11px] text-gray-400">Click a card for details</span>
            </div>

            @if($skillItems->isEmpty())
                <div class="text-center py-14 bg-sage-50 rounded-2xl border border-dashed border-sage-200">
                    <div class="text-2xl mb-1.5">🌱</div>
                    <h3 class="text-xs font-bold text-sage-800 mb-1">No skills registered in inventory</h3>
                    <p class="text-gray-500 text-xs max-w-xs mx-auto">Use the form on the left to add your first competency.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($skillItems as $skill)
                        <div onclick="handleUserSkillCardClick(event, this)"
                             data-id="{{ $skill->id }}"
                             data-skill="{{ $skill->skill_name ?? 'N/A' }}"
                             data-category="{{ $skill->category ?? 'N/A' }}"
                             data-proficiency="{{ $skill->proficiency_level ?? 'N/A' }}"
                             data-date="{{ optional($skill->created_at)->format('M d, Y • h:i A') ?? 'N/A' }}"
                             class="p-5 bg-sage-50/70 hover:bg-sage-50 rounded-2xl border border-sage-200 hover:border-sage-400 cursor-pointer transition flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span class="bg-sage-200/80 text-sage-800 text-[10px] font-bold uppercase px-2.5 py-1 rounded-lg">
                                        {{ $skill->category }}
                                    </span>
                                    <span class="text-[11px] font-semibold text-sage-700 bg-white px-2.5 py-0.5 rounded-md border border-sage-200 shrink-0">
                                        {{ $skill->proficiency_level }}
                                    </span>
                                </div>
                                <h4 class="font-bold text-sage-900 text-sm">{{ $skill->skill_name }}</h4>
                            </div>

                            <div class="flex items-center justify-between pt-2.5 border-t border-sage-200/60 text-xs">
                                <span class="text-gray-400 text-[11px]">ID: #{{ $skill->id }}</span>
                                <form onclick="event.stopPropagation();" action="{{ route('skills.destroy', $skill->id) }}" method="POST"
                                      onsubmit="return confirm('Remove this competency from your registry?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold text-[11px] transition">
                                        Remove Skill
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- User Competency Detail Modal -->
    <div id="userSkillDetailModal"
         onclick="if (event.target === this) closeUserSkillDetailModal();"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl border border-sage-200 max-w-md w-full p-5 shadow-lg space-y-4">
            <div class="flex items-start justify-between border-b border-sage-100 pb-3">
                <div>
                    <span id="modalUserSkillId" class="bg-sage-100 text-sage-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">Competency #</span>
                    <h3 id="modalUserSkillName" class="text-base font-bold text-sage-800 mt-1.5">Skill Name</h3>
                    <p id="modalUserSkillCategory" class="text-[11px] text-sage-700 font-semibold">Category</p>
                </div>
                <button type="button" onclick="closeUserSkillDetailModal()" class="text-gray-400 hover:text-gray-700 text-lg font-bold leading-none">&times;</button>
            </div>

            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Proficiency Level</p>
                    <p id="modalUserSkillProficiency" class="font-semibold text-sage-800 mt-0.5">Proficiency</p>
                </div>
                <div class="p-3 rounded-xl bg-sage-50 border border-sage-100">
                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider">Date Registered</p>
                    <p id="modalUserSkillDate" class="font-semibold text-sage-800 mt-0.5">Date</p>
                </div>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="closeUserSkillDetailModal()" class="px-4 py-2 rounded-xl bg-sage-700 hover:bg-sage-800 text-white text-xs font-semibold shadow-sm transition">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>
@endif

<script>
    function toggleOtherCategory(value) {
        const otherDiv = document.getElementById('otherCategoryDiv');
        const otherInput = document.getElementById('otherCategoryInput');
        if (!otherDiv || !otherInput) return;

        if (value === 'Others') {
            otherDiv.classList.remove('hidden');
            otherInput.required = true;
        } else {
            otherDiv.classList.add('hidden');
            otherInput.required = false;
            otherInput.value = '';
        }
    }

    function handleSkillRowClick(event, el) {
        const selection = window.getSelection ? window.getSelection().toString().trim() : '';
        if (selection.length > 0) return;

        openSkillDetailModal(el);
    }

    function openSkillDetailModal(el) {
        const modal = document.getElementById('skillDetailModal');
        if (!modal || !el) return;

        document.getElementById('modalSkillId').textContent = el.dataset.id ? `Skill #${el.dataset.id}` : 'Skill Record';
        document.getElementById('modalSkillName').textContent = el.dataset.skill || 'N/A';
        document.getElementById('modalSkillCategory').textContent = el.dataset.category || 'N/A';
        document.getElementById('modalSkillMember').textContent = el.dataset.member || 'Unknown User';
        document.getElementById('modalSkillProficiency').textContent = el.dataset.proficiency || 'N/A';
        document.getElementById('modalSkillEmail').textContent = el.dataset.email || 'N/A';
        document.getElementById('modalSkillPhone').textContent = el.dataset.phone || 'N/A';
        document.getElementById('modalSkillRegisteredDate').textContent = el.dataset.date || 'N/A';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeSkillDetailModal() {
        const modal = document.getElementById('skillDetailModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function handleUserSkillCardClick(event, el) {
        const selection = window.getSelection ? window.getSelection().toString().trim() : '';
        if (selection.length > 0) return;

        openUserSkillDetailModal(el);
    }

    function openUserSkillDetailModal(el) {
        const modal = document.getElementById('userSkillDetailModal');
        if (!modal || !el) return;

        document.getElementById('modalUserSkillId').textContent = el.dataset.id ? `Competency #${el.dataset.id}` : 'Competency';
        document.getElementById('modalUserSkillName').textContent = el.dataset.skill || 'N/A';
        document.getElementById('modalUserSkillCategory').textContent = el.dataset.category || 'N/A';
        document.getElementById('modalUserSkillProficiency').textContent = el.dataset.proficiency || 'N/A';
        document.getElementById('modalUserSkillDate').textContent = el.dataset.date || 'N/A';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeUserSkillDetailModal() {
        const modal = document.getElementById('userSkillDetailModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeSkillDetailModal();
            closeUserSkillDetailModal();
        }
    });
</script>
@endsection