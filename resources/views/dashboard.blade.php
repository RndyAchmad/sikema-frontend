<x-layouts.app>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Halo, Jurita Sitanggang!</h1>
    </div>

    <div
        class="overflow-hidden rounded-[28px] bg-gradient-to-br from-[#165a5b] via-[#1c696a] to-[#204953] text-white shadow-sm mb-10">
        <div class="grid grid-cols-4 border-b border-white/10">
            <div class="border-r border-white/10 p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Program Kerja Berjalan</p>
                <h2 class="mt-2 text-2xl font-bold">1 Program Kerja</h2>
            </div>
            <div class="border-r border-white/10 p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Program Kerja Selesai</p>
                <div class="mt-2 flex items-center gap-2">
                    <h2 class="text-2xl font-bold">1 Program Kerja</h2>
                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-medium text-teal-100">50%</span>
                </div>
            </div>
            <div class="border-r border-white/10 p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Ajuan Berjalan</p>
                <h2 class="mt-2 text-2xl font-bold">2 Ajuan</h2>
            </div>
            <div class="p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Ajuan Selesai</p>
                <h2 class="mt-2 text-2xl font-bold">122 Ajuan</h2>
            </div>
        </div>
        <div class="grid grid-cols-4">
            <div class="border-r border-white/10 p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Agenda Berjalan</p>
                <h2 class="mt-2 text-2xl font-bold">0 Agenda</h2>
            </div>
            <div class="border-r border-white/10 p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Agenda Selesai</p>
                <div class="mt-2 flex items-center gap-2">
                    <h2 class="text-2xl font-bold">0 Agenda</h2>
                    <span class="rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-medium text-teal-100">100%</span>
                </div>
            </div>
            <div class="border-r border-white/10 p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Anggaran Disetujui</p>
                <h2 class="mt-2 text-2xl font-bold">Rp1.500.000,00</h2>
            </div>
            <div class="p-8">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider">Anggaran Disetor/Kembali</p>
                <div class="mt-2 flex items-center gap-2">
                    <h2 class="text-2xl font-bold">Rp100.000,00</h2>
                    <span
                        class="rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-medium text-teal-100">Minus</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-700">Ajuan Umum Terbaru</h2>
        <button
            class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-50 flex items-center gap-1">
            Selengkapnya <span class="text-sm">&rarr;</span>
        </button>
    </div>

    <div class="flex border-b border-gray-200 mb-6">
        <button class="w-1/2 py-3 text-sm font-medium text-gray-400 text-center hover:text-gray-600">Semua</button>
        <button
            class="w-1/2 py-3 text-sm font-semibold text-[#1eb7b7] border-b-2 border-[#1eb7b7] text-center">Keluar</button>
    </div>

    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr
                    class="bg-white border-b border-gray-100 text-xs text-gray-400 font-semibold uppercase tracking-wider">
                    <th class="py-4 px-6 w-12"><input type="checkbox"
                            class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></th>
                    <th class="py-4 px-4">Tanggal Dibuat &uarr;</th>
                    <th class="py-4 px-4 w-1/2">Nama Ajuan</th>
                    <th class="py-4 px-4">Unit Tujuan</th>
                    <th class="py-4 px-4">Status &uarr;</th>
                    <th class="py-4 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-50">
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="py-3.5 px-6"><input type="checkbox"
                            class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                    <td class="py-3.5 px-4 whitespace-nowrap">3 Sept 2025</td>
                    <td class="py-3.5 px-4 font-medium text-gray-800">Surat Undangan BEM Rapat Akbar Ruang Seminar –
                        MOSAIK 2025</td>
                    <td class="py-3.5 px-4"><span
                            class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full">BPH</span>
                    </td>
                    <td class="py-3.5 px-4"><span
                            class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full whitespace-nowrap">Verifikasi
                            BPH</span></td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center gap-1.5">
                            <button class="bg-[#1eb7b7] text-white p-1.5 rounded-full hover:bg-teal-600 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg></button>
                            <button
                                class="bg-amber-400 text-white p-1.5 rounded-full hover:bg-amber-500 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                    </path>
                                </svg></button>
                            <button class="bg-red-500 text-white p-1.5 rounded-full hover:bg-red-600 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg></button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="py-3.5 px-6"><input type="checkbox"
                            class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                    <td class="py-3.5 px-4 whitespace-nowrap">2 Sept 2025</td>
                    <td class="py-3.5 px-4 font-medium text-gray-800 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
                        Peminjaman Fasilitas Fakultas Ruang Seminar Hari H – LKMM TD 2025
                    </td>
                    <td class="py-3.5 px-4"><span
                            class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full">BPH</span>
                    </td>
                    <td class="py-3.5 px-4"><span
                            class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full whitespace-nowrap">Revisi
                            BPH</span></td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center gap-1.5">
                            <button
                                class="bg-[#1eb7b7] text-white p-1.5 rounded-full hover:bg-teal-600 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg></button>
                            <button
                                class="bg-amber-400 text-white p-1.5 rounded-full hover:bg-amber-500 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                    </path>
                                </svg></button>
                            <button class="bg-red-500 text-white p-1.5 rounded-full hover:bg-red-600 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg></button>
                        </div>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="py-3.5 px-6"><input type="checkbox"
                            class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                    <td class="py-3.5 px-4 whitespace-nowrap">22 Jul 2025</td>
                    <td class="py-3.5 px-4 font-medium text-gray-800">Peminjaman Fasilitas Fakultas Rapat Akbar Ruang
                        Seminar – MOSAIK 2025</td>
                    <td class="py-3.5 px-4"><span
                            class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full">BPH</span>
                    </td>
                    <td class="py-3.5 px-4"><span
                            class="border border-gray-200 bg-gray-50 text-gray-500 text-xs px-3 py-0.5 font-medium rounded-full whitespace-nowrap">Selesai</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center">
                            <button
                                class="bg-[#1eb7b7] text-white p-1.5 rounded-full hover:bg-teal-600 transition"><svg
                                    class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</x-layouts.app>
