<!DOCTYPE html>
<html>
<head><title>Tambah Paket</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-zinc-950 text-white p-8">
    <div class="max-w-lg mx-auto bg-zinc-900 p-6 rounded-xl">
        <h1 class="text-xl font-bold mb-4">Tambah Paket Baru</h1>
        <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="name" placeholder="Nama Paket, contoh: Cuci Reguler" class="w-full p-3 bg-zinc-800 rounded" required>
            <select name="category" class="w-full p-3 bg-zinc-800 rounded">
                <option>Cuci Mobil</option><option>Cuci Motor</option><option>Detailing</option><option>Coating</option>
            </select>
            <input type="number" name="price" placeholder="Harga, contoh: 50000" class="w-full p-3 bg-zinc-800 rounded" required>
            <textarea name="description" placeholder="Deskripsi paket..." class="w-full p-3 bg-zinc-800 rounded"></textarea>
            <button class="w-full bg-red-600 py-3 rounded-lg font-bold">SIMPAN</button>
            <a href="{{ route('admin.products.index') }}" class="block text-center text-zinc-400 text-sm">Batal</a>
        </form>
    </div>
</body>
</html>