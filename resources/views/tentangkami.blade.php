@extends('layouts.app')

@section('title', 'Tentang Kami - BERKAH 04')

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-yellow-400 to-yellow-400 text-white py-12 md:py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Tentang BERKAH 04</h1>
            <p class="text-lg md:text-xl max-w-3xl mx-auto">Solusi terdepan dalam manajemen data dan transaksi untuk bisnis Anda</p>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section class="container mx-auto px-4 py-12 md:py-16">
        <div class="flex flex-col md:flex-row gap-8 md:gap-12 items-center">
            <div class="md:w-1/2">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 md:mb-6">Visi Kami</h2>
                <p class="text-gray-600 mb-6 md:mb-8 text-base md:text-lg leading-relaxed">Menjadi pionir pengelolaan sampah berbasis komunitas yang berkelanjutan, meningkatkan kesadaran lingkungan, dan menciptakan nilai ekonomi bagi masyarakat.</p>
                
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4 md:mb-6">Misi Kami</h2>
                <ul class="space-y-3 md:space-y-4 text-gray-600">
                    <li class="flex items-start">
                        <svg class="h-5 w-5 md:h-6 md:w-6 text-green-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm md:text-base">Mengedukasi masyarakat tentang pemilahan dan daur ulang sampah</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="h-5 w-5 md:h-6 md:w-6 text-green-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm md:text-base">Memberdayakan ekonomi warga melalui sistem bank sampah yang transparan</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="h-5 w-5 md:h-6 md:w-6 text-green-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm md:text-base">Berkolaborasi dengan pemangku kepentingan untuk pengelolaan sampah yang ramah lingkungan</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="h-5 w-5 md:h-6 md:w-6 text-green-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span class="text-sm md:text-base">Mengembangkan inovasi daur ulang untuk mengurangi dampak limbah</span>
                    </li>
                </ul>
            </div>
            <div class="md:w-1/2 rounded-xl overflow-hidden shadow-lg border border-gray-200">
                <img src="{{ asset('image/a1.jpg') }}" 
                     alt="Tim BERKAH 04" 
                     class="w-full h-auto object-cover">
            </div>
        </div>
    </section>

    <!-- Sejarah Section -->
    <section class="bg-gray-50 py-12 md:py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-800 mb-8 md:mb-12">Sejarah Perjalanan Kami</h2>
            
            <div class="max-w-4xl mx-auto">
                <div class="relative">
                    <!-- Timeline line -->
                    <div class="absolute left-4 md:left-1/2 h-full w-1 bg-yellow-500 md:transform md:-translate-x-1/2"></div>
                    
                    <!-- Timeline items -->
                    <div class="space-y-6 md:space-y-8">
                        <!-- Item 1 -->
                        <div class="relative flex flex-col md:flex-row items-start md:items-center">
                            <div class="absolute left-0 md:left-1/2 w-6 h-6 md:w-8 md:h-8 bg-yellow-400 rounded-full md:transform md:-translate-x-1/2 flex items-center justify-center text-white font-bold z-10">1</div>
                            <div class="w-full md:w-1/2 pl-12 md:pr-8 md:text-right">
                                <h3 class="text-lg md:text-xl font-semibold text-gray-800 mb-1 md:mb-2">2022</h3>
                                <p class="text-sm md:text-base text-gray-600">Pendirian BERKAH 04 dengan fokus pada solusi pengurangan sampah dilingkungan masyarakat</p>
                            </div>
                            <div class="hidden md:block md:w-1/2"></div>
                        </div>
                        
                        <!-- Item 2 -->
                        <div class="relative flex flex-col md:flex-row items-start md:items-center">
                            <div class="absolute left-0 md:left-1/2 w-6 h-6 md:w-8 md:h-8 bg-yellow-400 rounded-full md:transform md:-translate-x-1/2 flex items-center justify-center text-white font-bold z-10">2</div>
                            <div class="hidden md:block md:w-1/2"></div>
                            <div class="w-full md:w-1/2 pl-12 md:pl-8">
                                <h3 class="text-lg md:text-xl font-semibold text-gray-800 mb-1 md:mb-2">2022</h3>
                                <p class="text-sm md:text-base text-gray-600">Perancangan sistem informasi Bank Sampah BERKAH 04 Berbasis Web pertama kami</p>
                            </div>
                        </div>
                        
                        <!-- Item 3 -->
                        <div class="relative flex flex-col md:flex-row items-start md:items-center">
                            <div class="absolute left-0 md:left-1/2 w-6 h-6 md:w-8 md:h-8 bg-yellow-400 rounded-full md:transform md:-translate-x-1/2 flex items-center justify-center text-white font-bold z-10">3</div>
                            <div class="w-full md:w-1/2 pl-12 md:pr-8 md:text-right">
                                <h3 class="text-lg md:text-xl font-semibold text-gray-800 mb-1 md:mb-2">2023</h3>
                                <p class="text-sm md:text-base text-gray-600">Implementasikan sistem informasi Bank Sampah BERKAH 04 Berbasis Web pertama kami</p>
                            </div>
                            <div class="hidden md:block md:w-1/2"></div>
                        </div>
                        
                        <!-- Item 4 -->
                        <div class="relative flex flex-col md:flex-row items-start md:items-center">
                            <div class="absolute left-0 md:left-1/2 w-6 h-6 md:w-8 md:h-8 bg-yellow-400 rounded-full md:transform md:-translate-x-1/2 flex items-center justify-center text-white font-bold z-10">4</div>
                            <div class="hidden md:block md:w-1/2"></div>
                            <div class="w-full md:w-1/2 pl-12 md:pl-8">
                                <h3 class="text-lg md:text-xl font-semibold text-gray-800 mb-1 md:mb-2">2024</h3>
                                <p class="text-sm md:text-base text-gray-600">Peluncuran sistem terpadu dengan fitur analitik canggih</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tim Section -->
    <section class="container mx-auto px-4 py-12 md:py-16">
        <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-800 mb-8 md:mb-12">Tim Inti Kami</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            <!-- Anggota Tim 1 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <div class="h-48 sm:h-56 md:h-64 bg-gray-200 overflow-hidden">
                    <img src="{{ asset('image/s1.jpg') }}" 
                         alt="Suryanti" 
                         class="w-full h-full object-cover">
                </div>
                <div class="p-4 md:p-6">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Suryanti</h3>
                    <p class="text-yellow-500 font-medium mb-2 md:mb-4">Manajer Produk</p>
                    <p class="text-sm md:text-base text-gray-600">Memimpin pengembangan produk dan inovasi fitur baru.</p>
                </div>
            </div>

             <!-- Anggota Tim 2 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <div class="h-48 sm:h-56 md:h-64 bg-gray-200 overflow-hidden">
                    <img src="{{ asset('image/n1.jpg') }}" 
                         alt="Desbar" 
                         class="w-full h-full object-cover ">
                </div>
                <div class="p-4 md:p-6">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Nularso</h3>
                    <p class="text-yellow-500 font-medium mb-2 md:mb-4">Ketua RT</p>
                    <p class="text-sm md:text-base text-gray-600">Mengawasi operasional harian dan layanan pelanggan.</p>
                </div>
            </div>
            
            <!-- Anggota Tim 3 -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                <div class="h-48 sm:h-56 md:h-64 bg-gray-200 overflow-hidden">
                    <img src="{{ asset('image/fj2.png') }}" 
                         alt="Serbek" 
                         class="w-full h-full object-cover object-top">
                </div>
                <div class="p-4 md:p-6">
                    <h3 class="text-lg md:text-xl font-bold text-gray-800 mb-1">Fajri</h3>
                    <p class="text-yellow-500 font-medium mb-2 md:mb-4">Kepala Teknologi</p>
                    <p class="text-sm md:text-base text-gray-600">Memastikan semua sistem berjalan dengan optimal dan aman.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Nilai-Nilai Section -->
    <section class="bg-yellow-50 py-12 md:py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-800 mb-8 md:mb-12">Nilai-Nilai Inti Kami</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
                <!-- Nilai 1 -->
                <div class="bg-white p-6 md:p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 md:w-14 md:h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-4 md:mb-6 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-semibold mb-2 md:mb-3 text-center text-gray-800">Inovasi</h3>
                    <p class="text-sm md:text-base text-gray-600 text-center">Kami terus mendorong batas untuk menciptakan solusi yang lebih baik dan lebih efisien.</p>
                </div>
                
                <!-- Nilai 2 -->
                <div class="bg-white p-6 md:p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 md:w-14 md:h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-4 md:mb-6 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-semibold mb-2 md:mb-3 text-center text-gray-800">Integritas</h3>
                    <p class="text-sm md:text-base text-gray-600 text-center">Kami menjunjung tinggi kejujuran dan transparansi dalam setiap aspek bisnis.</p>
                </div>
                
                <!-- Nilai 3 -->
                <div class="bg-white p-6 md:p-8 rounded-lg shadow-sm hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 md:w-14 md:h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-4 md:mb-6 mx-auto">
                        <svg class="h-6 w-6 md:h-8 md:w-8 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg md:text-xl font-semibold mb-2 md:mb-3 text-center text-gray-800">Kolaborasi</h3>
                    <p class="text-sm md:text-base text-gray-600 text-center">Kami percaya kerja tim yang solid menghasilkan solusi terbaik untuk klien.</p>
                </div>
            </div>
        </div>
    </section>
@endsection