<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LokalAlt: Livelihood Transition & Skills Registry</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: {
                            50: '#f4f7f4',
                            100: '#e3ebe3',
                            200: '#c7d7c7',
                            600: '#5a825a',
                            700: '#466646',
                            800: '#354e35',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-sage-50 text-sage-800 antialiased min-h-screen flex flex-col">
@php
    $activeRole = request()->query('role', session('selected_role'));
    $loginUrl = in_array($activeRole, ['miner', 'admin'], true) ? route('login', ['role' => $activeRole]) : route('login');
    $registerUrl = in_array($activeRole, ['miner', 'admin'], true) ? route('register', ['role' => $activeRole]) : route('register');
@endphp

    <!-- Navigation Header -->
    <header class="bg-white border-b border-sage-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between gap-4">
            <!-- Brand Logo (Clean Geometric Shovel SVG) -->
            <a href="{{ auth()->check() ? route('dashboard') : url('/') }}" class="flex items-center space-x-3 group shrink-0">
                <div class="w-10 h-10 rounded-2xl bg-sage-700 border border-sage-600/40 flex items-center justify-center text-emerald-200 shadow-sm group-hover:bg-sage-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 4h4v4M19 4l-3 3"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 7.5L10.5 13.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 11.5l4 4-3.8 3.8a2.5 2.5 0 01-3.5 0l-.5-.5a2.5 2.5 0 010-3.5l3.8-3.8z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-sage-800">Lokal<span class="text-sage-600">Alt</span></span>
                    <span class="block text-[10px] uppercase tracking-wider text-gray-500 font-semibold">Transition Registry</span>
                </div>
            </a>

            <!-- Navigation Links: ONLY visible when logged in -->
            @auth
                <nav class="hidden md:flex items-center space-x-8 text-sm font-medium">
                    <a href="{{ route('dashboard') }}" 
                       class="transition {{ request()->routeIs('dashboard') ? 'text-sage-700 font-bold border-b-2 border-sage-600 pb-1' : 'text-gray-600 hover:text-sage-700' }}">
                        HOME
                    </a>
                    <a href="{{ route('registry') }}" 
                       class="transition {{ request()->routeIs('registry') ? 'text-sage-700 font-bold border-b-2 border-sage-600 pb-1' : 'text-gray-600 hover:text-sage-700' }}">
                        REGISTRY
                    </a>
                    <a href="{{ route('opportunities') }}" 
                       class="transition {{ request()->routeIs('opportunities') ? 'text-sage-700 font-bold border-b-2 border-sage-600 pb-1' : 'text-gray-600 hover:text-sage-700' }}">
                        OPPORTUNITIES
                    </a>
                    <a href="{{ route('notifications') }}" 
                       class="transition {{ request()->routeIs('notifications') ? 'text-sage-700 font-bold border-b-2 border-sage-600 pb-1' : 'text-gray-600 hover:text-sage-700' }}">
                        NOTIFICATIONS
                    </a>
                    <a href="{{ route('contact') }}" 
                       class="transition {{ request()->routeIs('contact') ? 'text-sage-700 font-bold border-b-2 border-sage-600 pb-1' : 'text-gray-600 hover:text-sage-700' }}">
                        CONTACT
                    </a>
                </nav>
            @endauth

            <!-- Auth Actions / User State -->
            <div class="flex items-center space-x-3 sm:space-x-4 shrink-0">
                @auth
                    <span class="text-sm font-medium text-gray-700 hidden lg:inline">Hi, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-4 py-2 rounded-xl transition shadow-sm">
                            Log Out
                        </button>
                    </form>
                    <button type="button"
                            onclick="toggleAppMobileMenu()"
                            aria-label="Toggle navigation menu"
                            class="md:hidden p-2 rounded-xl border border-sage-200 text-sage-800 hover:bg-sage-50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                @else
                    <a href="{{ $loginUrl }}" class="text-sm font-medium px-5 py-2.5 rounded-xl transition {{ request()->routeIs('login') ? 'bg-sage-600 text-white shadow-sm' : 'text-sage-700 hover:text-sage-800' }}">
                        Log In
                    </a>
                    <a href="{{ $registerUrl }}" class="text-sm font-medium px-5 py-2.5 rounded-xl transition {{ request()->routeIs('register') ? 'bg-sage-600 text-white shadow-sm' : 'text-sage-700 hover:text-sage-800' }}">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>

        <!-- Mobile Dropdown Navigation (Authenticated Users) -->
        @auth
            <div id="appMobileMenu" class="md:hidden hidden border-t border-sage-200 bg-white px-6 py-4 space-y-2 text-sm font-medium">
                <a href="{{ route('dashboard') }}" class="block py-2 px-3 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-sage-100 text-sage-800 font-bold' : 'text-gray-600 hover:bg-sage-50 hover:text-sage-700' }}">
                    HOME
                </a>
                <a href="{{ route('registry') }}" class="block py-2 px-3 rounded-xl {{ request()->routeIs('registry') ? 'bg-sage-100 text-sage-800 font-bold' : 'text-gray-600 hover:bg-sage-50 hover:text-sage-700' }}">
                    REGISTRY
                </a>
                <a href="{{ route('opportunities') }}" class="block py-2 px-3 rounded-xl {{ request()->routeIs('opportunities') ? 'bg-sage-100 text-sage-800 font-bold' : 'text-gray-600 hover:bg-sage-50 hover:text-sage-700' }}">
                    OPPORTUNITIES
                </a>
                <a href="{{ route('notifications') }}" class="block py-2 px-3 rounded-xl {{ request()->routeIs('notifications') ? 'bg-sage-100 text-sage-800 font-bold' : 'text-gray-600 hover:bg-sage-50 hover:text-sage-700' }}">
                    NOTIFICATIONS
                </a>
                <a href="{{ route('contact') }}" class="block py-2 px-3 rounded-xl {{ request()->routeIs('contact') ? 'bg-sage-100 text-sage-800 font-bold' : 'text-gray-600 hover:bg-sage-50 hover:text-sage-700' }}">
                    CONTACT
                </a>
            </div>
        @endauth
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-6 py-10">
        @if(session('success'))
            <div class="mb-6 bg-emerald-100 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-sage-200 py-6 text-center text-xs text-gray-500">
        &copy; 2026 LokalAlt: Livelihood Transition & Skills Registry for Mining-Dependent Communities.
    </footer>

    <script>
    function toggleAppMobileMenu() {
        const menu = document.getElementById('appMobileMenu');
        if (!menu) return;
        menu.classList.toggle('hidden');
    }
    </script>

</body>
</html>