<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "name" => $this->name,
            "description" => $this->description,
            "price" => $this->price,
            "quantity" => $this->quantity,

            // caso queira mostrar os dados de criação e atualização do produto (descomentar abaixo): 
            // "created_at" => $this->created_at,
            // "updated_at" => $this->updated_at,
        ];
    }
}
