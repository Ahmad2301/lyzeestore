<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\OrderCompletedMail;
use App\Mail\OrderApprovedMail;
use App\Mail\OrderRejectedMail;
use App\Services\DigiflazzService;
use Exception;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index()
    {
        $orders = Order::with('customer')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new order.
     */
    public function create()
    {
        // Optional: admin bisa input manual order
        return view('admin.orders.create');
    }

    /**
     * Store a newly created order in storage.
     */
    public function store(Request $request)
    {
        // Implementasi jika admin mau input manual order
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'product_id'  => 'required|exists:products,id',
            'qty'         => 'required|integer|min:1',
            'price'       => 'required|numeric|min:0',
            'status'      => 'required|string|in:pending,paid,processing,success,failed,cancelled',
            'order_type'  => 'required|string|in:manual,digital',
        ]);

        $order = Order::create([
            'customer_id'   => $request->customer_id,
            'product_id'    => $request->product_id,
            'qty'           => $request->qty,
            'price'         => $request->price,
            'amount'        => $request->qty * $request->price,
            'status'        => $request->status,
            'order_type'    => $request->order_type,
            'manual_status' => $request->order_type === 'manual' ? 'waiting' : null,
            'ref_id'        => 'ORD' . strtoupper(uniqid()),
        ]);

        return redirect()->route('admin.orders.index')->with('success', 'Order berhasil dibuat.');
    }

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        $order->load('customer');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified order.
     */
    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified order in storage.
     */
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status'        => 'required|string|in:pending,paid,processing,success,failed,cancelled,rejected',
            'manual_status' => 'nullable|string|in:waiting,approved,rejected',
        ]);

        $oldStatus = $order->status;
        $oldManualStatus = $order->manual_status;

        $order->update([
            'status'        => $request->status,
            'manual_status' => $request->manual_status,
        ]);

        // ========================
        // EMAIL LOGIC
        // ========================

        try {
            // CASE 1: Order manual (joki / akun)
            if ($order->order_type === 'manual') {
                if ($request->manual_status === 'approved' && $request->status === 'success') {
                    Mail::to($order->customer->email)->send(new OrderCompletedMail($order));
                } elseif ($request->manual_status === 'rejected') {
                    $order->status = 'rejected';
                    $order->save();
                    Mail::to($order->customer->email)->send(new OrderRejectedMail($order));
                }
            }
            // CASE 2: Order otomatis (Digiflazz / digital / topup game)
            elseif ($order->order_type === 'digiflazz' || $order->order_type === 'digital') {
                if ($request->status === 'success') {
                    // Process Digiflazz order
                    $this->processDigiflazzOrder($order);
                    Mail::to($order->customer->email)->send(new OrderApprovedMail($order));
                } elseif ($request->status === 'failed') {
                    Mail::to($order->customer->email)->send(new OrderRejectedMail($order));
                }
            }
        } catch (\Exception $e) {
            // Log error tapi jangan crash aplikasi
            Log::error('Email sending failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'customer_email' => $order->customer->email,
                'status' => $request->status,
                'manual_status' => $request->manual_status ?? null,
            ]);

            // Redirect dengan warning tapi tetap update order
            return redirect()->route('admin.orders.index')->with('warning', 'Order updated successfully, but email failed to send: ' . $e->getMessage());
        }

        return redirect()->route('admin.orders.index')->with('success', 'Order updated successfully.');
    }

    /**
     * Remove the specified order from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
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
            Log::error('Digiflazz order failed in admin update', ['err' => $e->getMessage(), 'order' => $order->id]);
            $order->digiflazz_response = json_encode(['error' => $e->getMessage()]);
            $order->status = 'digiflazz_error';
            $order->save();
            throw $e; // Re-throw to be caught in the calling method
        }
    }
}
