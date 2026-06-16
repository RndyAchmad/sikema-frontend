<aside
    class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between h-screen sticky top-0 hidden md:flex shrink-0">
    <div class="overflow-y-auto overflow-x-hidden">
        <div class="h-16 flex items-center justify-between px-6 border-b border-gray-100">
            <div class="flex items-center gap-3">
                <img src="https://upload.wikimedia.org/wikipedia/id/1/12/Logo_UPN_Veteran_Jawa_Timur.png" alt="Logo"
                    class="w-7 h-7 object-contain">
                <span class="font-bold text-gray-800 text-lg tracking-wide">SIKEMA</span>
            </div>
            <button class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <div class="p-4 space-y-6">
            <div>
                <div class="flex items-center justify-between text-xs font-semibold text-gray-400 px-3 mb-2">
                    <span>Menu</span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7-7-7 7"></path>
                    </svg>
                </div>
                <nav class="space-y-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('dashboard') ? 'font-semibold text-[#1eb7b7] bg-teal-50/60' : 'font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-[#1eb7b7]' : 'text-gray-400' }}"
                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                        Dashboard
                    </a>

                    <a href="{{ route('pengajuan.index') }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm transition-colors {{ request()->routeIs('pengajuan.*') ? 'font-semibold text-[#1eb7b7] bg-teal-50/60' : 'font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 {{ request()->routeIs('pengajuan.*') ? 'text-[#1eb7b7]' : 'text-gray-400' }}"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Pengajuan Umum
                        </div>
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-1"></span>
                    </a>

                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-colors">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                            </path>
                        </svg>
                        Pengajuan Anggaran
                    </a>

                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-colors">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Program Kerja dan Agenda
                    </a>

                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-colors">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        Kalender Kegiatan
                    </a>

                    <a href="#"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-colors">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                            </path>
                        </svg>
                        Arsip
                    </a>

                    <a href="{{ route('login') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-red-500 hover:bg-red-50 mt-4 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        Log Out
                    </a>
                </nav>
            </div>

            <div>
                <div class="flex items-center justify-between text-xs font-semibold text-gray-400 px-3 mb-2">
                    <span>Program Kerja</span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7-7-7 7"></path>
                    </svg>
                </div>
                <div class="space-y-1 pl-3 text-sm text-gray-500 font-medium">
                    <a href="#"
                        class="block py-2 px-3 hover:text-gray-800 hover:bg-gray-50 rounded-lg transition">LKMM TD
                        2025</a>
                    <a href="#"
                        class="block py-2 px-3 hover:text-gray-800 hover:bg-gray-50 rounded-lg transition">MOSIAKK
                        2025</a>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between text-xs font-semibold text-gray-400 px-3 mb-2">
                    <span>Program Agenda</span>
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4">
        <div
            class="bg-[#1c696a] text-white py-3.5 px-4 rounded-xl text-[11px] font-light text-center shadow-inner tracking-wide">
            © 2026 SIKEMA. All rights reserved.
        </div>
    </div>
</aside>
