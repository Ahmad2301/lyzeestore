@extends('layouts.customer')

@section('title', 'Order Details')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card game-card text-white">
                <div class="card-body">
                    <h1 class="h3 mb-0"><i class="fas fa-receipt me-2"></i>Order Details</h1>
                    <p class="mb-0">Detailed information about your order</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Order Information</h5>
                </div>
                <div class="card-body text-white">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Order ID</label>
                                <p class="mb-0 text-white">{{ $order->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Status</label>
                                <p class="mb-0">
                                    <span class="badge {{ $order->status == 'success' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Created At</label>
                                <p class="mb-0 text-white">{{ $order->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Updated At</label>
                                <p class="mb-0 text-white">{{ $order->updated_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    @if($order->product)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Product</label>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-gamepad fa-2x text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 text-white">{{ $order->product->name }}</h6>
                                        <small class="text-white">{{ $order->product->category }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Price</label>
                                <p class="mb-0 text-primary fw-bold">${{ $order->price }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Payment Method</label>
                                <p class="mb-0 text-white">{{ $order->payment_method ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>

                    @if($order->ref_id)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Reference ID</label>
                                <p class="mb-0 text-white">{{ $order->ref_id }}</p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($order->notes)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-white">Notes</label>
                                <p class="mb-0 text-white">{{ $order->notes }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('customer.history') }}" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left me-2"></i>Back to History
                        </a>

                        @if($order->status == 'pending')
                        <button class="btn btn-warning" disabled>
                            <i class="fas fa-clock me-2"></i>Payment Pending
                        </button>
                        @elseif($order->status == 'success')
                        <button class="btn btn-success" disabled>
                            <i class="fas fa-check-circle me-2"></i>Order Completed
                        </button>
                        @else
                        <button class="btn btn-danger" disabled>
                            <i class="fas fa-times-circle me-2"></i>Order Failed
                        </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Support -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0 text-white"><i class="fas fa-headset me-2"></i>Need Help?</h5>
                </div>
                <div class="card-body text-white">
                    <p class="mb-3 text-white">If you have any questions about this order, please contact our support team.</p>
                    <div class="d-grid gap-2">
                        <a href="https://lyzeestore.online/tentang-kami" class="btn btn-outline-secondary">
                            <i class="fas fa-envelope me-2"></i>Contact Support
                        </a>
                        <a href="https://lyzeestore.online/faq" class="btn btn-outline-secondary">
                            <i class="fas fa-question-circle me-2"></i>FAQ
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
