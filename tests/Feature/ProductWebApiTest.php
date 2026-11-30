<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductWebApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        $this->admin->forceFill([
            'role' => 'admin',
        ])->save();

        $this->category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Test category',
            'is_active' => true,
        ]);
    }

    private function productData(): array
    {
        return [
            'category_id' => $this->category->id,
            'name' => 'Test Product',
            'description' => 'Product for Web and API testing',
            'price' => '1499.99',
            'stock' => 10,
            'is_active' => true,
        ];
    }

    private function productState(Product $product): array
    {
        return $product->only([
            'category_id',
            'name',
            'description',
            'price',
            'stock',
            'is_active',
        ]);
    }

    public function test_web_and_api_store_produce_identical_database_state(): void
    {
        $data = $this->productData();

        $this->actingAs($this->admin)
            ->post(route('products.store'), $data)
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $webProduct = Product::query()->sole();

        $webState = $this->productState($webProduct);

        $this->assertDatabaseHas('products', $data);

        $webProduct->delete();

        $response = $this->actingAs($this->admin)
            ->postJson(route('api.products.store'), $data);

        $response->assertCreated()
            ->assertJsonPath('data.name', $data['name'])
            ->assertJsonPath('data.price', '1499.99');

        $apiProduct = Product::query()->sole();

        $apiState = $this->productState($apiProduct);

        $this->assertSame($webState, $apiState);

        $this->assertDatabaseHas('products', $data);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_web_and_api_update_produce_identical_database_state(): void
    {
        $originalData = $this->productData();

        $webProduct = Product::create($originalData);
        $apiProduct = Product::create($originalData);

        $updatedData = array_merge($originalData, [
            'name' => 'Updated Product',
            'description' => 'Updated product description',
            'price' => '1299.50',
            'stock' => 25,
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)
            ->post(route('products.update', $webProduct), [
                ...$updatedData,
                '_method' => 'PUT',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->actingAs($this->admin)
            ->putJson(
                route('api.products.update', $apiProduct),
                $updatedData
            )
            ->assertOk()
            ->assertJsonPath('data.name', 'Updated Product')
            ->assertJsonPath('data.price', '1299.50')
            ->assertJsonPath('data.stock', 25)
            ->assertJsonPath('data.is_active', false);

        $webState = $this->productState($webProduct->fresh());
        $apiState = $this->productState($apiProduct->fresh());

        $this->assertSame($webState, $apiState);

        $this->assertDatabaseHas('products', [
            'id' => $webProduct->id,
            ...$updatedData,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $apiProduct->id,
            ...$updatedData,
        ]);

        $this->assertDatabaseCount('products', 2);
    }
}