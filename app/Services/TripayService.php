<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class TripayService
{
    protected static function apiUrl(): string
    {
        return rtrim(env('TRIPAY_API_URL', 'https://tripay.co.id/api-sandbox/'), '/') . '/';
    }

    protected static function headers(): array
    {
        return [
            'Authorization' => 'Bearer ' . env('TRIPAY_API_KEY'),
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    /**
     * Create a Tripay transaction (invoice).
     *
     * $data expects keys:
     *  - merchant_ref (string) required
     *  - amount (int) required
     *  - method (string) required (example: 'BRIVA', 'DOKU', etc. depends on Tripay)
     *  - customer_name (string)
     *  - customer_email (string)
     *  - return_url (string) optional; default uses TRIPAY_CALLBACK_URL
     *  - order_items (array) optional; array of ['name'=>..., 'price'=>..., 'quantity'=>...]
     *
     * Returns decoded JSON response or throws Exception on failure.
     */
    public static function createTransaction(array $data)
    {
        try {
            $payload = [
                'method' => $data['method'] ?? null,
                'merchant_ref' => $data['merchant_ref'] ?? 'REF-' . time(),
                'amount' => (int) ($data['amount'] ?? 0),
                'customer_name' => $data['customer_name'] ?? null,
                'customer_email' => $data['customer_email'] ?? null,
                'return_url' => $data['return_url'] ?? env('TRIPAY_CALLBACK_URL'),
                'expired_time' => $data['expired_time'] ?? (time() + 24 * 60 * 60),
                'order_items' => $data['order_items'] ?? [],
            ];

            // signature: Tripay biasanya minta signature — sesuaikan menurut dokumentasi Tripay yang berlaku.
            // Default: tanda tangan hmac sha256 dari merchant_code + merchant_ref + amount menggunakan PRIVATE_KEY.
            $merchantCode = env('TRIPAY_MERCHANT_CODE');
            $merchantRef  = $payload['merchant_ref'] ?? '';
            $amount       = $payload['amount'] ?? 0;
            $privateKey   = env('TRIPAY_PRIVATE_KEY');

            $signature = hash_hmac('sha256', $merchantCode . $merchantRef . $amount, $privateKey);
            $payload['signature'] = $signature;

            // Debug log for signature
            Log::info('Tripay debug', [
                'merchant_code' => $merchantCode,
                'merchant_ref'  => $merchantRef,
                'amount'        => $amount,
                'signature'     => $signature,
            ]);

            $res = Http::withHeaders(self::headers())
                ->post(self::apiUrl() . 'transaction/create', $payload);

            if ($res->failed()) {
                Log::error('Tripay createTransaction failed', ['response' => $res->body(), 'payload' => $payload]);
                throw new Exception('Tripay: createTransaction request failed: ' . $res->body());
            }

            return $res->json();
        } catch (Exception $e) {
            Log::error('TripayService::createTransaction exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Verify Tripay callback signature using HMAC SHA256.
     *
     * Uses callback_secret from config for signature verification.
     * Payload must be raw JSON string for proper verification.
     *
     * Returns boolean.
     */
    public static function verifyCallback(string $rawPayload, string $receivedSignature): bool
    {
        if (empty($receivedSignature)) {
            Log::warning('Tripay callback verification failed: empty received signature');
            return false;
        }

        $callbackSecret = config('services.tripay.callback_secret');
        if (empty($callbackSecret)) {
            Log::error('Tripay callback verification failed: TRIPAY_CALLBACK_SECRET not configured');
            return false;
        }

        $computed = hash_hmac('sha256', $rawPayload, $callbackSecret);

        // Debug logging for signature verification
        Log::info('Tripay callback signature verification', [
            'received' => $receivedSignature,
            'computed' => $computed,
            'raw_payload' => $rawPayload,
            'callback_secret_length' => strlen($callbackSecret),
            'matches' => hash_equals($computed, $receivedSignature)
        ]);

        return hash_equals($computed, $receivedSignature);
    }

    /**
     * Legacy verify method for backward compatibility.
     * DEPRECATED: Use verifyCallback with raw payload instead.
     */
    public static function verifyCallbackLegacy(array $callbackData): bool
    {
        $receivedSignature = $callbackData['signature'] ?? $callbackData['sign'] ?? null;
        if (empty($receivedSignature)) return false;

        $merchantRef = $callbackData['merchant_ref'] ?? $callbackData['merchantRef'] ?? '';
        $status = $callbackData['status'] ?? '';
        $reference = $callbackData['reference'] ?? $callbackData['trx_id'] ?? ($callbackData['reference'] ?? '');

        $computed = hash_hmac('sha256', $merchantRef . $status . $reference, env('TRIPAY_PRIVATE_KEY'));

        return hash_equals($computed, $receivedSignature);
    }

    /**
     * Get transaction details from Tripay by reference (if API supports it).
     * Example endpoint name may vary; sesuaikan bila perlu.
     */
    public static function getTransaction(string $reference)
    {
        try {
            $url = self::apiUrl() . '/transaction/detail';

            // Debug log for URL, headers, and apiUrl
            Log::info('Tripay getTransaction URL', [
                'url' => $url,
                'ref' => $reference
            ]);
            Log::info('Tripay headers', self::headers());
            Log::info('Tripay apiUrl', [self::apiUrl()]);

            $res = Http::withHeaders(self::headers())
                ->get($url, ['reference' => $reference]);

            if ($res->failed()) {
                Log::error('Tripay getTransaction failed', [
                    'ref' => $reference,
                    'status' => $res->status(),
                    'body' => $res->body(),
                    'headers' => $res->headers()
                ]);
                throw new Exception('Tripay: getTransaction failed - Status: ' . $res->status() . ' - Body: ' . $res->body());
            }
            return $res->json();
        } catch (Exception $e) {
            Log::error('TripayService::getTransaction exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Alias for getTransaction - get transaction detail by reference
     */
    public static function getTransactionDetail(string $reference)
    {
        return self::getTransaction($reference);
    }

    /**
     * Get available payment methods from Tripay.
     */
    public static function getPaymentMethods()
    {
        try {
            $res = Http::withHeaders(self::headers())
                ->get(self::apiUrl() . 'payment');

            if ($res->failed()) {
                Log::error('Tripay getPaymentMethods failed', ['body' => $res->body()]);
                throw new Exception('Tripay: getPaymentMethods failed');
            }
            return $res->json();
        } catch (Exception $e) {
            Log::error('TripayService::getPaymentMethods exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Utility: curl / raw POST if needed (fallback).
     */
    public static function rawPost(string $path, array $payload)
    {
        $res = Http::withHeaders(self::headers())->post(self::apiUrl() . ltrim($path, '/'), $payload);
        return $res->json();
    }
}
