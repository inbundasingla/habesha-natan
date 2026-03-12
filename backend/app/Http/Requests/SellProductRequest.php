<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class SellProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $product = $this->getProduct();
        $user = $this->user();

        $rules = [
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ];

        if (! $user instanceof User || ! $user->isAdmin()) {
            $rules['quantity'][] = 'max:'.$product->stock_quantity;
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $max = $this->getProduct()->stock_quantity;

        return [
            'quantity.max' => "Cannot sell more than current stock ({$max}).",
        ];
    }

    private function getProduct(): Product
    {
        $product = $this->route('product');
        if (! $product instanceof Product) {
            throw new \InvalidArgumentException('Product route parameter required');
        }

        return $product;
    }
}
