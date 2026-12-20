<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreDestinationRequest extends FormRequest
{
    /**
     * Autentikasi sudah ditangani middleware auth:sanctum.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk menambah destinasi.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'location' => ['required', 'string', 'min:3', 'max:255'],
            'ticket_price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    /**
     * Pesan error validasi dalam bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama destinasi wajib diisi.',
            'name.string' => 'Nama destinasi harus berupa teks.',
            'name.min' => 'Nama destinasi minimal :min karakter.',
            'name.max' => 'Nama destinasi maksimal :max karakter.',
            'location.required' => 'Lokasi wajib diisi.',
            'location.string' => 'Lokasi harus berupa teks.',
            'location.min' => 'Lokasi minimal :min karakter.',
            'location.max' => 'Lokasi maksimal :max karakter.',
            'ticket_price.required' => 'Harga tiket wajib diisi.',
            'ticket_price.numeric' => 'Harga tiket harus berupa angka.',
            'ticket_price.min' => 'Harga tiket tidak boleh kurang dari :min.',
            'ticket_price.max' => 'Harga tiket maksimal :max.',
        ];
    }
}
