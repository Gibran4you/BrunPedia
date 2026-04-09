<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isRegularUser();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:255',
            'customer_phone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^(\\+62|0)[0-9]{9,12}$/', $value)) {
                        $fail('Format nomor telepon tidak valid (gunakan format: 08xxx atau +62xxx).');
                    }
                },
            ],
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'postal_code' => [
                'required',
                'string',
                'max:10',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^[0-9]{5}$/', $value)) {
                        $fail('Kode pos harus 5 digit angka.');
                    }
                },
            ],
            'payment_method' => 'required|in:bank_transfer,ewallet_dana,ewallet_ovo,ewallet_gopay,qris,cod',
            'notes' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'Nama penerima wajib diisi.',
            'customer_name.string' => 'Nama penerima harus berupa text.',
            'customer_name.max' => 'Nama penerima maksimal 255 karakter.',

            'customer_phone.required' => 'Nomor telepon wajib diisi.',
            'customer_phone.regex' => 'Format nomor telepon tidak valid (gunakan format: 08xxx atau +62xxx).',
            'customer_phone.max' => 'Nomor telepon maksimal 20 karakter.',

            'shipping_address.required' => 'Alamat pengiriman wajib diisi.',
            'shipping_address.string' => 'Alamat pengiriman harus berupa text.',
            'shipping_address.max' => 'Alamat pengiriman maksimal 500 karakter.',

            'city.required' => 'Kota wajib diisi.',
            'city.string' => 'Kota harus berupa text.',
            'city.max' => 'Kota maksimal 100 karakter.',

            'postal_code.required' => 'Kode pos wajib diisi.',
            'postal_code.regex' => 'Kode pos harus 5 digit angka.',
            'postal_code.max' => 'Kode pos maksimal 10 karakter.',

            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',

            'notes.string' => 'Catatan harus berupa text.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
