<?php

namespace App\Http\Requests\Penjual;

use Illuminate\Foundation\Http\FormRequest;

class OrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenjual() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', 'in:menunggu,sedang_disiapkan,siap_diambil,selesai,expired'],
        ];
    }
}
