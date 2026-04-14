@include('layout.header')
<main class="p-8 space-y-12">
    <div class="relative mb-10 overflow-hidden shadow-lg h-80 rounded-2xl">
        <img src="https://file.data.kemendikdasmen.go.id/sekolahkita/20/2054/20548800-27.jpg"
             alt="Gedung Sekolah" class="object-cover w-full h-full">
        <div class="absolute inset-0 flex items-center p-12 bg-gradient-to-r from-blue-900/80 to-transparent">
            <div class="max-w-lg text-white">
                <h2 class="mb-4 text-4xl font-extrabold">Membangun Generasi Unggul & Berkarakter</h2>
                <p class="text-gray-200">Sekolah kami berdedikasi untuk menciptakan lingkungan belajar yang inovatif dengan fasilitas modern untuk mendukung potensi setiap siswa.</p>
            </div>
        </div>
    </div>
            
    <div>
        <div class="flex items-center mb-8 space-x-4">
            <div class="w-2 h-10 bg-yellow-400 rounded-full"></div>
            <h3 class="text-3xl font-bold text-blue-900">Program Keahlian (Jurusan)</h3>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="p-6 transition bg-white border-t-4 border-blue-900 shadow-sm rounded-xl hover:shadow-md">
                <div class="mb-4 text-blue-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h4 class="mb-2 text-xl font-bold">Rekayasa Perangkat Lunak</h4>
                <p class="text-sm text-gray-600">Fokus pada pengembangan aplikasi web, mobile, dan manajemen database dengan standar industri.</p>
            </div>

            <div class="p-6 transition bg-white border-t-4 border-blue-900 shadow-sm rounded-xl hover:shadow-md">
                <div class="mb-4 text-blue-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="mb-2 text-xl font-bold">Teknik Komputer Jaringan</h4>
                <p class="text-sm text-gray-600">Mempelajari infrastruktur server, keamanan jaringan, dan administrasi sistem cloud.</p>
            </div>

            <div class="p-6 transition bg-white border-t-4 border-blue-900 shadow-sm rounded-xl hover:shadow-md">
                <div class="mb-4 text-blue-900">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.172-1.172a4 4 0 115.656 5.656l-1.172 1.172" />
                    </svg>
                </div>
                <h4 class="mb-2 text-xl font-bold">Multimedia & Desain</h4>
                <p class="text-sm text-gray-600">Mengembangkan kreativitas di bidang videografi, fotografi, dan desain grafis profesional.</p>
            </div>
        </div>
    </div>

    <div class="p-12 -mx-8 bg-blue-50">
        <div class="mx-auto max-w-7xl">
            <h3 class="mb-10 text-3xl font-bold text-center text-blue-900">Kegiatan & Ekstrakurikuler</h3>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div class="relative h-64 overflow-hidden shadow-lg group rounded-xl">
                    <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=500&q=80" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 flex items-end p-4 bg-black/40">
                        <span class="text-lg font-bold text-white">OSIS</span>
                    </div>
                </div>

                <div class="relative h-64 overflow-hidden shadow-lg group rounded-xl">
                    <img src="https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=500&q=80" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 flex items-end p-4 bg-black/40">
                        <span class="text-lg font-bold text-white">Basket</span>
                    </div>
                </div>

                <div class="relative h-64 overflow-hidden shadow-lg group rounded-xl">
                    <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=500&q=80" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 flex items-end p-4 bg-black/40">
                        <span class="text-lg font-bold text-white">English Club</span>
                    </div>
                </div>

                <div class="relative h-64 overflow-hidden shadow-lg group rounded-xl">
                    <img src="https://images.unsplash.com/photo-1533227268428-f9ed0900fb3b?auto=format&fit=crop&w=500&q=80" class="object-cover w-full h-full transition duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 flex items-end p-4 bg-black/40">
                        <span class="text-lg font-bold text-white">Pramuka</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-8 py-10 bg-white border border-gray-100 shadow-sm md:grid-cols-4 rounded-2xl">
        <div class="text-center">
            <p class="text-4xl font-extrabold text-blue-900">1.200+</p>
            <p class="font-medium text-gray-500">Siswa Aktif</p>
        </div>
        <div class="text-center border-l border-gray-100">
            <p class="text-4xl font-extrabold text-blue-900">85+</p>
            <p class="font-medium text-gray-500">Guru Ahli</p>
        </div>
        <div class="text-center border-l border-gray-100">
            <p class="text-4xl font-extrabold text-blue-900">12</p>
            <p class="font-medium text-gray-500">Laboratorium</p>
        </div>
        <div class="text-center border-l border-gray-100">
            <p class="text-4xl font-extrabold text-blue-900">50+</p>
            <p class="font-medium text-gray-500">Prestasi Nasional</p>
        </div>
    </div>
</main>
@include('layout.footer')
