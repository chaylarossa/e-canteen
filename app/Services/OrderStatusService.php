<?php

namespace App\Services;

use App\Models\Order;
use DomainException;

class OrderStatusService
{
    private array $transitions = [
        Order::STATUS_MENUNGGU => [Order::STATUS_SIAPKAN],
        Order::STATUS_SIAPKAN => [Order::STATUS_SIAP],
        Order::STATUS_SIAP => [Order::STATUS_SELESAI],
        Order::STATUS_SELESAI => [],
        Order::STATUS_EXPIRED => [],
    ];

    public function ensureCanTransition(string $from, string $to): void
    {
        if (! in_array($to, $this->transitions[$from] ?? [], true)) {
            throw new DomainException('Transisi status tidak valid');
        }
    }
}
