@extends('layouts.customer')

@section('title', 'Checkout - Pembayaran')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0 text-white">
                        <i class="fas fa-shopping-cart me-2"></i>Checkout & Pembayaran
                    </h4>
                </div>
                <div class="card-body">
                    <form id="checkoutForm" method="POST" action="{{ route('customer.checkout.process') }}">
                        @csrf

                        <!-- Product Details Section -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 text-white">Detail Produk</h5>
                                <div class="card bg-dark border-secondary">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-2 text-center">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-gamepad fa-2x"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="mb-1 text-white" id="productNameDisplay">{{ $productName ?? 'Produk' }}</h6>
                                                <p class="text-white-50 mb-0" id="productDescDisplay">{{ $productDescription ?? 'Deskripsi produk' }}</p>
                                                <small class="text-white-50">{{ $productCategory ?? 'Kategori' }}</small>
                                            </div>
                                            <div class="col-md-4 text-end">
                                                <div class="h5 text-warning mb-0" id="productPriceDisplay">Rp {{ number_format($productPrice ?? 0, 0, ',', '.') }}</div>
                                                <small class="text-white-50">per item</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5 class="mb-3 text-white">Informasi Pembeli</h5>
                                <div class="mb-3">
                                    <label for="player_id" class="form-label text-white">ID Game / Nomor HP <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="player_id" name="player_id" value="{{ old('player_id', $playerId ?? '') }}" required>
                                    @error('player_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label text-white">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ auth('web')->user()->email ?? '' }}" required>
                                    @error('email')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label text-white">Nomor HP (Opsional)</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="mb-3 text-white">Detail Pembelian</h5>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label text-white">Jumlah <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $quantity ?? 1 }}" min="1" required>
                                </div>
                                <div class="card bg-dark border-secondary">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2 text-white-50">
                                            <span>Harga per item:</span>
                                            <span id="unitPrice">Rp {{ number_format($productPrice ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 text-white-50">
                                            <span>Jumlah:</span>
                                            <span id="quantityDisplay">{{ $quantity ?? 1 }}</span>
                                        </div>
                                        <hr class="text-secondary">
                                        <div class="d-flex justify-content-between">
                                            <strong class="text-white">Total:</strong>
                                            <strong id="totalDisplay" class="text-success">Rp {{ number_format(($productPrice ?? 0) * ($quantity ?? 1), 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 text-white">Pilih Metode Pembayaran</h5>
                                <div id="paymentMethods" class="row"></div>
                            </div>
                        </div>

                        <!-- Hidden Fields -->
                        <input type="hidden" name="product_id" value="{{ $productId ?? '' }}">
                        <input type="hidden" name="product_name" value="{{ $productName ?? '' }}">
                        <input type="hidden" name="product_price" value="{{ $productPrice ?? '' }}">
                        <input type="hidden" name="product_description" value="{{ $productDescription ?? '' }}">
                        <input type="hidden" name="product_category" value="{{ $productCategory ?? '' }}">
                        <input type="hidden" name="payment_method" id="payment_method">

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12 text-end">
                                <a href="{{ route('customer.products.index') }}" class="btn btn-outline-secondary me-2">
                                    <i class="fas fa-arrow-left me-1"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-primary" id="payButton" disabled>
                                    <i class="fas fa-credit-card me-1"></i>Bayar Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('checkoutForm');
    const payButton = document.getElementById('payButton');
    const quantityInput = document.getElementById('quantity');
    const totalDisplay = document.getElementById('totalDisplay');
    const unitPrice = JSON.parse('{{ $productPrice ?? 0 }}');
    const methodInput = document.getElementById('payment_method');

    function updateTotal() {
        const qty = Math.max(1, parseInt(quantityInput.value) || 1);
        const total = unitPrice * qty;
        document.getElementById('quantityDisplay').textContent = qty;
        totalDisplay.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    async function loadPaymentMethods() {
        try {
            const response = await fetch('{{ route("customer.checkout.payment-methods") }}');
            const methods = await response.json();

            const container = document.getElementById('paymentMethods');
            container.innerHTML = '';

            methods.forEach(method => {
                const card = document.createElement('div');
                card.className = 'col-md-4 mb-3';
                card.innerHTML = `
                    <div class="card payment-method-card bg-dark text-center p-3" style="cursor:pointer; border:2px solid transparent;" data-code="${method.code}">
                        <div class="mb-2"><i class="fas fa-credit-card fa-2x text-primary"></i></div>
                        <h6 class="text-white mb-1">${method.name}</h6>
                        <p class="small text-white-50">${method.description}</p>
                    </div>`;
                container.appendChild(card);
            });

            document.querySelectorAll('.payment-method-card').forEach(card => {
                card.addEventListener('click', () => {
                    document.querySelectorAll('.payment-method-card').forEach(c => {
                        c.style.borderColor = 'transparent';
                        c.classList.remove('selected');
                    });
                    card.style.borderColor = '#0d6efd';
                    card.classList.add('selected');
                    methodInput.value = card.dataset.code;
                    payButton.disabled = false;
                });
            });
        } catch (error) {
            console.error('Failed to load payment methods:', error);
            // Fallback to hardcoded methods
            loadFallbackMethods();
        }
    }

    function loadFallbackMethods() {
        const methods = [
            {
                code: 'BRIVA',
                name: 'BRI Virtual Account',
                description: 'Bayar dengan Virtual Account BRI'
            },
            {
                code: 'MANDIRIVA',
                name: 'Mandiri Virtual Account',
                description: 'Bayar dengan Virtual Account Mandiri'
            },
            {
                code: 'BCAVA',
                name: 'BCA Virtual Account',
                description: 'Bayar dengan Virtual Account BCA'
            },
            {
                code: 'QRIS',
                name: 'QRIS',
                description: 'Bayar dengan QRIS'
            },
            {
                code: 'OVO',
                name: 'OVO',
                description: 'Bayar dengan OVO'
            },
            {
                code: 'DANA',
                name: 'DANA',
                description: 'Bayar dengan DANA'
            }
        ];

        const container = document.getElementById('paymentMethods');
        container.innerHTML = '';

        methods.forEach(method => {
            const card = document.createElement('div');
            card.className = 'col-md-4 mb-3';
            card.innerHTML = `
                <div class="card payment-method-card bg-dark text-center p-3" style="cursor:pointer; border:2px solid transparent;" data-code="${method.code}">
                    <div class="mb-2"><i class="fas fa-credit-card fa-2x text-primary"></i></div>
                    <h6 class="text-white mb-1">${method.name}</h6>
                    <p class="small text-white-50">${method.description}</p>
                </div>`;
            container.appendChild(card);
        });

        document.querySelectorAll('.payment-method-card').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.payment-method-card').forEach(c => {
                    c.style.borderColor = 'transparent';
                    c.classList.remove('selected');
                });
                card.style.borderColor = '#0d6efd';
                card.classList.add('selected');
                methodInput.value = card.dataset.code;
                payButton.disabled = false;
            });
        });
    }

    quantityInput.addEventListener('input', updateTotal);
    form.addEventListener('submit', e => {
        if (!methodInput.value) {
            e.preventDefault();
            alert('Pilih metode pembayaran terlebih dahulu.');
        } else {
            payButton.disabled = true;
            payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Memproses...';
        }
    });

    loadPaymentMethods();
});
</script>
@endpush

@push('styles')
<style>
.payment-method-card:hover {
    transform: scale(1.03);
    transition: 0.2s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.payment-method-card.selected {
    border-color: #0d6efd !important;
    background-color: #212529;
}
</style>
@endpush
@endsection
