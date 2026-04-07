<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TopUpController extends Controller
{
    public function index()
    {
        // Return a view for top up page
        return view('customer.topup');
    }

    public function store(Request $request)
    {
        // Handle the top up form submission
        // Validate request data
        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        // Process the top up order logic here
        // For now, just return success message
        return redirect()->route('topup')->with('success', 'Top up order has been placed successfully.');
    }
}
