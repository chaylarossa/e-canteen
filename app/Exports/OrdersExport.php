<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly Collection $orders)
    {
    }

    public function collection()
    {
        return $this->orders;
    }

    public function map($order): array
    {
        return [
            $order->order_code,
            $order->user->name,
            $order->pickup_session,
            $order->payment_method,
            $order->payment_status,
            $order->order_status,
            $order->total_price,
            $order->created_at,
        ];
    }

    public function headings(): array
    {
        return ['Kode', 'Siswa', 'Istirahat', 'Metode', 'Status Bayar', 'Status Pesanan', 'Total', 'Tanggal'];
    }
}
