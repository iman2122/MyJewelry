<?php

namespace App\Http\Requests;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    /**
     * Vérifier que le panier et l'article
     * appartiennent à l'utilisateur connecté.
     */
    public function authorize(): bool
    {
        $user = $this->user();

        if (!$user) {
            return false;
        }

        return Cart::query()
            ->whereKey($this->route('id'))
            ->where('user_id', $user->id)
            ->exists()
            && CartItem::query()
                ->where('cart_id', $this->route('id'))
                ->whereKey($this->route('itemId'))
                ->exists();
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
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'La quantité est obligatoire.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité doit être au minimum de 1.',
        ];
    }
}
