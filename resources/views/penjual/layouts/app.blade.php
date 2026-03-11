<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjual Dashboard | E-Canteen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        slate: {
                            850: '#1e293b', // Custom dark slate
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-2: #0ea5e9;
            --success: #22c55e;
            --danger: #ef4444;
            --info: #0ea5e9;
            --muted: #f8fafc;
        }
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-slate-800 min-h-screen">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-slate-900 border-b border-slate-800 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 relative">
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <span class="font-bold text-xl text-white tracking-wide">E-Canteen</span>
                </div>

                <!-- Desktop Menu (Centered) -->
                <div class="hidden md:flex absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 items-center gap-8">
                    <a href="{{ route('penjual.dashboard') }}" class="{{ request()->routeIs('penjual.dashboard') ? 'text-white font-semibold border-b-2 border-blue-500' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-slate-600' }} transition-all pb-1 text-sm">Dashboard</a>
                    <a href="{{ route('penjual.categories.index') }}" class="{{ request()->routeIs('penjual.categories.*') ? 'text-white font-semibold border-b-2 border-blue-500' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-slate-600' }} transition-all pb-1 text-sm">Kategori</a>
                    <a href="{{ route('penjual.menus.index') }}" class="{{ request()->routeIs('penjual.menus.*') ? 'text-white font-semibold border-b-2 border-blue-500' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-slate-600' }} transition-all pb-1 text-sm">Menu</a>
                    <a href="{{ route('penjual.orders.index') }}" class="{{ request()->routeIs('penjual.orders.*') ? 'text-white font-semibold border-b-2 border-blue-500' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-slate-600' }} transition-all pb-1 text-sm">Pesanan</a>
                    <a href="{{ route('penjual.users.index') }}" class="{{ request()->routeIs('penjual.users.*') ? 'text-white font-semibold border-b-2 border-blue-500' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-slate-600' }} transition-all pb-1 text-sm">Pengguna</a>
                    <a href="{{ route('penjual.reports.index') }}" class="{{ request()->routeIs('penjual.reports.*') ? 'text-white font-semibold border-b-2 border-blue-500' : 'text-slate-300 hover:text-white hover:border-b-2 hover:border-slate-600' }} transition-all pb-1 text-sm">Laporan</a>
                </div>

                <!-- User Profile -->
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <div class="text-sm font-medium text-white">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400">{{ auth()->user()->stand->name ?? 'Penjual' }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="border border-slate-700 hover:bg-red-600 hover:border-red-600 text-slate-300 hover:text-white p-2 rounded-full transition-all bg-slate-800 shadow-sm" title="Logout">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-24 pb-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <!-- Alerts -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
