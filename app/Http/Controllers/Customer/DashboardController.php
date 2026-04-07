<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->paginate(12);
        return view('customer.dashboard', compact('products'));
    }
}
