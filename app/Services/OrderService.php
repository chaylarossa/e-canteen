<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Stand;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderStatusChangedNotification;

class OrderService
{
    public function __construct(
        private readonly OrderCodeService $orderCodeService,
        private readonly CanteenPayService $canteenPayService,
        private readonly OrderStatusService $orderStatusService,
    ) {
    }

    /**
     * @param array<int,array{menu_id:int,quantity:int}> $items
     */
    public function createOrder(User $user, Stand $stand, array $items, string $pickupSession, string $paymentMethod): Order
    {
        return DB::transaction(function () use ($user, $stand, $items, $pickupSession, $paymentMethod) {
            $menuIds = array_column($items, 'menu_id');
            $menus = Menu::whereIn('id', $menuIds)->where('stand_id', $stand->id)->get()->keyBy('id');

            if ($menus->count() !== count($menuIds)) {
                throw new DomainException('Menu tidak valid untuk stand ini');
            }

            $total = 0;
            foreach ($items as $item) {
                $menu = $menus[$item['menu_id']];
                if ($menu->status !== 'available') {
                    throw new DomainException('Menu sedang habis: ' . $menu->name);
                }
                $total += $menu->price * $item['quantity'];
            }

            $paymentStatus = Order::PAYMENT_PENDING;
            if ($paymentMethod === 'saldo') {
                if ($user->balance < $total) {
                    throw new DomainException('Saldo tidak cukup');
                }
                $paymentStatus = Order::PAYMENT_PAID;
                $this->canteenPayService->deductBalance($user, $total);
            }

            $order = Order::create([
                'order_code' => $this->orderCodeService->next(),
                'user_id' => $user->id,
                'stand_id' => $stand->id,
                'pickup_session' => $pickupSession,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'order_status' => Order::STATUS_MENUNGGU,
                'total_price' => $total,
            ]);

            foreach ($items as $item) {
                $menu = $menus[$item['menu_id']];
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                ]);
            }

            Notification::send($stand->sellers, new NewOrderNotification($order));

            return $order;
        });
    }

    public function updateStatus(Order $order, string $to): Order
    {
        $this->orderStatusService->ensureCanTransition($order->order_status, $to);
        $order->order_status = $to;
        $order->save();

        Notification::send($order->user, new OrderStatusChangedNotification($order));

        return $order;
    }

    public function confirmCashPayment(Order $order, User $seller): Order
    {
        if ($order->payment_method !== 'cash' || $order->payment_status !== Order::PAYMENT_PENDING) {
            throw new DomainException('Pembayaran cash tidak valid untuk konfirmasi');
        }

        if ($order->order_status !== Order::STATUS_SIAP) {
            throw new DomainException('Pesanan harus siap diambil sebelum diselesaikan');
        }

        DB::transaction(function () use ($order) {
            $order->payment_status = Order::PAYMENT_PAID;
            $order->order_status = Order::STATUS_SELESAI;
            $order->save();

            $this->canteenPayService->recordCashPayment($order->user, $order->total_price);
            Notification::send($order->user, new OrderStatusChangedNotification($order));
        });

        return $order->fresh();
    }
}
