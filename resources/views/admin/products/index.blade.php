<!DOCTYPE html>
<html>
<head>
    <title>Data Paket - Six Car Wash</title>
    <style>body{background:#09090b;color:#fff;font-family:sans-serif} a{color:#fff;text-decoration:none}</style>
</head>
<body class="bg-zinc-950 text-white p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Data Paket Cuci</h1>
            <div class="space-x-2">
                <a href="/admin/dashboard" class="bg-zinc-800 px-4 py-2 rounded-lg">Dashboard</a>
                <a href="{{ route('admin.products.create') }}" class="bg-red-600 px-4 py-2 rounded-lg font-bold">+ Tambah Paket</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-600 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full bg-zinc-900 rounded-xl overflow-hidden">
            <thead>
                <tr class="bg-zinc-800 text-left">
                    <th class="p-3">Nama</th>
                    <th class="p-3">Kategori</th>
                    <th class="p-3">Harga</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($products as $p)
                <tr class="border-t border-zinc-800">
                    <td class="p-3 font-bold">{{ $p->name }}<div class="text-xs text-zinc-400 font-normal">{{ $p->description }}</div></td>
                    <td class="p-3">{{ $p->category }}</td>
                    <td class="p-3">Rp {{ number_format($p->price,0,',','.') }}</td>
                    <td class="p-3 flex gap-2">
                        <a href="{{ route('admin.products.edit', $p->id) }}" class="bg-yellow-500 text-black px-3 py-1 rounded">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button class="bg-red-600 px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="p-6 text-center text-zinc-500">Belum ada paket, klik Tambah Paket dulu bro.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>