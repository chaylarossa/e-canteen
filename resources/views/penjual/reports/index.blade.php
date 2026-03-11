@extends('penjual.layouts.app')

@section('content')
@php
    $chartData = $chartData ?? ['labels' => [], 'sales' => [], 'orders' => []];
    $topMenus = $topMenus ?? [];
    $metrics = $metrics ?? [];
@endphp

<div class="flex flex-col gap-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Laporan Penjualan</h2>
            <p class="text-slate-500 text-sm">Ringkasan performa stand {{ $seller->stand->name ?? '' }}.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('penjual.reports.pdf', request()->only('from','to')) }}" class="px-3 py-2 rounded-xl border border-gray-200 text-slate-600 text-sm font-semibold bg-white hover:border-indigo-200">Export PDF</a>
            <a href="{{ route('penjual.reports.excel', request()->only('from','to')) }}" class="px-3 py-2 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-100 text-sm font-semibold">Export Excel</a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="text-xs font-semibold text-slate-500 mb-1 block">Dari</label>
                <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm px-3 py-2.5">
            </div>
            <div>
                <label class="text-xs font-semibold text-slate-500 mb-1 block">Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm px-3 py-2.5">
            </div>
            <div class="lg:col-span-2">
                <label class="text-xs font-semibold text-slate-500 mb-1 block">Cari pelanggan / menu</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pelanggan, menu, atau kode" class="w-full rounded-xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm px-3 py-2.5 pr-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.9 14.32a6.5 6.5 0 111.414-1.414l3.387 3.387a1 1 0 01-1.414 1.414l-3.387-3.387zM11.5 8.5a5 5 0 11-10 0 5 5 0 0110 0z" clip-rule="evenodd"/></svg>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <button class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow">Terapkan</button>
                <a href="{{ route('penjual.reports.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-slate-600 text-sm font-semibold bg-white hover:border-indigo-200">Reset</a>
            </div>
        </form>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zM9 5a1 1 0 012 0v5a1 1 0 01-.553.894l-2 1a1 1 0 11-.894-1.788L9 9.618V5z"/></svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Pendapatan Hari Ini</p>
                <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($metrics['pendapatan_hari_ini'] ?? 0,0,',','.') }}</h3>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3a1 1 0 011-1h4l2 3h6a1 1 0 011 1v2H3V3z"/><path d="M3 9h14v6a1 1 0 01-1 1H4a1 1 0 01-1-1V9z"/></svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Pendapatan Mingguan</p>
                <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($metrics['pendapatan_mingguan'] ?? 0,0,',','.') }}</h3>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-1-6a1 1 0 011-1h1.5a.5.5 0 000-1H10a2 2 0 100 4h1.5a.5.5 0 000-1H10a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Pendapatan Bulanan</p>
                <h3 class="text-2xl font-bold text-slate-900">Rp {{ number_format($metrics['pendapatan_bulanan'] ?? 0,0,',','.') }}</h3>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-4 flex items-center gap-4">
            <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-inner">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 011 1v9a3 3 0 01-3 3H6a3 3 0 01-3-3V4zm3 3a1 1 0 100 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
            </div>
            <div>
                <p class="text-sm text-slate-500">Total Pesanan</p>
                <h3 class="text-2xl font-bold text-slate-900">{{ $metrics['total_transaksi'] ?? 0 }}</h3>
            </div>
        </div>
    </div>

    <!-- Charts & Top menu -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-2xl shadow-sm p-4">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-semibold text-slate-900">Grafik Penjualan</h4>
                <span class="text-xs text-slate-500">Per hari</span>
            </div>
            <canvas id="salesChart" class="w-full h-72"></canvas>
        </div>
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-4">
            <div class="flex items-center justify-between mb-3">
                <h4 class="font-semibold text-slate-900">Menu Terlaris</h4>
                <span class="text-xs text-slate-500">Top 5</span>
            </div>
            <div class="space-y-3">
                @forelse($topMenus as $menu)
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $menu['name'] ?? $menu->name ?? '-' }}</p>
                            <p class="text-xs text-slate-500">Terjual {{ $menu['sold'] ?? $menu->sold ?? 0 }} pcs</p>
                        </div>
                        <span class="text-sm font-semibold text-emerald-700">Rp {{ number_format($menu['revenue'] ?? $menu->revenue ?? 0,0,',','.') }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Transactions table -->
    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">
        <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Laporan Transaksi</h3>
                <p class="text-xs text-slate-500">Detail transaksi berdasarkan filter.</p>
            </div>
            <div class="flex items-center gap-2">
                <input type="text" form="" placeholder="Cari di tabel" oninput="filterTable(this.value)" class="hidden md:block rounded-xl border-gray-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm px-3 py-2.5">
            </div>
        </div>

        <!-- Desktop table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full text-sm" id="report-table">
                <thead class="bg-gray-50 text-slate-600 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Menu</th>
                        <th class="px-4 py-3 text-center">Jumlah</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        @php $items = $order->items ?? $order->orderItems ?? []; @endphp
                        <tr>
                            <td class="px-4 py-3 text-slate-600">{{ $order->created_at?->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-slate-800 font-semibold">{{ $order->user->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ collect($items)->map(fn($i)=>$i->menu->name ?? $i->name ?? 'Menu')->join(', ') }}</td>
                            <td class="px-4 py-3 text-center text-slate-700">{{ count($items) }}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-900">Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ ucfirst($order->payment_status ?? '-') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile cards -->
        <div class="md:hidden divide-y divide-gray-100" id="report-cards">
            @forelse($orders as $order)
                @php $items = $order->items ?? $order->orderItems ?? []; @endphp
                <div class="p-4 bg-white">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="font-semibold text-slate-900">{{ $order->user->name ?? '-' }}</div>
                            <div class="text-xs text-slate-500">{{ $order->created_at?->format('d M Y') }}</div>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full border border-gray-200 text-slate-600">{{ ucfirst($order->payment_status ?? '-') }}</span>
                    </div>
                    <div class="text-sm text-slate-700 mt-2">{{ collect($items)->map(fn($i)=>$i->menu->name ?? $i->name ?? 'Menu')->join(', ') }}</div>
                    <div class="flex items-center justify-between mt-3 text-sm">
                        <span class="text-slate-500">{{ count($items) }} item</span>
                        <span class="font-semibold text-slate-900">Rp {{ number_format($order->total_price ?? 0,0,',','.') }}</span>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-slate-500">Belum ada data.</div>
            @endforelse
        </div>

        <div class="px-4 py-3 border-t border-gray-100">
            {{ $orders->withQueryString()->links() }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = @json($chartData);
    const ctx = document.getElementById('salesChart');
    if (ctx && chartData.labels.length) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: chartData.sales,
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79,70,229,0.08)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 3,
                    },
                    {
                        label: 'Jumlah Pesanan',
                        data: chartData.orders,
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14,165,233,0.1)',
                        tension: 0.4,
                        fill: false,
                        borderDash: [4,4],
                        pointRadius: 3,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true } },
                scales: {
                    y: { ticks: { callback: value => 'Rp ' + value.toLocaleString('id-ID') } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    function filterTable(query) {
        const rows = document.querySelectorAll('#report-table tbody tr');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query.toLowerCase()) ? '' : 'none';
        });
        const cards = document.querySelectorAll('#report-cards > div');
        cards.forEach(card => {
            const text = card.innerText.toLowerCase();
            card.style.display = text.includes(query.toLowerCase()) ? '' : 'none';
        });
    }
</script>
@endsection
