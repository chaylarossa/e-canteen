<?php

namespace App\Http\Requests\Siswa;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSiswa() ?? false;
    }

    public function rules(): array
    {
        return [
            'stand_id' => ['required', 'exists:stands,id'],
            'pickup_session' => ['required', 'in:istirahat_1,istirahat_2'],
            'payment_method' => ['required', 'in:saldo,cash'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
        ];
    }

    protected function passedValidation(): void
    {
        // Keep only items with qty > 0 so minimal one item is processed later.
        $filtered = collect($this->items)
            ->filter(fn ($item) => isset($item['quantity']) && $item['quantity'] > 0)
            ->values()
            ->all();

        $this->merge(['items' => $filtered]);
    }
}
