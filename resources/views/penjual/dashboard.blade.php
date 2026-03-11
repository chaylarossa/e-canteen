@extends('penjual.layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Pendapatan Bulan -->
    <div class="bg-white rounded-none border border-gray-200 border-l-[5px] border-l-red-600 shadow-sm p-4 h-full">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 rounded-full bg-red-600 flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">
                Rp
            </div>
            <div>
                <div class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-1">PENDAPATAN BULAN</div>
                <h3 class="text-xl font-bold text-gray-800">Rp. {{ number_format($pendapatan_bulan, 0, ',', '.') }} ,-</h3>
            </div>
        </div>
    </div>

    <!-- Order Dalam Proses -->
    <div class="bg-white rounded-none border border-gray-200 border-l-[5px] border-l-blue-600 shadow-sm p-4 h-full relative">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">
                ⬇
            </div>
            <div class="flex-grow">
                <div class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-1">ORDER DALAM PROSES</div>
                <h3 class="text-xl font-bold text-gray-800">{{ $order_proses }}</h3>
                <a href="{{ route('penjual.orders.index') }}" class="absolute bottom-2 right-2 text-[10px] text-gray-400 hover:text-gray-600 font-medium no-underline hover:underline">(LIHAT DATA)</a>
            </div>
        </div>
    </div>

    <!-- Order Selesai -->
    <div class="bg-white rounded-none border border-gray-200 border-l-[5px] border-l-green-600 shadow-sm p-4 h-full relative">
        <div class="flex items-center h-full">
            <div class="w-16 h-16 rounded-full bg-green-600 flex items-center justify-center text-white text-2xl mr-4 flex-shrink-0">
                ✔
            </div>
            <div class="flex-grow">
                <div class="text-xs uppercase text-gray-500 font-bold tracking-wider mb-1">ORDER SELESAI</div>
                <h3 class="text-xl font-bold text-gray-800">{{ $order_selesai }}</h3>
                <a href="{{ route('penjual.reports.index') }}" class="absolute bottom-2 right-2 text-[10px] text-gray-400 hover:text-gray-600 font-medium no-underline hover:underline">(LIHAT DATA)</a>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Riwayat Order -->
    <div class="md:col-span-2">
        <div class="bg-white shadow-sm border border-gray-200">
            <div class="bg-slate-900 px-4 py-3 flex justify-between items-center">
                <span class="text-white font-bold uppercase text-xs tracking-wide">RIWAYAT ORDER : {{ date('d F Y') }}</span>
                <a href="{{ route('penjual.orders.index') }}" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold px-3 py-1.5 rounded transition uppercase tracking-wide">Konfirmasi</a>
            </div>
            <div class="p-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200">
                            <tr>
                                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">NO</th>
                                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">ATAS NAMA</th>
                                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">STATUS</th>
                                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">JML ITEM</th>
                                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">WAKTU</th>
                                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wider">STATUS PAY</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($riwayat_order as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3 text-gray-600 px-2">{{ $loop->iteration }}</td>
                                <td class="py-3 font-bold text-blue-600">{{ $order->user->name ?? '-' }}</td>
                                <td class="py-3 text-xs font-medium uppercase text-gray-500">{{ $order->user->role ?? 'SISWA' }}</td>
                                <td class="py-3 text-gray-600 text-xs">{{ $order->items->sum('quantity') }} Item</td>
                                <td class="py-3 text-gray-600 text-xs">{{ $order->created_at->format('H:i:s') }}</td>
                                <td class="py-3">
                                    @if($order->payment_status == 'paid')
                                        <span class="text-green-600 font-bold text-xs uppercase">SUDAH</span>
                                    @else
                                        <span class="text-yellow-600 font-bold text-xs uppercase">BELUM</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-gray-400 italic">Belum ada pesanan hari ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200 font-bold text-gray-600 text-sm">
                    PENDAPATAN HARI INI : Rp. {{ number_format($pendapatan_hari_ini, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Top 3 Sering Order -->
    <div class="md:col-span-1">
        <div class="bg-white shadow-sm border border-gray-200 h-full">
            <div class="bg-slate-900 px-4 py-3">
                <span class="text-white font-bold uppercase text-xs tracking-wide">TOP 3 SERING ORDER</span>
            </div>
            <div class="p-0">
                <div class="bg-white border-b border-gray-100 px-4 py-2 text-xs font-bold text-gray-500 uppercase">SISWA</div>
                
                <div class="divide-y divide-gray-50">
                    @forelse($top_users as $top)
                        <div class="flex justify-between items-center px-4 py-3 hover:bg-gray-50">
                            <span class="text-blue-600 font-bold text-sm">{{ $top->user->name ?? '-' }}</span>
                            <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2 py-0.5 rounded border border-gray-200">{{ $top->total }}</span>
                        </div>
                    @empty
                        <div class="px-4 py-6 text-center text-gray-400 text-sm italic">Belum ada data</div>
                    @endforelse
                </div>

                <div class="bg-white border-b border-t border-gray-100 px-4 py-2 text-xs font-bold text-gray-500 uppercase mt-2">GURU & PEGAWAI</div>
                <div class="px-4 py-8 text-center text-gray-400 text-sm">-</div>
            </div>
        </div>
    </div>
</div>
@endsection
