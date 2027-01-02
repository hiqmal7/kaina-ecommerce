<?php

namespace App\Http\Requests;

use App\Models\ProductVariant;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreCartItemRequest extends FormRequest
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
        return [
            'product_variant_id' => ['required', 'exists:product_variants,id'],
            'qty' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'product_variant_id.exists' => 'Varian produk tidak ditemukan.',
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $variant = ProductVariant::with('product')->find($this->integer('product_variant_id'));

                if (! $variant) {
                    return;
                }

                if (! $variant->product->is_active) {
                    $validator->errors()->add('product_variant_id', 'Produk tidak aktif.');

                    return;
                }

                $existing = $this->user()
                    ->cartItems()
                    ->where('product_variant_id', $variant->id)
                    ->sum('qty');

                if ($existing + $this->integer('qty') > $variant->stock) {
                    $validator->errors()->add('qty', 'Stok tidak mencukupi.');
                }
            },
        ];
    }
}
