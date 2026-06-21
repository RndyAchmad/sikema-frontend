<header
    class="h-[76px] bg-white border-b border-gray-200 flex items-center justify-between px-8 sticky top-0 z-40 shrink-0 fixed">
    <div class="flex items-center text-[17px] font-medium text-gray-700 gap-1.5">
        <span class="{{ request()->routeIs('pengajuan.index') ? 'text-gray-500' : 'text-gray-800 font-semibold' }}">
            Dashboard
        </span>

        @if (request()->routeIs('pengajuan.index'))
            <span class="text-gray-400 font-normal">&gt;</span>
            <span class="text-gray-800 font-semibold">Pengajuan Umum</span>
        @endif
    </div>

    <div class="flex items-center gap-6">

        <button
            class="relative flex items-center justify-center w-10 h-10 rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
            <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0">
                </path>
            </svg>
            <span
                class="absolute top-[2px] right-[2px] w-[11px] h-[11px] bg-[#ff4444] rounded-full ring-[2.5px] ring-white"></span>
        </button>

        <div class="flex items-center gap-3">
            <span class="text-[15px] font-medium text-gray-700 hidden sm:block">Jurita Sitanggang</span>
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80"
                alt="Profile" class="w-10 h-10 rounded-full object-cover">
        </div>

    </div>
</header>
