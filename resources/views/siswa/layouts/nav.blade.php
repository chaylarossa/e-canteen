<div class="fixed top-0 left-0 right-0 bg-white z-40 shadow-sm border-b border-gray-100">
    <div class="max-w-md md:max-w-4xl lg:max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
        <!-- Logo -->
        <a href="{{ route('pembeli.dashboard') }}" class="flex-shrink-0 flex items-center gap-2 group">
            <div class="h-8 w-8 bg-indigo-500 text-white rounded-lg flex items-center justify-center font-bold text-xs group-hover:bg-indigo-600 transition-colors shadow-sm shadow-indigo-500/50">
                EC
            </div>
            <span class="text-slate-800 font-bold text-lg hidden md:block">SMKN 40</span>
        </a>
        
        <!-- Navigation Menu (Desktop) -->
        <nav class="hidden md:flex items-center gap-1 bg-gray-100 p-1 rounded-full border border-gray-200">
            <a href="{{ route('pembeli.dashboard') }}" class="px-4 py-1.5 rounded-full text-sm font-medium transition-all {{ request()->routeIs('pembeli.dashboard') ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-gray-200' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                Dashboard
            </a>
            <a href="{{ route('pembeli.stands.index') }}" class="px-4 py-1.5 rounded-full text-sm font-medium transition-all {{ request()->routeIs('pembeli.stands.*') ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-gray-200' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                Stand Kantin
            </a>
            <a href="{{ route('pembeli.orders.index') }}" class="px-4 py-1.5 rounded-full text-sm font-medium transition-all {{ request()->routeIs('pembeli.orders.*') ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-gray-200' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                Pesanan Saya
            </a>
            <a href="{{ route('pembeli.wallet.index') }}" class="px-4 py-1.5 rounded-full text-sm font-medium transition-all {{ request()->routeIs('pembeli.wallet.*') ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-gray-200' : 'text-slate-500 hover:text-slate-800 hover:bg-white/50' }}">
                K40 Pay
            </a>
        </nav>

        <!-- Right Side (Search + Profile) -->
        <div class="flex items-center gap-3">
            <!-- Search Bar (Mini) -->
            <form action="{{ route('pembeli.stands.index') }}" method="GET" class="relative hidden lg:block">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari..." 
                    class="w-40 bg-gray-100 text-slate-800 text-xs rounded-full pl-8 pr-4 py-2 focus:outline-none focus:ring-1 focus:ring-indigo-500 border border-gray-200 focus:border-indigo-500 transition-all placeholder-slate-400">
                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                    <svg class="h-3.5 w-3.5 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </form>

            <!-- Cart Icon -->
            <a href="{{ route('pembeli.cart.index') }}" class="relative group p-2 text-gray-500 hover:text-indigo-600 transition-colors">
                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-red-100 transform translate-x-1/4 -translate-y-1/4 bg-red-600 rounded-full">
                    {{ Auth::user()->carts->sum('qty') }}
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>

            <!-- Wallet Badge (Mobile) -->
            <a href="{{ route('pembeli.wallet.index') }}" class="md:hidden flex items-center gap-1 bg-gray-100 border border-gray-200 px-2 py-1.5 rounded-lg">
                 <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                </svg>
                <span class="text-xs font-bold text-slate-700">Rp {{ number_format(auth()->user()->balance ?? 0, 0, ',', '.') }}</span>
            </a>

            <!-- Grid/Menu Icon -->
            <div class="flex-shrink-0 relative group">
                <button class="p-2 text-slate-500 hover:bg-gray-100 hover:text-slate-800 rounded-full transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
                
                <!-- Dropdown Menu -->
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-100 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all transform origin-top-right z-50">
                    <div class="py-2">
                        <div class="px-4 py-2 border-b border-gray-100 mb-1">
                            <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        
                        <!-- Mobile Only Menu Links -->
                        <div class="md:hidden">
                            <a href="{{ route('pembeli.dashboard') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-gray-50 hover:text-slate-900">Dashboard</a>
                            <a href="{{ route('pembeli.stands.index') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-gray-50 hover:text-slate-900">Stand Kantin</a>
                            <a href="{{ route('pembeli.orders.index') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-gray-50 hover:text-slate-900">Pesanan Saya</a>
                            <a href="{{ route('pembeli.wallet.index') }}" class="block px-4 py-2 text-sm text-slate-600 hover:bg-gray-50 hover:text-slate-900">K40 Pay</a>
                            <div class="border-t border-gray-100 my-1"></div>
                        </div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50 hover:text-red-600">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>