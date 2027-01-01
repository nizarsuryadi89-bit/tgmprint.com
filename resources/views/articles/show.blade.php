<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $article->title }} - TGM Print</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
        @endif
        
        <style>
            body { font-family: 'Inter', sans-serif; }
            .navy-bg { background-color: #0B1C3F; }
            .navy-text { color: #0B1C3F; }
            
            /* Basic typography for article content */
            .prose h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: #111827; }
            .prose h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.75rem; color: #1f2937; }
            .prose p { margin-bottom: 1.25rem; line-height: 1.75; color: #4b5563; }
            .prose ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.25rem; color: #4b5563; }
            .prose ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.25rem; color: #4b5563; }
            .prose a { color: #2563eb; text-decoration: underline; }
            .prose strong { font-weight: 600; color: #111827; }
        </style>
    </head>
    <body class="bg-gray-50 text-gray-800 antialiased selection:bg-blue-200 selection:text-blue-900 flex flex-col min-h-screen">
        
        <!-- Navbar Minimal -->
        <nav class="navy-bg text-white shadow-md">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center h-16">
                    <a href="{{ url('/#artikel') }}" class="flex items-center text-gray-300 hover:text-white transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        </nav>

        <main class="flex-grow py-12 px-4 sm:px-6">
            <article class="max-w-4xl mx-auto bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                @if($article->image)
                <div class="w-full h-[300px] md:h-[400px] overflow-hidden">
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                </div>
                @endif

                <div class="p-8 md:p-12">
                    <div class="flex items-center text-sm text-gray-500 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $article->created_at->translatedFormat('d F Y') }}
                    </div>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-8 leading-tight">
                        {{ $article->title }}
                    </h1>

                    <div class="prose max-w-none text-lg">
                        {!! nl2br(e($article->content)) !!}
                    </div>
                </div>
                
            </article>
        </main>

        <footer class="bg-white border-t border-gray-200 py-8 text-center text-gray-500 text-sm mt-auto">
            &copy; {{ date('Y') }} PT. TRIGEMILANG MANDIRI. All rights reserved.
        </footer>
    </body>
</html>
