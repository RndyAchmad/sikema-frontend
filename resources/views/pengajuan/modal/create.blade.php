<div id="ajuanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeAjuanModal()"></div>

    <div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div
            class="relative w-full max-w-4xl bg-white rounded-xl shadow-2xl overflow-hidden transform transition-all my-8 text-left animate-fade-in-up">

            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-white">
                <div class="flex items-center gap-3">
                    <div
                        class="bg-[#14b8a6] text-white rounded-full w-6 h-6 flex items-center justify-center text-base font-bold select-none">
                        +
                    </div>
                    <h1 id="modal-title-text" class="text-xl font-bold text-gray-800">Buat Ajuan Umum</h1>
                </div>
                <button type="button" onclick="closeAjuanModal()"
                    class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="formAjuan" action="{{ route('pengajuan.sukses') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col bg-white">
                @csrf

                <div class="p-6 overflow-y-auto max-h-[calc(100vh-200px)]">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-800 mb-2">Data Ajuan</h2>
                        <hr class="border-gray-200">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Jenis Pengajuan <span class="text-red-500">*</span>
                            </label>

                            <div class="relative w-full" id="dropdownContainer">
                                <input type="hidden" name="jenis_pengajuan" id="jenis_pengajuan_input" required>

                                <div id="dropdownTrigger"
                                    class="w-full flex justify-between items-center border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-400 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all cursor-pointer">
                                    <span id="dropdownSelectedText">pilih jenis pengajuan</span>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>

                                <div id="dropdownMenu"
                                    class="hidden absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg">

                                    <div class="p-2 border-b border-gray-100 relative flex items-center">
                                        <svg class="w-4 h-4 text-gray-400 absolute left-4" fill="none"
                                            stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                        <input type="text" id="dropdownSearch" placeholder="Cari..."
                                            class="w-full pl-8 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-gray-300 transition-all">
                                        <button type="button" id="clearSearch"
                                            class="absolute right-4 text-gray-400 hover:text-gray-600 hidden">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <ul id="dropdownList" class="max-h-48 overflow-y-auto py-2 text-sm text-gray-700">
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Undangan">Surat Undangan</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Setor Dana">Surat Setor Dana</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Permohonan TTD Dekan">Surat Permohonan TTD Dekan</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Permohonan Dana">Surat Permohonan Dana</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Permohonan">Surat Permohonan</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Pengembalian Dana">Surat Pengembalian Dana</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Pengantar LPJ">Surat Pengantar LPJ</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Peminjaman Fasilitas">Surat Peminjaman Fasilitas</li>
                                        <li class="px-4 py-2 hover:bg-gray-50 cursor-pointer transition-colors"
                                            data-value="Surat Pelatihan TOT">Surat Pelatihan TOT</li>
                                    </ul>

                                    <div class="p-2 border-t border-gray-100 bg-gray-50/50 rounded-b-xl">
                                        <input type="text" id="dropdownAddNew" placeholder="atau tambahkan baru..."
                                            class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-gray-300 transition-all">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Objek</label>
                            <input type="text" name="objek" placeholder="masukkan objek pengajuan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all">
                            <div class="mt-1.5 text-xs text-gray-400 leading-relaxed space-y-0.5">
                                <p>Contoh:</p>
                                <ul class="list-disc pl-4 space-y-0.5">
                                    <li>BEM, HIMASIFO, Dekan, Wadek I, Nama Orang, dll (Surat Undangan)</li>
                                    <li>Ruang Seminar, Kelas 107 Giri Santika II, dll (Peminjaman Fasilitas)</li>
                                    <li>Tendik Pendamping, Security Pendamping, dll (Surat Ketersediaan)</li>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kegiatan</label>
                            <input type="text" name="kegiatan" placeholder="masukkan jenis pengajuan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all">
                            <p class="text-xs text-gray-400 mt-1">Contoh: Hari H, Day 1, Technical Meeting, Rapat
                                Perdana, Rapat Akbar</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tambahan</label>
                            <input type="text" name="keterangan_tambahan"
                                placeholder="masukkan keterangan tambahan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all">
                            <p class="text-xs text-gray-400 mt-1">Gunakan untuk menambahkan detail singkat lainnya jika
                                perlu</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Program Kerja / Agenda <span class="text-red-500">*</span>
                            </label>
                            <select name="program_kerja"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-400 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all">
                                <option value="">pilih program kerja / agenda</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Contact Person <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="contact_person" placeholder="masukkan nomor contact person"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Organisasi Tujuan</label>
                            <select name="organisasi_tujuan"
                                class="w-full border border-gray-300 bg-gray-50 rounded-lg px-3 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all">
                                <option value="bem">BEM FASILKOM (Default)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unit Tujuan</label>
                            <div class="relative">
                                <select name="unit_tujuan"
                                    class="w-full border border-gray-300 bg-gray-50 rounded-lg px-3 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-[#14b8a6] focus:ring-1 focus:ring-[#14b8a6] transition-all appearance-none">
                                    <option value="bph">BPH (Default)</option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-500/80"></span>
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex gap-4 bg-white">
                    <button type="button" onclick="closeAjuanModal()"
                        class="flex-1 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors text-center">
                        Batal
                    </button>
                    <button type="button" onclick="triggerSuccessModal()"
                        class="flex-1 py-2.5 bg-[#14b8a6] hover:bg-teal-600 text-white rounded-lg text-sm font-medium transition-colors text-center shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
