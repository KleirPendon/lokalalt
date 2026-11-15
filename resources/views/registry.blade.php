@extends($layout ?? 'layouts.app')

@section('content')
<div class="space-y-6">

    @if(auth()->user()->role === 'admin')
        <!-- Admin Compact Table View -->
        <div class="bg-white rounded-2xl p-6 border border-sage-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-sage-100">
                <div>
                    <h2 class="text-lg font-bold text-sage-800">Community Registered Skills</h2>
                    <p class="text-xs text-gray-500">Monitor and manage all livelihood competencies registered by community members.</p>
                </div>
                <span class="bg-sage-600 text-white text-xs font-bold px-3 py-1.5 rounded-xl">
                    {{ $skills->count() }} Total Registered
                </span>
            </div>

            @if($skills->isEmpty())
                <div class="text-center py-12 bg-sage-50 rounded-xl border border-dashed border-sage-200">
                    <div class="text-2xl mb-1">🌱</div>
                    <h3 class="text-xs font-bold text-sage-800 mb-1">No skills registered in inventory</h3>
                    <p class="text-gray-500 text-xs">Community members have not registered any skills yet.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-sage-200 text-[11px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                                <th class="py-3 px-4 font-bold">ID</th>
                                <th class="py-3 px-4 font-bold">Skill Name</th>
                                <th class="py-3 px-4 font-bold">Category</th>
                                <th class="py-3 px-4 font-bold">Proficiency</th>
                                <th class="py-3 px-4 font-bold">Registered Member</th>
                                <th class="py-3 px-4 font-bold text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sage-100">
                            @foreach($skills as $skill)
                                <tr class="hover:bg-sage-50/60 transition">
                                    <td class="py-3 px-4 font-mono text-gray-500">#{{ $skill->id }}</td>
                                    <td class="py-3 px-4 font-bold text-gray-800">{{ $skill->skill_name }}</td>
                                    <td class="py-3 px-4">
                                        <span class="bg-sage-100 text-sage-800 px-2.5 py-1 rounded-md font-semibold text-[11px]">
                                            {{ $skill->category }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="bg-white border border-sage-200 text-sage-700 px-2 py-0.5 rounded-md text-[11px]">
                                            {{ $skill->proficiency_level }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 font-semibold text-sage-700">
                                        {{ $skill->user->name ?? 'Unknown User' }}
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        <form action="{{ route('skills.destroy', $skill->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-[11px] font-semibold px-3 py-1 rounded-lg shadow-sm transition">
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

    @else
        <!-- Regular User (Miner) View with Add Form -->
        <div class="bg-white rounded-3xl p-8 border border-sage-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <span class="bg-sage-100 text-sage-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Skills Inventory</span>
                <h1 class="text-2xl lg:text-3xl font-bold text-sage-800 mt-2">Alternative Livelihood Competency Registry</h1>
                <p class="text-gray-600 text-sm mt-1">Manage, review, and track all your registered technical proficiencies and alternative livelihood qualifications.</p>
            </div>
            <span class="bg-sage-600 text-white font-bold text-sm px-5 py-2.5 rounded-2xl shadow-sm">
                {{ $skills->count() }} Total Registered
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-sage-200 shadow-sm sticky top-28">
                <h2 class="text-lg font-bold text-sage-800 mb-4 flex items-center space-x-2">
                    <span>➕</span>
                    <span>Add New Skill</span>
                </h2>
                <form action="{{ route('skills.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Sector / Category</label>
                        <select name="category" id="categorySelect" required onchange="toggleOtherCategory(this.value)"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-sm bg-white">
                            <option value="">Select Livelihood Sector</option>
                            <option value="Agriculture & Agro-Forestry">Agriculture & Agro-Forestry</option>
                            <option value="Heavy Equipment & Machinery">Heavy Equipment & Machinery</option>
                            <option value="Aquaculture & Fishing">Aquaculture & Fishing</option>
                            <option value="Eco-Tourism & Handicrafts">Eco-Tourism & Handicrafts</option>
                            <option value="Construction & Civil Works">Construction & Civil Works</option>
                            <option value="Others">Others (Specify)</option>
                        </select>
                    </div>

                    <div id="otherCategoryDiv" class="hidden">
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Specify Other Sector</label>
                        <input type="text" name="other_category" id="otherCategoryInput" placeholder="e.g., Renewable Energy, Small Business"
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Specific Skill Name</label>
                        <input type="text" name="skill_name" placeholder="e.g., Organic Farming, Excavator Operator" required
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 uppercase tracking-wider mb-1">Proficiency Level</label>
                        <select name="proficiency_level" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 outline-none text-sm bg-white">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Expert/Certified">Expert / Certified</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-3 rounded-xl shadow-sm transition text-sm">
                        Register Competency
                    </button>
                </form>
            </div>

            <div class="lg:col-span-8 bg-white rounded-3xl p-8 border border-sage-200 shadow-sm">
                <h2 class="text-xl font-bold text-sage-800 mb-6 pb-4 border-b border-sage-100">Verified Competencies</h2>
                
                @if($skills->isEmpty())
                    <div class="text-center py-16 bg-sage-50 rounded-2xl border border-dashed border-sage-200">
                        <div class="text-3xl mb-2">🌱</div>
                        <h3 class="text-sm font-bold text-sage-800 mb-1">No skills registered in inventory</h3>
                        <p class="text-gray-500 text-xs max-w-xs mx-auto">Use the form on the left to add your first competency.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($skills as $skill)
                            <div class="p-5 bg-sage-50 rounded-2xl border border-sage-200 hover:border-sage-300 transition flex flex-col justify-between space-y-4">
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="bg-sage-200 text-sage-800 text-[11px] font-bold uppercase px-2.5 py-1 rounded-lg">
                                            {{ $skill->category }}
                                        </span>
                                        <span class="text-xs font-semibold text-sage-700 bg-white px-2.5 py-0.5 rounded-md border border-sage-200">
                                            {{ $skill->proficiency_level }}
                                        </span>
                                    </div>
                                    <h4 class="font-bold text-gray-800 text-base">{{ $skill->skill_name }}</h4>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-sage-200/60 text-xs">
                                    <span class="text-gray-400">ID: #{{ $skill->id }}</span>
                                    <form action="{{ route('skills.destroy', $skill->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium transition">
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
    @endif

</div>

<script>
    function toggleOtherCategory(value) {
        const otherDiv = document.getElementById('otherCategoryDiv');
        const otherInput = document.getElementById('otherCategoryInput');
        if (value === 'Others') {
            otherDiv.classList.remove('hidden');
            otherInput.required = true;
        } else {
            otherDiv.classList.add('hidden');
            otherInput.required = false;
            otherInput.value = '';
        }
    }
</script>
@endsection