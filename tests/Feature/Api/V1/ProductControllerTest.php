<?php

namespace Tests\Feature\Api\V1;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class ProductControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa a listagem paginada de produtos (index).
     */
    public function test_can_list_paginated_products(): void
    {
        Product::factory()->count(25)->create();

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => ['name', 'description', 'price', 'quantity']
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total']
            ])
            ->assertJsonCount(20, 'data') // Paginação padrão é 20 itens
            ->assertJsonPath('meta.total', 25)
            ->assertJsonPath('meta.per_page', 20)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.last_page', 2);
    }

    /**
     * Testa a listagem com aplicação de filtros.
     */
    public function test_can_list_products_filtered_by_criteria(): void
    {
        Product::factory()->create([
            'name' => 'Mouse Gamer',
            'price' => 150.00,
            'quantity' => 15,
        ]);

        Product::factory()->create([
            'name' => 'Teclado Mecânico',
            'price' => 350.00,
            'quantity' => 5,
        ]);

        Product::factory()->create([
            'name' => 'Mouse Pad Gigante',
            'price' => 80.00,
            'quantity' => 40,
        ]);

        // Filtro por nome e preço mínimo
        $response = $this->getJson('/api/v1/products?name=Mouse&min_price=100.00');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Mouse Gamer');
    }

    /**
     * Testa a exibição de um produto específico (show).
     */
    public function test_can_show_a_specific_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Headset Wireless',
            'description' => 'Som surround 7.1',
            'price' => 499.90,
            'quantity' => 8,
        ]);

        $response = $this->getJson("/api/v1/products/{$product->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson([
                'message' => 'Produto encontrado com sucesso.',
                'data' => [
                    'name' => 'Headset Wireless',
                    'description' => 'Som surround 7.1',
                    'price' => 499.90,
                    'quantity' => 8,
                ]
            ]);
    }

    /**
     * Testa o show retornando 404 para produto inexistente.
     */
    public function test_show_returns_404_for_non_existent_product(): void
    {
        $response = $this->getJson('/api/v1/products/999999');

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * Testa a criação de um produto com sucesso (store).
     */
    public function test_can_store_a_new_product(): void
    {
        $payload = [
            'name' => 'Monitor 4K 27',
            'description' => 'Monitor Ultra HD IPS',
            'price' => 1899.99,
            'quantity' => 12,
        ];

        $response = $this->postJson('/api/v1/products', $payload);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJson([
                'message' => 'Produto registrado com sucesso.',
                'data' => [
                    'name' => 'Monitor 4K 27',
                    'description' => 'Monitor Ultra HD IPS',
                    'price' => 1899.99,
                    'quantity' => 12,
                ]
            ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Monitor 4K 27',
            'price' => 1899.99,
            'quantity' => 12,
        ]);
    }

    /**
     * Testa erros de validação na criação do produto.
     */
    public function test_store_validation_errors(): void
    {
        // Enviar payload vazio para forçar erros de "required"
        $response = $this->postJson('/api/v1/products', []);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name', 'price', 'quantity'])
            ->assertJson([
                'errors' => [
                    'name' => ['O nome é obrigatório.'],
                    'price' => ['O preço é obrigatório.'],
                    'quantity' => ['A quantidade é obrigatória.'],
                ]
            ]);

        // Enviar nome curto e valores não numéricos
        $payload = [
            'name' => 'Oi',
            'price' => 'cem reais',
            'quantity' => 'dez unidades',
        ];

        $response = $this->postJson('/api/v1/products', $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name', 'price', 'quantity'])
            ->assertJson([
                'errors' => [
                    'name' => ['O nome deve ter pelo menos 3 caracteres.'],
                    'price' => ['O preço deve ser um número.'],
                    'quantity' => ['A quantidade deve ser um número.'],
                ]
            ]);
    }

    /**
     * Testa a atualização parcial ou completa de um produto (update).
     */
    public function test_can_update_a_product(): void
    {
        $product = Product::factory()->create([
            'name' => 'Cadeira Gamer antiga',
            'description' => 'Modelo simples',
            'price' => 500.00,
            'quantity' => 2,
        ]);

        $payload = [
            'name' => 'Cadeira Gamer Premium',
            'price' => 850.00,
            // descrição e quantidade devem permanecer inalteradas
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $payload);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson([
                'message' => 'Produto atualizado com sucesso.',
                'data' => [
                    'name' => 'Cadeira Gamer Premium',
                    'description' => 'Modelo simples',
                    'price' => 850.00,
                    'quantity' => 2,
                ]
            ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Cadeira Gamer Premium',
            'description' => 'Modelo simples',
            'price' => 850.00,
            'quantity' => 2,
        ]);
    }

    /**
     * Testa os erros de validação na atualização de um produto.
     */
    public function test_update_validation_errors(): void
    {
        $product = Product::factory()->create();

        // Enviar nome muito curto e preço/quantidade não numéricos
        $payload = [
            'name' => 'Oi',
            'price' => 'grátis',
            'quantity' => 'muitos',
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $payload);

        $response->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonValidationErrors(['name', 'price', 'quantity'])
            ->assertJson([
                'errors' => [
                    'name' => ['O nome deve ter pelo menos 3 caracteres.'],
                    'price' => ['O preço deve ser um número.'],
                    'quantity' => ['A quantidade deve ser um número.'],
                ]
            ]);
    }

    /**
     * Testa o update retornando 404 para produto inexistente.
     */
    public function test_update_returns_404_for_non_existent_product(): void
    {
        $response = $this->putJson('/api/v1/products/999999', [
            'name' => 'Novo Nome',
        ]);

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * Testa a exclusão de um produto com sucesso (destroy).
     */
    public function test_can_delete_a_product(): void
    {
        $product = Product::factory()->create();

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(Response::HTTP_OK)
            ->assertJson([
                'message' => 'Produto excluído com sucesso.'
            ]);

        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    /**
     * Testa o destroy retornando 404 para produto inexistente.
     */
    public function test_delete_returns_404_for_non_existent_product(): void
    {
        $response = $this->deleteJson('/api/v1/products/999999');

        $response->assertStatus(Response::HTTP_NOT_FOUND);
    }

    /**
     * Testa que a listagem de produtos usa o cache e invalida corretamente.
     */
    public function test_product_list_is_cached_and_invalidated(): void
    {
        // 1. Cria 3 produtos
        Product::factory()->count(3)->create();

        // 2. Faz a primeira requisição. Ela deve buscar do banco e salvar no cache.
        $response1 = $this->getJson('/api/v1/products');
        $response1->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(3, 'data');

        // 3. Deleta todos os produtos no banco diretamente sem disparar eventos do Eloquent
        \Illuminate\Support\Facades\DB::table('products')->delete();

        // 4. Faz a requisição novamente. Deve vir do cache e retornar os 3 produtos.
        $response2 = $this->getJson('/api/v1/products');
        $response2->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(3, 'data');

        // 5. Cria um novo produto via API para forçar a invalidação do cache
        $payload = [
            'name' => 'Novo Produto Limpa Cache',
            'description' => 'Descrição do produto',
            'price' => 99.90,
            'quantity' => 10,
        ];
        $this->postJson('/api/v1/products', $payload)->assertStatus(Response::HTTP_CREATED);

        // 6. Faz a requisição novamente. O cache foi invalidado, então deve buscar do banco de dados.
        // Como limpamos o banco anteriormente e só criamos 1 produto, a resposta deve conter apenas este novo produto.
        $response3 = $this->getJson('/api/v1/products');
        $response3->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Novo Produto Limpa Cache');
    }
}
