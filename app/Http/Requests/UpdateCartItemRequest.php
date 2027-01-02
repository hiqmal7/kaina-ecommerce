<?php

namespace App\Http\Requests;

use App\Models\CartItem;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var CartItem $cartItem */
        $cartItem = $this->route('cartItem');

        return $cartItem->user_id === $this->user()->id;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'qty' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var CartItem $cartItem */
                $cartItem = $this->route('cartItem');
                $variant = $cartItem->variant()->with('product')->first();

                if (! $variant) {
                    return;
                }

                if (! $variant->product->is_active) {
                    $validator->errors()->add('qty', 'Produk tidak aktif.');

                    return;
                }

                if ($this->integer('qty') > $variant->stock) {
                    $validator->errors()->add('qty', 'Stok tidak mencukupi.');
                }
            },
        ];
    }
}
