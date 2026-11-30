<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSecurityTest extends TestCase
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
            'is_active' => true,
        ]);
    }

    private function validData(): array
    {
        return [
            'category_id' => $this->category->id,
            'name' => 'Security Test Product',
            'description' => 'Security testing',
            'price' => '999.50',
            'stock' => 10,
            'is_active' => true,
        ];
    }

    public function test_web_rejects_invalid_product_data(): void
    {
        $data = array_merge($this->validData(), [
            'name' => '',
            'price' => -100,
            'stock' => -5,
        ]);

        $this->actingAs($this->admin)
            ->from(route('products.create'))
            ->post(route('products.store'), $data)
            ->assertRedirect(route('products.create'))
            ->assertSessionHasErrors([
                'name',
                'price',
                'stock',
            ]);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_api_rejects_invalid_product_data(): void
    {
        $data = array_merge($this->validData(), [
            'name' => '',
            'price' => -100,
            'stock' => -5,
        ]);

        $this->actingAs($this->admin)
            ->postJson(route('api.products.store'), $data)
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'price',
                'stock',
            ]);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_user_role_is_protected_from_mass_assignment(): void
    {
        $user = User::factory()->create();

        $user->fill([
            'name' => 'Updated Customer',
            'role' => 'admin',
        ]);

        $user->save();

        $this->assertSame('customer', $user->fresh()->role);

        $this->assertSame(
            'Updated Customer',
            $user->fresh()->name
        );

        $this->assertFalse($user->fresh()->isAdmin());
    }

    public function test_product_id_is_protected_from_mass_assignment(): void
    {
        $product = new Product();

        $product->fill([
            ...$this->validData(),
            'id' => 99999,
        ]);

        $product->save();

        $this->assertNotEquals(99999, $product->id);

        $this->assertDatabaseMissing('products', [
            'id' => 99999,
        ]);
    }

    public function test_review_approval_is_protected_from_mass_assignment(): void
    {
        $customer = User::factory()->create();
        $product = Product::create($this->validData());

        $review = new Review();

        $review->fill([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'rating' => 5,
            'comment' => 'Excellent product',
            'is_approved' => true,
        ]);

        $review->save();

        $this->assertFalse($review->fresh()->is_approved);

        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'is_approved' => false,
        ]);
    }

    public function test_product_attributes_have_correct_casts(): void
    {
        $product = Product::create([
            ...$this->validData(),
            'stock' => '10',
            'is_active' => 1,
        ])->fresh();

        $this->assertIsInt($product->category_id);
        $this->assertIsInt($product->stock);
        $this->assertIsBool($product->is_active);
        $this->assertIsString($product->price);
        $this->assertSame('999.50', $product->price);
    }

    public function test_review_attributes_have_correct_casts(): void
    {
        $customer = User::factory()->create();
        $product = Product::create($this->validData());

        $review = Review::create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'rating' => '5',
            'comment' => 'Test review',
        ])->fresh();

        $this->assertIsInt($review->user_id);
        $this->assertIsInt($review->product_id);
        $this->assertIsInt($review->rating);
        $this->assertIsBool($review->is_approved);
        $this->assertFalse($review->is_approved);
    }

    public function test_blade_escapes_potential_xss_content(): void
    {
        $payload = '<script>alert("XSS")</script>';

        $product = Product::create([
            ...$this->validData(),
            'description' => $payload,
        ]);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee($payload)
            ->assertDontSee($payload, false);
    }

    public function test_edit_form_contains_csrf_and_put_method(): void
    {
        $product = Product::create($this->validData());

        $this->actingAs($this->admin)
            ->get(route('products.edit', $product))
            ->assertOk()
            ->assertSee('name="_token"', false)
            ->assertSee('name="_method" value="PUT"', false);
    }
}