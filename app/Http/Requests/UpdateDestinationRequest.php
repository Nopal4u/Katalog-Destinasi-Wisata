<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Validator;

class UpdateDestinationRequest extends StoreDestinationRequest
{
    /**
     * Aturan validasi update: PUT wajib semua field, PATCH boleh sebagian.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = $this->isMethod('patch') ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [...$rules, 'string', 'min:3', 'max:150'],
            'location' => [...$rules, 'string', 'min:3', 'max:255'],
            'ticket_price' => [...$rules, 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    /**
     * Tolak PATCH dengan body kosong karena tidak ada data yang diubah.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (
                    $this->isMethod('patch')
                    && ! $this->anyFilled(['name', 'location', 'ticket_price'])
                    && $validator->errors()->isEmpty()
                ) {
                    $validator->errors()->add(
                        'payload',
                        'Minimal satu field (name, location, atau ticket_price) harus diisi untuk update sebagian.',
                    );
                }
            },
        ];
    }
}
