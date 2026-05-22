<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cod,stripe,paypal'],
            'coupon_code' => ['nullable', 'string', 'max:50', 'exists:coupons,code'],
            'phone' => ['nullable', 'string', 'max:20'],
            'name' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'coupon_code.exists' => 'Invalid coupon code.',
        ];
    }
}
