<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Center - LokalAlt</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: {
                            50: '#f4f7f4',
                            100: '#e3eae3',
                            200: '#c7d6c7',
                            600: '#588157',
                            700: '#3a5a40',
                            800: '#344e41',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-sage-50 font-sans antialiased min-h-screen flex">

    <!-- Mobile Sidebar Backdrop -->
    <div id="adminMobileBackdrop"
         onclick="toggleAdminMobileMenu(false)"
         class="fixed inset-0 z-30 bg-black/40 hidden md:hidden"></div>

    <!-- Compact Sidebar Menu (Sage Green Theme) -->
    <aside id="adminSidebar"
           class="fixed md:static inset-y-0 left-0 z-40 w-60 bg-sage-800 text-white flex flex-col justify-between -translate-x-full md:translate-x-0 transition-transform duration-200 shadow-lg shrink-0">
        <div>
            <!-- Logo / Brand (Clean Geometric Shovel SVG) -->
            <div class="p-5 border-b border-sage-700 flex items-center justify-between space-x-3">
                <div class="flex items-center space-x-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-sage-700 border border-sage-600/50 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h4v4M19 4l-3 3"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 7.5L10.5 13.5"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 11.5l4 4-3.8 3.8a2.5 2.5 0 01-3.5 0l-.5-.5a2.5 2.5 0 010-3.5l3.8-3.8z"/>
                        </svg>
                    </div>
                    <div class="truncate">
                        <h1 class="font-bold text-base tracking-wide leading-tight truncate">LokalAlt</h1>
                        <p class="text-[11px] text-sage-200 truncate">Transition Registry</p>
                    </div>
                </div>
                <button type="button"
                        onclick="toggleAdminMobileMenu(false)"
                        class="md:hidden text-sage-200 hover:text-white text-lg font-bold leading-none px-1">&times;</button>
            </div>

            <!-- Navigation Links (Uniform Outline Icons) -->
            <nav class="p-3 space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.dashboard') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 4a2 2 0 012-2h2a2 2 0 012 2v8a2 2 0 01-2 2h-2a2 2 0 01-2-2v-8z"/>
                    </svg>
                    <span>Dashboard Overview</span>
                </a>

                <a href="{{ route('registry') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('registry') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>Skills Registry</span>
                </a>

                <a href="{{ route('notifications') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('notifications') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span>Alerts &amp; Notifications</span>
                </a>

                <a href="{{ route('opportunities') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('opportunities') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>Opportunities</span>
                </a>

                <a href="{{ route('admin.applications.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.applications.index') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Applications</span>
                </a>

                <a href="{{ route('admin.inquiries.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.inquiries.index') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <span>Inquiries</span>
                </a>

                <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.reports') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                    <span>Reports &amp; Analytics</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer / Log Out Button -->
        <div class="p-4 border-t border-sage-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center space-x-2 bg-red-600 hover:bg-red-700 text-white py-3 rounded-2xl text-xs font-bold shadow-md transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <!-- Compact Top Navbar -->
        <header class="bg-white border-b border-sage-200 px-6 py-3 flex items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button"
                        onclick="toggleAdminMobileMenu(true)"
                        class="md:hidden p-2 rounded-xl border border-sage-200 text-sage-800 hover:bg-sage-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="min-w-0">
                    <h2 class="text-base font-bold text-sage-800 truncate">Administrator Control Center</h2>
                    <p class="text-[11px] text-gray-500 truncate">Overview of community member accounts, roles, and registered livelihood competencies.</p>
                </div>
            </div>

            <div class="flex items-center space-x-2 bg-sage-50 px-3 py-1.5 rounded-xl border border-sage-200 shrink-0">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-sage-800">Admin: {{ Auth::user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <!-- Page Body Content Injection -->
        <div class="p-6">
            @yield('content')
        </div>
    </main>

    <script>
    function toggleAdminMobileMenu(open) {
        const sidebar = document.getElementById('adminSidebar');
        const backdrop = document.getElementById('adminMobileBackdrop');
        if (!sidebar || !backdrop) return;

        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }
    </script>

</body>
</html>