<x-layouts.guest>
    <div class="hidden lg:flex w-1/2 bg-[#1c696a] bg-opacity-90 bg-[url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2940&auto=format&fit=crop')] bg-cover bg-center bg-blend-overlay flex-col p-16 text-white relative">
        
        <div class="flex items-center gap-3 mb-24">
            <img src="https://upload.wikimedia.org/wikipedia/id/1/12/Logo_UPN_Veteran_Jawa_Timur.png" alt="Logo UPN" class="w-10 h-10 object-contain drop-shadow-md">
            <div>
                <h1 class="font-bold text-lg leading-none tracking-wide">SIKEMA FASILKOM</h1>
                <p class="text-sm font-light mt-0.5 text-gray-200">UPN "Veteran" Jawa Timur</p>
            </div>
        </div>

        <div class="space-y-6">
            <h2 class="text-4xl font-semibold leading-[1.3] tracking-wide">
                Sistem Informasi<br>
                Kemahasiswaan Fakultas Ilmu<br>
                Komputer UPN “Veteran” Jawa<br>
                Timur
            </h2>
            <p class="text-gray-200 text-sm max-w-md leading-relaxed">
                Mendukung pengelolaan administrasi bidang kemahasiswaan yang lebih profesional, transparan, dan terstruktur melalui sistem terpusat.
            </p>
            <div class="pt-4">
                <button type="button" class="px-8 py-2.5 border border-white text-white rounded-lg hover:bg-white hover:text-[#1c696a] transition-all text-sm font-medium">
                    Buat Akun
                </button>
            </div>
        </div>
    </div>

    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md flex flex-col items-center">
            
            <div class="text-center mb-10">
                <img src="https://upload.wikimedia.org/wikipedia/id/1/12/Logo_UPN_Veteran_Jawa_Timur.png" alt="Logo UPN" class="w-12 h-12 mx-auto mb-3 object-contain">
                <h2 class="font-bold text-gray-800 text-xl tracking-wide">SIKEMA FASILKOM</h2>
                <p class="text-[13px] text-gray-500 mt-1">Sistem Informasi Kemahasiswaan</p>
            </div>

            <h3 class="text-3xl text-gray-600 mb-8 font-normal">Masuk ke akun</h3>

            <form action="{{ route('dashboard') }}" method="GET" class="w-full space-y-5">
                
                <div class="w-full">
                    <label class="block text-[13px] text-gray-600 mb-1.5">Email UPN</label>
                    <input type="email" placeholder="masukkan email" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#1eb7b7]/50 focus:border-[#1eb7b7] outline-none transition">
                    <p class="text-[11px] text-gray-400 mt-1.5">Pastikan email adalah akun UPN “Veteran” Jawa Timur</p>
                </div>

                <div class="w-full">
                    <label class="block text-[13px] text-gray-600 mb-1.5">Password</label>
                    <input type="password" placeholder="masukkan password" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:ring-2 focus:ring-[#1eb7b7]/50 focus:border-[#1eb7b7] outline-none transition">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full bg-[#1eb7b7] hover:bg-[#189b9b] text-white font-medium py-3 rounded-lg transition-colors text-sm">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center text-sm text-gray-500 space-y-2">
                <p>Belum memiliki akun? <a href="#" class="text-[#1eb7b7] hover:underline">Sign Up</a></p>
                <p>Lupa password? <a href="#" class="text-[#1eb7b7] hover:underline">Reset Password</a></p>
            </div>
            
        </div>
    </div>
</x-layouts.guest>