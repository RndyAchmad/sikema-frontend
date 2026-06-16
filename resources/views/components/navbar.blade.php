<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 sticky top-0 z-40 shrink-0">
    <div class="flex items-center text-sm font-medium text-gray-500 gap-2">
        <a href="#" class="hover:text-gray-800 transition">Dashboard</a>
        @if (!request()->routeIs('dashboard'))
            <span class="text-gray-300">></span>
            <span class="text-gray-700 font-semibold">Pengajuan Umum</span>
        @endif
    </div>

    <div class="flex items-center gap-5">
        <button class="relative text-gray-400 hover:text-gray-600 transition p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0">
                </path>
            </svg>
            <span class="absolute top-1 right-1.5 w-2 h-2 bg-red-500 rounded-full ring-2 ring-white"></span>
        </button>

        <div class="flex items-center gap-3 border-l pl-4 border-gray-100">
            <span class="text-sm font-semibold text-gray-700 hidden sm:block">Jurita Sitanggang</span>
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80"
                alt="Profile" class="w-8 h-8 rounded-full object-cover ring-1 ring-gray-200">
        </div>
    </div>
</header>
