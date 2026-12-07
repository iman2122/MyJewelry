<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderItemRequest extends FormRequest
{
    /**
     * Seul l'administrateur peut ajouter
     * manuellement un article à une commande.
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
            'order_id' => [
                'required',
                'integer',
                'exists:orders,id',
            ],

            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            // Le prix est calculé par le serveur.
            'unit_price' => [
                'prohibited',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.required' => 'La commande est obligatoire.',
            'order_id.exists' => 'La commande sélectionnée est introuvable.',

            'product_id.required' => 'Le produit est obligatoire.',
            'product_id.exists' => 'Le produit sélectionné est introuvable.',

            'quantity.required' => 'La quantité est obligatoire.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité doit être au minimum de 1.',

            'unit_price.prohibited' =>
                'Le prix unitaire est calculé automatiquement.',
        ];
    }
}

