<?php

namespace App\Http\Requests\Penjual;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenjual() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:available,out_of_stock'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
