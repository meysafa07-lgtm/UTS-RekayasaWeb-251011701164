<!DOCTYPE html>
<html>
<head><title>Edit Paket</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-zinc-950 text-white p-8">
    <div class="max-w-lg mx-auto bg-zinc-900 p-6 rounded-xl">
        <h1 class="text-xl font-bold mb-4">Edit Paket: {{ $product->name }}</h1>
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <input type="text" name="name" value="{{ $product->name }}" class="w-full p-3 bg-zinc-800 rounded" required>
            <select name="category" class="w-full p-3 bg-zinc-800 rounded">
                <option {{ $product->category == 'Cuci Mobil' ? 'selected' : '' }}>Cuci Mobil</option>
                <option {{ $product->category == 'Cuci Motor' ? 'selected' : '' }}>Cuci Motor</option>
                <option {{ $product->category == 'Detailing' ? 'selected' : '' }}>Detailing</option>
                <option {{ $product->category == 'Coating' ? 'selected' : '' }}>Coating</option>
            </select>
            <input type="number" name="price" value="{{ $product->price }}" class="w-full p-3 bg-zinc-800 rounded" required>
            <textarea name="description" class="w-full p-3 bg-zinc-800 rounded">{{ $product->description }}</textarea>
            <button class="w-full bg-yellow-500 text-black py-3 rounded-lg font-bold">UPDATE</button>
            <a href="{{ route('admin.products.index') }}" class="block text-center text-zinc-400 text-sm">Batal</a>
        </form>
    </div>
</body>
</html>