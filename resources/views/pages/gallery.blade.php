@extends('layouts.app')

@section('content')
<div class="bg-[#121212] min-h-screen p-6 md:p-10" style="background-color: #121212;">
    <h1 class="text-3xl font-black text-white uppercase tracking-tight">GALERI <span class="text-red-600">HASIL</span></h1>
    <p class="text-zinc-500 text-sm mt-2 mb-8">Bukti nyata, bukan janji manis. Geser slider untuk lihat before/after</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- CARD 1 : Before1 + after2 --}}
        <div class="bg-[#1e1e1e] rounded-[24px] p-2 border border-zinc-800">
            <div class="relative h-64 overflow-hidden rounded-[18px] before-after-container cursor-ew-resize bg-zinc-900">
                <img src="{{ asset('images/gallery/after2.jpeg') }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 w-1/2 overflow-hidden before-img-wrap border-r-2 border-white">
                    <img src="{{ asset('images/gallery/Before1.jpeg') }}" class="w-full h-full object-cover max-w-none" style="width: 200%; height: 100%;">
                </div>
                <span class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10">BEFORE</span>
                <span class="absolute top-3 right-3 bg-green-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10">AFTER</span>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg z-10 pointer-events-none">↔</div>
                <input type="range" min="0" max="100" value="50" class="slider absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-20">
            </div>
            <div class="p-4">
                <h4 class="font-bold text-white text-[13px]">Mobilio - Basic Wash</h4>
                <div class="flex gap-2 mt-3">
                    <span class="bg-red-600 text-white text-[10px] px-2.5 py-1 rounded-full font-bold">35K</span>
                    <span class="bg-zinc-800 text-zinc-400 text-[10px] px-2.5 py-1 rounded-full">40 Menit</span>
                </div>
            </div>
        </div>

        {{-- CARD 2 : before3 + after4 --}}
        <div class="bg-[#1e1e1e] rounded-[24px] p-2 border border-zinc-800">
            <div class="relative h-64 overflow-hidden rounded-[18px] before-after-container cursor-ew-resize bg-zinc-900">
                <img src="{{ asset('images/gallery/after4.jpeg') }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 w-1/2 overflow-hidden before-img-wrap border-r-2 border-white">
                    <img src="{{ asset('images/gallery/before3.jpeg') }}" class="w-full h-full object-cover max-w-none" style="width: 200%; height: 100%;">
                </div>
                <span class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10">BEFORE</span>
                <span class="absolute top-3 right-3 bg-green-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10">AFTER</span>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg z-10 pointer-events-none">↔</div>
                <input type="range" min="0" max="100" value="50" class="slider absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-20">
            </div>
            <div class="p-4">
                <h4 class="font-bold text-white text-[13px]">BMW - Premium Wash</h4>
                <div class="flex gap-2 mt-3">
                    <span class="bg-red-600 text-white text-[10px] px-2.5 py-1 rounded-full font-bold">250K</span>
                    <span class="bg-zinc-800 text-zinc-400 text-[10px] px-2.5 py-1 rounded-full">3 Jam</span>
                </div>
            </div>
        </div>

        {{-- CARD 3 : before5 + after6 --}}
        <div class="bg-[#1e1e1e] rounded-[24px] p-2 border border-zinc-800">
            <div class="relative h-64 overflow-hidden rounded-[18px] before-after-container cursor-ew-resize bg-zinc-900">
                <img src="{{ asset('images/gallery/after6.jpeg') }}" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 w-1/2 overflow-hidden before-img-wrap border-r-2 border-white">
                    <img src="{{ asset('images/gallery/before5.jpeg') }}" class="w-full h-full object-cover max-w-none" style="width: 200%; height: 100%;">
                </div>
                <span class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10">BEFORE</span>
                <span class="absolute top-3 right-3 bg-green-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full z-10">AFTER</span>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg z-10 pointer-events-none">↔</div>
                <input type="range" min="0" max="100" value="50" class="slider absolute inset-0 w-full h-full opacity-0 cursor-ew-resize z-20">
            </div>
            <div class="p-4">
                <h4 class="font-bold text-white text-[13px]">Innova - SIX Wash</h4>
                <div class="flex gap-2 mt-3">
                    <span class="bg-red-600 text-white text-[10px] px-2.5 py-1 rounded-full font-bold">75K</span>
                    <span class="bg-zinc-800 text-zinc-400 text-[10px] px-2.5 py-1 rounded-full">60 Menit</span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.querySelectorAll('.before-after-container').forEach(container => {
    const slider = container.querySelector('.slider');
    const beforeWrap = container.querySelector('.before-img-wrap');
    slider.addEventListener('input', (e) => {
        beforeWrap.style.width = e.target.value + '%';
    });
});
</script>
@endsection