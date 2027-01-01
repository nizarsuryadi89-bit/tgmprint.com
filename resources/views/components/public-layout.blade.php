<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TGM Print | PT. TRIGEMILANG MANDIRI</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS (Forcing CDN for rapid prototyping so styles always load) -->
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    
    <!-- Alpine JS for Slider and Dropdowns -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased flex flex-col min-h-screen">
    
    <!-- Top Bar -->
    <div class="bg-white border-b border-gray-100 hidden md:block text-xs">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 flex justify-end items-center h-8 space-x-6 text-gray-500">
            <a href="#" class="flex items-center hover:text-black transition">
                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                Layanan Pelanggan
            </a>
            <a href="#" class="flex items-center hover:text-black transition">
                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Lacak Pesanan
            </a>
            <a href="#cabang" class="flex items-center hover:text-black transition">
                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Temukan Toko
            </a>
            <div class="flex items-center hover:text-black cursor-pointer transition">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                ID <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white sticky top-0 z-50 shadow-sm">
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center pr-8 border-r border-gray-200 mr-2 lg:mr-6">
                    @if(isset($settings['logo']) && $settings['logo'])
                        <img src="{{ asset('storage/' . $settings['logo']) }}" alt="TGM Print Logo" class="h-10 w-auto object-contain">
                    @else
                        <!-- CITITEX Style text logo -->
                        <div class="font-black text-3xl tracking-tighter flex items-center text-black">
                            TGM<span class="relative inline-block w-8 h-8 mx-0.5"><svg class="w-8 h-8 absolute top-0.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 4V20M7 4L17 4V8M7 4L3 8" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>PRINT
                        </div>
                    @endif
                </div>

                <!-- Center Navigation -->
                <nav x-data="navCategories()" x-init="fetchCategories()" class="hidden lg:flex space-x-5 xl:space-x-8 flex-1 items-center justify-start text-[14px] font-medium text-gray-600 h-full whitespace-nowrap">
                    
                    <a href="{{ route('katalog') }}" class="hover:text-black transition">Semua Produk</a>

                    <!-- Dropdown Dynamic Menu Katalog -->
                    <div x-data="{ open: false }" class="relative h-full flex items-center" @mouseenter="open = true" @mouseleave="open = false">
                        <button class="flex items-center hover:text-black transition py-4">
                            Katalog
                            <svg class="w-3.5 h-3.5 ml-1 text-gray-400 transform transition-transform duration-200" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Dropdown Content -->
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute top-[80px] left-0 w-64 bg-white border border-gray-100 shadow-xl rounded-xl py-2 z-50 max-h-[70vh] overflow-y-auto" x-cloak>
                            
                            <div x-show="loading" class="px-5 py-3 text-sm text-gray-400 animate-pulse">Memuat kategori...</div>
                            
                            <template x-for="cat in categories" :key="cat.id">
                                <a :href="'{{ route('katalog') }}?kategori_id=' + cat.id" class="flex items-center px-5 py-2.5 hover:bg-gray-50 hover:text-blue-600 transition group">
                                    <span class="mr-3 text-lg opacity-70 group-hover:opacity-100 group-hover:scale-110 transition-transform" x-text="cat.icon || '📦'"></span>
                                    <span class="flex-1" x-text="cat.name"></span>
                                    <span class="text-[10px] font-bold bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full" x-text="cat.count"></span>
                                </a>
                            </template>
                            
                            <div x-show="!loading && categories.length === 0" class="px-5 py-3 text-sm text-gray-400">Tidak ada kategori</div>
                        </div>
                    </div>

                </nav>
                
                <!-- Right Actions -->
                <div class="flex items-center space-x-4">
                    <!-- Mulai Design Custom Button -->
                    <a href="#" class="hidden md:flex whitespace-nowrap items-center bg-[#252525] hover:bg-black text-white text-[13px] font-bold px-4 py-2.5 rounded-full transition shadow-sm group">
                        <span class="w-4 h-4 rounded-full bg-gradient-to-tr from-purple-500 via-red-500 to-yellow-500 mr-2 flex items-center justify-center p-[1px]">
                            <span class="w-full h-full bg-[#252525] group-hover:bg-black rounded-full transition"></span>
                        </span>
                        Mulai Design Custom
                    </a>

                    <!-- Action Icons -->
                    <div class="flex items-center space-x-3 text-gray-700">
                        <button class="p-2 hover:text-black transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </button>
                        <button class="p-2 hover:text-black transition relative">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </button>
                        
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="p-2 hover:text-black transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="p-2 hover:text-black transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        {{ $slot }}
    </main>
    <footer class="bg-[#222222] text-white pt-16 pb-8 mt-12 relative overflow-hidden">
        <!-- Top Gradient Strip -->
        <div class="absolute top-0 left-0 w-full h-1 flex">
            <div class="h-full bg-blue-600 flex-1"></div>
            <div class="h-full bg-red-500 flex-1"></div>
            <div class="h-full bg-yellow-400 flex-1"></div>
            <div class="h-full bg-green-500 flex-1"></div>
        </div>

        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 mb-16">
                <!-- Brand & Description (Col 1 - 4) -->
                <div class="md:col-span-4">
                    <div class="mb-6">
                        @if(isset($settings['logo_white']) && $settings['logo_white'])
                            <img src="{{ asset('storage/' . $settings['logo_white']) }}" alt="TGM Print Logo" class="h-10 w-auto">
                        @else
                            <!-- CITITEX Style text logo in White -->
                            <div class="font-black text-3xl tracking-tighter flex items-center text-white">
                                TGM<span class="relative inline-block w-8 h-8 mx-0.5"><svg class="w-8 h-8 absolute top-0.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 4V20M7 4L17 4V8M7 4L3 8" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>PRINT
                            </div>
                        @endif
                    </div>
                    
                    <p class="text-gray-400 text-sm leading-relaxed mb-8 pr-4">
                        Pakaian Polos Terbesar di Indonesia, dengan lebih dari 88 gerai yang tersebar di seluruh Indonesia, termasuk di Jakarta, Surabaya, Bali, Medan, dan berbagai kota lainnya.
                    </p>
                    
                    <div class="flex space-x-3 mb-8">
                        <a href="#" class="block hover:opacity-80 transition">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Get it on Google Play" class="h-10">
                        </a>
                        <a href="#" class="block hover:opacity-80 transition">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg" alt="Download on the App Store" class="h-10">
                        </a>
                    </div>
                    
                    <div class="flex space-x-5">
                        <a href="#" class="text-white hover:text-gray-300 transition">
                            <span class="sr-only">Instagram</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg>
                        </a>
                        <a href="#" class="text-white hover:text-gray-300 transition">
                            <span class="sr-only">YouTube</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        <a href="#" class="text-white hover:text-gray-300 transition">
                            <span class="sr-only">TikTok</span>
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Link Columns (Col 5 - 8) -->
                <div class="md:col-span-4 grid grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-bold text-white mb-4 text-sm tracking-wide">Pakaian Polos</h4>
                        <ul class="space-y-3 text-[13px] text-gray-400">
                            <li><a href="#" class="hover:text-white transition">T-Shirts</a></li>
                            <li><a href="#" class="hover:text-white transition">Jacket & Hoodies</a></li>
                            <li><a href="#" class="hover:text-white transition">Polo T-Shirt</a></li>
                            <li><a href="#" class="hover:text-white transition">Sport T-Shirts</a></li>
                            <li><a href="#" class="hover:text-white transition">Headwear</a></li>
                        </ul>
                        
                        <h4 class="font-bold text-white mt-8 mb-4 text-sm tracking-wide">Perusahaan</h4>
                        <ul class="space-y-3 text-[13px] text-gray-400">
                            <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                            <li><a href="#" class="hover:text-white transition">Karir</a></li>
                            <li><a href="#" class="hover:text-white transition">Hubungi Kami</a></li>
                            <li><a href="#" class="hover:text-white transition">Temukan Toko</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-white mb-4 text-sm tracking-wide">Bantuan & Panduan</h4>
                        <ul class="space-y-3 text-[13px] text-gray-400">
                            <li><a href="#" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        </ul>
                        
                        <h4 class="font-bold text-white mt-8 mb-4 text-sm tracking-wide">Akun</h4>
                        <ul class="space-y-3 text-[13px] text-gray-400">
                            <li><a href="#" class="hover:text-white transition">Order Tracking</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Call to Action Cards (Col 9 - 12) -->
                <div class="md:col-span-4 flex flex-col space-y-4">
                    <!-- Buat Kaosmu Sendiri Card -->
                    <div class="bg-[#2E2E2E] rounded-2xl p-6">
                        <div class="mb-4">
                            <!-- Custom Shirt Icon (Yellow) -->
                            <div class="w-10 h-10 flex items-center justify-start relative">
                                <svg class="w-8 h-8 text-white relative z-10" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M21 7.5l-3-1.5-3.5 1.5-2.5-2.5-2.5 2.5L6 6 3 7.5v4l1.5-1.5V21h15v-11l1.5 1.5v-4z"/>
                                </svg>
                                <div class="absolute bottom-1 left-2 w-4 h-1 bg-yellow-400 rounded-full z-0"></div>
                                <div class="absolute top-1 left-4 w-1 h-1 bg-yellow-400 rounded-full z-20"></div>
                            </div>
                        </div>
                        <h3 class="font-bold text-white mb-2 text-base">Buat Kaosmu Sendiri</h3>
                        <p class="text-[13px] text-gray-400 mb-6 leading-relaxed">
                            Proses cepat dan mudah.<br>Siap dikirim keesokan harinya.
                        </p>
                        <a href="#" class="inline-flex items-center bg-white hover:bg-gray-100 text-gray-900 text-[13px] font-bold px-4 py-2.5 rounded-full transition shadow-sm w-fit group">
                            <span class="w-4 h-4 rounded-full bg-gradient-to-tr from-purple-500 via-red-500 to-yellow-500 mr-2 flex items-center justify-center p-[1px]">
                                <span class="w-full h-full bg-white group-hover:bg-gray-100 rounded-full transition"></span>
                            </span>
                            Mulai Design Custom
                        </a>
                    </div>

                    <!-- Layanan Pelanggan Card -->
                    <div class="bg-[#2E2E2E] rounded-2xl p-6 flex items-start space-x-4">
                        <div class="mt-1">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zM12 9v2m0 4h.01"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white mb-1 text-sm">Layanan Pelanggan</h3>
                            <a href="mailto:kedoya@cititex.com" class="block text-[13px] text-gray-400 hover:text-white transition mb-0.5">halo@tgmprint.com</a>
                            <a href="https://wa.me/6281280000581" class="block text-[13px] text-gray-400 hover:text-white transition">+62 812 8000 0581 (WhatsApp only)</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-[#333] pt-6 flex justify-center text-[11px] text-gray-500 font-medium tracking-wide">
                <p>&copy; 2019 - {{ date('Y') }} PT.Trigemilang Mandiri Textilindo.</p>
            </div>
        </div>
    </footer>
    
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '6281234567890') }}" target="_blank" class="fixed bottom-6 right-6 bg-[#25D366] hover:bg-[#1ebe5d] text-white rounded-full p-3.5 shadow-xl transition transform hover:-translate-y-1 z-50 flex items-center justify-center">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <script>
        function heroSlider() {
            return {
                activeSlide: 1,
                slides: [
                    { id: 1, image: '{{ asset('images/hero_cititex_1788880106778.jpg') }}', subtitle: 'TGM PRINT & APPAREL', title: 'LIVE YOUR LIFE<br>IN COLOR' },
                    { id: 2, image: '{{ asset('images/slide_2_1788880622939.jpg') }}', subtitle: 'CORPORATE MERCHANDISE', title: 'ELEVATE YOUR<br>BRAND IDENTITY' },
                    { id: 3, image: '{{ asset('images/slide_3_1788880649225.jpg') }}', subtitle: 'CUSTOM APPAREL', title: 'DESIGNED FOR<br>CREATIVE TEAMS' }
                ],
                interval: null,
                
                async init() {
                    try {
                        const response = await fetch(`https://erp.zarnizar.com/api_portal/get_settings`);
                        const result = await response.json();
                        
                        if (result.status === 'success' && result.data && result.data.carousel_images) {
                            let imagesRaw = result.data.carousel_images;
                            let imageUrls = [];
                            
                            if (typeof imagesRaw === 'string') {
                                imageUrls = JSON.parse(imagesRaw);
                            } else if (Array.isArray(imagesRaw)) {
                                imageUrls = imagesRaw;
                            }
                            
                            if (imageUrls.length > 0) {
                                this.slides = imageUrls.map((url, index) => {
                                    return { id: index + 1, image: url, subtitle: '', title: '' };
                                });
                                this.activeSlide = 1;
                            }
                        }
                    } catch (error) {
                        console.error('Error fetching settings:', error);
                    }
                    
                    this.interval = setInterval(() => this.next(), 6000);
                },
                
                next() { 
                    this.activeSlide = this.activeSlide === this.slides.length ? 1 : this.activeSlide + 1;
                },
                prev() { 
                    this.activeSlide = this.activeSlide === 1 ? this.slides.length : this.activeSlide - 1;
                }
            }
        }

        function orderTracker() {
            return {
                spkInput: '',
                loading: false,
                result: false,
                status: '',
                errorMessage: '',
                data: null,
                
                async track() {
                    if (!this.spkInput.trim()) return;
                    
                    this.loading = true;
                    this.result = false;
                    
                    try {
                        const response = await fetch(`https://erp.zarnizar.com/api_portal/track_order?spk=${encodeURIComponent(this.spkInput.trim())}`);
                        const result = await response.json();
                        
                        this.result = true;
                        this.status = result.status;
                        
                        if (result.status === 'success') {
                            this.data = result.data;
                        } else {
                            this.errorMessage = result.message || 'Terjadi kesalahan saat melacak pesanan.';
                        }
                    } catch (error) {
                        this.result = true;
                        this.status = 'error';
                        this.errorMessage = 'Gagal terhubung ke server. Silakan coba lagi.';
                    } finally {
                        this.loading = false;
                    }
                },

                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID').format(number);
                }
            }
        }

        function latestProducts() {
            return {
                products: [],
                loading: true,
                
                async fetchProducts() {
                    this.loading = true;
                    try {
                        const response = await fetch(`https://erp.zarnizar.com/api_katalog/list?limit=4`);
                        const result = await response.json();
                        
                        if (result.status === 'success' && result.data && result.data.products) {
                            this.products = result.data.products.slice(0, 4);
                        }
                    } catch (error) {
                        console.error('Error fetching latest products:', error);
                    } finally {
                        this.loading = false;
                    }
                },
                
                formatRupiah(number) {
                    return new Intl.NumberFormat('id-ID').format(number);
                }
            }
        }
        function navCategories() {
            return {
                categories: [],
                loading: true,
                async fetchCategories() {
                    try {
                        const response = await fetch('https://erp.zarnizar.com/api_portal/get_categories');
                        const result = await response.json();
                        if (result.status === 'success' && result.data) {
                            this.categories = result.data;
                        }
                    } catch (error) {
                        console.error('Error fetching categories:', error);
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>
