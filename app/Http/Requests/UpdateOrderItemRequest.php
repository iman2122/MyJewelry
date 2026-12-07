<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderItemRequest extends FormRequest
{
    /**
     * Seul l'administrateur peut modifier
     * un article de commande.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            // Ces informations ne peuvent pas
            // être modifiées directement.
            'order_id' => [
                'prohibited',
            ],

            'product_id' => [
                'prohibited',
            ],

            'unit_price' => [
                'prohibited',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'La quantité est obligatoire.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité doit être au minimum de 1.',

            'order_id.prohibited' =>
                'La commande associée ne peut pas être modifiée.',

            'product_id.prohibited' =>
                'Le produit associé ne peut pas être remplacé.',

            'unit_price.prohibited' =>
                'Le prix unitaire ne peut pas être modifié directement.',
        ];
    }
}

