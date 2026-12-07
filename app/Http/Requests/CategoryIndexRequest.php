<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'search' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            'sort_by' => [
                'sometimes',
                'string',
                Rule::in(['name', 'created_at']),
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

    public function messages(): array
    {
        return [
            'search.max' => 'La recherche ne doit pas dépasser 100 caractères.',
            'sort_by.in' => 'Le tri doit être effectué par name ou created_at.',
            'sort_order.in' => 'L ordre doit être asc ou desc.',
            'per_page.integer' => 'Le nombre de catégories doit être entier.',
            'per_page.min' => 'Le nombre minimum est 1.',
            'per_page.max' => 'Le nombre maximum est 100.',
            'page.integer' => 'Le numéro de page doit être entier.',
            'page.min' => 'Le numéro de page doit être supérieur ou égal à 1.',
        ];
    }
}
