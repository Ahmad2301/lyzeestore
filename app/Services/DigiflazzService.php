<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class DigiflazzService
{
    protected static function apiUrl(): string
    {
        // Gunakan endpoint resmi Digiflazz production
        return env('DIGIFLAZZ_BASE_URL', 'https://api.digiflazz.com/v1');
    }

    protected static function apiKey(): string
    {
        $key = env('DIGIFLAZZ_API_KEY');
        if (!$key) {
            throw new Exception('DIGIFLAZZ_API_KEY environment variable is not set');
        }
        return $key;
    }

    protected static function username(): string
    {
        $username = env('DIGIFLAZZ_USERNAME');
        if (!$username) {
            throw new Exception('DIGIFLAZZ_USERNAME environment variable is not set');
        }
        return $username;
    }

    /**
     * Cek saldo akun Digiflazz
     */
    public static function cekSaldo()
    {
        try {
            $key = self::apiKey();
            $username = self::username();
            $sign = md5($username . $key . 'depo');

            $payload = [
                'cmd' => 'deposit',
                'username' => $username,
                'sign' => $sign,
            ];

            $res = Http::post(self::apiUrl() . '/cek-saldo', $payload);

            if ($res->failed()) {
                Log::error('Digiflazz cekSaldo failed', ['payload' => $payload, 'body' => $res->body()]);
                throw new Exception('Digiflazz: cekSaldo request failed');
            }

            return $res->json();
        } catch (Exception $e) {
            Log::error('DigiflazzService::cekSaldo exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Ambil daftar harga / produk dari Digiflazz
     */
    public static function priceList()
    {
        try {
            $payload = [
                'cmd' => 'prepaid',
                'username' => self::username(),
                'sign' => md5(self::username() . self::apiKey() . 'pricelist')
            ];

            $res = Http::post(self::apiUrl() . '/price-list', $payload);

            if ($res->failed()) {
                Log::error('Digiflazz priceList failed', ['body' => $res->body()]);
                throw new Exception('Digiflazz: priceList request failed');
            }

            return $res->json();
        } catch (Exception $e) {
            Log::error('DigiflazzService::priceList exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Membuat pesanan baru ke Digiflazz
     */
    public static function order(string $ref_id, string $buyer_sku_code, string $customer_no)
    {
        try {
            $key = self::apiKey();
            $username = self::username();
            $sign = md5($username . $key . $ref_id);

            $payload = [
                'username' => $username,
                'buyer_sku_code' => $buyer_sku_code,
                'customer_no' => $customer_no,
                'ref_id' => $ref_id,
                'sign' => $sign
            ];

            $res = Http::post(self::apiUrl() . '/transaction', $payload);

            if ($res->failed()) {
                Log::error('Digiflazz order failed', ['payload' => $payload, 'body' => $res->body()]);
                return ['error' => true, 'status' => $res->status(), 'body' => $res->body()];
            }

            return $res->json();
        } catch (Exception $e) {
            Log::error('DigiflazzService::order exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    /**
     * Cek status transaksi berdasarkan ref_id
     */
    public static function status(string $ref_id)
    {
        try {
            $key = self::apiKey();
            $username = self::username();
            $sign = md5($username . $key . $ref_id);

            $payload = [
                'username' => $username,
                'ref_id' => $ref_id,
                'sign' => $sign
            ];

            $res = Http::post(self::apiUrl() . '/check-status', $payload);

            if ($res->failed()) {
                Log::error('Digiflazz status failed', ['payload' => $payload, 'body' => $res->body()]);
                throw new Exception('Digiflazz: status request failed');
            }

            return $res->json();
        } catch (Exception $e) {
            Log::error('DigiflazzService::status exception', ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
