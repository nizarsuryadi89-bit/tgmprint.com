<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Artikel: ') }} <span class="text-indigo-600">{{ $article->title }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('articles.update', $article) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-6">
                            <x-input-label for="title" :value="__('Judul Artikel')" />
                            <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $article->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="image" :value="__('Gambar Sampul (Thumbnail)')" />
                            @if($article->image)
                                <div class="mb-2 mt-2">
                                    <p class="text-sm text-gray-500 mb-1">Gambar saat ini:</p>
                                    <img src="{{ asset('storage/' . $article->image) }}" class="h-32 rounded border shadow-sm">
                                </div>
                            @endif
                            <p class="text-sm text-gray-500 mb-2">Pilih file baru jika ingin mengganti gambar di atas.</p>
                            <input id="image" type="file" name="image" class="block w-full text-sm text-gray-500 mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" accept="image/*">
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="content" :value="__('Isi Artikel')" />
                            <p class="text-sm text-gray-500 mb-2">Anda bisa menggunakan format teks biasa, atau sisipkan tag HTML jika mengerti (opsional).</p>
                            <textarea id="content" name="content" rows="12" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>{{ old('content', $article->content) }}</textarea>
                            <x-input-error :messages="$errors->get('content')" class="mt-2" />
                        </div>

                        <div class="block mt-4 mb-8">
                            <label for="is_published" class="inline-flex items-center cursor-pointer">
                                <input id="is_published" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }}>
                                <span class="ms-2 text-gray-700 font-medium">{{ __('Langsung Tayangkan Artikel Ini') }}</span>
                            </label>
                            <p class="text-xs text-gray-500 mt-1 ml-6">Jika tidak dicentang, artikel akan disimpan sebagai Draft (tidak terlihat oleh publik).</p>
                        </div>

                        <div class="flex items-center justify-end border-t pt-6">
                            <a href="{{ route('articles.index') }}" class="text-gray-600 hover:text-gray-900 mr-4 font-medium">Batal</a>
                            <x-primary-button>
                                {{ __('Simpan Perubahan') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
