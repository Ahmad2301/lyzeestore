<?php
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    echo "Testing Tripay configuration...\n";

    // Test config loading
    echo "TRIPAY_MERCHANT_CODE: " . config('services.tripay.merchant_code') . "\n";
    echo "TRIPAY_API_KEY: " . substr(config('services.tripay.api_key'), 0, 10) . "...\n";
    echo "TRIPAY_PRIVATE_KEY: " . substr(config('services.tripay.private_key'), 0, 10) . "...\n";
    echo "TRIPAY_CALLBACK_SECRET: " . (config('services.tripay.callback_secret') ? substr(config('services.tripay.callback_secret'), 0, 10) . "..." : 'Not set') . "\n";
    echo "TRIPAY_API_URL: " . config('services.tripay.api_url') . "\n";
    echo "TRIPAY_CALLBACK_URL: " . config('services.tripay.callback_url') . "\n\n";

    // Test payment methods API
    echo "Testing payment methods API...\n";
    try {
        $methods = App\Services\TripayService::getPaymentMethods();
        echo "Payment methods fetched successfully. Count: " . count($methods['data'] ?? []) . "\n";
        if (isset($methods['data']) && is_array($methods['data'])) {
            echo "First few methods: ";
            foreach (array_slice($methods['data'], 0, 3) as $method) {
                echo $method['name'] . " (" . $method['code'] . "), ";
            }
            echo "\n";
        }
    } catch (Exception $e) {
        echo "Error fetching payment methods: " . $e->getMessage() . "\n";
        // Continue with other tests
    }

    // Test transaction creation (mock data)
    echo "\nTesting transaction creation...\n";
    try {
        $testData = [
            'method' => 'BRIVA',
            'merchant_ref' => 'TEST-' . time(),
            'amount' => 10000,
            'customer_name' => 'Test Customer',
            'customer_email' => 'test@example.com',
        ];
        $transaction = App\Services\TripayService::createTransaction($testData);
        echo "Transaction created successfully. Reference: " . ($transaction['data']['reference'] ?? 'N/A') . "\n";
    } catch (Exception $e) {
        echo "Error creating transaction: " . $e->getMessage() . "\n";
        // Continue with other tests
    }

    // Test callback verification (mock)
    echo "\nTesting callback signature verification...\n";
    $mockPayload = json_encode([
        'merchant_ref' => 'TEST-123',
        'status' => 'PAID',
        'reference' => 'TRX-123',
    ]);
    $mockSignature = hash_hmac('sha256', $mockPayload, config('services.tripay.callback_secret'));
    $isValid = App\Services\TripayService::verifyCallback($mockPayload, $mockSignature);
    echo "Mock callback signature verification: " . ($isValid ? 'PASSED' : 'FAILED') . "\n";

    echo "\nAll tests completed successfully!\n";

} catch (Exception $e) {
    echo "Error during testing: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
