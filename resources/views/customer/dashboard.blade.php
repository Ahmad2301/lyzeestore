@extends('layouts.customer')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card game-card text-white">
                <div class="card-body">
                    <h1 class="h3 mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h1>
                    <p class="mb-0">Welcome back, {{ auth('web')->user()->name ?? 'Customer' }}!</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-shopping-cart fa-3x text-success mb-3"></i>
                    <h4 class="card-title" style="color: white;">Recent Orders</h4>
                    <p class="card-text fs-5" style="color: white;">{{ auth('web')->user()->orders()->count() ?? 0 }}</p>
                    <a href="{{ route('customer.history') }}" class="btn btn-outline-primary">View History</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user fa-3x text-info mb-3"></i>
                    <h4 class="card-title" style="color: white;">Profile</h4>
                    <p class="card-text" style="color: white;">Manage your account details</p>
                    <a href="{{ route('customer.profile') }}" class="btn btn-outline-info">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Transactions</h5>
                </div>
                <div class="card-body">
                    @php
                        $recentOrders = auth('web')->user()->orders()->latest()->take(5)->get();
                    @endphp
                    @forelse($recentOrders as $order)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <strong style="color: white;">{{ $order->product->name ?? 'Order' }}</strong>
                                <br>
                                <small class="text-muted" style="color: white;">ID: {{ $order->id }} | {{ $order->created_at->format('M d, Y') }}</small>
                            </div>
                            <div class="text-end">
                                <strong style="color: white;">Rp {{ number_format($order->price, 0, ',', '.') }}</strong>
                                <br>
                                <span class="badge {{ $order->status == 'success' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-white mb-3"></i>
                            <p class="text-white">No recent transactions</p>
                            <a href="{{ route('customer.history') }}" class="btn btn-primary">View All History</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Available Products</h5>
                </div>
                <div class="card-body">
                    <div class="row" id="productsGrid">
                        @forelse($products ?? [] as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-category="{{ $product->meta['category'] ?? 'Uncategorized' }}" data-price="{{ $product->price }}">
                            <div class="card h-100 product-card">
                                @if(isset($product->meta['photo']))
                                    <img src="{{ Storage::url($product->meta['photo']) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="card-img-top text-center py-4" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                                        <i class="fas fa-gamepad fa-3x"></i>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title" style="color: white;">{{ $product->name }}</h5>
                                    <p class="card-text" style="color: white;">{{ Str::limit($product->meta['description'] ?? 'High quality product', 100) }}</p>
                                    <div class="mt-auto">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="h5 text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            @if($product->meta['promo_price'] ?? null)
                                                <span class="text-decoration-line-through text-muted">Rp {{ number_format($product->meta['promo_price'], 0, ',', '.') }}</span>
                                            @endif
                                            <span class="badge bg-success">{{ $product->meta['category'] ?? 'Uncategorized' }}</span>
                                        </div>
                                        <a href="{{ route('customer.products.index') }}" class="btn btn-primary w-100 mt-3">
                                            <i class="fas fa-shopping-cart me-2"></i>View Products
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                <h4 class="text-muted">No products available</h4>
                                <p class="text-muted">Check back later for new products</p>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($products ?? false)
                    <div class="row mt-4">
                        <div class="col-12">
                            {{ $products->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
