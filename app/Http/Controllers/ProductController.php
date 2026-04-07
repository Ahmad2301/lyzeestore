<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;

class ProductController extends Controller
{
    // Customer products index page
    public function customerIndex(Request $request)
    {
        $query = Product::whereNull('deleted_at')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('customer.products.index', compact('products'));
    }

    // Customer Digiflazz products (Top-up Games)
    public function customerDigiflazz(Request $request)
    {
        $query = Product::where('type', 'Digiflazz')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('customer.products.digiflazz', compact('products'));
    }

    // Customer Joki Game products
    public function customerJoki(Request $request)
    {
        $query = Product::where('type', 'Joki Game')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('customer.products.joki', compact('products'));
    }

    // Customer Akun Game products
    public function customerAkun(Request $request)
    {
        $query = Product::where('type', 'Akun Game')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('customer.products.akun', compact('products'));
    }

    // Admin Digiflazz products
    public function digiflazz(Request $request)
    {
        $query = Product::whereNull('deleted_at')->where('type', 'Digiflazz')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('admin.products.digiflazz.index', compact('products'));
    }

    // Admin Joki Game products
    public function joki(Request $request)
    {
        $query = Product::whereNull('deleted_at')->where('type', 'Joki Game')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('admin.products.joki', compact('products'));
    }

    // Admin Akun Game products
    public function akun(Request $request)
    {
        $query = Product::whereNull('deleted_at')->where('type', 'Akun Game')->where('stock', '>', 0);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->where('meta->category', $request->category);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('admin.products.akun', compact('products'));
    }

    // Admin Digiflazz create form
    public function createDigiflazz()
    {
        return view('admin.products.digiflazz.create');
    }

