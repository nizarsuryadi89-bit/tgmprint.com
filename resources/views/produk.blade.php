<x-public-layout>
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 py-10" 
             x-data="productDetail({{ $id }})" 
             x-init="fetchProduct()">
             
            <!-- Loading State -->
            <div x-show="loading" class="flex justify-center items-center py-20" x-cloak>
                <svg class="animate-spin h-10 w-10 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>

            <div x-show="!loading && product" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Image Gallery -->
                <div class="relative bg-gray-50 rounded-3xl p-8 border border-gray-100 flex items-center justify-center aspect-square md:aspect-auto md:min-h-[500px]">
                    <img :src="product?.image_url" :alt="product?.product_nama" class="w-full h-full object-contain mix-blend-multiply" x-on:error="$el.src = 'https://via.placeholder.com/600x600?text=No+Image'">
                </div>

                <!-- Product Info -->
                <div class="flex flex-col py-4">
                    <!-- Breadcrumbs -->
                    <nav class="text-sm text-gray-500 mb-4 flex items-center space-x-2">
                        <a href="/" class="hover:text-black">Beranda</a>
                        <span>/</span>
                        <a href="{{ route('katalog') }}" class="hover:text-black">Katalog</a>
                        <span>/</span>
                        <span class="text-gray-900 font-medium truncate" x-text="product?.kategori_nama || 'UMUM'"></span>
                    </nav>

                    <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight leading-tight mb-2" x-text="product?.product_nama"></h1>
                    
                    <div class="flex items-center space-x-4 mb-6 pb-6 border-b border-gray-100">
                        <span class="bg-black text-white text-xs font-bold px-3 py-1 rounded uppercase tracking-wider" x-text="product?.kategori_nama || 'UMUM'"></span>
                        <span class="text-sm text-gray-500" x-show="product?.terjual > 0"><span class="font-bold text-gray-900" x-text="product?.terjual"></span> Terjual</span>
                    </div>

                    <div class="mb-8">
                        <div class="text-sm text-gray-500 mb-1">Mulai Dari</div>
                        <div class="text-4xl font-black text-gray-900">
                            Rp <span x-text="formatRupiah(product?.min_price)"></span>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Deskripsi Singkat</h3>
                        <p class="text-gray-600 leading-relaxed text-sm md:text-base">
                            Kustomisasi produk ini sesuai dengan identitas brand Anda. Kami menggunakan mesin cetak dan material berkualitas terbaik untuk memastikan hasil cetak yang tahan lama dan warna yang akurat. Tidak ada minimum order!
                        </p>
                    </div>

                    <div class="mt-auto">
                        <a :href="'https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['contact_whatsapp'] ?? '6281234567890') }}?text=' + encodeURIComponent('Halo TGM Print, saya tertarik ingin memesan produk: ') + encodeURIComponent(product?.product_nama)" target="_blank" class="w-full bg-black hover:bg-gray-800 text-white font-bold text-lg py-4 px-8 rounded-xl transition-all flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl hover:-translate-y-1">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <span>Pesan Sekarang via WhatsApp</span>
                        </a>
                        <p class="text-center text-xs text-gray-500 mt-4">Tim Sales kami akan membantu proses desain dan pemesanan Anda.</p>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div x-show="!loading && !product" class="text-center py-20 text-gray-500" x-cloak>
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 mb-1">Produk tidak ditemukan</h3>
                <p>Mungkin produk ini sudah dihapus atau tautan tidak valid.</p>
                <a href="{{ route('katalog') }}" class="inline-block mt-4 text-blue-600 font-semibold hover:underline">Kembali ke Katalog</a>
            </div>
            
        </div>
        
        <script>
        function productDetail(id) {
            return {
                product: null,
                loading: true,
                
                async fetchProduct() {
                    this.loading = true;
                    try {
                        // Because API does not support fetching by ID directly yet,
                        // we fetch list and filter by ID on frontend
                        const response = await fetch(`https://erp.zarnizar.com/api_katalog/list?limit=1000`);
                        const result = await response.json();
                        
                        if (result.status === 'success' && result.data && result.data.products) {
                            this.product = result.data.products.find(p => p.product_id == id);
                        }
                    } catch (error) {
                        console.error('Error fetching product detail:', error);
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