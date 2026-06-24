<x-layouts.app subtitle="Pengajuan Umum" title="Pengajuan Umum">
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Pengajuan Umum</h1>
    </div>

    <div
        class="bg-[#f0fbfb] border border-[#d6f4f4] text-[#2c8a8a] px-4 py-3.5 rounded-xl mb-6 flex items-start sm:items-center justify-between text-sm">
        <div class="flex items-center gap-2.5">
            <svg class="w-5 h-5 text-[#1eb7b7] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                </path>
            </svg>
            <span>Anda dapat <strong>melihat daftar ajuan umum</strong> yang masuk dan keluar, <strong>membuat ajuan
                    baru</strong>, dan <strong>menindak lanjut ajuan</strong> yang masuk melalui menu ini.</span>
        </div>
        <button class="text-[#81c5c5] hover:text-[#2c8a8a] transition ml-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <div class="bg-gradient-to-r from-[#175d5e] to-[#204953] rounded-[24px] text-white mb-8 overflow-hidden shadow-sm">
        <div class="grid grid-cols-4 border-b border-white/20">
            <div class="p-6 border-r border-white/20">
                <p class="text-[13px] font-medium text-teal-100/80 mb-1">Ajuan Berjalan</p>
                <h3 class="text-2xl font-bold">2 Ajuan</h3>
            </div>
            <div class="p-6 border-r border-white/20">
                <p class="text-[13px] font-medium text-teal-100/80 mb-1">Ajuan Direvisi</p>
                <h3 class="text-2xl font-bold">1 Ajuan</h3>
            </div>
            <div class="p-6 border-r border-white/20">
                <p class="text-[13px] font-medium text-teal-100/80 mb-1">Ajuan Selesai</p>
                <h3 class="text-2xl font-bold">120 Ajuan</h3>
            </div>
            <div class="p-6">
                <p class="text-[13px] font-medium text-teal-100/80 mb-1">Total Ajuan</p>
                <h3 class="text-2xl font-bold">122 Ajuan</h3>
            </div>
        </div>

        <div class="grid grid-cols-2 relative">
            <button class="absolute top-4 right-4 text-white/50 hover:text-white transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
            </button>

            <button onclick="openAjuanModal('Umum')"
                class="p-8 border-r border-white/20 flex flex-col items-center justify-center hover:bg-white/5 transition group">
                <div class="mb-3 group-hover:-translate-y-1 transition-transform">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 13h4M12 11v4">
                        </path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold mb-1">Buat Ajuan Internal</h4>
                <p class="text-[13px] text-teal-100/70 font-light">Untuk pengajuan internal organisasi</p>
            </button>

            <button onclick=""
                class="p-8 flex flex-col items-center justify-center hover:bg-white/5 transition group">
                <div class="mb-3 group-hover:-translate-y-1 transition-transform">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12h3m-1.5-1.5v3">
                        </path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold mb-1">Buat Ajuan Fakultas</h4>
                <p class="text-[13px] text-teal-100/70 font-light">Untuk pengajuan ke fakultas</p>
            </button>
        </div>
    </div>

    <div class="flex border-b border-gray-200 mb-6">
        <button class="w-1/2 py-3 text-sm font-medium text-gray-400 text-center hover:text-gray-600">Ajuan
            Masuk</button>
        <button class="w-1/2 py-3 text-sm font-semibold text-[#1eb7b7] border-b-2 border-[#1eb7b7] text-center">Ajuan
            Keluar</button>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-center mb-5 gap-4">
        <div class="flex w-full flex-1 px-2 border-b border-gray-100">
            <button
                class="flex-1 py-2.5 text-center text-sm font-semibold text-[#1eb7b7] border-b-2 border-[#1eb7b7]">Semua</button>
            <button
                class="flex-1 py-2.5 text-center text-sm font-medium text-gray-400 hover:text-gray-600 border-b-2 border-transparent hover:border-gray-300 transition">Berjalan</button>
            <button
                class="flex-1 py-2.5 text-center text-sm font-medium text-gray-400 hover:text-gray-600 border-b-2 border-transparent hover:border-gray-300 transition">Selesai</button>
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <div class="relative flex-1 md:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input type="text" placeholder="Cari..."
                    class="w-full pl-9 pr-8 py-2 border border-gray-200 rounded-lg text-sm bg-white focus:outline-none focus:border-[#1eb7b7] text-gray-700">
                <button class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <button
                class="px-4 py-2 border border-gray-200 bg-white rounded-lg text-[13px] font-medium text-gray-600 flex items-center gap-2 hover:bg-gray-50 transition">
                Filter
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <button
                class="px-4 py-2 border border-gray-200 bg-white rounded-lg text-[13px] font-medium text-gray-600 flex items-center gap-2 hover:bg-gray-50 transition">
                Sortir
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[13px] text-gray-400 font-medium tracking-wide">
                        <th class="py-4 px-6 w-12"><input type="checkbox"
                                class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></th>
                        <th class="py-4 px-4 whitespace-nowrap">Tanggal Dibuat &uarr;</th>
                        <th class="py-4 px-4 w-5/12">Nama Ajuan</th>
                        <th class="py-4 px-4">Unit Tujuan</th>
                        <th class="py-4 px-4">Status &uarr;</th>
                        <th class="py-4 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[13px] text-gray-700 divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50/80 transition">
                        <td class="py-3 px-6"><input type="checkbox"
                                class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                        <td class="py-3 px-4 whitespace-nowrap">3 Sept 2025</td>
                        <td class="py-3 px-4 font-medium text-gray-700">Surat Undangan BEM Rapat Akbar Ruang Seminar –
                            MOSAIK 2025</td>
                        <td class="py-3 px-4"><span
                                class="border border-[#f28b82] text-[#e74c3c] bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full">BPH</span>
                        </td>
                        <td class="py-3 px-4"><span
                                class="border border-[#f28b82] text-[#e74c3c] bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full whitespace-nowrap">Verifikasi
                                BPH</span></td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <button class="bg-[#1eb7b7] text-white p-1.5 rounded-full hover:bg-teal-600 transition"
                                    title="Lihat">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </button>
                                <button
                                    class="bg-[#facc15] text-white p-1.5 rounded-full hover:bg-yellow-500 transition"
                                    title="Edit">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </button>
                                <button class="bg-[#f04444] text-white p-1.5 rounded-full hover:bg-red-600 transition"
                                    title="Hapus">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50/80 transition">
                        <td class="py-3 px-6"><input type="checkbox"
                                class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                        <td class="py-3 px-4 whitespace-nowrap">2 Sept 2025</td>
                        <td class="py-3 px-4 font-medium text-gray-700 flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500 flex-shrink-0"></span>
                            Peminjaman Fasilitas Fakultas Ruang Seminar Hari H - LKMM TD 2025
                        </td>
                        <td class="py-3 px-4"><span
                                class="border border-[#f28b82] text-[#e74c3c] bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full">BPH</span>
                        </td>
                        <td class="py-3 px-4"><span
                                class="border border-[#f28b82] text-[#e74c3c] bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full whitespace-nowrap">Revisi
                                BPH</span></td>
                        <td class="py-3 px-4">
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
                                    class="bg-[#facc15] text-white p-1.5 rounded-full hover:bg-yellow-500 transition"><svg
                                        class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg></button>
                                <button
                                    class="bg-[#f04444] text-white p-1.5 rounded-full hover:bg-red-600 transition"><svg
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
                        <td class="py-3 px-6"><input type="checkbox"
                                class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                        <td class="py-3 px-4 whitespace-nowrap">22 Jul 2025</td>
                        <td class="py-3 px-4 font-medium text-gray-700">Peminjaman Fasilitas Fakultas Rapat Akbar Ruang
                            Seminar – MOSAIK 2025</td>
                        <td class="py-3 px-4"><span
                                class="border border-[#f28b82] text-[#e74c3c] bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full">BPH</span>
                        </td>
                        <td class="py-3 px-4"><span
                                class="border border-gray-300 text-gray-500 bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full whitespace-nowrap">Selesai</span>
                        </td>
                        <td class="py-3 px-4">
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
                            </div>
                        </td>
                    </tr>

                    <tr class="hover:bg-gray-50/80 transition border-b border-gray-100">
                        <td class="py-3 px-6"><input type="checkbox"
                                class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                        <td class="py-3 px-4 whitespace-nowrap">19 Jul 2025</td>
                        <td class="py-3 px-4 font-medium text-gray-700">Surat Izin Kegiatan Wadek III Rapat Akbar Ruang
                            Seminar – MOSAIK 2025</td>
                        <td class="py-3 px-4"><span
                                class="border border-[#f28b82] text-[#e74c3c] bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full">BPH</span>
                        </td>
                        <td class="py-3 px-4"><span
                                class="border border-gray-300 text-gray-500 bg-white text-[11px] px-2.5 py-0.5 font-medium rounded-full whitespace-nowrap">Selesai</span>
                        </td>
                        <td class="py-3 px-4">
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
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-center justify-between mt-6 text-[13px] text-gray-500">
        <div class="mb-4 sm:mb-0">Menampilkan 1-15 dari 120 hasil</div>
        <div class="flex items-center gap-1.5">
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-[#1eb7b7] text-[#1eb7b7] font-medium bg-teal-50/30">1</button>
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">2</button>
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">3</button>
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">4</button>
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 hover:bg-gray-50 transition">5</button>
            <button
                class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
    </div>

    @include('pengajuan.modal.create')
    @include('pengajuan.modal.success')

    @section('scripts')
        <script>
            function openAjuanModal(jenis = 'Umum') {
                const modal = document.getElementById('ajuanModal');
                const modalTitle = document.getElementById('modal-title-text');
                if (modalTitle) modalTitle.innerText = `Buat Ajuan ${jenis}`;
                if (modal) {
                    modal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
            }

            function closeAjuanModal() {
                const modal = document.getElementById('ajuanModal');
                if (modal) {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }
            }

            // Dropdown Logic Jenis Pengajuan
            document.addEventListener('DOMContentLoaded', function() {
                const trigger = document.getElementById('dropdownTrigger');
                const menu = document.getElementById('dropdownMenu');
                const selectedText = document.getElementById('dropdownSelectedText');
                const hiddenInput = document.getElementById('jenis_pengajuan_input');
                const searchInput = document.getElementById('dropdownSearch');
                const clearSearchBtn = document.getElementById('clearSearch');
                const listItems = document.querySelectorAll('#dropdownList li');
                const addNewInput = document.getElementById('dropdownAddNew');

                // Toggle Dropdown
                trigger.addEventListener('click', () => {
                    menu.classList.toggle('hidden');
                });

                // Close Dropdown when clicking outside
                document.addEventListener('click', (e) => {
                    if (!trigger.contains(e.target) && !menu.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                });

                // Function to set value
                const setValue = (val) => {
                    if (val.trim() !== '') {
                        selectedText.textContent = val;
                        selectedText.classList.remove('text-gray-400');
                        selectedText.classList.add('text-gray-700');
                        hiddenInput.value = val;
                        menu.classList.add('hidden');
                    }
                };

                // Handle Item Selection
                listItems.forEach(item => {
                    item.addEventListener('click', () => {
                        setValue(item.getAttribute('data-value'));
                        addNewInput.value = ''; // Clear 'add new' input
                    });
                });

                // Handle Search Filter
                searchInput.addEventListener('input', (e) => {
                    const filter = e.target.value.toLowerCase();
                    clearSearchBtn.classList.toggle('hidden', filter === '');

                    listItems.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        item.style.display = text.includes(filter) ? '' : 'none';
                    });
                });

                // Clear Search
                clearSearchBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    clearSearchBtn.classList.add('hidden');
                    listItems.forEach(item => item.style.display = '');
                    searchInput.focus();
                });

                // Handle 'Tambahkan Baru' (Press Enter or trigger blur)
                addNewInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault(); // Mencegah form tersubmit jika tekan enter
                        setValue(e.target.value);
                    }
                });
            });

            // 1. Fungsi saat tombol "Simpan" ditekan di modal input
            function triggerSuccessModal() {
                // Tutup modal input data terlebih dahulu
                closeAjuanModal();

                // Tampilkan modal sukses
                const successModal = document.getElementById('successModal');
                if (successModal) {
                    successModal.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
            }

            // 2. Fungsi saat tombol "Oke" ditekan di modal sukses
            function executeSubmitForm() {
                const form = document.getElementById('formAjuan');
                if (form) {
                    form.submit(); // Form baru disubmit di sini
                }
            }
        </script>
    @endsection

</x-layouts.app>
