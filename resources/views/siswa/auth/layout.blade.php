<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autentikasi Pembeli | E-Canteen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Pembeli Area</p>
            <h1 class="text-2xl font-semibold text-slate-900">E-Canteen System</h1>
            <p class="text-sm text-slate-600 mt-1">@yield('title')</p>
        </div>
        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-6">
            @if(session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 text-rose-800 px-4 py-3 text-sm">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>
