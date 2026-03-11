<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | E-Canteen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Login</p>
            <h1 class="text-2xl font-semibold text-slate-900">E-Canteen System</h1>
            <p class="text-sm text-slate-600 mt-1">Gunakan email & password sesuai role (siswa atau penjual)</p>
        </div>
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-6">
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 text-rose-800 px-4 py-3 text-sm">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" required autocomplete="current-password" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Ingat saya
                    </label>
                    <a href="{{ route('pembeli.register') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Daftar akun</a>
                </div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 text-white py-2.5 font-semibold hover:bg-indigo-700 transition">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>
