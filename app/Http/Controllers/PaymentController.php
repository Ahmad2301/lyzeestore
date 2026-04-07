<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use App\Services\TripayService;
use App\Services\DigiflazzService;
use App\Models\Order;
use App\Models\Customer;
use App\Mail\OrderApprovedMail;
use App\Mail\OrderRejectedMail;
use App\Http\Requests\TripayCallbackRequest;
use Exception;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments (orders with payment info).
     */
    public function index()
    {
        $payments = Order::with('customer')->paginate(15);
        return view('admin.payments.index', compact('payments'));
    }
    /**
     * Tripay callback handler.
     * - verify HMAC SHA256 signature from X-Callback-Signature header
     * - update order payment_status
     * - if paid and order type is digital/digiflazz -> processDigiflazzOrder()
     * - send email based on status (PAID -> success, FAILED -> rejected)
     */
    public function tripayCallback(TripayCallbackRequest $request)
    {
        // Get raw JSON payload for signature verification
        $rawPayload = $request->getRawPayload();
        $receivedSignature = $request->getCallbackSignature();

        Log::info('Tripay callback received', ['raw_payload' => $rawPayload, 'signature' => $receivedSignature]);

        // Verify signature using HMAC SHA256 with callback_secret
        if (!TripayService::verifyCallback($rawPayload, $receivedSignature)) {
            Log::warning('Tripay callback signature mismatch', ['raw_payload' => $rawPayload, 'signature' => $receivedSignature]);
            return response()->json(['status' => 'error', 'message' => 'invalid signature'], 400);
        }

        // Decode payload after verification
        $payload = json_decode($rawPayload, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Tripay callback invalid JSON payload', ['raw_payload' => $rawPayload]);
            return response()->json(['status' => 'error', 'message' => 'invalid json payload'], 400);
        }

        // Ambil merchant_ref (ref_id) dari payload
        $ref = $payload['merchant_ref'] ?? $payload['merchantRef'] ?? $payload['merchant_reference'] ?? null;
        $statusRaw = strtolower($payload['status'] ?? '');

        if (!$ref) {
            Log::error('Tripay callback missing merchant_ref', ['payload' => $payload]);
            return response()->json(['status' => 'error', 'message' => 'missing merchant_ref'], 400);
        }

        DB::beginTransaction();
        try {
            $order = Order::where('ref_id', $ref)->lockForUpdate()->first();

            if (!$order) {
                Log::error('Order not found for Tripay callback', ['ref' => $ref]);
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'order not found'], 404);
            }

            // Update payment status and handle email based on status
            $paidStatuses = ['paid', 'capture', 'settlement', 'success', 'settled'];
            $failedStatuses = ['failed', 'cancelled', 'expired', 'deny'];

            if (in_array($statusRaw, $paidStatuses, true)) {
                $order->payment_status = 'paid';
                $order->status = 'paid';
                $order->payment_gateway_response = json_encode($payload);
                $order->save();

                // If order type is digital/digiflazz, process Digiflazz order
                if (in_array($order->order_type, ['digital', 'digiflazz'])) {
                    Log::info('Order marked paid, calling Digiflazz', ['order_id' => $order->id, 'ref' => $order->ref_id]);

                    try {
                        $this->processDigiflazzOrder($order);
                    } catch (Exception $e) {
                        Log::error('Digiflazz order failed', ['err' => $e->getMessage(), 'order' => $order->id]);
                        $order->digiflazz_response = json_encode(['error' => $e->getMessage()]);
                        $order->status = 'digiflazz_error';
                        $order->save();
                    }
                }

                // Send success email
                try {
                    Mail::to($order->customer->email)->send(new OrderApprovedMail($order));
                } catch (Exception $e) {
                    Log::error('Failed to send success email', ['order_id' => $order->id, 'error' => $e->getMessage()]);
                }

                DB::commit();
                return response()->json(['status' => 'ok', 'message' => 'handled tripay callback'], 200);

            } elseif (in_array($statusRaw, $failedStatuses, true)) {
                $order->payment_status = 'failed';
                $order->status = 'failed';
                $order->payment_gateway_response = json_encode($payload);
                $order->save();

                // Send rejected email
                try {
                    Mail::to($order->customer->email)->send(new OrderRejectedMail($order));
                } catch (Exception $e) {
                    Log::error('Failed to send rejected email', ['order_id' => $order->id, 'error' => $e->getMessage()]);
                }

                DB::commit();
                return response()->json(['status' => 'ok', 'message' => 'handled tripay callback'], 200);

            } else {
                // Other statuses - just update payment_gateway_response
                $order->payment_gateway_response = json_encode($payload);
                $order->save();
                DB::commit();
                return response()->json(['status' => 'ok', 'message' => 'status updated'], 200);
            }
        } catch (Exception $e) {
            Log::error('Exception handling Tripay callback', ['err' => $e->getMessage()]);
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'internal error'], 500);
        }
    }

    /**
     * Digiflazz callback handler.
     * - update order status berdasarkan notifikasi dari Digiflazz
     * - jika status sukses -> simpan SN/token dan email customer
     */
    public function digiflazzCallback(Request $request)
    {
        $payload = $request->all();
        Log::info('Digiflazz callback received', ['payload' => $payload]);

        // Ambil ref_id dari payload
        $ref = $payload['ref_id'] ?? $payload['refId'] ?? $payload['ref'] ?? ($payload['data']['ref_id'] ?? null);
        $statusRaw = strtolower($payload['status'] ?? $payload['data']['status'] ?? '');

        if (!$ref) {
            Log::error('Digiflazz callback missing ref_id', ['payload' => $payload]);
            return response()->json(['status' => 'error', 'message' => 'missing ref_id'], 400);
        }

        DB::beginTransaction();
        try {
            $order = Order::where('ref_id', $ref)->lockForUpdate()->first();

            if (!$order) {
                Log::error('Order not found for Digiflazz callback', ['ref' => $ref]);
                DB::rollBack();
                return response()->json(['status' => 'error', 'message' => 'order not found'], 404);
            }

            // simpan raw response
            $order->digiflazz_callback = json_encode($payload);

            // Cek status hasil topup
            if (strpos($statusRaw, 'sukses') !== false || strpos($statusRaw, 'success') !== false || strpos($statusRaw, 'berhasil') !== false || ($payload['rc'] ?? '') === '00') {
                // ambil SN/token bila tersedia
                $sn = $payload['data']['sn'] ?? $payload['data']['serial'] ?? $payload['data']['message'] ?? ($payload['sn'] ?? null);
                if ($sn) {
                    $order->sn = is_array($sn) ? json_encode($sn) : $sn;
                }
                $order->status = 'success';
                $order->save();

                // kirim email ke customer
                $this->notifyCustomerWithSN($order);

                DB::commit();
                return response()->json(['status' => 'ok', 'message' => 'order updated to success'], 200);
            }

            // jika gagal / pending
            $order->status = $payload['data']['status'] ?? $payload['status'] ?? 'processing';
            $order->save();

            DB::commit();
            return response()->json(['status' => 'ok', 'message' => 'order updated'], 200);
        } catch (Exception $e) {
            Log::error('Exception handling Digiflazz callback', ['err' => $e->getMessage()]);
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'internal error'], 500);
        }
    }

    /**
     * Manual trigger (opsional) untuk memaksa kirim order ke Digiflazz.
     * Berguna saat debugging/test.
     */
    public function triggerDigiflazzManual(Order $order)
    {
        try {
            if ($order->payment_status !== 'paid') {
                return response()->json(['status' => 'error', 'message' => 'payment not paid'], 400);
            }

            $resp = DigiflazzService::order(
                $order->ref_id,
                $order->buyer_sku_code ?? $order->product_sku ?? '',
                $order->customer_no ?? $order->destination ?? ''
            );

            // update response minimal
            $order->digiflazz_response = json_encode($resp);
            $order->save();

            return response()->json(['status' => 'ok', 'resp' => $resp], 200);
        } catch (Exception $e) {
            Log::error('Manual Digiflazz trigger error', ['err' => $e->getMessage(), 'order' => $order->id]);
            return response()->json(['status' => 'error', 'message' => 'trigger failed'], 500);
        }
    }

    /**
     * Process Digiflazz order (topup game).
     */
    protected function processDigiflazzOrder(Order $order)
    {
        try {
            $digiflazzResp = DigiflazzService::order(
                $order->ref_id,
                $order->buyer_sku_code ?? $order->product->sku ?? '',
                $order->customer_no ?? $order->target ?? ''
            );

            // Simpan response raw
            $order->digiflazz_response = json_encode($digiflazzResp);

            // Cek respon sederhana untuk menandai apakah request berhasil diterima
            if (is_array($digiflazzResp)) {
                $statusField = strtolower($digiflazzResp['data']['status'] ?? $digiflazzResp['status'] ?? '');
                if (strpos($statusField, 'sukses') !== false || strpos($statusField, 'success') !== false || ($digiflazzResp['rc'] ?? '') === '00') {
                    // ambil SN/Token bila tersedia
                    $sn = $digiflazzResp['data']['sn'] ?? $digiflazzResp['data']['serial'] ?? $digiflazzResp['data']['message'] ?? null;
                    if ($sn) {
                        $order->sn = is_array($sn) ? json_encode($sn) : $sn;
                    }
                    $order->status = 'success';
                } else {
                    // masih pending / processing
                    $order->status = 'processing';
                }
            } else {
                $order->status = 'processing';
            }

            $order->save();

        } catch (Exception $e) {
            Log::error('Digiflazz order failed in callback', ['err' => $e->getMessage(), 'order' => $order->id]);
            $order->digiflazz_response = json_encode(['error' => $e->getMessage()]);
            $order->status = 'digiflazz_error';
            $order->save();
            throw $e; // Re-throw to be caught in the calling method
        }
    }

    /**
     * Kirim email sederhana berisi SN/token ke customer.
     * Gunakan Mailable yang proper di implementasi produksi.
     */
    protected function notifyCustomerWithSN(Order $order)
    {
        try {
            $customer = $order->customer ?? Customer::find($order->customer_id);
            if (!$customer || empty($customer->email)) {
                Log::warning('notifyCustomerWithSN: customer email not found', ['order' => $order->id]);
                return false;
            }

            $subject = "Topup selesai - Order {$order->ref_id}";
            $body = "Halo {$customer->name},\n\nTopup untuk order *{$order->ref_id}* sudah selesai.\n\nSN / Token:\n{$order->sn}\n\nTerima kasih sudah berbelanja di store kami.\n\nSalam,\nLyzeeStore";

            Mail::raw($body, function ($message) use ($customer, $subject) {
                $message->to($customer->email)
                    ->subject($subject);
            });

            Log::info('SN email sent', ['order' => $order->id, 'email' => $customer->email]);
            return true;
        } catch (Exception $e) {
            Log::error('Failed sending SN email', ['err' => $e->getMessage(), 'order' => $order->id]);
            return false;
        }
    }
}
