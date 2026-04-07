<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class HistoryController extends Controller
{
    public function index()
    {
        // Fetch transactions (orders) for the authenticated customer with product relation
        $transactions = auth('web')->user()->orders()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->paginate(20); // Paginate with 20 per page

        return view('customer.history', compact('transactions'));
    }

    public function show($id)
    {
        // Find the order for the authenticated customer
        $transaction = auth('web')->user()->orders()
            ->with('product')
            ->findOrFail($id);

        // Return JSON response for AJAX
        return response()->json([
            'id' => $transaction->id,
            'product' => $transaction->product ? [
                'name' => $transaction->product->name,
            ] : null,
            'amount' => $transaction->price,
            'status' => $transaction->status,
            'created_at' => $transaction->created_at->toISOString(),
            'payment' => [
                'reference' => $transaction->ref_id,
                'payment_method' => $transaction->payment_method,
                'paid_at' => $transaction->updated_at->toISOString(), // Assuming updated_at as paid_at
            ],
        ]);
    }

    public function refresh(Request $request)
    {
        // Fetch latest transactions for the authenticated customer
        $transactions = auth('web')->user()->orders()
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($transaction) {
                return [
                    'id' => $transaction->id,
                    'product' => $transaction->product ? [
                        'name' => $transaction->product->name,
                        'category' => $transaction->product->category,
                    ] : null,
                    'amount' => $transaction->price,
                    'status' => $transaction->status,
                    'created_at' => $transaction->created_at->toISOString(),
                ];
            });

        // For now, no status updates logic, return empty array
        $updates = [];

        return response()->json([
            'transactions' => $transactions,
            'updates' => $updates,
        ]);
    }

    public function details($id)
    {
        // Find the order for the authenticated customer
        $order = auth('web')->user()->orders()
            ->with('product')
            ->findOrFail($id);

        return view('customer.order_details', compact('order'));
    }
}
