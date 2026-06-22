<x-layouts.guest>
    <div
        class="hidden lg:flex w-1/2 bg-[#1c696a] bg-opacity-90 bg-[url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2940&auto=format&fit=crop')] bg-cover bg-center bg-blend-overlay flex-col p-16 text-white relative justify-center">

        <div class="absolute top-16 left-16 flex items-center gap-3">
            <img src="https://upload.wikimedia.org/wikipedia/id/1/12/Logo_UPN_Veteran_Jawa_Timur.png" alt="Logo UPN"
                class="w-10 h-10 object-contain drop-shadow-md">
            <div>
                <h1 class="font-bold text-lg leading-none tracking-wide">PRIMA FASILKOM</h1>
                <p class="text-sm font-light mt-0.5 text-gray-200">UPN "Veteran" Jawa Timur</p>
            </div>
        </div>

        <div class="space-y-6 mt-10">
            <h2 class="text-[34px] font-semibold leading-[1.4] tracking-wide">
                Sistem Informasi Perizinan<br>
                Mahasiswa Fakultas Ilmu<br>
                Komputer UPN “Veteran” Jawa<br>
                Timur
            </h2>
            <p class="text-gray-200 text-sm max-w-lg leading-relaxed">
                Mendukung pengelolaan administrasi dan perizinan mahasiswa yang lebih profesional, transparan, dan
                terstruktur melalui sistem terpusat.
            </p>

            <div class="pt-4">
                <button type="button"
                    class="px-8 py-2.5 border border-white text-white rounded-lg hover:bg-white hover:text-[#1c696a] transition-all text-sm font-medium">
                    Buat Akun
                </button>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md flex flex-col items-center">

            <div class="text-center mb-10">
                <img src="https://upload.wikimedia.org/wikipedia/id/1/12/Logo_UPN_Veteran_Jawa_Timur.png" alt="Logo UPN"
                    class="w-12 h-12 mx-auto mb-3 object-contain">
                <h2 class="font-bold text-gray-700 text-lg tracking-wide uppercase">PRIMA FASILKOM</h2>
                <p class="text-[12px] text-gray-500 mt-0.5">UPN "Veteran" Jawa Timur</p>
            </div>

            <h3 class="text-[26px] text-gray-600 mb-8 font-normal">Masuk ke akun</h3>

            <form action="{{ route('dashboard') }}" method="GET" class="w-full space-y-6">

                <div class="w-full">
                    <label class="block text-[13px] text-gray-600 mb-1.5">Email UPN</label>
                    <input type="email" placeholder="masukkan email"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#1eb7b7]/50 focus:border-[#1eb7b7] outline-none transition">
                    <p class="text-[11px] text-gray-400 mt-1.5">Pastikan email adalah akun UPN “Veteran” Jawa Timur</p>
                </div>

                <div class="w-full">
                    <label class="block text-[13px] text-gray-600 mb-1.5">Kata Sandi</label>
                    <div class="relative w-full">
                        <input type="password" placeholder="masukkan kata sandi"
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#1eb7b7]/50 focus:border-[#1eb7b7] outline-none transition pr-10">
                        <div
                            class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-gray-400 hover:text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-[#1eb7b7] hover:bg-[#189b9b] text-white font-medium py-2.5 rounded-lg transition-colors text-sm">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-[13px] text-gray-500 space-y-2">
                <p>Belum memiliki akun? <a href="#" class="text-[#1eb7b7] hover:underline">Buat Akun</a></p>
                <p>Lupa kata sandi? <a href="#" class="text-[#1eb7b7] hover:underline">Ubah Kata Sandi</a></p>
            </div>

        </div>
    </div>
</x-layouts.guest>
