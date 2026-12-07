<h1 style="font-family:sans-serif">Dashboard Admin Six Car Wash</h1>
<p>Selamat datang, {{ auth()->user()->name }}</p>
<p><a href="{{ route('admin.products.index') }}" style="background:red;color:white;padding:10px 15px;border-radius:8px;text-decoration:none">Kelola Paket Cuci →</a></p>
<br>
<form action="/logout" method="POST">@csrf<button>Logout</button></form>