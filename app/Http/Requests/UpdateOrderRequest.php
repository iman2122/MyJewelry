<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Vérifier si l'utilisateur peut modifier cette commande.
     */
    public function authorize(): bool
    {
        $order = $this->route('order');

        return $order instanceof Order
            && ($this->user()?->can('update', $order) ?? false);
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    'pending',
                    'processing',
                    'completed',
                    'cancelled',
                ]),
            ],

            // Champs qui ne doivent pas être modifiés par la requête.
            'user_id' => ['prohibited'],
            'total' => ['prohibited'],
            'items' => ['prohibited'],
        ];
    }

    /**
     * Messages personnalisés.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Le statut est obligatoire.',

            'status.in' =>
                'Le statut doit être pending, processing, completed ou cancelled.',

            'user_id.prohibited' =>
                'Le propriétaire de la commande ne peut pas être modifié.',

            'total.prohibited' =>
                'Le total de la commande ne peut pas être modifié directement.',

            'items.prohibited' =>
                'Les articles de la commande ne peuvent pas être modifiés ici.',
        ];
    }
}
