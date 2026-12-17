<nav class="bg-gray-900 text-white border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 py-3 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
        <!-- Brand on the left -->
        <a
            href="{{ url('/') }}"
            class="text-sm sm:text-lg font-semibold tracking-tight text-white hover:text-gray-200 transition-colors whitespace-nowrap"
        >
            Training Institute
        </a>

        <!-- Links & Logout on the right -->
        <div class="flex items-center gap-3 sm:gap-2">
            @auth
                <!-- Students stacked above Courses on mobile, horizontal on desktop -->
                <div class="flex flex-col sm:flex-row gap-1.5 sm:gap-2">
                    <a
                        href="{{ route('students.index') }}"
                        class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium text-center transition-colors whitespace-nowrap {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white shadow-xs' : 'bg-gray-800 sm:bg-transparent text-gray-200 hover:bg-gray-700 hover:text-white' }}"
                    >
                        Students
                    </a>

                    <a
                        href="{{ route('courses.index') }}"
                        class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium text-center transition-colors whitespace-nowrap {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white shadow-xs' : 'bg-gray-800 sm:bg-transparent text-gray-200 hover:bg-gray-700 hover:text-white' }}"
                    >
                        Courses
                    </a>
                </div>

                <!-- Red Log Out button on the far right -->
                <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                    @csrf
                    <button
                        type="submit"
                        class="px-3 py-2 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium bg-red-600 text-white hover:bg-red-700 transition-colors whitespace-nowrap cursor-pointer"
                    >
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors whitespace-nowrap {{ request()->routeIs('login') ? 'bg-blue-600 text-white shadow-xs' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Login
                </a>
                <a
                    href="{{ route('register') }}"
                    class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors whitespace-nowrap {{ request()->routeIs('register') ? 'bg-blue-600 text-white shadow-xs' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest
        </div>
    </div>
</nav>