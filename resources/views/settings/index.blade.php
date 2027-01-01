<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Website') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if (session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('settings.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <!-- Logo & Visuals -->
                            <div class="md:col-span-2">
                                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Logo & Slide (Banner Atas)</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Logo Upload -->
                                    <div class="mb-4">
                                        <x-input-label for="logo" :value="__('Logo Website')" />
                                        @if(isset($settings['logo']) && $settings['logo'])
                                            <div class="mb-2 p-2 bg-gray-50 border rounded inline-block">
                                                <img src="{{ asset('storage/' . $settings['logo']) }}" alt="Logo" class="h-12 object-contain">
                                            </div>
                                        @endif
                                        <input id="logo" type="file" name="logo" class="block w-full text-sm text-gray-500 mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                                    </div>

                                    <!-- Slide 1 Upload -->
                                    <div class="mb-4">
                                        <x-input-label for="slide_1" :value="__('Gambar Slide 1')" />
                                        @if(isset($settings['slide_1']) && $settings['slide_1'])
                                            <div class="mb-2 border rounded overflow-hidden h-24 relative">
                                                <img src="{{ asset('storage/' . $settings['slide_1']) }}" alt="Slide 1" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                        <input id="slide_1" type="file" name="slide_1" class="block w-full text-sm text-gray-500 mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                                    </div>

                                    <!-- Slide 2 Upload -->
                                    <div class="mb-4">
                                        <x-input-label for="slide_2" :value="__('Gambar Slide 2')" />
                                        @if(isset($settings['slide_2']) && $settings['slide_2'])
                                            <div class="mb-2 border rounded overflow-hidden h-24 relative">
                                                <img src="{{ asset('storage/' . $settings['slide_2']) }}" alt="Slide 2" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                        <input id="slide_2" type="file" name="slide_2" class="block w-full text-sm text-gray-500 mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                                    </div>

                                    <!-- Slide 3 Upload -->
                                    <div class="mb-4">
                                        <x-input-label for="slide_3" :value="__('Gambar Slide 3')" />
                                        @if(isset($settings['slide_3']) && $settings['slide_3'])
                                            <div class="mb-2 border rounded overflow-hidden h-24 relative">
                                                <img src="{{ asset('storage/' . $settings['slide_3']) }}" alt="Slide 3" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                        <input id="slide_3" type="file" name="slide_3" class="block w-full text-sm text-gray-500 mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                                    </div>
                                </div>
                            </div>
                            <!-- Informasi Kontak -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Informasi Kontak</h3>
                                
                                <div class="mb-4">
                                    <x-input-label for="contact_email" :value="__('Alamat Email')" />
                                    <x-text-input id="contact_email" class="block mt-1 w-full" type="email" name="contact_email" :value="old('contact_email', $settings['contact_email'] ?? '')" />
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="contact_whatsapp" :value="__('Nomor WhatsApp (Contoh: 6281234567890)')" />
                                    <x-text-input id="contact_whatsapp" class="block mt-1 w-full" type="text" name="contact_whatsapp" :value="old('contact_whatsapp', $settings['contact_whatsapp'] ?? '')" />
                                </div>
                            </div>

                            <!-- Tentang Perusahaan -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Tentang Kami</h3>
                                
                                <div class="mb-4">
                                    <x-input-label for="about_text" :value="__('Deskripsi Perusahaan')" />
                                    <textarea id="about_text" name="about_text" rows="4" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('about_text', $settings['about_text'] ?? '') }}</textarea>
                                </div>
                            </div>

                            <!-- Alamat Cabang -->
                            <div class="md:col-span-2">
                                <h3 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">Alamat Cabang</h3>
                            </div>

                            <div>
                                <div class="mb-4">
                                    <x-input-label for="address_pusat" :value="__('Alamat TGM Pusat')" />
                                    <textarea id="address_pusat" name="address_pusat" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address_pusat', $settings['address_pusat'] ?? '') }}</textarea>
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="phone_pusat" :value="__('Telepon TGM Pusat')" />
                                    <x-text-input id="phone_pusat" class="block mt-1 w-full" type="text" name="phone_pusat" :value="old('phone_pusat', $settings['phone_pusat'] ?? '')" />
                                </div>
                            </div>

                            <div>
                                <div class="mb-4">
                                    <x-input-label for="address_merch" :value="__('Alamat TGM Merch')" />
                                    <textarea id="address_merch" name="address_merch" rows="3" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('address_merch', $settings['address_merch'] ?? '') }}</textarea>
                                </div>
                                <div class="mb-4">
                                    <x-input-label for="phone_merch" :value="__('Telepon TGM Merch')" />
                                    <x-text-input id="phone_merch" class="block mt-1 w-full" type="text" name="phone_merch" :value="old('phone_merch', $settings['phone_merch'] ?? '')" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8">
                            <x-primary-button>
                                {{ __('Simpan Pengaturan') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
