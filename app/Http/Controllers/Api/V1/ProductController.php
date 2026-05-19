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
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(ProductFilter $filter): JsonResponse
    {
        // criando uma chave (nomenclatura) e encriptando os dados par uma melhor serialização do cache
        $cacheKey = 'products:list:' . md5(json_encode(request()->all()));

        // armazenando os dados dentro da tag 'products' para futura limpeza das tags (invalidação) realizada na model app/Models/Product.php
        $responseData = Cache::tags(['products'])->remember($cacheKey, now()->addMinutes(60), function () use ($filter) {
            $products = $filter->apply(Product::query())->paginate(20);

            return [
                "message" => "Produtos buscados com sucesso.",
                "data" => ProductResource::collection($products)->resolve(),
                "meta" => [
                    "current_page" => $products->currentPage(),
                    "last_page" => $products->lastPage(),
                    "per_page" => $products->perPage(),
                    "total" => $products->total(),
                ],
            ];
        });

        return response()->json($responseData, Response::HTTP_OK);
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
