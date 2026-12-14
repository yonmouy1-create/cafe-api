<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CoffeeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CafeApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CoffeeSeeder::class);
    }

    /** Sanctum caches the resolved user per app instance; reset it between requests so tokens can alternate. */
    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null)
    {
        $this->app['auth']->forgetGuards();

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    private function login(string $email = 'maya.lin@brewcafe.co'): string
    {
        return $this->postJson('/api/login', ['email' => $email, 'password' => 'password'])
            ->assertOk()->json('token');
    }

    public function test_menu_filters_and_search(): void
    {
        $this->getJson('/api/menu-items')->assertOk()->assertJsonCount(7, 'data');
        $this->getJson('/api/menu-items?category=Bakery')->assertJsonCount(2, 'data');
        $this->getJson('/api/menu-items?search=matcha')->assertJsonCount(1, 'data');
        $this->getJson('/api/menu-items?popular=1')->assertJsonCount(1, 'data');
        $this->getJson('/api/menu-items/1')->assertJsonPath('data.sizes.1.price', 5.25)
            ->assertJsonPath('data.is_favorite', false);
    }

    public function test_full_customer_flow(): void
    {
        $h = ['Authorization' => 'Bearer '.$this->login()];

        $this->getJson('/api/cart')->assertUnauthorized();

        // Product detail: size Medium, oat milk, then favourite it
        $this->postJson('/api/cart', ['menu_item_id' => 1, 'size' => 'Medium', 'milk' => 'Oat Milk'], $h)->assertCreated();
        $this->postJson('/api/menu-items/1/favorite', [], $h)->assertJson(['is_favorite' => true]);
        $this->getJson('/api/menu-items/1', $h)->assertJsonPath('data.is_favorite', true);

        // Menu "Add" on croissant (no options)
        $cart = $this->postJson('/api/cart', ['menu_item_id' => 5], $h)->assertCreated()->json();
        $this->assertSame(9.5, $cart['subtotal']);
        $this->assertSame(11.5, $cart['total']);
        $this->assertSame(2, $cart['items_count']);

        // +/- and remove
        $id = $cart['items'][0]['id'];
        $cart = $this->putJson("/api/cart/$id", ['quantity' => 2], $h)->json();
        $this->assertSame(14.75, $cart['subtotal']);
        $this->deleteJson("/api/cart/{$cart['items'][1]['id']}", [], $h)->assertOk()->assertJsonCount(1, 'items');
        $this->postJson('/api/cart', ['menu_item_id' => 5], $h);
        $this->postJson('/api/cart', ['menu_item_id' => 1, 'size' => 'Huge'], $h)->assertUnprocessable();

        // Checkout (delivery)
        $this->postJson('/api/orders', ['fulfillment_type' => 'delivery', 'customer_name' => 'Maya Lin', 'phone' => '+1 415'], $h)
            ->assertUnprocessable(); // address required
        $order = $this->postJson('/api/orders', [
            'fulfillment_type' => 'delivery', 'customer_name' => 'Maya Lin',
            'phone' => '+1 (415) 555-0194', 'address' => '128 Oak Street', 'notes' => 'Extra hot',
        ], $h)->assertCreated()->json();
        $this->assertSame(14.75 + 2.0, $order['total_price']); // 2x latte + croissant + delivery
        $this->assertSame('pending', $order['status']);
        $this->assertCount(2, $order['items']);
        $this->getJson('/api/cart', $h)->assertJsonCount(0, 'items');
        $this->postJson('/api/orders', [], $h)->assertUnprocessable();

        // History + cancel
        $this->getJson('/api/orders', $h)->assertJsonCount(1, 'data');
        $this->postJson("/api/orders/{$order['id']}/cancel", [], $h)->assertOk()->assertJsonPath('data.status', 'cancelled');

        // Pickup: no delivery fee
        $this->postJson('/api/cart', ['menu_item_id' => 5], $h);
        $this->postJson('/api/orders', ['fulfillment_type' => 'pickup', 'customer_name' => 'Maya', 'phone' => '1'], $h)
            ->assertCreated()->assertJsonPath('data.total_price', 4.25)->assertJsonPath('data.address', null);

        // Profile
        $this->putJson('/api/me', ['address' => '1 New St'], $h)->assertJsonPath('address', '1 New St');
        $this->getJson('/api/me', $h)->assertJsonPath('favorites.0', 'Caramel Oat Latte')->assertJsonPath('orders_count', 2);
        $this->postJson('/api/logout', [], $h)->assertOk();
    }

    public function test_register_and_admin_permissions(): void
    {
        $this->postJson('/api/register', [
            'name' => 'New', 'email' => 'new@x.co', 'password' => 'secret123', 'password_confirmation' => 'secret123',
        ])->assertCreated()->assertJsonStructure(['token', 'user']);

        $user = ['Authorization' => 'Bearer '.$this->login()];
        $this->postJson('/api/categories', ['name' => 'X'], $user)->assertForbidden();
        $this->postJson('/api/menu-items', [], $user)->assertForbidden();

        $admin = ['Authorization' => 'Bearer '.$this->login('admin@brewcafe.co')];
        $this->postJson('/api/categories', ['name' => 'Cold Brew'], $admin)->assertCreated();
        $this->postJson('/api/menu-items', ['category_id' => 1, 'name' => 'Flat White', 'price' => 4.0], $admin)->assertCreated();

        // user places an order, admin advances it
        $this->postJson('/api/cart', ['menu_item_id' => 5], $user);
        $oid = $this->postJson('/api/orders', ['fulfillment_type' => 'pickup', 'customer_name' => 'M', 'phone' => '1'], $user)->json('data.id');
        $this->putJson("/api/orders/$oid/status", ['status' => 'preparing'], $user)->assertForbidden();
        $this->putJson("/api/orders/$oid/status", ['status' => 'preparing'], $admin)->assertOk()->assertJsonPath('data.status', 'preparing');
        $this->postJson("/api/orders/$oid/cancel", [], $user)->assertUnprocessable();
        $this->getJson('/api/orders?all=1', $admin)->assertJsonCount(1, 'data');
    }
}
