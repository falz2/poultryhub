<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_marketplace_and_orders_require_authentication(): void
    {
        $this->get('/marketplace')->assertRedirect('/login');
        $this->get('/orders')->assertRedirect('/login');
    }

    public function test_sellers_can_manage_listings_and_incoming_orders(): void
    {
        foreach (['farmer', 'supplier'] as $role) {
            $user = User::factory()->{$role}()->create();

            $this->actingAs($user)->get('/seller')->assertOk();
            $this->actingAs($user)->get('/seller/products')->assertOk();
            $this->actingAs($user)->get('/seller/products/create')->assertOk();
            $this->actingAs($user)->get('/seller/orders')->assertOk();
            $this->actingAs($user)->get('/seller/analytics')->assertOk();
        }
    }

    public function test_consumers_can_shop_but_cannot_access_seller_tools(): void
    {
        $consumer = User::factory()->consumer()->create();

        $this->actingAs($consumer)->get('/marketplace')->assertOk();
        $this->actingAs($consumer)->get('/cart')->assertOk();
        $this->actingAs($consumer)->get('/orders')->assertOk();
        $this->actingAs($consumer)->get('/seller')->assertForbidden();
        $this->actingAs($consumer)->get('/seller/products')->assertForbidden();
        $this->actingAs($consumer)->get('/seller/orders')->assertForbidden();
    }

    public function test_admin_is_separate_from_public_seller_roles(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/seller')->assertForbidden();
    }

    public function test_admin_can_search_accounts_and_moderate_marketplace_listings(): void
    {
        $admin = User::factory()->admin()->create();
        $seller = User::factory()->farmer()->create(['name' => 'Amina Farmer']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category' => 'poultry',
            'name' => 'Free-range eggs',
            'price' => 12000,
            'quantity' => 20,
            'unit' => 'tray',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get('/admin/users?search=Amina&role=farmer')
            ->assertOk()
            ->assertSee('Amina Farmer');

        $this->actingAs($admin)
            ->patch(route('admin.products.status', $product), ['approved' => '0'])
            ->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'status' => 'active', 'admin_approved' => false]);

        $this->actingAs($seller)
            ->put(route('seller.products.update', $product), [
                'category' => 'poultry',
                'name' => 'Free-range eggs',
                'price' => 12000,
                'quantity' => 20,
                'unit' => 'tray',
                'status' => 'active',
            ])
            ->assertRedirect(route('seller.products.index'));

        $this->actingAs(User::factory()->consumer()->create())
            ->get('/marketplace')
            ->assertOk()
            ->assertDontSee('Free-range eggs');

        $this->get(route('marketplace.show', $product))->assertNotFound();
        $this->withSession(['cart' => [$product->id => 1]])
            ->post('/checkout')
            ->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);

        $this->actingAs($admin)
            ->patch(route('admin.products.status', $product), ['approved' => '1'])
            ->assertRedirect(route('admin.products'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'status' => 'active', 'admin_approved' => true]);
    }

    public function test_non_admin_users_cannot_access_administration_tools(): void
    {
        $consumer = User::factory()->consumer()->create();

        $this->actingAs($consumer)->get('/admin/users')->assertForbidden();
        $this->actingAs($consumer)->get('/admin/products')->assertForbidden();
    }

    public function test_unknown_roles_are_denied_by_default(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('unknown', 'web'));

        $this->actingAs($user)->get('/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/seller')->assertForbidden();
    }
}
