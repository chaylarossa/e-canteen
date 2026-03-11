@extends('penjual.auth.layout')

@section('title', 'Masuk sebagai penjual')

@section('content')
<form method="POST" action="{{ route('penjual.login') }}" class="space-y-4">
    @csrf
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-200">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus class="w-full rounded-lg border-slate-600 bg-slate-900 text-white focus:border-indigo-400 focus:ring-indigo-400">
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-200">Password</label>
        <input type="password" name="password" required autocomplete="current-password" class="w-full rounded-lg border-slate-600 bg-slate-900 text-white focus:border-indigo-400 focus:ring-indigo-400">
    </div>
    <div class="flex items-center justify-between text-sm text-slate-300">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-900 text-indigo-400 focus:ring-indigo-400">
            Ingat saya
        </label>
        <span class="text-slate-500">Login khusus penjual</span>
    </div>
    <button type="submit" class="w-full rounded-lg bg-indigo-500 text-white py-2.5 font-semibold hover:bg-indigo-600 transition">Masuk</button>
</form>
@endsection
