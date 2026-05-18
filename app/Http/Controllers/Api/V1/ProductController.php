<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Filters\V1\ProductFilter;
use App\Http\Requests\Api\V1\StoreProductRequest;
use App\Http\Requests\Api\V1\UpdateProductRequest;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index(ProductFilter $filter): JsonResponse
    {
        $products = $filter->apply(Product::query())->paginate(20);

        return response()->json([
            "message" => "Produtos buscados com sucesso.",
            "data" => ProductResource::collection($products),
            "meta" => [
                "current_page" => $products->currentPage(),
                "last_page" => $products->lastPage(),
                "per_page" => $products->perPage(),
                "total" => $products->total(),
            ],
        ], Response::HTTP_OK);
    }

    public function store(StoreProductRequest $request)
    {
        $product = $request->validated();

        // se houvesse regra de negócio, criaria uma camada de 'Service' ou 'Domínio' para lidar com o processo de CRIAÇÃO
        $product = Product::create($product);

        return response()->json([
            "message" => "Produto registrado com sucesso.",
            "data" => new ProductResource($product),
        ], Response::HTTP_CREATED);
    }

    public function show(string $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        return response()->json([
            "message" => "Produto encontrado com sucesso.",
            "data" => new ProductResource($product),
        ], Response::HTTP_OK);
    }

    public function update(UpdateProductRequest $request, string $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        // se houvesse regra de negócio, criaria uma camada de 'Service' ou 'Domínio' para lidar com o processo de ATUALIZAÇÃO
        $product->update($request->validated());

        return response()->json([
            "message" => "Produto atualizado com sucesso.",
            "data" => new ProductResource($product),
        ], Response::HTTP_OK);
    }

    public function destroy(string $id): JsonResponse
    {
        $product = Product::findOrFail($id);

        // se houvesse regra de negócio, criaria uma camada de 'Service' ou 'Domínio' para lidar com o processo de EXCLUSÃO
        $product->delete();

        return response()->json([
            "message" => "Produto excluído com sucesso.",
        ], Response::HTTP_OK);
    }
}
