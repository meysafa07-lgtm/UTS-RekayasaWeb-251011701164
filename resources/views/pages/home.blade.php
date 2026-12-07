@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto p-6 md:p-10 overflow-hidden">
    <div class="grid md:grid-cols-2 gap-10 items-center min-h-[80vh]">
        <!-- KIRI -->
        <div class="z-10">
            <div class="inline-block bg-red-600 text-[10px] tracking-[0.3em] px-4 py-1 rounded-full font-bold">BUKA SETIAP HARI</div>
            <h1 class="bebas text-7xl md:text-8xl leading-[0.9] mt-6">
                CUCIAN<br>
                <span class="text-red-600">PREMIUM</span><br>
                BUKAN<br>
                BIASA.
            </h1>
            <p class="text-zinc-400 mt-6 max-w-md">Beberapa langkah pencucian detail, dari pre-wash sampai finishing. Kami tidak hanya mencuci, kami merawat mobil kesayangan anda.</p>

            <div class="flex gap-4 mt-8">
                <a href="/booking" class="bg-white text-black px-8 py-3 rounded-full font-bold hover:bg-red-600 hover:text-white transition">BOOKING SEKARANG →</a>
                <a href="/services" class="border border-zinc-700 px-8 py-3 rounded-full font-bold hover:bg-zinc-900 transition">LIHAT HARGA</a>
            </div>
        </div>

        <!-- KANAN - FOTO MOBIL GANTI PER DETIK -->
        <div class="relative">
            <div class="bg-zinc-900 rounded-[2.5rem] border border-zinc-800 p-3 overflow-hidden">
                <div class="relative h-[400px] md:h-[480px] rounded-[2rem] overflow-hidden bg-black">
                    <img id="heroSlide" src="{{ asset('images/mobil.jpeg') }}" alt="SIXCARWASH" class="w-full h-full object-cover transition-all duration-700 ease-in-out">

                    <!-- Dots kecil di atas gambar -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                        <span class="dot h-1 rounded-full bg-white w-6 transition-all duration-300"></span>
                        <span class="dot h-1 rounded-full bg-white/40 w-3 transition-all duration-300"></span>
                        <span class="dot h-1 rounded-full bg-white/40 w-3 transition-all duration-300"></span>
                        <span class="dot h-1 rounded-full bg-white/40 w-3 transition-all duration-300"></span>
                    </div>
                </div>

                <div class="bg-black/90 backdrop-blur p-4 rounded-2xl border border-zinc-800 flex justify-between items-center mt-3">
                    <div>
                        <p class="text-[10px] text-zinc-500 tracking-widest">TERFAVORIT</p>
                        <p class="font-bold">SIXcarwash - Bersih Kinclong</p>
                    </div>
                    <p class="bebas text-3xl text-red-600">Harga Terjangkau</p>
                </div>
            </div>
            <!-- Glow merah -->
            <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[90%] h-[90%] bg-red-600/30 blur-[120px] rounded-full"></div>
        </div>
    </div>
</div>

<script>
    const images = [
        "{{ asset('images/mobil.jpeg') }}",
        "{{ asset('images/mobil2.jpeg') }}",
        "{{ asset('images/mobil3.jpeg') }}",
        "{{ asset('images/mobil4.jpeg') }}"
    ];

    let current = 0;
    const slide = document.getElementById('heroSlide');
    const dots = document.querySelectorAll('.dot');

    function updateDots() {
        dots.forEach((dot, i) => {
            if (i === current) {
                dot.className = 'dot h-1 rounded-full bg-white w-6 transition-all duration-300';
            } else {
                dot.className = 'dot h-1 rounded-full bg-white/40 w-3 transition-all duration-300';
            }
        });
    }

    setInterval(() => {
        slide.style.opacity = '0';
        slide.style.transform = 'scale(1.08)';

        setTimeout(() => {
            current = (current + 1) % images.length;
            slide.src = images[current];
            slide.style.opacity = '1';
            slide.style.transform = 'scale(1)';
            updateDots();
        }, 350);
    }, 1000); // 1000 = 1 DETIK | ganti jadi 2500 kalo mau 2.5 detik
</script>
@endsection