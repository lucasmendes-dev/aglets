<?php

namespace Tests\Unit;

use App\Http\Filters\V1\ProductFilter;
use App\Models\Product;
use Illuminate\Http\Request;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar produtos para testar os filtros
        Product::factory()->create([
            'name' => 'Caneta Azul',
            'description' => 'Caneta esferográfica azul',
            'price' => 1.50,
            'quantity' => 100,
        ]);

        Product::factory()->create([
            'name' => 'Caderno Espiral',
            'description' => 'Caderno 10 matérias universitário',
            'price' => 15.90,
            'quantity' => 50,
        ]);

        Product::factory()->create([
            'name' => 'Lapiseira 0.7',
            'description' => 'Lapiseira recarregável 0.7mm',
            'price' => 8.50,
            'quantity' => 30,
        ]);
    }

    /**
     * Testa o filtro por nome (campo 'name').
     */
    public function test_can_filter_by_name(): void
    {
        $request = new Request(['name' => 'Caneta']);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(1, $results);
        $this->assertEquals('Caneta Azul', $results->first()->name);
    }

    /**
     * Testa o filtro por preço mínimo (campo 'min_price').
     */
    public function test_can_filter_by_min_price(): void
    {
        $request = new Request(['min_price' => 8.50]);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(2, $results); // Caderno (15.90) e Lapiseira (8.50)
        $this->assertTrue($results->contains('name', 'Caderno Espiral'));
        $this->assertTrue($results->contains('name', 'Lapiseira 0.7'));
    }

    /**
     * Testa o filtro por preço máximo (campo 'max_price').
     */
    public function test_can_filter_by_max_price(): void
    {
        $request = new Request(['max_price' => 8.50]);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(2, $results); // Caneta (1.50) e Lapiseira (8.50)
        $this->assertTrue($results->contains('name', 'Caneta Azul'));
        $this->assertTrue($results->contains('name', 'Lapiseira 0.7'));
    }

    /**
     * Testa o filtro por faixa de preço (min_price e max_price).
     */
    public function test_can_filter_by_price_range(): void
    {
        $request = new Request([
            'min_price' => 2.00,
            'max_price' => 10.00
        ]);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(1, $results); // Apenas Lapiseira (8.50)
        $this->assertEquals('Lapiseira 0.7', $results->first()->name);
    }

    /**
     * Testa o filtro por quantidade mínima (campo 'min_quantity').
     */
    public function test_can_filter_by_min_quantity(): void
    {
        $request = new Request(['min_quantity' => 50]);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(2, $results); // Caneta (100) e Caderno (50)
        $this->assertTrue($results->contains('name', 'Caneta Azul'));
        $this->assertTrue($results->contains('name', 'Caderno Espiral'));
    }

    /**
     * Testa o filtro por quantidade máxima (campo 'max_quantity').
     */
    public function test_can_filter_by_max_quantity(): void
    {
        $request = new Request(['max_quantity' => 50]);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(2, $results); // Caderno (50) e Lapiseira (30)
        $this->assertTrue($results->contains('name', 'Caderno Espiral'));
        $this->assertTrue($results->contains('name', 'Lapiseira 0.7'));
    }

    /**
     * Testa a combinação de múltiplos filtros ao mesmo tempo.
     */
    public function test_can_filter_by_multiple_criteria(): void
    {
        $request = new Request([
            'name' => 'La',
            'min_price' => 5.00,
            'max_quantity' => 40
        ]);
        $filter = new ProductFilter($request);

        $results = $filter->apply(Product::query())->get();

        $this->assertCount(1, $results); // Apenas Lapiseira 0.7
        $this->assertEquals('Lapiseira 0.7', $results->first()->name);
    }
}
