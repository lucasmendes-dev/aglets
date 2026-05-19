<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa se as propriedades fillable do produto estão corretas.
     */
    public function test_product_has_expected_fillable_attributes(): void
    {
        $product = new Product();
        
        $fillable = $product->getFillable();

        $expected = ['name', 'description', 'price', 'quantity'];

        $this->assertEquals($expected, $fillable);
    }

    /**
     * Testa se o cast dos atributos do produto está configurado corretamente.
     */
    public function test_product_casts_attributes_correctly(): void
    {
        $product = new Product();

        $this->assertEquals('float', $product->getCasts()['price'] ?? null);
        $this->assertEquals('integer', $product->getCasts()['quantity'] ?? null);
    }

    /**
     * Testa a criação de um produto com dados válidos.
     */
    public function test_can_instantiate_a_product_with_attributes(): void
    {
        $product = Product::factory()->create([
            'name' => 'Produto de Teste',
            'description' => 'Descrição do produto de teste.',
            'price' => 99.99,
            'quantity' => 10,
        ]);

        $this->assertInstanceOf(Product::class, $product);
        $this->assertEquals('Produto de Teste', $product->name);
        $this->assertEquals('Descrição do produto de teste.', $product->description);
        $this->assertSame(99.99, $product->price);
        $this->assertSame(10, $product->quantity);
    }
}
