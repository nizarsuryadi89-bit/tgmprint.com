<x-public-layout>
        <!-- Hero Banner Section (Alpine Slider) -->
        <section id="beranda" class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 mt-6 mb-8">
            <div x-data="heroSlider()" class="relative w-full group">
                 
                <!-- Slides Container -->
                <div class="relative w-full aspect-[21/9] md:aspect-[2.5/1] lg:aspect-[3/1] bg-gray-100 rounded-xl md:rounded-2xl overflow-hidden shadow-md">
                    <template x-for="slide in slides" :key="slide.id">
                        <div x-show="activeSlide === slide.id" 
                             x-transition:enter="transition ease-out duration-700"
                             x-transition:enter-start="opacity-0 translate-x-12"
                             x-transition:enter-end="opacity-100 translate-x-0"
                             x-transition:leave="transition ease-in duration-500 absolute inset-0"
                             x-transition:leave-start="opacity-100 translate-x-0"
                             x-transition:leave-end="opacity-0 -translate-x-12"
                             class="absolute inset-0 w-full h-full bg-cover bg-center flex flex-col justify-center items-start px-8 md:px-16"
                             :style="`background-image: url('${slide.image}');`">
                            
                            <!-- Overlay shadow for text readability -->
                            <div class="absolute inset-0 bg-black/20"></div>
                            
                            <div class="relative z-10 max-w-2xl">
                                <h2 class="text-white text-lg md:text-3xl font-black tracking-wide mb-0 drop-shadow-md" x-text="slide.subtitle"></h2>
                                <h1 class="text-white text-5xl sm:text-6xl md:text-7xl lg:text-[6.5rem] font-black leading-[0.85] tracking-tighter uppercase drop-shadow-lg" x-html="slide.title"></h1>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Carousel Controls (Always visible, overlapping edges) -->
                <button @click="prev()" class="absolute top-1/2 -translate-y-1/2 -left-5 w-11 h-11 bg-white rounded-full shadow-[0_2px_8px_rgba(0,0,0,0.15)] flex items-center justify-center text-gray-800 transition z-20 hover:scale-105 border border-gray-100 hidden md:flex">
                    <svg class="w-5 h-5 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click="next()" class="absolute top-1/2 -translate-y-1/2 -right-5 w-11 h-11 bg-white rounded-full shadow-[0_2px_8px_rgba(0,0,0,0.15)] flex items-center justify-center text-gray-800 transition z-20 hover:scale-105 border border-gray-100 hidden md:flex">
                    <svg class="w-5 h-5 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path></svg>
                </button>
                
                <!-- Dots Indicators (Dashes) -->
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-2.5 z-20">
                    <template x-for="slide in slides" :key="slide.id">
                        <button @click="activeSlide = slide.id" 
                                :class="activeSlide === slide.id ? 'opacity-100' : 'opacity-40 hover:opacity-80'"
                                class="w-6 h-[5px] rounded-full bg-white transition-all duration-300 shadow-sm"></button>
                    </template>
                </div>
            </div>
        </section>

        </section>

        <!-- Order Tracking Widget -->
        <section class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 mb-12">
            <div x-data="orderTracker()" class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-4 md:mb-0 md:mr-8 flex-1 text-center md:text-left">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center justify-center md:justify-start">
                            <svg class="w-6 h-6 mr-2 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            Lacak Pesanan Anda
                        </h2>
                        <p class="text-gray-500 text-sm mt-1">Masukkan Nomor SPK untuk melihat status produksi dan pembayaran pesanan Anda secara real-time.</p>
                    </div>
                    
                    <div class="w-full md:w-auto flex flex-col sm:flex-row gap-3">
                        <div class="relative w-full md:w-72">
                            <input type="text" x-model="spkInput" @keydown.enter="track()" placeholder="Contoh: SPK-12345" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-gray-900 bg-gray-50 font-medium uppercase">
                        </div>
                        <button @click="track()" :disabled="loading" class="bg-black hover:bg-gray-800 text-white font-bold px-6 py-3 rounded-lg transition shadow-md whitespace-nowrap flex items-center justify-center min-w-[140px] disabled:opacity-70">
                            <span x-show="!loading">Lacak SPK</span>
                            <svg x-show="loading" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" x-cloak>
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tracking Result -->
                <div x-show="result" x-transition x-cloak class="mt-6 pt-6 border-t border-gray-100">
                    <!-- Success -->
                    <template x-if="status === 'success' && data">
                        <div>
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-900">SPK: <span x-text="data.no_spk"></span></h3>
                                    <div class="text-sm text-gray-500 mt-1">Pemesan: <span class="font-semibold text-gray-800" x-text="data.customer"></span></div>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-3 py-1.5 rounded-md text-xs font-bold tracking-wider" :class="data.progress >= 100 ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700'" x-text="data.status"></span>
                                    <span class="px-3 py-1.5 rounded-md text-xs font-bold tracking-wider" :class="data.order_info.status_bayar === 'Lunas' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'" x-text="data.order_info.status_bayar"></span>
                                </div>
                            </div>
                            
                            <div class="mb-8">
                                <div class="w-full bg-gray-100 rounded-full h-3 mb-2 overflow-hidden border border-gray-200">
                                    <div class="bg-yellow-400 h-3 rounded-full transition-all duration-1000 ease-out relative" :style="`width: ${data.progress}%`">
                                        <div class="absolute inset-0 bg-white/20 w-full h-full" style="background-image: linear-gradient(45deg,rgba(255,255,255,.15) 25%,transparent 25%,transparent 50%,rgba(255,255,255,.15) 50%,rgba(255,255,255,.15) 75%,transparent 75%,transparent); background-size: 1rem 1rem;"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <!-- History Timeline -->
                                <div>
                                    <h4 class="font-bold text-sm text-gray-900 mb-4 uppercase tracking-wider">Riwayat Produksi</h4>
                                    <div class="space-y-0 relative before:absolute before:inset-0 before:ml-1.5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-200 before:to-transparent">
                                        <template x-for="(history, index) in data.history" :key="index">
                                            <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active pb-6">
                                                <div class="flex items-center justify-center w-3 h-3 rounded-full border-2 border-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10" :class="index === 0 ? 'bg-blue-600 scale-125' : 'bg-gray-300'"></div>
                                                <div class="w-[calc(100%-2rem)] md:w-[calc(50%-1.5rem)] ml-4 md:ml-0 md:group-odd:text-right">
                                                    <div class="flex flex-col md:group-odd:items-end">
                                                        <span class="text-[11px] font-bold text-gray-400 mb-1" x-text="history.time"></span>
                                                        <span class="text-sm font-semibold text-gray-800" x-text="history.note"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Order Details -->
                                <div class="bg-gray-50 rounded-xl p-5 border border-gray-100 h-fit">
                                    <h4 class="font-bold text-sm text-gray-900 mb-4 uppercase tracking-wider">Rincian Tagihan</h4>
                                    <div class="space-y-2 mb-4 border-b border-gray-200 pb-4">
                                        <template x-for="(item, index) in data.items" :key="index">
                                            <div class="flex justify-between text-sm">
                                                <span class="text-gray-600"><span x-text="item.qty"></span>x <span x-text="item.nama_produk"></span></span>
                                                <span class="font-medium text-gray-900" x-text="'Rp ' + formatRupiah(item.subtotal)"></span>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Total Tagihan</span>
                                            <span class="font-bold text-gray-900" x-text="'Rp ' + formatRupiah(data.order_info.total_tagihan)"></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Sudah Dibayar</span>
                                            <span class="font-medium text-green-600" x-text="'Rp ' + formatRupiah(data.order_info.total_bayar)"></span>
                                        </div>
                                        <div class="flex justify-between pt-2 border-t border-gray-200 mt-2">
                                            <span class="font-bold text-gray-900">Sisa Pembayaran</span>
                                            <span class="font-bold text-red-600" x-text="'Rp ' + formatRupiah(data.order_info.sisa_bayar)"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Error -->
                    <template x-if="status === 'error'">
                        <div class="text-center py-6">
                            <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-100 mb-3">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Pencarian Gagal</h3>
                            <p class="text-gray-500" x-text="errorMessage"></p>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- Features / Badges Section -->
        <section class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-6 mb-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-4 lg:gap-12 px-4 lg:px-16 py-10">
                <!-- Feature 1 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0 mr-5 relative">
                        <div class="w-14 h-14 bg-gray-50 border border-gray-200 rounded-full flex items-center justify-center relative">
                            <svg class="w-7 h-7 text-gray-800" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M21 7.5l-3-1.5-3.5 1.5-2.5-2.5-2.5 2.5L6 6 3 7.5v4l1.5-1.5V21h15v-11l1.5 1.5v-4z"/>
                            </svg>
                            <div class="absolute -top-1 -left-1 w-2 h-2 rounded-full bg-yellow-400"></div>
                            <div class="absolute top-1 -right-2 w-1.5 h-1.5 rounded-full bg-yellow-400"></div>
                        </div>
                        <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-8 h-2 bg-yellow-400 rounded-full z-[-1]"></div>
                    </div>
                    <div>
                        <h3 class="font-bold text-[15px] text-gray-900 mb-1">Tidak ada pesanan minimum!</h3>
                        <p class="text-[14px] text-gray-500 leading-snug">Kustomisasi bahkan untuk satu barang saja.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0 mr-5 relative">
                        <div class="w-14 h-14 bg-gray-50 border border-gray-200 rounded-full flex items-center justify-center relative">
                            <svg class="w-7 h-7 text-gray-800" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19 6l-3-1.5-3.5 1.5-2.5-2.5-2.5 2.5L4 4.5 1 6v4l1.5-1.5V21h11v-3.5h-2L15.5 12 14 15h3v-6.5z"/>
                            </svg>
                            <svg class="w-6 h-6 text-yellow-400 absolute -right-2 top-1 drop-shadow-sm" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13 3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-[15px] text-gray-900 mb-1">Desain hari ini, cetak hari ini. <span class="font-bold">Siap</span></h3>
                        <p class="text-[14px] font-bold text-gray-900 leading-snug">hanya dalam satu hari.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0 mr-5 relative">
                        <div class="w-14 h-14 bg-gray-50 border border-gray-200 rounded-full flex items-center justify-center relative">
                            <svg class="w-7 h-7 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.809c0-.816-.312-1.597-.866-2.176l-3.32-3.486A2.25 2.25 0 0015.424 3H8.576a2.25 2.25 0 00-1.636.647L3.62 7.133A3.17 3.17 0 002.75 9.81V21m15.25 0H18m-15.25 0h1.86m0 0v-4.5c0-.828.672-1.5 1.5-1.5h3c.828 0 1.5.672 1.5 1.5v4.5m-4.5 0h4.5M3.75 10.5h16.5"></path>
                            </svg>
                            <svg class="w-5 h-5 text-yellow-400 absolute -bottom-1 -right-1 drop-shadow-sm" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 010-5 2.5 2.5 0 010 5z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h3 class="font-bold text-[15px] text-gray-900 mb-1">Lebih dari 90+ toko di seluruh</h3>
                        <p class="text-[14px] text-gray-500 leading-snug">Indonesia, <span class="font-normal text-gray-900">yang mudah dijangkau.</span></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- New Arrivals Section (Dynamic from API) -->
        <section id="produk" class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8 mb-12" x-data="latestProducts()" x-init="fetchProducts()">
            <div class="flex justify-between items-end mb-8">
                <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Koleksi Terbaru</h2>
                <a href="{{ route('katalog') }}" class="text-sm text-gray-500 hover:text-black font-semibold flex items-center transition underline underline-offset-4">
                    Lihat Semua
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <!-- Skeleton Loader -->
                <template x-if="loading">
                    <template x-for="i in 4">
                        <div class="animate-pulse">
                            <div class="bg-gray-100 aspect-[4/5] rounded-2xl mb-4"></div>
                            <div class="h-3 bg-gray-200 rounded w-1/3 mb-2"></div>
                            <div class="h-4 bg-gray-200 rounded w-3/4 mb-2"></div>
                            <div class="h-4 bg-gray-200 rounded w-1/2"></div>
                        </div>
                    </template>
                </template>

                <!-- Dynamic Products from API -->
                <template x-for="product in products" :key="product.product_id">
                    <a :href="'/produk/' + product.product_id" class="group cursor-pointer block" x-show="!loading" x-cloak>
                        <div class="relative bg-gray-50 aspect-[4/5] rounded-2xl overflow-hidden mb-4 p-4 lg:p-6 border border-gray-100 flex items-center justify-center">
                            <img :src="product.image_url" :alt="product.product_nama" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-700 ease-out" x-on:error="$el.src = 'https://via.placeholder.com/300x400?text=No+Image'">
                        </div>
                        <div>
                            <div class="text-[11px] font-bold tracking-wider uppercase text-gray-500 mb-1" x-text="product.kategori_nama || 'UMUM'"></div>
                            <h3 class="font-bold text-gray-900 text-[14px] mb-1 line-clamp-2 leading-snug" x-text="product.product_nama"></h3>
                            <div class="font-black text-gray-900 text-[15px]">
                                Rp <span x-text="formatRupiah(product.min_price)"></span>
                            </div>
                        </div>
                    </a>
                </template>
            </div>
        </section>

    </x-public-layout>