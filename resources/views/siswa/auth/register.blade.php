@extends('siswa.auth.layout')

@section('title', 'Daftar akun pembeli')

@section('content')
<form method="POST" action="{{ route('pembeli.register') }}" class="space-y-4">
    @csrf
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700">Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700">Password</label>
        <input type="password" name="password" required autocomplete="new-password" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
    </div>
    <div class="space-y-2">
        <label class="block text-sm font-medium text-slate-700">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500">
    </div>
    <div class="text-sm text-slate-600">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">Masuk</a>
    </div>
    <button type="submit" class="w-full rounded-lg bg-indigo-600 text-white py-2.5 font-semibold hover:bg-indigo-700 transition">Daftar</button>
</form>
@endsection
