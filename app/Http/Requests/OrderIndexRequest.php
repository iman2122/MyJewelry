<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderIndexRequest extends FormRequest
{
    /**
     * Vérifier si l'utilisateur peut consulter les commandes.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Order::class) ?? false;
    }

    /**
     * Règles de validation des filtres.
     */
    public function rules(): array
    {
        $dateToRules = [
            'sometimes',
            'date',
        ];

        if ($this->filled('date_from')) {
            $dateToRules[] = 'after_or_equal:date_from';
        }

        return [
            'status' => [
                'sometimes',
                'string',
                Rule::in([
                    'pending',
                    'processing',
                    'completed',
                    'cancelled',
                ]),
            ],

            'user_id' => $this->user()?->role === 'admin'
                ? [
                    'sometimes',
                    'integer',
                    'exists:users,id',
                ]
                : [
                    'prohibited',
                ],

            'date_from' => [
                'sometimes',
                'date',
            ],

            'date_to' => $dateToRules,

            'sort_by' => [
                'sometimes',
                'string',
                Rule::in([
                    'created_at',
                    'total',
                    'status',
                ]),
            ],

            'sort_order' => [
                'sometimes',
                'string',
                Rule::in(['asc', 'desc']),
            ],

            'per_page' => [
                'sometimes',
                'integer',
                'min:1',
                'max:100',
            ],

            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],
        ];
    }

    /**
     * Messages personnalisés.
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Le statut sélectionné est invalide.',

            'user_id.integer' => 'L identifiant du client doit être entier.',
            'user_id.exists' => 'Le client sélectionné est introuvable.',
            'user_id.prohibited' => 'Vous ne pouvez pas filtrer les commandes des autres utilisateurs.',

            'date_from.date' => 'La date de début est invalide.',
            'date_to.date' => 'La date de fin est invalide.',
            'date_to.after_or_equal' => 'La date de fin doit être égale ou postérieure à la date de début.',

            'sort_by.in' => 'Le tri doit être effectué par created_at, total ou status.',
            'sort_order.in' => 'L ordre doit être asc ou desc.',

            'per_page.integer' => 'Le nombre de commandes par page doit être entier.',
            'per_page.min' => 'Le nombre minimum est 1.',
            'per_page.max' => 'Le nombre maximum est 100.',

            'page.integer' => 'Le numéro de page doit être entier.',
            'page.min' => 'Le numéro de page doit être supérieur ou égal à 1.',
        ];
    }
}

