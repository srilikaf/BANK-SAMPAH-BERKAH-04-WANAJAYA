<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berkah04</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/3.3.2/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@1.6.4/dist/flowbite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/flowbite@1.6.4/dist/flowbite.min.js"></script>
</head>
<body class="bg-white dark:bg-gray-800 text-emerald-950 flex flex-col min-h-screen">
    <nav class="bg-white dark:bg-gray-900 fixed w-full z-50 top-0 start-0 border-b border-gray-200 dark:border-gray-600">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="/welcome" class="flex items-center space-x-3 rtl:space-x-reverse">
                <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">BERKAH04</span>
            </a>
            <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse">
                <a href="/admin" class="text-white bg-yellow-400 hover:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:bg-yellow-600 dark:hover:bg-yellow-700 dark:focus:ring-yellow-800">
                    Login
                </a>
                
                <button data-collapse-toggle="navbar-sticky" type="button" class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600" aria-controls="navbar-sticky" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
                </svg>
            </button>
            </div>
            <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-sticky">
            <ul class="flex flex-col p-4 md:p-0 mt-4 font-medium border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white dark:bg-gray-800 md:dark:bg-gray-900 dark:border-gray-700">
                <li>
                    <a href="/welcome" 
                    class="{{ Request::is('welcome') ? 'text-yellow-400 font-bold' : 'text-gray-900' }} block py-2 px-3 rounded md:hover:text-yellow-400 md:p-0 dark:text-white">
                    Beranda
                </a>
                </li>
                <li>
                    <a href="/tentangkami" 
                    class="{{ Request::is('tentangkami') ? 'text-yellow-400 font-bold' : 'text-gray-900' }} block py-2 px-3 rounded md:hover:text-yellow-400 md:p-0 dark:text-white">
                    Tentang Kami
                </a>                </li>
                <li>
                    <a href="/kontak" 
                    class="{{ Request::is('kontak') ? 'text-yellow-400 font-bold' : 'text-gray-900' }} block py-2 px-3 rounded md:hover:text-yellow-400 md:p-0 dark:text-white">
                    Kontak
                    </a>
                </li>
                <li>
                    <a href="/berita" 
                    class="{{ Request::is('berita') ? 'text-yellow-400 font-bold' : 'text-gray-900' }} block py-2 px-3 rounded md:hover:text-yellow-400 md:p-0 dark:text-white">
                    Berita
                    </a>
                </li>
            </ul>
            </div>
            </div>
        </nav>

        {{-- KONTEN --}}
        <main class="w-full p-6 pb-6 flex-grow">
            <div class="container mx-auto py-8 bg-opacity-90 mt-6 p-4 sm:p-8 mb-6 flex-grow">
                <h1 class="text-xl font-bold mb-2 text-green-950 dark:text-yellow-400 text-left">DAFTAR JENIS SAMPAH</h1>
                <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded-lg shadow-md">
                    <div class="mb-8">
                        <button onclick="document.getElementById('plastik-section').scrollIntoView({ behavior: 'smooth' })" class="mt-2 bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-700">
                            Sampah Plastik
                        </button>
                        <button onclick="document.getElementById('kaca-section').scrollIntoView({ behavior: 'smooth' })" class="mt-2 bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-700">
                            Sampah Kaca
                        </button>
                        <button onclick="document.getElementById('kertas-section').scrollIntoView({ behavior: 'smooth' })" class="mt-2 bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-700">
                            Sampah Kertas
                        </button>
                        <button onclick="document.getElementById('logam-section').scrollIntoView({ behavior: 'smooth' })" class="mt-2 bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-700">
                            Sampah Logam
                        </button>
                        <button onclick="document.getElementById('lainnya-section').scrollIntoView({ behavior: 'smooth' })" class="mt-2 bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-700">
                            Sampah Lainnya
                        </button>
                    </div>
                    
                    <!-- Tabel Sampah Plastik -->
                <h2 id="plastik-section" class="text-lg font-semibold text-gray-700 dark:text-yellow-400 mb-4">Sampah Plastik</h2>
                <div class="overflow-x-auto bg-white rounded-lg mb-6">
                    <table class="min-w-full bg-white border border-gray-200 table-fixed">
                        <thead class="bg-yellow-500 text-white">
                            <tr>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">ID Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Nama Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Harga per Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sampahPlastik as $item)
                                <tr class="hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-900">
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->id }}</td>
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->nama_sampah }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-b text-center dark:text-white">Rp {{ number_format($item->harga_per_kg, 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-white">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
        
                <!-- Tabel Sampah Kaca -->
                <h2 id="kaca-section" class="text-lg font-semibold text-gray-700 mb-4 dark:text-yellow-400">Sampah Kaca</h2>
                <div class="overflow-x-auto bg-white rounded-lg mb-6">
                    <table class="min-w-full bg-white border border-gray-200 table-fixed">
                        <thead class="bg-yellow-500 text-white">
                            <tr>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">ID Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Nama Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Harga per Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sampahKaca as $item)
                                <tr class="hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-900">
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->id }}</td>
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->nama_sampah }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-b text-center dark:text-white">Rp {{ number_format($item->harga_per_kg, 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-white">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
        
                <!-- Tabel Sampah Kertas -->
                <h2 id="kertas-section" class="text-lg font-semibold text-gray-700 mb-4 dark:text-yellow-400">Sampah Kertas</h2>
                <div class="overflow-x-auto bg-white rounded-lg mb-6">
                    <table class="min-w-full bg-white border border-gray-200 table-fixed">
                        <thead class="bg-yellow-500 text-white">
                            <tr>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">ID Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Nama Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Harga per Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sampahKertas as $item)
                                <tr class="hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-900">
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->id }}</td>
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->nama_sampah }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-b text-center dark:text-white">Rp {{ number_format($item->harga_per_kg, 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-white">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
        
                <!--tabel Sampah Logam -->
                <h2 id="logam-section" class="text-lg font-semibold text-gray-700 mb-4 dark:text-yellow-400">Sampah Logam</h2>
                <div class="overflow-x-auto bg-white rounded-lg mb-6 flex-grow">
                    <table class="min-w-full bg-white border border-gray-200 table-fixed">
                        <thead class="bg-yellow-500 text-white">
                            <tr>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">ID Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Nama Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Harga per Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sampahLogam as $item)
                                <tr class="hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-900">
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->id }}</td>
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->nama_sampah }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-b text-center dark:text-white">Rp {{ number_format($item->harga_per_kg, 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-white">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
    
            
                <!--tabel Sampah Lainnya -->
                <h2 id="lainnya-section" class="text-lg font-semibold text-gray-700 mb-4 dark:text-yellow-400">Sampah Lainnya</h2>
                <div class="overflow-x-auto bg-white rounded-lg mb-6 flex-grow">
                    <table class="min-w-full bg-white border border-gray-200 table-fixed">
                        <thead class="bg-yellow-500 text-white">
                            <tr>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">ID Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Nama Sampah</th>
                                <th class="px-4 py-3 border-b text-center font-semibold w-1/4">Harga per Kg</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sampahLainnya as $item)
                                <tr class="hover:bg-gray-50 dark:bg-gray-800 dark:hover:bg-gray-900">
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->id }}</td>
                                    <td class="px-4 py-3 border-b text-center dark:text-white">{{ $item->nama_sampah }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 border-b text-center dark:text-white">Rp {{ number_format($item->harga_per_kg, 0) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-3 text-center text-gray-500 dark:text-white">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>    
        </main>
        
        <footer class="mt-24 bg-yellow-500 text-white p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <h4 class="text-lg font-semibold">EcoBerkah04</h4>
                    <p>Jl. Sembada Raya, Kec. Cibitung, Kab. Bekasi, Jawa Barat 40615</p>
                    <p>022-5496424 (Telepon)</p>
                    <p></p>
                    <p>info.banksampahberkah04@gmail.com</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold">BANK SAMPAH BERKAH 04</h4>
                    <div class="flex space-x-4">
                        <a href="https://www.facebook.com/srilikafajriipralambang/" class="hover:underline">
                            <span class="[&>svg]:h-5 [&>svg]:w-5">
                                <svg
                                  xmlns="http://www.w3.org/2000/svg"
                                  fill="currentColor"
                                  viewBox="0 0 320 512" class="w-3 inline-block">
                                  <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
                                  <path
                                    d="M80 299.3V512H196V299.3h86.5l18-97.8H196V166.9c0-51.7 20.3-71.5 72.7-71.5c16.3 0 29.4 .4 37 1.2V7.9C291.4 4 256.4 0 236.2 0C129.3 0 80 50.5 80 159.4v42.1H14v97.8H80z" />
                                </svg>
                              </span>Facebook</a>
                        <a href="https://www.instagram.com/yapajriii/?next=%2F" class="hover:underline"><span class="[&>svg]:h-5 [&>svg]:w-5">
                            <svg
                              xmlns="http://www.w3.org/2000/svg"
                              fill="currentColor"
                              viewBox="0 0 448 512" class="w-4 inline-block">
                              <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
                              <path
                                d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                            </svg>
                          </span>Instagram</a>
                        <a href="https://www.tiktok.com/@superrbro__?lang=id-ID" class="hover:underline">
                            <span class="[&>svg]:h-5 [&>svg]:w-5">
                                <svg
                                  xmlns="http://www.w3.org/2000/svg"
                                  fill="currentColor"
                                  viewBox="0 0 448 512" class="w-4 inline-block">
                                  <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
                                  <path
                                    d="M448 209.9a210.1 210.1 0 0 1 -122.8-39.3V349.4A162.6 162.6 0 1 1 185 188.3V278.2a74.6 74.6 0 1 0 52.2 71.2V0l88 0a121.2 121.2 0 0 0 1.9 22.2h0A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z" />
                                </svg>
                              </span>TikTok</a>
                        <a href="https://www.youtube.com/@pajrii3957" class="hover:underline">
                            <span class="[&>svg]:h-5 [&>svg]:w-5">
                                <svg
                                  xmlns="http://www.w3.org/2000/svg"
                                  fill="currentColor"
                                  viewBox="0 0 576 512" class="w-4 inline-block">
                                  <!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc. -->
                                  <path
                                    d="M549.7 124.1c-6.3-23.7-24.8-42.3-48.3-48.6C458.8 64 288 64 288 64S117.2 64 74.6 75.5c-23.5 6.3-42 24.9-48.3 48.6-11.4 42.9-11.4 132.3-11.4 132.3s0 89.4 11.4 132.3c6.3 23.7 24.8 41.5 48.3 47.8C117.2 448 288 448 288 448s170.8 0 213.4-11.5c23.5-6.3 42-24.2 48.3-47.8 11.4-42.9 11.4-132.3 11.4-132.3s0-89.4-11.4-132.3zm-317.5 213.5V175.2l142.7 81.2-142.7 81.2z" />
                                </svg>
                              </span>YouTube</a>
                    </div>
                </div>
            </div>
        </footer>
    
</body>
</html>