<div id="successModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <div class="fixed inset-0 bg-black/40 backdrop-blur-sm transition-opacity"></div>

    <div class="flex min-h-screen items-center justify-center p-4">
        <div
            class="relative w-full max-w-md bg-white rounded-[24px] shadow-2xl p-8 text-center transform transition-all my-8 animate-fade-in-up">

            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-[#e6fcf5] mb-6">
                <div
                    class="flex items-center justify-center h-18 w-18 p-4 rounded-full bg-gradient-to-br from-[#10b981] to-[#059669] text-white shadow-md shadow-emerald-200">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
            </div>

            <h3 class="text-2xl font-bold text-gray-800 mb-2 tracking-wide">Berhasil!</h3>
            <p class="text-sm text-gray-500 mb-8">Selamat! ajuanmu berhasil dibuat.</p>

            <button type="button" onclick="executeSubmitForm()"
                class="w-full py-3 bg-gradient-to-r from-[#14b8a6] to-[#10b981] hover:from-teal-600 hover:to-emerald-600 text-white font-medium rounded-xl transition-all shadow-sm tracking-wide">
                Oke
            </button>
        </div>
    </div>
</div>
