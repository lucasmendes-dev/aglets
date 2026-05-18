<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class StoreProductRequest extends FormRequest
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
            "name" => "required|min:3",
            "description" => "nullable|max:1000",
            "price" => "required|numeric",
            "quantity" => "required|numeric",
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "O nome é obrigatório.",
            "name.min" => "O nome deve ter pelo menos 3 caracteres.",
            "description.nullable" => "A descrição é opcional.",
            "description.max" => "A descrição deve ter no máximo 1000 caracteres.",
            "price.required" => "O preço é obrigatório.",
            "price.numeric" => "O preço deve ser um número.",
            "quantity.required" => "A quantidade é obrigatória.",
            "quantity.numeric" => "A quantidade deve ser um número.",
        ];
    }
}
