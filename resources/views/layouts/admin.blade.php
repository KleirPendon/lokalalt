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

    <!-- Compact Sidebar Menu (Sage Green Theme) -->
    <aside class="w-60 bg-sage-800 text-white flex flex-col justify-between hidden md:flex shadow-lg">
        <div>
            <!-- Logo / Brand -->
            <div class="p-5 border-b border-sage-700 flex items-center space-x-3">
                <span class="text-xl">⛏️</span>
                <div>
                    <h1 class="font-bold text-base tracking-wide">LokalAlt</h1>
                    <p class="text-[11px] text-sage-200">Transition Registry</p>
                </div>
            </div>

            <!-- Navigation Links (100% Uniform Sizing & Padding) -->
            <nav class="p-3 space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.dashboard') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <span class="text-sm">📊</span>
                    <span>Dashboard Overview</span>
                </a>
                <a href="{{ route('registry') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('registry') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <span class="text-sm">📋</span>
                    <span>Skills Registry</span>
                </a>
                <a href="{{ route('notifications') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('notifications') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <span class="text-sm">🔔</span>
                    <span>Alerts & Notifications</span>
                </a>
                <a href="{{ route('opportunities') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('opportunities') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <span class="text-sm">💼</span>
                    <span>Opportunities</span>
                </a>
                <!-- Inquiries Menu Link -->
                <a href="{{ route('admin.inquiries.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.inquiries.index') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <span class="text-sm">📥</span>
                    <span>Inquiries</span>
                </a>
                <!-- Gidugang: Reports & Analytics Menu Link -->
                <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 px-4 py-3 rounded-2xl {{ request()->routeIs('admin.reports') ? 'bg-sage-700 text-white font-bold shadow-sm' : 'text-sage-200 hover:bg-sage-700 hover:text-white font-medium' }} text-xs transition">
                    <span class="text-sm">📈</span>
                    <span>Reports & Analytics</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer / Solid Red Logout Button -->
        <div class="p-4 border-t border-sage-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center space-x-2 bg-red-600 hover:bg-red-700 text-white py-3 rounded-2xl text-xs font-bold shadow-md transition">
                    <span>🚪</span>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        
        <!-- Compact Top Navbar -->
        <header class="bg-white border-b border-sage-200 px-6 py-3 flex items-center justify-between shadow-sm">
            <div>
                <h2 class="text-base font-bold text-sage-800">Administrator Control Center</h2>
                <p class="text-[11px] text-gray-500">Overview of community member accounts, roles, and registered livelihood competencies.</p>
            </div>
            <div class="flex items-center space-x-2 bg-sage-50 px-3 py-1.5 rounded-xl border border-sage-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-bold text-sage-800">Admin: {{ Auth::user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        <!-- Page Body Content Injection -->
        <div class="p-6">
            @yield('content')
        </div>
    </main>

</body>
</html>