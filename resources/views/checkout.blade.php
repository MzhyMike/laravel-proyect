@extends('layouts.tienda')

@section('content')
<main class="max-w-3xl mx-auto py-12 px-6">
    <h1 class="text-4xl font-black uppercase italic mb-8 border-b-4 border-red-600 inline-block">
        CHECKOUT SEGURO
    </h1>

    <div class="bg-zinc-900 border-2 border-white/20 p-8">
        <h2 class="text-2xl font-black uppercase mb-6 text-red-500">Total a Pagar: ${{ number_format($total, 2) }}</h2>
        
        <form action="{{ route('pagar') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <h3 class="font-bold text-gray-400 uppercase tracking-widest text-sm mb-4 border-b border-gray-700 pb-2">1. Dirección de Envío</h3>
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" placeholder="Dirección Completa" required class="col-span-2 bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                    <input type="text" placeholder="Ciudad" required class="bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                    <input type="text" placeholder="Código Postal" required class="bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                </div>
            </div>

            <div class="pt-4">
                <h3 class="font-bold text-gray-400 uppercase tracking-widest text-sm mb-4 border-b border-gray-700 pb-2">2. Método de Pago</h3>
                <div class="space-y-4">
                    <input type="text" placeholder="Nombre en la Tarjeta" required class="w-full bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                    <input type="text" placeholder="Número de Tarjeta (Simulada)" required maxlength="16" class="w-full bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                    <div class="grid grid-cols-2 gap-4">
                        <input type="text" placeholder="MM/YY" required class="bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                        <input type="text" placeholder="CVC" required maxlength="3" class="bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full mt-8 bg-red-600 hover:bg-white text-white hover:text-black transition duration-300 font-black uppercase text-xl py-4">
                CONFIRMAR PAGO
            </button>
        </form>
    </div>
</main>
@endsection