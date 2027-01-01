<x-public-layout>
        <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-10" 
             x-data="katalogData()" 
             x-init="fetchProducts()">
             
            <!-- Header Catalog -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-8 border-b border-gray-200 pb-4">
                <h1 class="text-3xl font-black tracking-tighter text-gray-900 mb-4 md:mb-0">KATALOG PRODUK</h1>
                
                <div class="flex items-center space-x-4 w-full md:w-auto">
                    <div class="relative w-full md:w-64">
                        <input type="text" x-model="searchQuery" @keyup.enter="fetchProducts()" placeholder="Cari produk..." class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-full text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <svg class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div x-show="loading" class="flex justify-center items-center py-20" x-cloak>
                <svg class="animate-spin h-10 w-10 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <!-- Products Grid -->
            <div x-show="!loading" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6" x-cloak>
                <template x-for="product in products" :key="product.product_id">
                    <a :href="'/produk/' + product.product_id" class="group cursor-pointer bg-white border border-gray-100 rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col block">
                        <div class="relative w-full aspect-square bg-gray-50 p-4">
                            <img :src="product.image_url" :alt="product.product_nama" class="w-full h-full object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-500" x-on:error="$el.src = 'https://via.placeholder.com/300x300?text=No+Image'">
                            
                            <div class="absolute top-3 left-3">
                                <span class="bg-black text-white text-[10px] font-bold px-2 py-1 rounded tracking-wider uppercase" x-text="product.kategori_nama || 'UMUM'"></span>
                            </div>
                        </div>
                        <div class="p-4 flex flex-col flex-grow">
                            <h3 class="font-bold text-gray-900 text-sm leading-snug mb-2 line-clamp-2" x-text="product.product_nama"></h3>
                            <div class="mt-auto">
                                <div class="text-[11px] text-gray-500 mb-1" x-show="product.terjual > 0">Terjual <span x-text="product.terjual"></span></div>
                                <div class="font-black text-gray-900 text-base">
                                    Rp <span x-text="formatRupiah(product.min_price)"></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            <!-- Empty State -->
            <div x-show="!loading && products.length === 0" class="text-center py-20 text-gray-500" x-cloak>
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Produk tidak ditemukan</h3>
                <p>Coba gunakan kata kunci pencarian yang lain.</p>
            </div>
            
        </div>
        
        <script>
        function katalogData() {
            return {
                products: [],
                loading: true,
                searchQuery: '{{ request()->get('q') }}',
                kategoriId: '{{ request()->get('kategori_id') }}',
                
                async fetchProducts() {
                    this.loading = true;
                    try {
                        let url = `https://erp.zarnizar.com/api_katalog/list?limit=100`;
                        if (this.searchQuery) url += `&q=${encodeURIComponent(this.searchQuery)}`;
                        if (this.kategoriId) url += `&kategori_id=${this.kategoriId}`;
                        
                        const response = await fetch(url);
                        const result = await response.json();
                        
                        if (result.status === 'success' && result.data && result.data.products) {
                            this.products = result.data.products;
                        }
                    } catch (error) {
                        console.error('Error fetching catalog:', error);
                    } finally {
                        this.loading = false;
                    }
                },
                
                formatRupiah(number) {
                    if (!number) return '0';
                    return new Intl.NumberFormat('id-ID').format(number);
                }
            }
        }
        </script>
    </x-public-layout>