<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSondageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'question'    => 'required|string',
            'date_debut'  => 'required|date|after_or_equal:today',
            'date_fin'    => 'required|date|after:date_debut',
            'options'     => 'required|array|min:2',
            'options.*'   => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required'      => 'Le titre est obligatoire.',
            'titre.max'           => 'Le titre ne doit pas dépasser 200 caractères.',
            'question.required'   => 'La question est obligatoire.',
            'date_debut.required' => 'La date de début est obligatoire.',
            'date_debut.after_or_equal' => 'La date de début doit être aujourd\'hui ou dans le futur.',
            'date_fin.required'   => 'La date de fin est obligatoire.',
            'date_fin.after'      => 'La date de fin doit être après la date de début.',
            'options.required'    => 'Vous devez ajouter au moins 2 options.',
            'options.min'         => 'Vous devez ajouter au moins 2 options.',
            'options.*.required'  => 'Chaque option doit avoir un texte.',
        ];
    }
}