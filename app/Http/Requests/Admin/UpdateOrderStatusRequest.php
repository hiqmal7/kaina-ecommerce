<?php

namespace App\Http\Requests\Admin;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Order $order */
        $order = $this->route('order');
        $allowed = Order::TRANSITIONS[$order->status] ?? [];

        return [
            'status' => ['required', 'string', Rule::in($allowed)],
            'tracking_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($this->input('status') === 'shipped'),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Transisi status tidak diizinkan.',
            'tracking_number.required' => 'Nomor resi wajib diisi saat status menjadi shipped.',
        ];
    }
}
