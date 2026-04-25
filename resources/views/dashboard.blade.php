<x-app-layout>
    <div class="py-12" style="background: #f8fafb; min-height: calc(100vh - 64px);">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-[#e8f0ef]">
                <div class="p-10 text-gray-900">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-16 bg-[#2e7a60] rounded-2xl flex items-center justify-center text-white text-2xl shadow-lg">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-extrabold text-[#1e2e30]">Selamat Datang, {{ Auth::user()->name }}!</h2>
                            <p class="text-[#6b8a91] font-medium">Ini adalah dashboard kesehatan pribadi Anda.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="p-8 bg-[#f1f5f5] rounded-3xl border border-[#d1dcdd] transition-all hover:shadow-md">
                            <h3 class="text-xl font-bold text-[#1e2e30] mb-3">Layanan Kami</h3>
                            <p class="text-[#6b8a91] mb-6">Butuh layanan kesehatan di rumah? Daftar sekarang untuk layanan Home Visit.</p>
                            <a href="{{ route('pendaftaran.form') }}" class="inline-flex items-center px-6 py-3 bg-[#2e7a60] text-white rounded-xl font-bold text-sm uppercase tracking-wider transition hover:bg-[#24614d] hover:-translate-y-1 shadow-md">
                                <i class="fas fa-plus mr-2"></i> Daftar Home Visit
                            </a>
                        </div>

                        <div class="p-8 bg-[#e8f0ef] rounded-3xl border border-[#c5dcd9] transition-all hover:shadow-md">
                            <h3 class="text-xl font-bold text-[#1e2e30] mb-3">Riwayat Anda</h3>
                            <p class="text-[#6b8a91] mb-6">Pantau status pendaftaran dan riwayat pembayaran Anda di sini.</p>
                            <a href="{{ route('pendaftaran.history') }}" class="inline-flex items-center px-6 py-3 bg-[#1e2e30] text-white rounded-xl font-bold text-sm uppercase tracking-wider transition hover:bg-black hover:-translate-y-1 shadow-md">
                                <i class="fas fa-receipt mr-2"></i> Riwayat Pembayaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</x-app-layout>