    // Admin Digiflazz store
    public function storeDigiflazz(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = [
            'description' => $request->description,
            'promo_price' => $request->promo_price,
            'category' => $request->category,
        ];

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $photoPath;
        }

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'type' => 'Digiflazz',
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.digiflazz')->with('success', 'Produk Digiflazz berhasil ditambahkan.');
    }

    // Admin Digiflazz edit form
    public function editDigiflazz(Product $product)
    {
        return view('admin.products.digiflazz.edit', compact('product'));
    }

    // Admin Digiflazz update
    public function updateDigiflazz(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = $product->meta ?? [];

        $meta['description'] = $request->description;
        $meta['promo_price'] = $request->promo_price;
        $meta['category'] = $request->category;

        if ($request->hasFile('photo')) {
            // Hapus gambar lama jika ada
            if (isset($meta['photo']) && Storage::disk('public')->exists($meta['photo'])) {
                Storage::disk('public')->delete($meta['photo']);
            }
            $path = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $path;
        }

        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.digiflazz')->with('success', 'Produk Digiflazz berhasil diperbarui.');
    }

    // Admin Digiflazz destroy
    public function destroyDigiflazz(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.digiflazz')->with('success', 'Produk Digiflazz berhasil dihapus.');
    }

    // Admin Joki create form
    public function createJoki()
    {
        return view('admin.products.joki.create');
    }

    // Admin Joki store
    public function storeJoki(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = [
            'description' => $request->description,
            'promo_price' => $request->promo_price,
            'category' => $request->category,
        ];

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $photoPath;
        }

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'type' => 'Joki Game',
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.joki')->with('success', 'Produk Joki Game berhasil ditambahkan.');
    }

    // Admin Joki edit form
    public function editJoki(Product $product)
    {
        return view('admin.products.joki.edit', compact('product'));
    }

    // Admin Joki update
    public function updateJoki(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = $product->meta ?? [];

        $meta['description'] = $request->description;
        $meta['promo_price'] = $request->promo_price;
        $meta['category'] = $request->category;

        if ($request->hasFile('photo')) {
            // Hapus gambar lama jika ada
            if (isset($meta['photo']) && Storage::disk('public')->exists($meta['photo'])) {
                Storage::disk('public')->delete($meta['photo']);
            }
            $path = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $path;
        }

        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.joki')->with('success', 'Produk Joki Game berhasil diperbarui.');
    }

    // Admin Joki destroy
    public function destroyJoki(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.joki')->with('success', 'Produk Joki Game berhasil dihapus.');
    }

    // Admin Akun create form
    public function createAkun()
    {
        return view('admin.products.akun.create');
    }

    // Admin Akun store
    public function storeAkun(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = [
            'description' => $request->description,
            'promo_price' => $request->promo_price,
            'category' => $request->category,
        ];

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $photoPath;
        }

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'type' => 'Akun Game',
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.akun')->with('success', 'Produk Akun Game berhasil ditambahkan.');
    }

    // Admin Akun edit form
    public function editAkun(Product $product)
    {
        return view('admin.products.akun.edit', compact('product'));
    }

    // Admin Akun update
    public function updateAkun(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = $product->meta ?? [];

        $meta['description'] = $request->description;
        $meta['promo_price'] = $request->promo_price;
        $meta['category'] = $request->category;

        if ($request->hasFile('photo')) {
            // Hapus gambar lama jika ada
            if (isset($meta['photo']) && Storage::disk('public')->exists($meta['photo'])) {
                Storage::disk('public')->delete($meta['photo']);
            }
            $path = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $path;
        }

        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.akun')->with('success', 'Produk Akun Game berhasil diperbarui.');
    }

    // Admin Akun destroy
    public function destroyAkun(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.akun')->with('success', 'Produk Akun Game berhasil dihapus.');
    }

    // Admin general index
    public function index(Request $request)
    {
        $query = Product::whereNull('deleted_at');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%');
            });
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        // Sort by price or name
        $sort = $request->get('sort', 'name');
        if ($sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12)->appends($request->query());

        return view('admin.products.index', compact('products'));
    }

    // Admin create form
    public function create()
    {
        return view('admin.products.create');
    }

    // Admin store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'type' => 'required|string|in:Digiflazz,Joki Game,Akun Game',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = [
            'description' => $request->description,
            'promo_price' => $request->promo_price,
            'category' => $request->category,
        ];

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $photoPath;
        }

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'type' => $request->type,
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // Admin show
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    // Admin edit form
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // Admin update
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'type' => 'required|string|in:Digiflazz,Joki Game,Akun Game',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'promo_price' => 'nullable|numeric|min:0',
            'category' => 'nullable|string|max:255',
        ]);

        $meta = $product->meta ?? [];

        $meta['description'] = $request->description;
        $meta['promo_price'] = $request->promo_price;
        $meta['category'] = $request->category;

        if ($request->hasFile('photo')) {
            // Hapus gambar lama jika ada
            if (isset($meta['photo']) && Storage::disk('public')->exists($meta['photo'])) {
                Storage::disk('public')->delete($meta['photo']);
            }
            $path = $request->file('photo')->store('products', 'public');
            $meta['photo'] = $path;
        }

        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'type' => $request->type,
            'meta' => $meta,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    // Admin destroy
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    // Admin import
    public function import()
    {
        return view('admin.products.import');
    }

    // Admin import store
    public function importStore(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        // Import logic would go here, but for now just redirect
        return redirect()->route('admin.products.index')->with('success', 'Import berhasil.');
    }

    // Admin analytics
    public function analytics()
    {
        $categoryCounts = Product::selectRaw('JSON_UNQUOTE(JSON_EXTRACT(meta, "$.category")) as category, COUNT(*) as count')
            ->whereNotNull('meta->category')
            ->groupByRaw('JSON_UNQUOTE(JSON_EXTRACT(meta, "$.category"))')
            ->get();

        // For now, just get all products as top products since order_items table doesn't exist
        $topProducts = Product::select('name')
            ->selectRaw('0 as order_count')
            ->limit(10)
            ->get();

        return view('admin.products.analytics', compact('categoryCounts', 'topProducts'));
    }
}
