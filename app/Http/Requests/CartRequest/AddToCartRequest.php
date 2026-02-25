<?php

namespace App\Http\Requests\CartRequest;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ];
    }

     public function messages(): array
    {
        return [
            'product_id.required' => 'Product id is required',
            'product_id.exists'   => 'Selected product does not exist',
            'quantity.integer'    => 'Quantity must be a valid number',
            'quantity.min'        => 'Quantity must be at least 1',
        ];
    }
}
