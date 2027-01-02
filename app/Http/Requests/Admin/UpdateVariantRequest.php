<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVariantRequest extends FormRequest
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
        /** @var ProductVariant $variant */
        $variant = $this->route('variant');

        return [
            'sku' => ['required', 'string', 'max:255', Rule::unique('product_variants', 'sku')->ignore($variant->id)],
            'color' => ['required', 'string', 'max:255'],
            'color_hex' => ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'size' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'price_override' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function after(): array
    {
        return [
            function ($validator): void {
                /** @var Product $product */
                $product = $this->route('product');
                /** @var ProductVariant $variant */
                $variant = $this->route('variant');

                $duplicate = $product->variants()
                    ->where('id', '!=', $variant->id)
                    ->where('color', $this->input('color'))
                    ->where('size', $this->input('size'))
                    ->exists();

                if ($duplicate) {
                    $validator->errors()->add('color', 'Varian dengan warna dan ukuran ini sudah ada.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sku.unique' => 'SKU sudah dipakai varian lain.',
            'color_hex.regex' => 'Format warna harus #RRGGBB.',
        ];
    }
}
