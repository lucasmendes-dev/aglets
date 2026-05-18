<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateProductRequest extends FormRequest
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
            // já que no caso da edição você não é obrigado a enviar todos os campos coloquei "nullable"
            "name" => "nullable|min:3",
            "description" => "nullable|max:1000",
            "price" => "nullable|numeric",
            "quantity" => "nullable|numeric",
        ];
    }

    public function messages(): array
    {
        return [
            "name.min" => "O nome deve ter pelo menos 3 caracteres.",
            "description.max" => "A descrição deve ter no máximo 1000 caracteres.",
            "price.numeric" => "O preço deve ser um número.",
            "quantity.numeric" => "A quantidade deve ser um número.",
        ];
    }
}
