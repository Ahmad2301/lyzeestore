@extends('layouts.customer')

@section('title', 'Top Up Games - Digiflazz')

@section('content')
<style>
/* Custom Gaming Theme Styles */
body {
    background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 100%);
    color: #e0e0e0;
}

/* Hero Banner Section */
.hero-banner {
    position: relative;
    padding: 25px 0;
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    overflow: hidden;
    margin-bottom: 2rem;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-banner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('/images/banner-topup.png') center/cover no-repeat;
    opacity: 0.8;
    z-index: 1;
}

.hero-banner::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(0, 0, 0, 0.6) 0%, rgba(124, 58, 237, 0.2) 50%, rgba(0, 0, 0, 0.6) 100%);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    text-align: center;
    padding: 0 1rem;
    max-width: 900px;
    width: 100%;
}

.hero-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #ffffff;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.8);
    margin-bottom: 1rem;
    letter-spacing: 2px;
    background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #feca57, #ff9ff3, #54a0ff);
    background-size: 400% 400%;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: gradientText 3s ease infinite;
    text-transform: uppercase;
}

@keyframes gradientText {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.hero-hooks {
    display: flex;
    flex-direction: row;
    justify-content: space-around;
    gap: 0.45rem;
    margin-bottom: 1rem;
}

.hero-hook-item {
    font-size: 0.9rem;
    font-weight: 700;
    color: #ffffff;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.45rem;
    animation: fadeInUp 0.8s ease-out forwards;
}

.hero-hook-item:nth-child(1) { animation-delay: 0.2s; }
.hero-hook-item:nth-child(2) { animation-delay: 0.4s; }
.hero-hook-item:nth-child(3) { animation-delay: 0.6s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.hero-hook-item i {
    color: #10b981;
    font-size: 1.1rem;
}

.hero-description {
    font-size: 0.9rem;
    color: #e0e0e0;
    max-width: 600px;
    line-height: 1.5;
    margin: 0 auto 1rem;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    font-weight: 500;
}

.hero-cta {
    background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
    border: none;
    border-radius: 50px;
    padding: 0.7rem 1.5rem;
    font-size: 0.9rem;
    font-weight: 700;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(124, 58, 237, 0.4);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.hero-cta:hover {
    background: linear-gradient(135deg, #6d28d9 0%, #9333ea 100%);
    transform: translateY(-2px) scale(1.02);
    box-shadow: 0 6px 20px rgba(124, 58, 237, 0.6);
    color: white;
    text-decoration: none;
}

.hero-stats {
    display: flex;
    gap: 1.5rem;
    margin-top: 1rem;
    justify-content: center;
}

.stat-item {
    text-align: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    padding: 0.6rem 0.9rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.stat-number {
    font-size: 1.3rem;
    font-weight: 800;
    color: #10b981;
    display: block;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.stat-label {
    font-size: 0.7rem;
    color: #ffffff;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive Hero */
@media (min-width: 769px) {
    .hero-banner {
        padding: 60px 0;
    }

    .hero-title {
        font-size: 3rem;
        margin-bottom: 1.2rem;
    }

    .hero-hooks {
        gap: 0.7rem;
    }

    .hero-hook-item {
        font-size: 1rem;
    }

    .hero-description {
        font-size: 1rem;
        margin-bottom: 1.2rem;
    }

    .hero-cta {
        padding: 0.8rem 2rem;
        font-size: 1rem;
    }

    .hero-stats {
        gap: 2rem;
        margin-top: 1.2rem;
    }

    .stat-item {
        padding: 0.8rem 1.2rem;
    }

    .stat-number {
        font-size: 1.5rem;
    }
}

@media (min-width: 1200px) {
    .hero-banner {
        padding: 70px 0;
    }

    .hero-title {
        font-size: 3.5rem;
        letter-spacing: 2.5px;
    }

    .hero-hooks {
        gap: 0.8rem;
    }

    .hero-hook-item {
        font-size: 1.1rem;
    }

    .hero-description {
        font-size: 1.1rem;
    }

    .hero-cta {
        padding: 0.9rem 2.2rem;
        font-size: 1.1rem;
    }

    .hero-stats {
        gap: 2.5rem;
    }

    .stat-item {
        padding: 0.9rem 1.4rem;
    }

    .stat-number {
        font-size: 1.7rem;
    }
}

@media (max-width: 768px) {
    .hero-banner {
        padding: 55px 0;
        margin-bottom: 1.5rem;
    }

    .hero-title {
        font-size: 2rem;
        letter-spacing: 1.5px;
        margin-bottom: 0.8rem;
    }

    .hero-hooks {
        gap: 0.4rem;
        margin-bottom: 0.8rem;
    }

    .hero-hook-item {
        font-size: 0.8rem;
    }

    .hero-description {
        font-size: 0.8rem;
        padding: 0 1rem;
        margin-bottom: 0.8rem;
    }

    .hero-cta {
        padding: 0.6rem 1.4rem;
        font-size: 0.85rem;
    }

    .hero-stats {
        gap: 0.8rem;
        flex-wrap: wrap;
        margin-top: 0.8rem;
    }

    .stat-item {
        padding: 0.5rem 0.7rem;
        min-width: 80px;
    }

    .stat-number {
        font-size: 1.1rem;
    }

    .stat-label {
        font-size: 0.6rem;
    }
}

@media (max-width: 480px) {
    .hero-banner {
        padding: 45px 0;
        border-radius: 15px;
    }

    .hero-content {
        padding: 0 0.8rem;
    }

    .hero-title {
        font-size: 1.8rem;
        letter-spacing: 1px;
        margin-bottom: 0.6rem;
    }

    .hero-hooks {
        flex-direction: row;
        justify-content: space-around;
        gap: 0.3rem;
        margin-bottom: 0.7rem;
    }

    .hero-hook-item {
        font-size: 0.6rem;
        flex-direction: row;
        gap: 0.25rem;
        flex: 1;
        text-align: center;
    }

    .hero-description {
        font-size: 0.75rem;
        margin-bottom: 0.7rem;
    }

    .hero-cta {
        padding: 0.6rem 1.2rem;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    .hero-stats {
        flex-direction: column;
        gap: 0.5rem;
        margin-top: 0.7rem;
        justify-content: center;
        align-items: center;
    }

    .stat-item {
        width: 100%;
        max-width: 160px;
        padding: 0.4rem 0.6rem;
        text-align: center;
    }

    .stat-number {
        font-size: 1rem;
    }

    .stat-label {
        font-size: 0.6rem;
    }
}

.main-card {
    background: linear-gradient(135deg, #16213e 0%, #0f3460 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(10px);
}

.card-header {
    background: linear-gradient(135deg, #533483 0%, #7c3aed 100%);
    border: none;
    border-radius: 15px 15px 0 0 !important;
    color: white;
}

.product-card {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
    background-size: 400% 400%;
    animation: gradientShift 3s ease infinite;
}

@keyframes gradientShift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.card-img-top {
    border-radius: 15px 15px 0 0;
    transition: transform 0.3s ease;
}

.product-card:hover .card-img-top {
    transform: scale(1.05);
}

.card-body {
    padding: 1.5rem;
}

.card-title {
    color: #ffffff !important;
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
}

.card-text {
    color: #cbd5e1 !important;
    font-size: 0.9rem;
    line-height: 1.5;
}

.price-text {
    color: #10b981 !important;
    font-weight: 800;
    font-size: 1.2rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.btn-primary {
    background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
    border: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg, #6d28d9 0%, #9333ea 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #64748b 0%, #475569 100%);
    border: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    background: linear-gradient(135deg, #475569 0%, #334155 100%);
    transform: translateY(-2px);
}

.form-control {
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid #475569;
    border-radius: 10px;
    color: #e0e0e0;
    transition: all 0.3s ease;
}

.form-control:focus {
    background: rgba(30, 41, 59, 0.9);
    border-color: #7c3aed;
    box-shadow: 0 0 0 0.2rem rgba(124, 58, 237, 0.25);
    color: #e0e0e0;
}

.form-control::placeholder {
    color: #94a3b8;
}

.badge {
    border-radius: 20px;
    font-weight: 600;
    padding: 0.4em 0.8em;
}

.bg-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
}

.bg-danger {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
}

.pagination {
    justify-content: center;
}

.page-link {
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid #475569;
    color: #e0e0e0;
    border-radius: 8px;
    margin: 0 2px;
    transition: all 0.3s ease;
}

.page-link:hover {
    background: #7c3aed;
    border-color: #7c3aed;
    color: white;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
    border-color: #7c3aed;
}

.empty-state {
    background: rgba(30, 41, 59, 0.5);
    border-radius: 15px;
    padding: 3rem 2rem;
    text-align: center;
}

.empty-state i {
    color: #64748b;
    margin-bottom: 1rem;
}

.empty-state h4, .empty-state p {
    color: #cbd5e1;
}

/* Modal Enhancements */
.modal-content {
    background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
    border: none;
    border-radius: 15px;
    color: #e0e0e0;
}

.modal-header {
    background: linear-gradient(135deg, #533483 0%, #7c3aed 100%);
    border: none;
    border-radius: 15px 15px 0 0;
    color: white;
}

.modal-body {
    padding: 2rem;
}

.modal-footer {
    border: none;
    padding: 1rem 2rem 2rem;
}

.btn-close {
    filter: invert(1);
}

/* Responsive Adjustments */
@media (max-width: 768px) {
    .product-card {
        margin-bottom: 1.5rem;
    }

    .card-body {
        padding: 1rem;
    }

    .main-card {
        margin: 1rem;
        border-radius: 10px;
    }
}

/* Loading Animation for Buttons */
.btn-loading {
    position: relative;
    color: transparent !important;
}

.btn-loading::after {
    content: '';
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin-left: -8px;
    margin-top: -8px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-top-color: transparent;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>

<!-- Hero Banner Section -->
<section class="hero-banner">
    <div class="hero-content">
        <h1 class="hero-title">TOP UP GAME</h1>

        <p class="hero-description">
            Top up diamond, coin, dan item game favoritmu dengan proses instan!
            Ribuan pemain sudah percaya dengan layanan kami untuk mendapatkan item game impian mereka.
        </p>

        <a href="#products" class="hero-cta">
            <i class="fas fa-rocket"></i>
            TOP UP SEKARANG
        </a>
    </div>
</section>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div id="products" class="card main-card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-gamepad me-2"></i>Top Up Games - Digiflazz
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Search and Filter Bar -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <form method="GET" action="{{ route('customer.top-up-games') }}" class="row g-3">
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control text-white" placeholder="Cari produk..." value="{{ request('search') }}" style="color: white; --bs-secondary-color: white;">
                                </div>
                                <div class="col-md-3">
                                    <select name="category" class="form-control text-white">
                                        <option value="">Semua Kategori</option>
                                        <option value="Free Fire" {{ request('category') == 'Free Fire' ? 'selected' : '' }}>Free Fire</option>
                                        <option value="MOBILE LEGEND" {{ request('category') == 'MOBILE LEGEND' ? 'selected' : '' }}>MOBILE LEGEND</option>
                                        <option value="PUBG Mobile" {{ request('category') == 'PUBG Mobile' ? 'selected' : '' }}>PUBG Mobile</option>
                                        <option value="Valorant" {{ request('category') == 'Valorant' ? 'selected' : '' }}>Valorant</option>
                                        <option value="Genshin Impact" {{ request('category') == 'Genshin Impact' ? 'selected' : '' }}>Genshin Impact</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="sort" class="form-control text-white">
                                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Urutkan: Nama</option>
                                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-1"></i>Cari
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    @if($products->count() > 0)
                        <div class="row">
                            @foreach($products as $product)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card h-100 product-card">
                                        @if(isset($product->meta['photo']))
                                            <img src="{{ Storage::url($product->meta['photo']) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                        @else
                                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px; background: linear-gradient(135deg, #374151 0%, #4b5563 100%);">
                                                <i class="fas fa-image fa-3x text-white opacity-50"></i>
                                            </div>
                                        @endif
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title">{{ $product->name }}</h5>
                                            <p class="card-text flex-grow-1">
                                                @if(isset($product->meta['description']))
                                                    {{ Str::limit($product->meta['description'], 100) }}
                                                @endif
                                            </p>
                                            <div class="mt-auto">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="h5 price-text mb-0">
                                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                                    </span>
                                                    @if($product->stock > 0)
                                                        <span class="badge bg-success">Stok: {{ $product->stock }}</span>
                                                    @else
                                                        <span class="badge bg-danger">Habis</span>
                                                    @endif
                                                </div>
                                                @if($product->stock > 0)
                                                    <a href="{{ route('customer.checkout', ['product_id' => $product->id, 'quantity' => 1, 'product_name' => urlencode($product->name), 'product_price' => $product->price, 'product_description' => urlencode($product->meta['description'] ?? ''), 'product_category' => urlencode($product->meta['category'] ?? '')]) }}" class="btn btn-primary w-100">
                                                        <i class="fas fa-shopping-cart me-1"></i>Pilih
                                                    </a>
                                                @else
                                                    <button class="btn btn-secondary w-100" disabled>
                                                        <i class="fas fa-times me-1"></i>Habis
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $products->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="fas fa-box-open fa-4x mb-3"></i>
                            <h4>Tidak ada produk tersedia</h4>
                            <p>Produk top up game sedang tidak tersedia saat ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Selection Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">
                    <i class="fas fa-shopping-cart me-2"></i>Konfirmasi Pembelian
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="purchaseForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="product_name" class="form-label">
                            <i class="fas fa-gamepad me-1"></i>Produk
                        </label>
                        <input type="text" class="form-control" id="product_name" readonly>
                        <input type="hidden" name="product_id" id="product_id">
                    </div>
                    <div class="mb-3">
                        <label for="customer_no" class="form-label">
                            <i class="fas fa-id-card me-1"></i>ID Game / Nomor HP
                        </label>
                        <input type="text" class="form-control" id="customer_no" name="customer_no" placeholder="Masukkan ID Game atau Nomor HP" required>
                        <div class="form-text text-muted">Masukkan ID Game atau nomor HP sesuai dengan produk yang dipilih.</div>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">
                            <i class="fas fa-hashtag me-1"></i>Jumlah
                        </label>
                        <input type="number" class="form-control" id="quantity" name="quantity" value="1" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="total_price" class="form-label">
                            <i class="fas fa-money-bill-wave me-1"></i>Total Harga
                        </label>
                        <input type="text" class="form-control" id="total_price" readonly>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-credit-card me-1"></i>Beli Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Notification function (assuming it's defined elsewhere or add a simple one)
function showNotification(message) {
    // Simple alert for now, can be enhanced with toast notifications
    alert(message);
}

let selectedProduct = null;

function selectProduct(id, name, price) {
    selectedProduct = { id, name, price };
    document.getElementById('product_id').value = id;
    document.getElementById('product_name').value = name;
    document.getElementById('total_price').value = 'Rp ' + price.toLocaleString('id-ID');
    document.getElementById('quantity').value = 1;

    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    modal.show();
}

document.getElementById('quantity').addEventListener('input', function() {
    if (selectedProduct) {
        const quantity = parseInt(this.value) || 1;
        const total = selectedProduct.price * quantity;
        document.getElementById('total_price').value = 'Rp ' + total.toLocaleString('id-ID');
    }
});

document.getElementById('purchaseForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.classList.add('btn-loading');
    submitBtn.disabled = true;

    const formData = new FormData(this);

    fetch('{{ route("customer.topup.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.classList.remove('btn-loading');
        submitBtn.disabled = false;

        if (data.success) {
            showNotification('Pembelian berhasil! Nomor transaksi: ' + data.transaction_id);
            bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            showNotification('Gagal melakukan pembelian: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        submitBtn.classList.remove('btn-loading');
        submitBtn.disabled = false;
        showNotification('Terjadi kesalahan saat memproses pembelian');
    });
});
</script>
@endsection
