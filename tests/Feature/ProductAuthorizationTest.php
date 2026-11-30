<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private Product $product;
    private array $data;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        $this->admin->forceFill([
            'role' => 'admin',
        ])->save();

        $this->customer = User::factory()->create();

        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);

        $this->data = [
            'category_id' => $category->id,
            'name' => 'Test Product',
            'description' => 'Authorization test',
            'price' => '999.00',
            'stock' => 10,
            'is_active' => true,
        ];

        $this->product = Product::create($this->data);
    }

    public function test_guest_can_view_catalog(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee($this->product->name);
    }

    public function test_guest_cannot_access_create_form(): void
    {
        $this->get(route('products.create'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_api(): void
    {
        $this->getJson(route('api.products.index'))
            ->assertUnauthorized();
    }

    public function test_admin_can_access_management_forms(): void
    {
        $this->actingAs($this->admin)
            ->get(route('products.create'))
            ->assertOk();

        $this->get(route('products.edit', $this->product))
            ->assertOk();
    }

    public function test_customer_cannot_access_management_forms(): void
    {
        $this->actingAs($this->customer)
            ->get(route('products.create'))
            ->assertForbidden();

        $this->get(route('products.edit', $this->product))
            ->assertForbidden();
    }

    public function test_customer_cannot_modify_products_via_web(): void
    {
        $modifiedData = array_merge($this->data, [
            'name' => 'Unauthorized Product',
            'stock' => 100,
        ]);

        $this->actingAs($this->customer)
            ->post(route('products.store'), $modifiedData)
            ->assertForbidden();

        $this->put(
            route('products.update', $this->product),
            $modifiedData
        )->assertForbidden();

        $this->delete(
            route('products.destroy', $this->product)
        )->assertForbidden();

        $this->assertDatabaseCount('products', 1);

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            ...$this->data,
        ]);
    }

    public function test_customer_cannot_modify_products_via_api(): void
    {
        $modifiedData = array_merge($this->data, [
            'name' => 'Unauthorized API Product',
            'stock' => 100,
        ]);

        $this->actingAs($this->customer)
            ->postJson(route('api.products.store'), $modifiedData)
            ->assertForbidden();

        $this->putJson(
            route('api.products.update', $this->product),
            $modifiedData
        )->assertForbidden();

        $this->deleteJson(
            route('api.products.destroy', $this->product)
        )->assertForbidden();

        $this->assertDatabaseCount('products', 1);

        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            ...$this->data,
        ]);
    }

    public function test_customer_cannot_view_inactive_product(): void
    {
        $this->product->update([
            'is_active' => false,
        ]);

        $this->actingAs($this->customer)
            ->get(route('products.show', $this->product))
            ->assertForbidden();

        $this->getJson(
            route('api.products.show', $this->product)
        )->assertForbidden();
    }

    public function test_admin_can_view_inactive_product(): void
    {
        $this->product->update([
            'is_active' => false,
        ]);

        $this->actingAs($this->admin)
            ->get(route('products.show', $this->product))
            ->assertOk();

        $this->getJson(
            route('api.products.show', $this->product)
        )->assertOk();
    }
}