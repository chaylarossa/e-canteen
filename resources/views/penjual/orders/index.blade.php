@extends('penjual.layouts.app')

@section('title', 'Semua Pesanan')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Semua Pesanan</h1>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-700">Order ID</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Menu</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Pembeli</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Qty</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Total</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Sesi</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Status</th>
                        <th class="px-6 py-3 font-semibold text-gray-700">Waktu Pesan</th>
                        <th class="px-6 py-3 font-semibold text-gray-700 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-900">#{{ $order->id }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">
                             <ul class="list-disc list-inside text-xs">
                                @foreach($order->items as $item)
                                    <li>{{ $item->menu->name ?? 'Unknown' }} (x{{ $item->quantity }})</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $order->user->name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $order->items->sum('quantity') }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                             <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ ucfirst(str_replace('_', ' ', $order->pickup_session ?? 'N/A')) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ match($order->order_status) {
                                    'selesai' => 'bg-green-100 text-green-800',
                                    'expired' => 'bg-red-100 text-red-800',
                                    'siap_diambil' => 'bg-blue-100 text-blue-800',
                                    'sedang_disiapkan' => 'bg-orange-100 text-orange-800',
                                    'menunggu' => 'bg-yellow-100 text-yellow-800',
                                    default => 'bg-gray-100 text-gray-800'
                                } }}">
                                {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-xs">
                            {{ $order->created_at->format('d M H:i') }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                @if($order->order_status == 'menunggu')
                                    <form action="{{ route('penjual.orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="sedang_disiapkan">
                                        <button type="submit" class="bg-indigo-600 text-white hover:bg-indigo-700 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors shadow-sm">
                                            Proses
                                        </button>
                                    </form>
                                    <form action="{{ route('penjual.orders.updateStatus', $order->id) }}" method="POST" onsubmit="return confirm('Tolak pesanan ini?');">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="expired">
                                        <button type="submit" class="bg-white text-red-600 hover:bg-red-50 border border-red-200 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                                            Tolak
                                        </button>
                                    </form>
                                @elseif($order->order_status == 'sedang_disiapkan')
                                    <form action="{{ route('penjual.orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="siap_diambil">
                                        <button type="submit" class="bg-blue-600 text-white hover:bg-blue-700 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors shadow-sm">
                                            Siap
                                        </button>
                                    </form>
                                @elseif($order->order_status == 'siap_diambil')
                                    <form action="{{ route('penjual.orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="bg-green-600 text-white hover:bg-green-700 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors shadow-sm">
                                            Selesai
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            Tidak ada pesanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
