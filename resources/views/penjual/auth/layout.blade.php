<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autentikasi Penjual | E-Canteen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Penjual Area</p>
            <h1 class="text-2xl font-semibold text-white">E-Canteen Stand</h1>
            <p class="text-sm text-slate-300 mt-1">@yield('title')</p>
        </div>
        <div class="bg-slate-800 rounded-2xl shadow-2xl border border-slate-700 p-6 text-white">
            @if(session('status'))
                <div class="mb-4 rounded-lg bg-emerald-500/10 text-emerald-200 px-4 py-3 text-sm">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-rose-500/10 text-rose-100 px-4 py-3 text-sm">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>
