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
                    <h2 class="text-2xl font-bold">Rp 100.000,00</h2>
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
        <button class="w-1/2 py-3 text-sm font-medium text-gray-400 text-center hover:text-gray-600">Ajuan
            Masuk</button>
        <button class="w-1/2 py-3 text-sm font-semibold text-[#1eb7b7] border-b-2 border-[#1eb7b7] text-center">Ajuan
            Keluar</button>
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

    <div class="mt-4 mb-10 text-[11px] text-gray-400">
        Menampilkan 1-10 dari 122 hasil
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">

        <div class="space-y-8">

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-[15px] font-bold text-gray-700">Program Kerja Terdekat</h3>
                    <button
                        class="rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600 transition hover:bg-gray-50 flex items-center gap-1">
                        Selengkapnya &rarr;
                    </button>
                </div>
                <div
                    class="border border-gray-200 rounded-xl p-4 border-l-4 border-l-red-500 bg-white shadow-sm space-y-3">
                    <h4 class="font-semibold text-gray-800 text-[15px]">LKMM TD 2025</h4>
                    <div class="space-y-1.5">
                        <div class="text-[12px] text-gray-500 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Jul 2025 - November 2025
                        </div>
                        <div class="text-[12px] text-gray-500 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Rida Faza Hidayat Nusantara
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <span
                            class="border border-gray-200 text-gray-500 text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full border border-gray-400"></span> BEM FASILKOM
                        </span>
                        <span
                            class="border border-gray-200 text-gray-500 text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full border border-gray-400"></span> Bidang Kaderisasi
                        </span>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-[15px] font-bold text-gray-700">Kegiatan Terdekat</h3>
                    <button
                        class="rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600 transition hover:bg-gray-50 flex items-center gap-1">
                        Selengkapnya &rarr;
                    </button>
                </div>
                <div class="space-y-4">
                    <div
                        class="border border-gray-200 rounded-xl p-4 border-l-4 border-l-red-500 bg-white shadow-sm space-y-3">
                        <h4 class="font-semibold text-gray-800 text-[15px] leading-tight">Open Recruitment Peserta
                            -<br>LKMM TD 2025</h4>
                        <div class="space-y-1.5">
                            <div class="text-[12px] text-gray-500 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                8 September 2025
                            </div>
                            <div class="text-[12px] text-gray-500 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                -
                            </div>
                            <div class="text-[12px] text-gray-500 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Online
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <span
                                class="border border-gray-200 text-gray-500 text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full border border-gray-400"></span> BEM FASILKOM
                            </span>
                            <span
                                class="border border-gray-200 text-gray-500 text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full border border-gray-400"></span> Bidang Kaderisasi
                            </span>
                        </div>
                    </div>
                    <div
                        class="border border-gray-200 rounded-xl p-4 border-l-4 border-l-red-500 bg-white shadow-sm space-y-3">
                        <h4 class="font-semibold text-gray-800 text-[15px] leading-tight">Rapat Akbar - LKMM TD 2025
                        </h4>
                        <div class="space-y-1.5">
                            <div class="text-[12px] text-gray-500 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                8 September 2025
                            </div>
                            <div class="text-[12px] text-gray-500 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                18:00 WIB - 21:00 WIB
                            </div>
                            <div class="text-[12px] text-gray-500 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                Ruang Seminar
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <span
                                class="border border-gray-200 text-gray-500 text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full border border-gray-400"></span> BEM FASILKOM
                            </span>
                            <span
                                class="border border-gray-200 text-gray-500 text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full border border-gray-400"></span> Bidang Kaderisasi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-span-1 lg:col-span-2 space-y-8">

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-[15px] font-bold text-gray-700">Agenda Terdekat</h3>
                    <button
                        class="rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600 transition hover:bg-gray-50 flex items-center gap-1">
                        Selengkapnya &rarr;
                    </button>
                </div>
                <div
                    class="border border-gray-200 border-dashed rounded-2xl h-36 flex items-center justify-center bg-gray-50/50">
                    <span class="text-xs text-gray-400 font-medium">Tidak ada agenda</span>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-[15px] font-bold text-gray-700">Jadwal Bulan Ini</h3>
                    <div class="flex gap-2">
                        <button
                            class="rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600">September
                            2025</button>
                        <button
                            class="rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600 transition hover:bg-gray-50 flex items-center gap-1">
                            Selengkapnya &rarr;
                        </button>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <div
                        class="grid grid-cols-7 border-b border-gray-100 text-xs text-gray-400 font-medium text-center">
                        <div class="py-3 border-r border-gray-100">Minggu</div>
                        <div class="py-3 border-r border-gray-100">Senin</div>
                        <div class="py-3 border-r border-gray-100">Selasa</div>
                        <div class="py-3 border-r border-gray-100">Rabu</div>
                        <div class="py-3 border-r border-gray-100">Kamis</div>
                        <div class="py-3 border-r border-gray-100">Jumat</div>
                        <div class="py-3">Sabtu</div>
                    </div>

                    <div class="grid grid-cols-7 text-xs text-gray-600">
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px] text-gray-300">31</div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">1</div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">2</div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">
                            <div
                                class="w-5 h-5 rounded-full bg-[#1eb7b7] text-white flex items-center justify-center mb-1">
                                3</div>
                            <div
                                class="bg-teal-50 border border-teal-100 text-teal-600 rounded px-1.5 py-1 text-[9px] mb-1">
                                Open Recruitment...</div>
                        </div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">4</div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">5</div>
                        <div class="border-b border-gray-100 p-2 min-h-[90px]">6</div>

                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">
                            7
                            <div
                                class="bg-green-50 border border-green-100 text-green-600 rounded px-1.5 py-1 text-[9px] mt-1">
                                Hari H - TTM...</div>
                        </div>
                        <div class="col-span-2 border-b border-r border-gray-100 p-2 min-h-[90px]">
                            8
                            <div
                                class="bg-red-50 border border-red-100 text-red-600 rounded px-1.5 py-1 text-[9px] mt-1">
                                Open Recruitment Peserta - LKMM TD 2025</div>
                            <div
                                class="bg-red-50 border border-red-100 text-red-600 rounded px-1.5 py-1 text-[9px] mt-1">
                                Rapat Akbar - ...</div>
                        </div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">10</div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">11</div>
                        <div class="border-b border-r border-gray-100 p-2 min-h-[90px]">12</div>
                        <div class="border-b border-gray-100 p-2 min-h-[90px]">13</div>

                        <div class="border-r border-gray-100 p-2 min-h-[90px]">14</div>
                        <div class="border-r border-gray-100 p-2 min-h-[90px]">15</div>
                        <div class="border-r border-gray-100 p-2 min-h-[90px]">16</div>
                        <div class="border-r border-gray-100 p-2 min-h-[90px]">17</div>
                        <div class="border-r border-gray-100 p-2 min-h-[90px]">18</div>
                        <div class="border-r border-gray-100 p-2 min-h-[90px]">19</div>
                        <div class="p-2 min-h-[90px]">20</div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</x-layouts.app>
