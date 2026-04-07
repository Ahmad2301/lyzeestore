<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class IndexController extends Controller
{
    /**
     * Menampilkan halaman utama customer dengan produk terbaru
     */
    public function index()
    {
        // Ambil semua produk aktif untuk ditampilkan di halaman utama
        $products = Product::whereNull('deleted_at')->where('stock', '>', 0)->paginate(12);

        return view('customer.index', compact('products'));
    }
}
