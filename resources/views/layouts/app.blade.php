<!DOCTYPE html>
<html>
<head>
    <title>SIXCARWASH - Premium Car Wash</title>
    <link rel="icon" href="/logo.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body{font-family:'Inter', sans-serif; background:#000; color:#fff}
       .bebas{font-family:'Bebas Neue', cursive}
       .logo-kecil{width:48px; height:48px; object-fit:contain; border-radius:9999px; border:1px solid #27272a}
       .logo-footer{width:64px; height:64px; object-fit:contain; border-radius:9999px; margin:0 auto 16px auto; display:block; opacity:0.8}
    </style>
</head>
<body class="bg-black text-white">
    <nav style="border-bottom:1px solid #27272a; padding:16px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; background:rgba(0,0,0,0.9); backdrop-filter:blur(10px); z-index:50">
        <a href="/" style="display:flex; align-items:center; gap:12px; text-decoration:none">
            <img src="/logo.png" class="logo-kecil" alt="logo">
            <span class="bebas" style="font-size:28px; letter-spacing:2px; color:white"><span style="color:#dc2626">SIX</span>CARWASH</span>
        </a>
        <div style="display:flex; gap:24px; font-weight:bold; font-size:13px; letter-spacing:1.5px; align-items:center">
            <a href="/" style="color:white; text-decoration:none">HOME</a>
            <a href="/services" style="color:white; text-decoration:none">SERVICES</a>
            <a href="/gallery" style="color:white; text-decoration:none">GALLERY</a>
            <a href="/about" style="color:white; text-decoration:none">ABOUT</a>
            <a href="/booking" style="background:#dc2626; padding:8px 20px; border-radius:9999px; color:white; text-decoration:none">BOOK NOW</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer style="border-top:1px solid #27272a; padding:40px; text-align:center; color:#71717a; margin-top:80px">
        <img src="/logo.png" class="logo-footer" alt="logo">
        <p class="bebas" style="font-size:20px; color:white; margin:0">SIXCARWASH © 2026 - KILAU SEMPURNA, SETIAP HARI</p>
        <p style="font-size:12px; margin-top:8px">Created by: MEISAFA NDRURU | NIM: 251011701164</p>
        <p style="font-size:10px; margin-top:4px; color:#52525b">Tugas Pemrograman Web - Universitas Pamulang</p>
        <div style="margin-top:16px">
            <a href="/admin" style="background:#18181b; border:1px solid #27272a; padding:8px 24px; border-radius:9999px; font-size:10px; letter-spacing:1.5px; font-weight:bold; color:#a1a1aa; text-decoration:none">LOGIN - MEISAFA NDRURU</a>
        </div>
    </footer>
</body>
</html>