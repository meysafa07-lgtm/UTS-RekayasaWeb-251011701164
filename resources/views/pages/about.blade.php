@extends('layouts.app')
@section('content')

<style>
.about-bg {
    position: relative;
    min-height: 100vh;
    width: 100%;
  }
  /* FOTO KAMPUS 60% - GUE BENERIN Z-INDEX NYA */
.about-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: url('/images/kampus.jpg'); /* cek file lu ada di public/images ya */
    background-size: cover;
    background-position: center;
    opacity: 0.6;
    z-index: 0;
  }
  /* LAYER HITAM 40% AJA BIAR FOTO TETEP TAJAM 60% */
.about-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.40); /* TADI LU 0.55 KE-GELAPAN, GUE TURUNIN JADI 0.40 BIAR TAJAM */
    z-index: 1;
  }
  /* KONTEN HARUS DI ATAS FOTO */
.about-content {
    position: relative;
    z-index: 2;
  }
 .bebas { font-family: 'Anton', sans-serif; letter-spacing: 0.02em; }
</style>

<div class="about-bg bg-black">
  <div class="about-content max-w-7xl mx-auto p-6 md:p-10">
      <div class="grid md:grid-cols-2 gap-10 items-start">
          <!-- KIRI -->
          <div>
              <div class="inline-block bg-red-600 text-white text-[10px] tracking-[0.3em] px-4 py-1 rounded-full font-bold">ABOUT US</div>
              <h1 class="bebas text-7xl leading-[0.9] mt-6 text-white">
                  KAMI BUKAN<br>
                  <span class="text-red-600">CUCI BIASA</span>
              </h1>
              <p class="text-zinc-300 mt-6">
                  SIXCARWASH lahir dari keresahan liat cuci mobil asal-asalan. Baret, sabun murahan, lap kotor.
                  Kita bikin beberapa langkah standar: Pre-wash, Foam, Detail Brush, Wheel Clean, Dry, Finishing.
              </p>

              <div class="mt-8 space-y-4">
                  <div class="flex gap-4 bg-zinc-900/90 border border-zinc-800 p-4 rounded-2xl backdrop-blur">
                      <div class="bg-red-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-white">1</div>
                      <div>
                          <p class="font-bold text-white">Jam Buka</p>
                          <p class="text-zinc-400 text-sm">Setiap Hari</p>
                      </div>
                  </div>
                  <div class="flex gap-4 bg-zinc-900/90 border border-zinc-800 p-4 rounded-2xl backdrop-blur">
                      <div class="bg-white text-black w-10 h-10 rounded-full flex items-center justify-center font-bold">2</div>
                      <div>
                          <p class="font-bold text-white">Alamat</p>
                          <p class="text-zinc-400 text-sm">Jl. Pajajaran No.36, Pamulang Bar., Kec. Pamulang, Kota Tangerang Selatan, Banten 15417</p>
                      </div>
                  </div>
                  <div class="flex gap-4 bg-zinc-900/90 border border-zinc-800 p-4 rounded-2xl backdrop-blur">
                      <div class="bg-zinc-800 w-10 h-10 rounded-full flex items-center justify-center font-bold text-white">3</div>
                      <div>
                          <p class="font-bold text-white">Kontak WA</p>
                          <p class="text-zinc-400 text-sm">0851-2250-1753 (Admin SIX)</p>
                      </div>
                  </div>
              </div>
          </div>

          <!-- KANAN - PETA -->
          <div class="bg-zinc-900 rounded-[2rem] border border-zinc-800 p-3">
              <div class="rounded-[1.5rem] overflow-hidden">
                  <iframe
                      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.456!2d106.733!3d-6.343!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ec123456789%3A0xabcdef!2sSix%20Carwash%20Pamulang!5e0!3m2!1sid!2sid!4v1"
                      width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy">
                  </iframe>
              </div>
              <div class="p-5">
                  <p class="bebas text-2xl text-white">LOKASI <span class="text-red-600">STRATEGIS</span></p>
                  <p class="text-zinc-400 text-sm mt-1">Jl. Pajajaran No.36, Pamulang - Six Carwash Pamulang</p>
                  <a href="https://maps.app.goo.gl/nD2U28MuPYZe3gKK8" target="_blank" class="inline-block mt-3 text-red-500 font-bold text-sm hover:text-red-400">BUKA DI GOOGLE MAPS →</a>
              </div>
          </div>
      </div>
  </div>
</div>
@endsection