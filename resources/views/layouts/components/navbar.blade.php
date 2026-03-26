<header class="bg-lunivo-dark-2 border-b border-lunivo-dark-3 px-4 lg:px-6 py-4 flex items-center justify-between flex-shrink-0">

    {{-- Mobile menu button --}}
    <button @click="sidebarOpen = !sidebarOpen"
            class="lg:hidden p-2 rounded-lg text-gray-400 hover:text-white hover:bg-lunivo-dark-3 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    {{-- Page Title --}}
    <div class="hidden lg:block">
        <h1 class="text-white font-semibold text-base">@yield('title', 'Dashboard')</h1>
    </div>

    {{-- Right side --}}
    <div class="flex items-center gap-3 ml-auto">

        {{-- New Post Button --}}
        <a href="{{ route('posts.create') }}"
           class="btn-primary text-sm hidden sm:flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Post
        </a>

        {{-- User Avatar --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-lunivo-dark-3 transition-colors">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-lunivo-green to-lunivo-blue flex items-center justify-center text-white text-xs font-semibold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-white text-xs font-medium leading-tight">{{ auth()->user()->name }}</p>
                    <p class="text-gray-500 text-xs leading-tight capitalize">{{ auth()->user()->role }}</p>
                </div>
                <svg class="w-3 h-3 text-gray-500 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            {{-- Dropdown --}}
            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute right-0 mt-2 w-48 bg-lunivo-dark-2 border border-lunivo-dark-3 rounded-xl shadow-xl z-50 py-1"
                 style="display:none;">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-400 hover:text-white hover:bg-lunivo-dark-3 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profile
                </a>
                <div class="border-t border-lunivo-dark-3 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2 px-4 py-2.5 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>