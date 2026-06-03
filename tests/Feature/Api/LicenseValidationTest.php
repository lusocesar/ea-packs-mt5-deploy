<?php

namespace Tests\Feature\Api;

use App\Models\License;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LicenseValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_license_returns_obfuscated_response(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price_cents' => 9700]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'paid',
        ]);
        $license = License::factory()->create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'product_id' => $product->id,
            'account_numbers' => ['12345'],
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/license/validate', [
            'license_key' => $license->license_key,
            'account_number' => '12345',
            'product_id' => (string) $product->id,
        ]);

        $response->assertOk()
            ->assertJsonStructure(['s', 'e', 'p'])
            ->assertJsonFragment(['s' => 'v']);
    }

    public function test_invalid_account_returns_error(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'paid',
        ]);
        $license = License::factory()->create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'product_id' => $product->id,
            'account_numbers' => ['12345'],
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/license/validate', [
            'license_key' => $license->license_key,
            'account_number' => '99999',
            'product_id' => (string) $product->id,
        ]);

        $response->assertOk()
            ->assertJsonFragment(['s' => 'i']);
    }

    public function test_revoked_license_returns_revoked_status(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'paid',
        ]);
        $license = License::factory()->create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'product_id' => $product->id,
            'account_numbers' => ['12345'],
            'is_active' => false,
        ]);

        $response = $this->postJson('/api/license/validate', [
            'license_key' => $license->license_key,
            'account_number' => '12345',
            'product_id' => (string) $product->id,
        ]);

        $response->assertOk()
            ->assertJsonFragment(['s' => 'r']);
    }

    public function test_banned_account_returns_banned_status(): void
    {
        \App\Models\Blacklist::create([
            'type' => 'account_number',
            'value' => '12345',
            'reason' => 'Test ban',
            'banned_at' => now(),
        ]);

        $response = $this->postJson('/api/license/validate', [
            'license_key' => 'TEST-KEY',
            'account_number' => '12345',
            'product_id' => '1',
        ]);

        $response->assertOk()
            ->assertJsonFragment(['s' => 'b']);
    }
}
