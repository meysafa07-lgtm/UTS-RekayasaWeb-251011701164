@extends('layouts.app')
@section('content')
<div class="max-w-3xl mx-auto p-6 md:p-10 relative">
    <img src="{{ asset('logoo.jpg') }}" class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] object-contain opacity-[0.03] pointer-events-none -z-10">

    <h1 class="bebas text-6xl text-center">BOOKING <span class="text-red-600">CUCI</span></h1>
    <p class="text-center text-zinc-500 mt-2">Silakan isi formulir di bawah ini</p>

    <form id="bookingForm" class="bg-zinc-900 p-8 rounded-[2rem] border border-zinc-800 mt-8 space-y-4 relative overflow-hidden">
        <img src="{{ asset('fotomerah.png') }}" style="mix-blend-mode: soft-light;" class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 object-contain opacity-20 pointer-events-none">
        <div class="relative z-10 space-y-4">

            <div>
                <label class="text-xs tracking-widest text-zinc-500 font-bold">NAMA LENGKAP</label>
                <input id="nama" type="text" placeholder="Contoh: Budi Santoso" required class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 focus:border-red-600 outline-none text-white placeholder:text-zinc-500">
            </div>

            <div>
                <label class="text-xs tracking-widest text-zinc-500 font-bold">NOMOR WHATSAPP</label>
                <input id="wa" type="text" placeholder="Contoh: 081234567890" required class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 focus:border-red-600 outline-none text-white placeholder:text-zinc-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs tracking-widest text-zinc-500 font-bold">JENIS KENDARAAN</label>
                    <select id="mobil" class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 text-white focus:border-red-600 outline-none">
                        <option>BMW M Series</option><option>Camry Sport</option><option>Civic Sport</option><option>City Hatchback RS</option><option>Vios GR Sport</option><option>Mercedes AMG</option><option>Innova</option><option>Fortuner</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs tracking-widest text-zinc-500 font-bold">PAKET LAYANAN</label>
                    <select id="paket" onchange="updatePaketDetail()" class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 text-white focus:border-red-600 outline-none font-bold">
                        <option value="basic">Basic Wash - Rp 35.000</option>
                        <option value="six">SIX Wash - Rp 75.000</option>
                        <option value="premium">Premium Wash - Rp 250.000</option>
                    </select>
                </div>
            </div>

            <div id="paketDetail" class="bg-black border border-zinc-800 rounded-2xl p-5 text-sm"></div>

            <div>
                <label class="text-xs tracking-widest text-zinc-500 font-bold">NOMOR PLAT KENDARAAN</label>
                <input id="plat" type="text" placeholder="Contoh: B 1234 XYZ" required class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 focus:border-red-600 outline-none text-white font-bold tracking-widest uppercase placeholder:text-zinc-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs tracking-widest text-zinc-500 font-bold">TANGGAL KEDATANGAN</label>
                    <input id="tanggal" type="date" required class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 text-white focus:border-red-600 outline-none">
                </div>
                <div>
                    <label class="text-xs tracking-widest text-zinc-500 font-bold">JAM KEDATANGAN</label>
                    <select id="jam" required class="w-full mt-1 bg-black border border-zinc-800 rounded-full px-5 py-3 text-white focus:border-red-600 outline-none">
                        <option value="">Pilih Jam</option><option>08:00</option><option>09:00</option><option>10:00</option><option>11:00</option><option>13:00</option><option>14:00</option><option>15:00</option><option>16:00</option><option>17:00</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-red-600 py-4 rounded-full font-bold tracking-widest mt-4 hover:bg-white hover:text-black transition">KONFIRMASI BOOKING</button>
        </div>
    </form>
</div>

<script>
const paketInfo = {
    basic: { title: "Basic 35K", color: "text-zinc-400", fitur: ["Cuci Body", "Lap Kaca Luar Dalam", "Vakum Interior", "Semir Ban"] },
    six: { title: "SIX Wash 75K - BEST SELLER", color: "text-red-500", fitur: ["Cuci Bodi", "Lap Kaca Luar Dalam", "Vakum Interior", "Foam Wash + Wax", "Interior Detail", "Gratis Parfum", "Semir Ban"] },
    premium: { title: "Premium 250K", color: "text-yellow-500", fitur: ["Cuci", "Full Detailing", "Poles Body", "Coating 1 Bulan", "Engine Bay"] }
};

function updatePaketDetail(){
    let val = document.getElementById('paket').value;
    let data = paketInfo[val];
    let html = `<p class="font-bold tracking-widest text-xs mb-3 ${data.color}">KETERANGAN: ${data.title}</p><ul class="space-y-2 text-zinc-300 text-[13px]">`;
    data.fitur.forEach(f => { html += `<li>✅ ${f}</li>`; });
    html += `</ul>`;
    document.getElementById('paketDetail').innerHTML = html;
}

// ===== INI FITUR AUTO-SELECT BRO =====
function getPaketFromUrl(){
    const params = new URLSearchParams(window.location.search);
    let p = params.get('paket');
    if(!p) return;
    p = p.toLowerCase();
    // Biar support link lama 35K, 75K, 250K juga
    if(p.includes('35') || p === 'basic') document.getElementById('paket').value = 'basic';
    else if(p.includes('75') || p === 'six') document.getElementById('paket').value = 'six';
    else if(p.includes('250') || p === 'premium') document.getElementById('paket').value = 'premium';
}

getPaketFromUrl();
updatePaketDetail();

document.getElementById('bookingForm').addEventListener('submit', function(e){
    e.preventDefault();
    let nama = document.getElementById('nama').value;
    let wa = document.getElementById('wa').value;
    let mobil = document.getElementById('mobil').value;
    let paketText = document.getElementById('paket').options[document.getElementById('paket').selectedIndex].text;
    let plat = document.getElementById('plat').value.toUpperCase();
    let tanggal = document.getElementById('tanggal').value;
    let jam = document.getElementById('jam').value;
    let pesanText = `Halo SIXCARWASH!\n\nBooking:\nNama: ${nama}\nWA: ${wa}\nMobil: ${mobil}\nPlat: ${plat}\nPaket: ${paketText}\nTanggal: ${tanggal}\nJam: ${jam}`;
    window.open(`https://api.whatsapp.com/send?phone=6285122501753&text=${encodeURIComponent(pesanText)}`, '_blank');
});
document.getElementById('plat').addEventListener('input', function(){ this.value = this.value.toUpperCase(); });
</script>
@endsection