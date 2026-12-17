<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Kalla Beton</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-sm">
        <div class="text-center mb-6">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-600/30">
                <i class="fa-solid fa-gears text-2xl"></i>
            </div>
            <h1 class="mt-3 text-2xl font-bold text-white">Kalla<span class="text-blue-400">Beton</span></h1>
            <p class="text-sm text-slate-400">Warehouse Manajemen Sistem</p>
        </div>

        <form method="POST" action="/login" class="bg-white rounded-2xl p-6 shadow-xl space-y-4">
            @csrf
            <div>
                <h2 class="font-bold text-slate-900">Masuk ke akun Anda</h2>
                <p class="text-xs text-slate-500 mt-0.5">Admin gudang dan mekanik memakai halaman login yang sama.</p>
            </div>

            @if ($errors->any())
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username" autocapitalize="none"
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white">
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya di perangkat ini
            </label>
            <button type="submit" class="w-full py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition-colors">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
