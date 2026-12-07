<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    /**
     * Vérifier si l'utilisateur peut consulter les produits.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('viewAny', Product::class) ?? false;
    }

    /**
     * Valider les paramètres de recherche et de pagination.
     */
    public function rules(): array
    {
        return [
            'search' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'category_id' => [
                'sometimes',
                'nullable',
                'integer',
                'exists:categories,id',
            ],

            'min_price' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
            ],

            'max_price' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    $minPrice = $this->input('min_price');

                    if (
                        $value !== null
                        && $minPrice !== null
                        && is_numeric($minPrice)
                        && (float) $value < (float) $minPrice
                    ) {
                        $fail('Le prix maximum doit être supérieur ou égal au prix minimum.');
                    }
                },
            ],

            'sort_by' => [
                'sometimes',
                'string',
                Rule::in(['name', 'price', 'created_at']),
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
            'search.string' => 'La recherche doit être une chaîne de caractères.',
            'search.max' => 'La recherche ne doit pas dépasser 100 caractères.',

            'category_id.exists' => 'La catégorie sélectionnée est introuvable.',

            'min_price.numeric' => 'Le prix minimum doit être numérique.',
            'min_price.min' => 'Le prix minimum ne peut pas être négatif.',

            'max_price.numeric' => 'Le prix maximum doit être numérique.',
            'max_price.min' => 'Le prix maximum ne peut pas être négatif.',

            'sort_by.in' => 'Le tri doit être effectué par name, price ou created_at.',
            'sort_order.in' => 'L ordre doit être asc ou desc.',

            'per_page.integer' => 'Le nombre de produits par page doit être entier.',
            'per_page.min' => 'Le nombre de produits par page doit être au minimum de 1.',
            'per_page.max' => 'Le nombre de produits par page ne peut pas dépasser 100.',

            'page.integer' => 'Le numéro de page doit être entier.',
            'page.min' => 'Le numéro de page doit être supérieur ou égal à 1.',
        ];
    }
}
