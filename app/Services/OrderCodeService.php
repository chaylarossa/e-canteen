<?php

namespace App\Services;

use App\Models\OrderSequence;
use Illuminate\Support\Facades\DB;

class OrderCodeService
{
    public function next(): string
    {
        return DB::transaction(function () {
            $sequence = OrderSequence::lockForUpdate()->first();

            if (! $sequence) {
                $sequence = OrderSequence::create(['last_number' => 0]);
            }

            $sequence->last_number += 1;
            $sequence->save();

            return str_pad((string) $sequence->last_number, 5, '0', STR_PAD_LEFT);
        });
    }
}
