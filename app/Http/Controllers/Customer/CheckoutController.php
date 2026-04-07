<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\TripayService;
use App\Models\Product;
use App\Models\Order;
use App\Models\PaymentMethod;
use Exception;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        // Get parameters from URL
        $playerId = $request->get('player_id');
        $quantity = $request->get('quantity', 1);
        $productId = $request->get('product_id');
        $productName = $request->get('product_name');
        $productPrice = $request->get('product_price');
        $productDescription = $request->get('product_description');
        $productCategory = $request->get('product_category');

        // If we have product_id, get from database
        if ($productId) {
            $product = Product::find($productId);
            if ($product) {
                $productName = $product->name;
                $productPrice = $product->price;
                $productDescription = $product->description;
                $productCategory = $product->category;
            }
        }

        // Calculate total
        $total = $productPrice * $quantity;

        // Get active payment methods
        $paymentMethods = PaymentMethod::active()->get();

        // Pass all data to view
        return view('customer.checkout.index', compact(
            'playerId',
            'quantity',
            'productId',
            'productName',
            'productPrice',
            'productDescription',
            'productCategory',
            'total',
            'paymentMethods'
        ));
    }

    public function process(Request $request)
    {
        // Check for CSRF token mismatch
        if ($request->session()->has('_token') && $request->input('_token') !== $request->session()->get('_token')) {
            return redirect()->route('customer.checkout')
                ->withInput()
                ->withErrors(['csrf' => 'Sesi telah kedaluwarsa. Silakan coba lagi.']);
        }

        $request->validate([
            'player_id' => 'required|string',
            'email' => 'required|email',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|string',
            'product_id' => 'required|integer|exists:products,id'
        ]);

        try {
            $product = Product::findOrFail($request->product_id);
            $customer = Auth::guard('web')->user();

            // Calculate total
            $total = $product->price * $request->quantity;

            // Generate reference ID
            $refId = 'ORD-' . time() . '-' . rand(1000, 9999);

            // Create order in database
            $order = Order::create([
                'customer_id' => $customer->id,
                'product_id' => $product->id,
                'qty' => $request->quantity,
                'price' => $product->price,
                'ref_id' => $refId,
                'payment_method' => $request->payment_method,
                'payment_status' => 'unpaid',
                'target' => $request->player_id,
                'buyer_sku_code' => $product->sku ?? '',
                'customer_no' => $request->player_id,
                'total' => $total,
                'status' => 'pending',
                'notes' => json_encode([
                    'email' => $request->email,
                    'phone' => $request->phone ?? null
                ])
            ]);

            // Create Tripay transaction
            $tripayData = [
                'method' => $request->payment_method,
                'merchant_ref' => $refId,
                'amount' => $total,
                'customer_name' => $customer->name,
                'customer_email' => $request->email,
                'order_items' => [
                    [
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $request->quantity
                    ]
                ]
            ];

            $tripayResponse = TripayService::createTransaction($tripayData);

            if (isset($tripayResponse['success']) && $tripayResponse['success']) {
                // Update order with payment URL
                $order->payment_url = $tripayResponse['data']['checkout_url'] ?? '';
                $order->payment_gateway_response = json_encode($tripayResponse);
                $order->save();

                return redirect()->route('customer.payment', ['id' => $order->id]);
            } else {
                throw new Exception('Failed to create payment transaction');
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process order: ' . $e->getMessage()
            ], 500);
        }
    }

    public function paymentMethods()
    {
        try {
            // Get payment methods from Tripay API
            $tripayResponse = TripayService::getPaymentMethods();

            if (isset($tripayResponse['success']) && $tripayResponse['success']) {
                $methods = [];
                foreach ($tripayResponse['data'] as $method) {
                    $methods[] = [
                        'code' => $method['code'],
                        'name' => $method['name'],
                        'description' => $method['description'] ?? 'Metode pembayaran',
                        'icon_url' => $method['icon_url'] ?? null
                    ];
                }
                return response()->json($methods);
            } else {
                // Fallback to hardcoded methods if API fails
                return $this->getFallbackPaymentMethods();
            }
        } catch (Exception $e) {
            // Log error and return fallback methods
            \Illuminate\Support\Facades\Log::error('Failed to load payment methods from Tripay: ' . $e->getMessage());
            return $this->getFallbackPaymentMethods();
        }
    }

    private function getFallbackPaymentMethods()
    {
        // Return available payment methods as fallback
        $methods = [
            [
                'code' => 'BRIVA',
                'name' => 'BRI Virtual Account',
                'description' => 'Bayar dengan Virtual Account BRI',
                'icon_url' => 'https://tripay.co.id/images/payment-method/bri.png'
            ],
            [
                'code' => 'MANDIRIVA',
                'name' => 'Mandiri Virtual Account',
                'description' => 'Bayar dengan Virtual Account Mandiri',
                'icon_url' => 'https://tripay.co.id/images/payment-method/mandiri.png'
            ],
            [
                'code' => 'BCAVA',
                'name' => 'BCA Virtual Account',
                'description' => 'Bayar dengan Virtual Account BCA',
                'icon_url' => 'https://tripay.co.id/images/payment-method/bca.png'
            ],
            [
                'code' => 'QRIS',
                'name' => 'QRIS',
                'description' => 'Bayar dengan QRIS',
                'icon_url' => 'https://tripay.co.id/images/payment-method/qris.png'
            ],
            [
                'code' => 'OVO',
                'name' => 'OVO',
                'description' => 'Bayar dengan OVO',
                'icon_url' => 'https://tripay.co.id/images/payment-method/ovo.png'
            ],
            [
                'code' => 'DANA',
                'name' => 'DANA',
                'description' => 'Bayar dengan DANA',
                'icon_url' => 'https://tripay.co.id/images/payment-method/dana.png'
            ]
        ];

        return response()->json($methods);
    }

    public function showPayment($id)
    {
        $order = Order::findOrFail($id);

        // Get detailed transaction info from Tripay API
        try {
            $tripayDetail = TripayService::getTransactionDetail($order->ref_id);
        } catch (Exception $e) {
            // If API fails, show order with empty tripay detail
            $tripayDetail = ['success' => false, 'message' => 'Unable to load payment details'];
        }

        return view('customer.payment', compact('order', 'tripayDetail'));
    }

    public function checkPaymentStatus($id)
    {
        $order = Order::findOrFail($id);

        // Get latest status from Tripay API
        try {
            $tripayDetail = TripayService::getTransactionDetail($order->ref_id);

            if (isset($tripayDetail['success']) && $tripayDetail['success']) {
                $status = $tripayDetail['data']['status'] ?? 'pending';

                // Update order status based on Tripay response
                if ($status === 'PAID') {
                    $order->status = 'paid';
                    $order->payment_status = 'paid';
                } elseif ($status === 'EXPIRED') {
                    $order->status = 'expired';
                    $order->payment_status = 'expired';
                } elseif ($status === 'FAILED') {
                    $order->status = 'failed';
                    $order->payment_status = 'failed';
                }

                $order->save();
            }

            return response()->json([
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'tripay_status' => $tripayDetail['data']['status'] ?? null
            ]);
        } catch (Exception $e) {
            // Return current order status if API fails
            return response()->json([
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'tripay_status' => 'unknown',
                'error' => 'Unable to check payment status'
            ]);
        }
    }
}
