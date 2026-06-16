<div id="ajuanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeAjuanModal()"></div>

    <div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div
            class="relative w-full max-w-4xl bg-white rounded-2xl border border-gray-200 shadow-xl overflow-hidden transform transition-all my-8 text-left animate-fade-in-up">

            <div class="p-6 pb-4 border-b border-gray-200 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-bold text-gray-700">Buat Ajuan Umum</h1>
                    <span
                        class="bg-[#1dc4c4] text-white rounded-full w-5 h-5 flex items-center justify-center text-sm font-bold leading-none pb-0.5">+</span>
                </div>
                <button type="button" onclick="closeAjuanModal()" class="text-gray-400 hover:text-gray-600 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('pengajuan.sukses') }}" method="POST" enctype="multipart/form-data"
                class="p-8 max-h-[calc(100vh-200px)] overflow-y-auto">
                @csrf

                <div class="mb-8">
                    <h2 class="text-base font-bold text-gray-700 mb-3">Data Ajuan</h2>
                    <hr class="border-gray-200 mb-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Jenis Pengajuan</label>
                            <select name="jenis_pengajuan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                <option value="">pilih jenis pengajuan</option>
                                <option value="Surat Undangan Keluar">Surat Undangan Keluar</option>
                                <option value="Proposal Delegasi Lomba">Proposal Delegasi Lomba</option>
                                <option value="Peminjaman Sarana Prasarana">Peminjaman Sarana Prasarana</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Objek</label>
                            <input type="text" name="objek" placeholder="masukkan objek pengajuan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                            <p class="text-[11px] text-gray-400 mt-1.5">Contoh: target undangan, fasilitas dipinjam, dll
                            </p>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Kegiatan</label>
                            <input type="text" name="kegiatan" placeholder="pilih jenis pengajuan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                            <p class="text-[11px] text-gray-400 mt-1.5">Contoh: Hari H, Rapat Perdana, Technical Meeting
                            </p>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Keterangan Tambahan</label>
                            <input type="text" name="keterangan_tambahan" placeholder="masukkan keterangan tambahan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                            <p class="text-[11px] text-gray-400 mt-1.5">Gunakan untuk menambahkan detail singkat lainnya
                                jika perlu</p>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Program Kerja /
                                Agenda</label>
                            <select name="program_kerja"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                <option value="">pilih program kerja / agenda</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Contact Person</label>
                            <input type="text" name="contact_person" placeholder="masukkan nomor contact person"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Organisasi Tujuan</label>
                            <select name="organisasi_tujuan"
                                class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-500 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                <option value="bem">BEM FASILKOM (Default)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-medium text-gray-600 mb-2">Unit Tujuan</label>
                            <div class="relative">
                                <select name="unit_tujuan"
                                    class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-500 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition appearance-none">
                                    <option value="bph">BPH (Default)</option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-400/90"></span>
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <h2 class="text-base font-bold text-gray-700 mb-3">Upload File</h2>
                    <hr class="border-gray-200 mb-6">

                    <div>
                        <label class="block text-[13px] font-medium text-gray-600 mb-2">Upload Ajuan</label>
                        <div
                            class="border border-gray-300 rounded-xl p-10 flex flex-col items-center justify-center bg-white cursor-pointer hover:bg-gray-50 transition">
                            <svg class="w-6 h-6 text-gray-400 mb-2" fill="none" stroke="currentColor"
                                stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            <p class="text-[13px] text-gray-400">upload atau geret file ke sini</p>
                        </div>
                        <p class="text-[11px] text-gray-400 text-center mt-3">Hanya PDF, DOCS, atau XLXS, maksimal 5MB
                        </p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200 flex gap-4">
                    <button type="button" onclick="closeAjuanModal()"
                        class="flex-1 py-2.5 text-[13px] font-semibold text-gray-600 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition text-center">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 py-2.5 text-[13px] font-semibold text-white bg-gradient-to-r from-[#1dc4c4] to-[#1cb0b0] rounded-lg hover:shadow-md transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
