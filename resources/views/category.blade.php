<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category }} - Core Magazine</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0a0a0a] text-white font-serif">

    <nav class="sticky top-0 z-50 bg-black/90 border-b-4 border-red-600 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-black italic tracking-tighter uppercase">PHP CORE</a>
            <span class="text-red-600 font-black uppercase tracking-widest text-xs">{{ $category }}</span>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto py-12 px-6">
        <h1 class="text-6xl md:text-8xl font-black uppercase italic mb-12 border-b-8 border-white inline-block">
            ARCHIVOS: {{ $category }}
        </h1>

        <div class="grid grid-cols-1 gap-12">
            @foreach($posts as $post)
            <article class="group flex flex-col md:flex-row gap-8 items-center border-b border-white/10 pb-12">
                <div class="w-full md:w-1/3 aspect-video bg-gray-800 overflow-hidden border-2 border-white/20 group-hover:border-red-600 transition">
                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=500" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-500">
                </div>
                <div class="w-full md:w-2/3">
                    <h2 class="text-4xl font-black uppercase italic leading-none mb-4 group-hover:text-red-500 transition">
                        <a href="/blog/{{ $post['slug'] }}">{{ $post['title'] }}</a>
                    </h2>
                    <p class="text-gray-400 text-lg mb-6 leading-tight">{{ $post['excerpt'] }}</p>
                    <a href="/blog/{{ $post['slug'] }}" class="inline-block bg-white text-black px-6 py-2 font-black uppercase italic hover:bg-red-600 hover:text-white transition">
                        Leer Artículo →
                    </a>
                </div>
            </article>
            @endforeach
        </div>
    </main>

</body>
</html>