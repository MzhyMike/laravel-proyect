@extends('layouts.tienda')

@section('content')

    <div class="relative w-full h-[calc(100vh-76px)] overflow-hidden group">
        
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1547447134-cd3f5c716030?q=80&w=1600" 
                class="w-full h-full object-cover grayscale contrast-125 brightness-50 transition-transform duration-[3s] group-hover:scale-105" 
                alt="Thrasher Style Background">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-transparent to-black/90"></div>
        </div>
        
        <div class="relative z-10 px-8 md:px-16 pt-16">
            <span class="bg-red-600 text-white text-[19px] font-black px-2 py-0.5 uppercase tracking-widest mb-6 inline-block">
                SINCE. 2006
            </span>
            <h1 class="text-white text-[12vw] md:text-[18vw] font-black italic tracking-tighter leading-[0.75] uppercase drop-shadow-[8px_8px_0_rgba(220,38,38,1)]">
                SK8<br>LIFE
            </h1>
        </div>

        <div class="absolute inset-x-0 bottom-0 p-8 md:p-16 flex flex-col md:flex-row justify-between items-end gap-10">
            
            <div class="rotate-[-1deg] max-w-2xl">
                <h2 class="text-white text-4xl md:text-7xl font-black uppercase leading-none bg-black inline-block px-4 py-2 border-l-[10px] border-red-600 shadow-2xl">
                    Magazine<br> 
                </h2>
                <p class="text-red-600 text-xl font-black uppercase tracking-widest mt-2 ml-4">
                    The time is limit
                </p>
            </div>

            <div class="group/btn flex flex-col items-end">
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.3em] mb-2">Ultimo try</p>
                <a href="/blog/tu-ultimo-post" class="relative">
                <span class="text-white text-6xl md:text-8xl font-black uppercase italic leading-none tracking-tighter hover:text-red-600 transition-colors duration-300">
                CLICK<br>HERE
            </span>
            <div class="h-4 bg-red-600 w-full mt-2 group-hover/btn:w-1/2 transition-all duration-500 ml-auto"></div>
            </a>
            </div>

        </div>

        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 text-white/30 animate-bounce">
            <span class="text-[10px] font-bold uppercase tracking-[0.3em]">Scroll</span>
        </div>

    </div>
@endsection