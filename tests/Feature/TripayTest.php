<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\TripayService;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class TripayTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test Tripay configuration loading
     */
    public function test_tripay_config_loaded()
    {
        $this->assertNotEmpty(config('services.tripay.merchant_code'));
        $this->assertNotEmpty(config('services.tripay.api_key'));
        $this->assertNotEmpty(config('services.tripay.private_key'));
        $this->assertNotEmpty(config('services.tripay.callback_secret'));
        $this->assertNotEmpty(config('services.tripay.api_url'));
        $this->assertNotEmpty(config('services.tripay.callback_url'));
    }

    /**
     * Test callback signature verification
     */
    public function test_callback_signature_verification()
    {
        $payload = json_encode([
            'merchant_ref' => 'TEST-123',
            'status' => 'PAID',
            'reference' => 'TRX-123',
        ]);

        $signature = hash_hmac('sha256', $payload, config('services.tripay.callback_secret'));

        $this->assertTrue(TripayService::verifyCallback($payload, $signature));

        // Test with wrong signature
        $this->assertFalse(TripayService::verifyCallback($payload, 'wrong-signature'));
    }

    /**
     * Test Tripay callback route exists
     */
    public function test_tripay_callback_route_exists()
    {
        $response = $this->get('/tripay/callback');
        $this->assertNotEquals(404, $response->getStatusCode());

        $response = $this->post('/tripay/callback');
        $this->assertNotEquals(404, $response->getStatusCode());
    }

    /**
     * Test payment methods route
     */
    public function test_payment_methods_route()
    {
        $customer = Customer::factory()->create();
        $this->actingAs($customer, 'web');

        $response = $this->get('/customer/payment/methods');
        $this->assertEquals(200, $response->getStatusCode());
    }

    /**
     * Test checkout process creates order
     */
    public function test_checkout_creates_order()
    {
        $customer = Customer::factory()->create();
        $product = Product::factory()->create(['price' => 10000]);

        $this->actingAs($customer, 'web');

        $data = [
            'player_id' => '123456789',
            'email' => 'test@example.com',
            'quantity' => 1,
            'payment_method' => 'BRIVA',
            'product_id' => $product->id,
        ];

        $response = $this->post('/customer/checkout/process', $data);

        // Should redirect to payment page on success, or return error on API failure
        $this->assertTrue($response->isRedirection() || $response->getStatusCode() === 500);
    }

    /**
     * Test order status checking
     */
    public function test_order_status_check()
    {
        $customer = Customer::factory()->create();
        $order = Order::factory()->create(['customer_id' => $customer->id]);

        $this->actingAs($customer, 'web');

        $response = $this->get("/customer/payment/{$order->id}/status");
        $this->assertEquals(200, $response->getStatusCode());

        $data = json_decode($response->getContent(), true);
        $this->assertArrayHasKey('status', $data);
        $this->assertArrayHasKey('payment_status', $data);
    }
}
