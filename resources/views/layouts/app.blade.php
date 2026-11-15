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

    <!-- Navigation Header -->
    <header class="bg-white border-b border-sage-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <!-- Brand Logo (Mining Transition Themed) -->
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-sage-600 flex items-center justify-center text-white font-bold text-lg shadow-sm">
                    ⛏️
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight text-sage-800">Lokal<span class="text-sage-600">Alt</span></span>
                    <span class="block text-[10px] uppercase tracking-wider text-gray-500 font-semibold">Transition Registry</span>
                </div>
            </div>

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
            <div class="flex items-center space-x-4">
                @auth
                    <span class="text-sm font-medium text-gray-700 hidden sm:inline">Hi, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-4 py-2 rounded-xl transition shadow-sm">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium px-5 py-2.5 rounded-xl transition {{ request()->routeIs('login') ? 'bg-sage-600 text-white shadow-sm' : 'text-sage-700 hover:text-sage-800' }}">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="text-sm font-medium px-5 py-2.5 rounded-xl transition {{ request()->routeIs('register') ? 'bg-sage-600 text-white shadow-sm' : 'text-sage-700 hover:text-sage-800' }}">
                        Sign Up
                    </a>
                @endauth
            </div>
        </div>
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

</body>
</html>