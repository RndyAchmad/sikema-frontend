<x-layouts.app>

    <div id="ajuanModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeAjuanModal()"></div>

        <div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
            <div class="relative w-full max-w-4xl bg-white rounded-2xl border border-gray-200 shadow-xl overflow-hidden transform transition-all my-8 text-left animate-fade-in-up">

                <div class="p-6 pb-4 border-b border-gray-200 flex justify-between items-center">
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-bold text-gray-700">Buat Ajuan Umum</h1>
                        <span class="bg-[#1dc4c4] text-white rounded-full w-5 h-5 flex items-center justify-center text-sm font-bold leading-none pb-0.5">+</span>
                    </div>
                    <button type="button" onclick="closeAjuanModal()" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form action="{{ route('pengajuan.sukses') }}" method="POST" enctype="multipart/form-data" class="p-8 max-h-[calc(100vh-200px)] overflow-y-auto">
                    @csrf

                    <div class="mb-8">
                        <h2 class="text-base font-bold text-gray-700 mb-3">Data Ajuan</h2>
                        <hr class="border-gray-200 mb-6">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Jenis Pengajuan</label>
                                <select name="jenis_pengajuan" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                    <option value="">pilih jenis pengajuan</option>
                                    <option value="Surat Undangan Keluar">Surat Undangan Keluar</option>
                                    <option value="Proposal Delegasi Lomba">Proposal Delegasi Lomba</option>
                                    <option value="Peminjaman Sarana Prasarana">Peminjaman Sarana Prasarana</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Objek</label>
                                <input type="text" name="objek" placeholder="masukkan objek pengajuan" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                <p class="text-[11px] text-gray-400 mt-1.5">Contoh: target undangan, fasilitas dipinjam, dll</p>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Kegiatan</label>
                                <input type="text" name="kegiatan" placeholder="pilih jenis pengajuan" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                <p class="text-[11px] text-gray-400 mt-1.5">Contoh: Hari H, Rapat Perdana, Technical Meeting</p>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Keterangan Tambahan</label>
                                <input type="text" name="keterangan_tambahan" placeholder="masukkan keterangan tambahan" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                <p class="text-[11px] text-gray-400 mt-1.5">Gunakan untuk menambahkan detail singkat lainnya jika perlu</p>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Program Kerja / Agenda</label>
                                <select name="program_kerja" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                    <option value="">pilih program kerja / agenda</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Contact Person</label>
                                <input type="text" name="contact_person" placeholder="masukkan nomor contact person" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-600 placeholder-gray-400 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Organisasi Tujuan</label>
                                <select name="organisasi_tujuan" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-500 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition">
                                    <option value="bem">BEM FASILKOM (Default)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[13px] font-medium text-gray-600 mb-2">Unit Tujuan</label>
                                <div class="relative">
                                    <select name="unit_tujuan" class="w-full border border-gray-300 bg-white rounded-lg px-3 py-2.5 text-sm text-gray-500 focus:outline-none focus:border-[#1dc4c4] focus:ring-1 focus:ring-[#1dc4c4] transition appearance-none">
                                        <option value="bph">BPH (Default)</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3 gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-400/90"></span>
                                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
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
                            <div class="border border-gray-300 rounded-xl p-10 flex flex-col items-center justify-center bg-white cursor-pointer hover:bg-gray-50 transition">
                                <svg class="w-6 h-6 text-gray-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                                <p class="text-[13px] text-gray-400">upload atau geret file ke sini</p>
                            </div>
                            <p class="text-[11px] text-gray-400 text-center mt-3">Hanya PDF, DOCS, atau XLXS, maksimal 5MB</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-6 border-t border-gray-200 flex gap-4">
                        <button type="button" onclick="closeAjuanModal()" class="flex-1 py-2.5 text-[13px] font-semibold text-gray-600 border border-gray-300 rounded-lg bg-white hover:bg-gray-50 transition text-center">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-2.5 text-[13px] font-semibold text-white bg-gradient-to-r from-[#1dc4c4] to-[#1cb0b0] rounded-lg hover:shadow-md transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pengajuan Umum</h1>
        <button class="bg-[#f04444] hover:bg-red-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
            Hapus
        </button>
    </div>

    <div class="bg-gradient-to-br from-[#165a5b] via-[#1c696a] to-[#204953] rounded-[28px] text-white mb-8 overflow-hidden shadow-sm">
        <div class="grid grid-cols-4 border-b border-white/10">
            <div class="p-6 border-r border-white/10">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider mb-1">Ajuan Berjalan</p>
                <h3 class="text-2xl font-bold">2 Ajuan</h3>
            </div>
            <div class="p-6 border-r border-white/10">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider mb-1">Ajuan Direvisi</p>
                <h3 class="text-2xl font-bold">1 Ajuan</h3>
            </div>
            <div class="p-6 border-r border-white/10">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider mb-1">Ajuan Selesai</p>
                <h3 class="text-2xl font-bold">120 Ajuan</h3>
            </div>
            <div class="p-6">
                <p class="text-xs font-medium text-teal-100/70 uppercase tracking-wider mb-1">Total Ajuan</p>
                <h3 class="text-2xl font-bold">122 Ajuan</h3>
            </div>
        </div>

        <div class="grid grid-cols-2">
            <button onclick="openAjuanModal()" class="p-10 border-r border-white/10 flex flex-col items-center justify-center hover:bg-white/5 transition group">
                <div class="p-3 bg-white/10 rounded-2xl group-hover:scale-105 transition-transform mb-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold mb-1">Buat Ajuan Internal</h4>
                <p class="text-xs text-teal-100/60 font-light">Untuk pengajuan internal organisasi</p>
            </button>

            <button onclick="openAjuanModal()" class="p-10 flex flex-col items-center justify-center hover:bg-white/5 transition group">
                <div class="p-3 bg-white/10 rounded-2xl group-hover:scale-105 transition-transform mb-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h4 class="text-lg font-bold mb-1">Buat Ajuan Fakultas</h4>
                <p class="text-xs text-teal-100/60 font-light">Untuk pengajuan ke fakultas</p>
            </button>
        </div>
    </div>

    <div class="flex border-b border-gray-200 mb-6">
        <button class="w-1/2 py-3 text-sm font-medium text-gray-400 text-center hover:text-gray-600">Semua</button>
        <button class="w-1/2 py-3 text-sm font-semibold text-[#1eb7b7] border-b-2 border-[#1eb7b7] text-center">Keluar</button>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex gap-6 border-b border-gray-100 w-full md:w-auto">
            <button class="py-2.5 text-sm font-semibold text-[#1eb7b7] border-b-2 border-[#1eb7b7]">Semua</button>
            <button class="py-2.5 text-sm font-medium text-gray-400 hover:text-gray-600">Berjalan</button>
            <button class="py-2.5 text-sm font-medium text-gray-400 hover:text-gray-600">Selesai</button>
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            <div class="relative flex-1 md:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input type="text" placeholder="Cari..." class="w-full pl-9 pr-8 py-2 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:border-[#1eb7b7] text-gray-700">
            </div>

            <button class="px-4 py-2 border border-gray-200 bg-white rounded-xl text-xs font-semibold text-gray-600 flex items-center gap-2 hover:bg-gray-50 transition">
                Filter
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-gray-100 text-xs text-gray-400 font-semibold uppercase tracking-wider">
                    <th class="py-4 px-6 w-12"><input type="checkbox" class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></th>
                    <th class="py-4 px-4 whitespace-nowrap">Tanggal Dibuat &uarr;</th>
                    <th class="py-4 px-4 w-1/2">Nama Ajuan</th>
                    <th class="py-4 px-4">Unit Tujuan</th>
                    <th class="py-4 px-4">Status &uarr;</th>
                    <th class="py-4 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-50">
                <tr class="hover:bg-gray-50/80 transition">
                    <td class="py-3.5 px-6"><input type="checkbox" class="rounded border-gray-300 text-[#1eb7b7] focus:ring-[#1eb7b7]"></td>
                    <td class="py-3.5 px-4 whitespace-nowrap">3 Sept 2025</td>
                    <td class="py-3.5 px-4 font-medium text-gray-800">Surat Undangan BEM Rapat Akbar Ruang Seminar – MOSAIK 2025</td>
                    <td class="py-3.5 px-4"><span class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full">BPH</span></td>
                    <td class="py-3.5 px-4"><span class="border border-red-200 bg-red-50/30 text-red-500 text-xs px-3 py-0.5 font-medium rounded-full whitespace-nowrap">Verifikasi BPH</span></td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center justify-center gap-1.5">
                            <button class="bg-[#1eb7b7] text-white p-1.5 rounded-full hover:bg-teal-600 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openAjuanModal() {
            const modal = document.getElementById('ajuanModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; 
        }

        function closeAjuanModal() {
            const modal = document.getElementById('ajuanModal');
            modal.classList.add('hidden');
            document.body.style.overflow = ''; 
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Membaca session flash data sukses dari redirect Route::post
            @if (session('success'))
                Swal.fire({
                    iconHtml: '<div class="w-16 h-16 rounded-full bg-green-50 flex items-center justify-center"><div class="w-12 h-12 rounded-full bg-gradient-to-br from-teal-400 to-green-500 flex items-center justify-center shadow-md"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg></div></div>',
                    customClass: {
                        icon: 'border-0',
                        popup: 'rounded-2xl pb-6 px-4',
                        title: 'text-xl font-bold text-gray-700 mt-2',
                        htmlContainer: 'text-sm text-gray-500 mt-2 mb-4',
                        confirmButton: 'w-full bg-gradient-to-r from-[#1dc4c4] to-[#22c55e] text-white font-semibold py-3 rounded-xl hover:shadow-lg transition duration-300'
                    },
                    title: 'Berhasil!',
                    text: 'Selamat! tindakanmu berhasil dilakukan.',
                    confirmButtonText: 'Oke',
                    buttonsStyling: false,
                    showCloseButton: false
                }).then((result) => {
                    // Membersihkan URL browser setelah sukses agar refresh tidak menumpuk notifikasi
                    window.history.replaceState(null, null, '{{ route("pengajuan.index") }}');
                });
            @endif
        });
    </script>
</x-layouts.app>