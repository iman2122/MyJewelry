<?php

namespace App\Http\Requests;

use App\Models\Cart;
use Illuminate\Foundation\Http\FormRequest;

class AddCartItemRequest extends FormRequest
{
    /**
     * Vérifier que le panier appartient à l'utilisateur connecté.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && Cart::query()
            ->whereKey($this->route('id'))
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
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
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Veuillez sélectionner un produit.',
            'product_id.exists' => 'Le produit sélectionné est introuvable.',
            'quantity.required' => 'La quantité est obligatoire.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité doit être au minimum de 1.',
        ];
    }
}
