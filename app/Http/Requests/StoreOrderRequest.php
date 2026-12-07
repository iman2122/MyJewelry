<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Vérifier si l'utilisateur peut créer une commande.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Order::class) ?? false;
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            // Ces valeurs sont calculées par le serveur.
            'user_id' => ['prohibited'],
            'total' => ['prohibited'],
            'status' => ['prohibited'],
            'items' => ['prohibited'],
        ];
    }

    /**
     * Messages personnalisés.
     */
    public function messages(): array
    {
        return [
            'user_id.prohibited' =>
                'Vous ne pouvez pas choisir le propriétaire de la commande.',

            'total.prohibited' =>
                'Le total de la commande est calculé automatiquement.',

            'status.prohibited' =>
                'Le statut initial de la commande est défini automatiquement.',

            'items.prohibited' =>
                'Les articles de la commande sont récupérés depuis votre panier.',
        ];
    }
}
