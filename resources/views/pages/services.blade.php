@extends('layouts.app')

@section('content')
<div class="bg-[#121212] min-h-screen p-6 md:p-10" style="background-color: #121212;">
    <h1 class="text-3xl font-black text-white uppercase text-center mb-10">PAKET <span class="text-red-600">CUCI</span></h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto items-stretch">

        {{-- CARD 1 - BASIC 35K --}}
        <div class="bg-[#1e1e1e] rounded-[24px] p-6 border border-zinc-800 flex flex-col h-full">
            <p class="text-zinc-500 text-[11px] tracking-widest">BASIC</p>
            <h2 class="text-4xl font-black text-white mt-2">35K</h2>
            <ul class="mt-6 space-y-3 text-sm text-zinc-400 flex-grow">
                <li>✓ Cuci Body</li>
                <li>✓ Lap Kaca Luar Dalam</li>
                <li>✓ Vakum Interior</li>
                <li>✓ Semir Ban</li>
            </ul>
            <a href="/booking?paket=basic&harga=35000" class="w-full bg-[#2a2a2a] border border-zinc-700 text-white font-bold py-3.5 rounded-full mt-auto text-center block hover:bg-[#333] transition">
                PILIH
            </a>
        </div>

        {{-- CARD 2 - SIX WASH 75K --}}
        <div class="bg-red-600 rounded-[24px] p-6 flex flex-col h-full">
            <h2 class="text-4xl font-black text-white">75K</h2>
            <p class="text-white font-black text-lg">SIX WASH</p>
            <ul class="mt-6 space-y-3 text-sm text-white/90 flex-grow">
                <li>✓ Cuci Bodi</li>
                <li>✓ Lap Kaca Luar Dalam</li>
                <li>✓ Vakum Interior</li>
                <li>✓ Foam Wash + Wax</li>
                <li>✓ Interior Detail</li>
                <li>✓ Gratis Parfum</li>
                <li>✓ Semir Ban</li>
            </ul>
            <a href="/booking?paket=sixwash&harga=75000" class="w-full bg-black text-white font-bold py-3.5 rounded-full mt-auto text-center block hover:bg-zinc-900 transition">
                BOOKING - 75K
            </a>
        </div>

        {{-- CARD 3 - PREMIUM 250K --}}
        <div class="bg-[#1e1e1e] rounded-[24px] p-6 border border-zinc-800 flex flex-col h-full">
            <p class="text-zinc-500 text-[11px] tracking-widest">PREMIUM</p>
            <h2 class="text-4xl font-black text-white mt-2">250K</h2>
            <ul class="mt-6 space-y-3 text-sm text-zinc-400 flex-grow">
                <li>✓ Cuci</li>
                <li>✓ Full Detailing</li>
                <li>✓ Poles Body</li>
                <li>✓ Coating 1 Bulan</li>
                <li>✓ Engine Bay</li>
            </ul>
            <a href="/booking?paket=premium&harga=250000" class="w-full bg-white text-black font-bold py-3.5 rounded-full mt-auto text-center block hover:bg-zinc-100 transition">
                PILIH
            </a>
        </div>

    </div>
</div>
@endsection