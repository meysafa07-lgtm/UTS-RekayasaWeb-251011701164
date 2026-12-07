<!DOCTYPE html>
<html>
<head>
    <title>Login Admin - Six Car Wash</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 flex items-center justify-center min-h-screen">
    <div class="bg-zinc-900 p-8 rounded-2xl w-full max-w-md border border-zinc-800">
        <h1 class="text-white text-2xl font-bold text-center">SIX <span class="text-red-600">CAR WASH</span></h1>
        <p class="text-zinc-400 text-center text-sm mt-1 mb-6">Login Admin</p>

        @if(session('error'))
            <div class="bg-red-600 text-white p-3 rounded mb-4 text-sm">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="text-zinc-300 text-sm">Email</label>
                <input type="email" name="email" value="admin@sixcarwash.com" class="w-full mt-1 p-3 rounded-lg bg-zinc-800 text-white border border-zinc-700" required>
            </div>
            <div>
                <label class="text-zinc-300 text-sm">Password</label>
                <input type="password" name="password" value="admin123" class="w-full mt-1 p-3 rounded-lg bg-zinc-800 text-white border border-zinc-700" required>
            </div>
            <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 rounded-lg">LOGIN</button>
        </form>
        <a href="/" class="block text-center text-zinc-500 text-sm mt-4">← Kembali ke Website</a>
    </div>
</body>
</html>