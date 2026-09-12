<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProduitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|min:3',
            'prix' => 'required|numeric|min:1',
            'categorie_id' => 'nullable|exists:categories,id',
            'etiquettes' => 'nullable|array',
            'etiquettes.*' => 'integer|exists:etiquettes,id',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    #[\Override]
    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du produit est obligatoire',
            'nom.min' => 'Le nom doit contenir au moins 3 caractères',
            'prix.required' => 'Le prix est obligatoire',
            'prix.numeric' => 'Le prix doit être un nombre',
            'prix.min' => 'Le prix doit être supérieur ou égal à 1.',
        ];
    }
}
