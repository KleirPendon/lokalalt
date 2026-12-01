@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="bg-white p-6 rounded-3xl border border-sage-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-sage-800">Administrator Control Center</h1>
            <p class="text-gray-600 text-xs mt-1">Overview of community member accounts, roles, registered livelihood competencies, and support inquiries.</p>
        </div>
        <div class="flex items-center gap-3">
            <!-- Quick Access Button to Inquiries -->
            <a href="{{ route('admin.inquiries.index') }}" class="px-4 py-2.5 bg-sage-700 hover:bg-sage-800 text-white font-semibold rounded-xl text-xs transition shadow-sm flex items-center gap-2">
                <span>📥</span> View Inquiries
            </a>
        </div>
    </div>

    <!-- Compact Metrics Overview Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Total Accounts</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $users->count() }}</h3>
        </div>
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Active Miners</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $totalMiners ?? 0 }}</h3>
        </div>
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Administrators</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $totalAdmins ?? 0 }}</h3>
        </div>
        <div class="bg-white p-3 rounded-xl border border-sage-200 shadow-sm">
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Registered Skills</p>
            <h3 class="text-xl font-bold text-sage-800">{{ $totalSkills ?? 0 }}</h3>
        </div>
    </div>

    <!-- Analytics Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Bar Chart: Competencies by Livelihood Sector (2/3 width) -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 border border-sage-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-sage-800">Competencies by Livelihood Sector</h3>
                    <p class="text-[11px] text-gray-500">Breakdown of registered skills across community members</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-sage-100 text-sage-800">
                    {{ $totalSkills ?? 0 }} Total
                </span>
            </div>
            <div id="categoryChartContainer" class="relative h-60 w-full">
                <canvas id="adminCategoryChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart: Account Role Distribution (1/3 width) -->
        <div class="bg-white rounded-2xl p-5 border border-sage-200 shadow-sm">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-sage-800">Account Role Distribution</h3>
                <p class="text-[11px] text-gray-500">Active Miners vs. System Administrators</p>
            </div>
            <div id="roleChartContainer" class="relative h-60 w-full flex items-center justify-center">
                <canvas id="adminRoleChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Community Member Records Table -->
    <div class="bg-white rounded-2xl p-4 border border-sage-200 shadow-sm space-y-3">
        <div>
            <h3 class="text-sm font-bold text-sage-800">Community Member Skills & Records</h3>
            <p class="text-[11px] text-gray-500">Track what skills each community member has registered into the alternative livelihood database.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-sage-200 text-[10px] text-sage-700 uppercase tracking-wider bg-sage-50/50">
                        <th class="py-2 px-2.5 font-bold">Member Name</th>
                        <th class="py-2 px-2.5 font-bold">Email / Phone</th>
                        <th class="py-2 px-2.5 font-bold">Skill Category</th>
                        <th class="py-2 px-2.5 font-bold">Registered Skill</th>
                        <th class="py-2 px-2.5 font-bold">Proficiency</th>
                        <th class="py-2 px-2.5 font-bold">System Role</th>
                        <th class="py-2 px-2.5 font-bold text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sage-100">
                    @forelse($skills as $skill)
                        <tr class="hover:bg-sage-50/60 transition">
                            <td class="py-2 px-2.5 font-bold text-gray-800">{{ $skill->user->name ?? 'Unknown User' }}</td>
                            <td class="py-2 px-2.5 text-[10px] text-gray-600">
                                <div>{{ $skill->user->email ?? 'N/A' }}</div>
                                <div class="text-gray-400 text-[9px]">{{ $skill->user->phone_number ?? '' }}</div>
                            </td>
                            <td class="py-2 px-2.5">
                                <span class="bg-sage-100 text-sage-800 px-2 py-0.5 rounded-md text-[10px] font-semibold">
                                    {{ $skill->category }}
                                </span>
                            </td>
                            <td class="py-2 px-2.5 font-semibold text-gray-800">{{ $skill->skill_name }}</td>
                            <td class="py-2 px-2.5">
                                <span class="bg-white border border-sage-200 text-sage-700 px-1.5 py-0.5 rounded-md text-[10px]">
                                    {{ $skill->proficiency_level ?? $skill->proficiency ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="py-2 px-2.5">
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold {{ optional($skill->user)->role === 'admin' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ ucfirst(optional($skill->user)->role ?? 'miner') }}
                                </span>
                            </td>
                            <td class="py-2 px-2.5 text-center">
                                @if($skill->user)
                                    <form action="{{ route('admin.users.toggleRole', $skill->user->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-sage-600 hover:bg-sage-700 text-white text-[10px] font-semibold px-2 py-0.5 rounded-md shadow-sm transition">
                                            Toggle Role
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-400 text-xs">
                                No skills have been registered by community members yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function initLokalAltAdminCharts() {
    const categoryLabels = @json($chartCategories ?? []);
    const categoryData   = @json($chartCategoryCounts ?? []);
    const totalMiners    = {{ (int) ($totalMiners ?? 0) }};
    const totalAdmins    = {{ (int) ($totalAdmins ?? 0) }};

    function renderCharts() {
        const catCanvas  = document.getElementById('adminCategoryChart');
        const roleCanvas = document.getElementById('adminRoleChart');

        if (typeof Chart === 'undefined') {
            const catBox  = document.getElementById('categoryChartContainer');
            const roleBox = document.getElementById('roleChartContainer');
            if (catBox) {
                catBox.innerHTML = '<p class="text-xs text-gray-500 text-center py-12">Unable to load Chart.js script.</p>';
            }
            if (roleBox) {
                roleBox.innerHTML = '<p class="text-xs text-gray-500 text-center py-12">Unable to load Chart.js script.</p>';
            }
            return;
        }

        if (catCanvas) {
            const existingCat = Chart.getChart(catCanvas);
            if (existingCat) {
                existingCat.destroy();
            }

            new Chart(catCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: categoryLabels.length ? categoryLabels : ['No Skills Registered'],
                    datasets: [{
                        label: 'Registered Skills',
                        data: categoryData.length ? categoryData : [0],
                        backgroundColor: [
                            '#2d4a3e',
                            '#4a7c59',
                            '#0f766e',
                            '#d97706',
                            '#2563eb'
                        ],
                        borderRadius: 8,
                        maxBarThickness: 44
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, precision: 0, color: '#6b7280' },
                            grid: { color: '#f3f4f6' }
                        },
                        x: {
                            ticks: { color: '#374151', font: { size: 11, weight: '600' } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        if (roleCanvas) {
            const existingRole = Chart.getChart(roleCanvas);
            if (existingRole) {
                existingRole.destroy();
            }

            new Chart(roleCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Active Miners', 'Administrators'],
                    datasets: [{
                        data: [totalMiners, totalAdmins],
                        backgroundColor: ['#2d4a3e', '#689f77'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 16,
                                font: { size: 12, weight: '600' }
                            }
                        }
                    }
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderCharts);
    } else {
        renderCharts();
    }
})();
</script>
@endsection