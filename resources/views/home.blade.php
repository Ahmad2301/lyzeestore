@extends('layouts.customer')

@section('title', 'Home')

@section('content')
<div class="container-fluid px-4">

    <!-- HERO CAROUSEL -->
    <section class="row my-4">
        <div class="col-12">
            <div id="heroCarousel" class="rounded-4 overflow-hidden position-relative" style="height: 420px; background: #111;">
                <!-- Slides (use inline style background-image or set via JS) -->
                <div class="hero-slide active" style="background-image: url('{{ asset('images/hero-1.jpg') }}');"></div>
                <div class="hero-slide" style="background-image: url('{{ asset('images/hero-2.jpg') }}');"></div>
                <div class="hero-slide" style="background-image: url('{{ asset('images/hero-3.jpg') }}');"></div>

                <div class="hero-overlay position-absolute w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center px-3" style="top:0; left:0;">
                    <h2 class="display-5 fw-bold text-white mb-2">Top Up Cepat & Aman</h2>
                    <p class="lead text-light mb-3">Dari diamond hingga voucher — proses instan, harga kompetitif.</p>

                    <form id="heroSearchForm" class="w-100" style="max-width:700px;">
                        <div class="input-group rounded" style="box-shadow: 0 6px 18px rgba(0,0,0,0.25);">
                            <input id="searchInput" type="text" class="form-control border-0 py-3" placeholder="Cari game, produk, atau kategori..." aria-label="Search">
                            <button class="btn btn-primary px-4" type="button"><i class="fas fa-search me-2"></i>Cari</button>
                        </div>
                    </form>
                </div>

                <!-- Nav -->
                <div class="carousel-controls position-absolute" style="bottom:16px; right:16px; z-index:5;">
                    <button id="prevHero" class="btn btn-sm btn-light me-2"><i class="fas fa-chevron-left"></i></button>
                    <button id="nextHero" class="btn btn-sm btn-light"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- CATEGORY CHIPS -->
    <section class="row mb-4">
        <div class="col-12 d-flex flex-wrap gap-2 align-items-center">
            <button class="btn btn-outline-secondary btn-sm me-2 filter-chip active" data-cat="all"><i class="fas fa-th-large me-1"></i> Semua</button>
            @php
                $cats = collect($products ?? [])->pluck('meta')->map(fn($m)=> $m['category'] ?? 'Uncategorized')->unique()->values();
            @endphp
            @foreach($cats as $cat)
                <button class="btn btn-outline-secondary btn-sm filter-chip" data-cat="{{ $cat }}">{{ $cat }}</button>
            @endforeach

            <div class="ms-auto text-muted small" style="color: #fff !important;">Menampilkan <span id="visibleCount">{{ count($products ?? []) }}</span> produk</div>
        </div>
    </section>

    <!-- FEATURED HORIZONTAL SCROLLER -->
    <section class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Produk Unggulan</h4>
                <a href="{{ route('customer.products.index') }}" class="small text-decoration-none">Lihat semua <i class="fas fa-angle-right ms-1"></i></a>
            </div>

            <div class="horizontal-scroll py-2 d-flex" style="overflow-x: auto; scrollbar-width: thin; scrollbar-color: rgba(0,255,255,0.3) transparent;">
                @foreach(($products ?? collect())->take(10) as $p)
                <div class="feature-card flex-shrink-0 me-3 card p-2">
                    <div class="position-relative">
                        @if(isset($p->meta['photo']))
                            <img src="{{ Storage::url($p->meta['photo']) }}" alt="{{ $p->name }}" class="img-fluid rounded" loading="lazy" style="height:120px; width:100%; object-fit:cover;">
                        @else
                            <div class="bg-gradient rounded d-flex align-items-center justify-content-center" style="height:120px;">
                                <i class="fas fa-gamepad fa-2x text-white"></i>
                            </div>
                        @endif

                        @if($p->meta['promo_price'] ?? false)
                        <div class="ribbon position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small rounded-bottom-end">Promo</div>
                        @endif
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="flex-grow-1 me-2">
                                <div class="fw-semibold small mb-1" style="color: #fff !important;">{{ Str::limit($p->name, 28) }}</div>
                                <div class="small text-muted" style="color: #fff !important;">{{ $p->meta['category'] ?? 'Uncategorized' }}</div>
                            </div>
                            <div class="text-end flex-shrink-0">
                                <div class="fw-bold text-primary">Rp {{ number_format($p->price,0,',','.') }}</div>
                                @if($p->meta['promo_price'] ?? false)
                                    <div class="small text-decoration-line-through text-muted">Rp {{ number_format($p->meta['promo_price'],0,',','.') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary btn-sm quick-view-btn w-100" data-product='@json($p->toArray() + ["image_url" => isset($p->meta["photo"]) ? Storage::url($p->meta["photo"]) : null])'><i class="fas fa-eye me-1"></i>Quick View</button>
                            <a href="{{ route('customer.checkout', ['product_id' => $p->id, 'quantity' => 1, 'product_name' => urlencode($p->name), 'product_price' => $p->price, 'product_description' => urlencode($p->meta['description'] ?? ''), 'product_category' => urlencode($p->meta['category'] ?? '')]) }}" class="btn btn-primary btn-sm w-100"><i class="fas fa-shopping-cart me-1"></i> Beli</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- PRODUCT GRID -->
    <section class="row mb-5">
        <div class="col-12">
            <div id="productsGrid">
                @forelse($products ?? [] as $product)
                <div class="product-item" data-category="{{ $product->meta['category'] ?? 'Uncategorized' }}">
                    <div class="card h-100 product-card shadow-sm">
                        <div class="position-relative">
                            @if(isset($product->meta['photo']))
                                <img src="{{ Storage::url($product->meta['photo']) }}" class="card-img-top" alt="{{ $product->name }}" loading="lazy" style="height:180px; object-fit:cover;">
                            @else
                                <div class="bg-secondary d-flex align-items-center justify-content-center" style="height:180px; color:#fff;">
                                    <i class="fas fa-gamepad fa-3x"></i>
                                </div>
                            @endif

                            @if($product->meta['promo_price'] ?? false)
                            <div class="ribbon position-absolute top-0 start-0 bg-danger text-white px-2 py-1 small rounded-bottom-end">Promo</div>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-1" style="color: #fff !important;">{{ $product->name }}</h6>
                            <p class="card-text small text-muted mb-2" style="color: rgba(255,255,255,0.85) !important;">{{ Str::limit($product->meta['description'] ?? 'Keterangan singkat produk', 80) }}</p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-primary">Rp {{ number_format($product->price,0,',','.') }}</div>
                                    @if($product->meta['promo_price'] ?? false)
                                    <div class="small text-decoration-line-through text-muted">Rp {{ number_format($product->meta['promo_price'],0,',','.') }}</div>
                                    @endif
                                </div>
                                <div class="d-flex flex-column align-items-end">
                                    <button class="btn btn-sm btn-outline-secondary mb-1 quick-view-btn" data-product='@json($product->toArray() + ["image_url" => isset($product->meta["photo"]) ? Storage::url($product->meta["photo"]) : null])'><i class="fas fa-eye"></i></button>
                                    <a href="{{ route('customer.checkout', ['product_id' => $product->id, 'quantity' => 1, 'product_name' => urlencode($product->name), 'product_price' => $product->price, 'product_description' => urlencode($product->meta['description'] ?? ''), 'product_category' => urlencode($product->meta['category'] ?? '')]) }}" class="btn btn-sm btn-primary"><i class="fas fa-shopping-cart"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada produk</h5>
                    <p class="text-muted">Kami sedang menambahkan produk — cek nanti ya!</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- PAGINATION -->
    @if($products ?? false)
    <section class="row">
        <div class="col-12">
            <nav class="d-flex justify-content-center" aria-label="Page navigation">
                {{ $products->links() }}
            </nav>
        </div>
    </section>
    @endif

</div>

<!-- QUICK VIEW MODAL -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body p-4">
        <div class="row g-3">
            <div class="col-md-6" id="qv-image">
                <!-- image -->
            </div>
            <div class="col-md-6">
                <h5 id="qv-name" class="fw-bold"></h5>
                <div id="qv-category" class="small text-muted mb-2"></div>
                <div id="qv-price" class="h5 text-primary fw-bold mb-2"></div>
                <p id="qv-desc" class="small text-muted mb-3"></p>

                <div class="d-flex gap-2">
                    <a href="{{ route('customer.checkout', ['product_id' => '', 'quantity' => 1, 'product_name' => '', 'product_price' => '', 'product_description' => '', 'product_category' => '']) }}" class="btn btn-primary"><i class="fas fa-shopping-cart me-1"></i> Beli Sekarang</a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quick View Modal Handler
    document.querySelectorAll('.quick-view-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const product = JSON.parse(this.getAttribute('data-product'));

            // Populate modal fields
            document.getElementById('qv-name').textContent = product.name;
            document.getElementById('qv-category').textContent = product.meta.category || 'Uncategorized';
            document.getElementById('qv-price').textContent = 'Rp ' + parseInt(product.price).toLocaleString('id-ID');
            document.getElementById('qv-desc').textContent = product.meta.description || 'Deskripsi tidak tersedia';

            // Handle image
            const imageContainer = document.getElementById('qv-image');
            if (product.image_url) {
                imageContainer.innerHTML = `<img src="${product.image_url}" alt="${product.name}" class="img-fluid rounded">`;
            } else {
                imageContainer.innerHTML = '<div class="bg-secondary d-flex align-items-center justify-content-center rounded" style="height:200px;"><i class="fas fa-gamepad fa-3x text-white"></i></div>';
            }

            // Update buy button in modal
            const buyButton = document.querySelector('#quickViewModal .btn-primary');
            if (buyButton) {
                buyButton.href = `{{ url('customer/checkout') }}?product_id=${product.id}&quantity=1&product_name=${encodeURIComponent(product.name)}&product_price=${product.price}&product_description=${encodeURIComponent(product.meta.description || '')}&product_category=${encodeURIComponent(product.meta.category || '')}`;
            }

            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('quickViewModal'));
            modal.show();
        });
    });
});
</script>
@endpush

@push('styles')
<style>
/* === OVERRIDE WARNA & LAYOUT PRODUK (FIX PRIORITY) === */
#productsGrid {
  display: grid !important;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)) !important;
  gap: 20px !important;
}

.product-card {
  background-color: #121212 !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  border-radius: 10px !important;
  color: #fff !important;
  transition: all 0.25s ease !important;
}
.product-card:hover {
  transform: translateY(-6px) !important;
  box-shadow: 0 10px 25px rgba(0,0,0,0.5) !important;
}

.product-card .card-title,
.feature-card .fw-semibold {
  color: #fff !important;
  font-weight: 600 !important;
}
.product-card .card-text,
.feature-card .text-muted {
  color: rgba(255,255,255,0.85) !important;
}

.product-card .fw-bold.text-primary {
  color: rgb(249, 115, 22) !important;
}
.product-card .text-muted {
  color: rgba(255,255,255,0.6) !important;
}

.feature-card .text-muted {
  color: #fff !important;
}

.feature-card {
  background-color: #1a1a1a !important;
  border: 1px solid rgba(255,255,255,0.1) !important;
  color: #fff !important;
  border-radius: 10px !important;
}

.filter-chip.active {
  background: linear-gradient(90deg, #f97316, #fb923c) !important;
  color: #fff !important;
  border-color: transparent !important;
}

/* judul section */
h4, h5, h6 {
  color: #fff !important;
}

/* Search input text color */
#searchInput {
  color: #fff !important;
}
#searchInput::placeholder {
  color: rgba(255, 255, 255, 0.7) !important;
}

/* ========================
   RESPONSIVE DESIGN - MOBILE FIRST
======================== */

/* Extra Small devices (phones, <576px) */
@media (max-width: 575.98px) {
  .container-fluid {
    padding-left: 15px !important;
    padding-right: 15px !important;
  }

  /* Hero Section */
  #heroCarousel {
    height: 300px !important;
    border-radius: 12px !important;
  }
  .hero-overlay h2 {
    font-size: 1.4rem !important;
    margin-bottom: 0.5rem !important;
  }
  .hero-overlay p {
    font-size: 0.9rem !important;
    margin-bottom: 1rem !important;
  }
  .hero-overlay .input-group {
    max-width: 100% !important;
  }
  .hero-overlay .form-control {
    font-size: 0.9rem !important;
    padding: 0.5rem 1rem !important;
  }
  .hero-overlay .btn {
    font-size: 0.9rem !important;
    padding: 0.5rem 1rem !important;
  }

  /* Category Chips */
  .filter-chip {
    font-size: 0.8rem !important;
    padding: 0.4rem 0.8rem !important;
    margin: 0.2rem !important;
  }
  .filter-chip i {
    margin-right: 0.3rem !important;
  }

  /* Featured Products */
  .horizontal-scroll {
    gap: 8px !important;
    padding-bottom: 8px !important;
  }
  .feature-card {
    min-width: 150px !important;
    margin-right: 8px !important;
    width: 150px !important;
  }
  .feature-card .card-body {
    padding: 12px !important;
  }
  .feature-card h6 {
    font-size: 0.9rem !important;
  }
  .feature-card .small {
    font-size: 0.75rem !important;
  }
  .feature-card .btn {
    font-size: 0.75rem !important;
    padding: 0.4rem 0.6rem !important;
  }

  /* Product Grid */
  #productsGrid {
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)) !important;
    gap: 12px !important;
  }
  .product-item {
    margin-bottom: 1rem !important;
  }
  .product-card .card-img-top {
    height: 140px !important;
  }
  .product-card .card-body {
    padding: 12px !important;
  }
  .product-card h6.card-title {
    font-size: 0.95rem !important;
    margin-bottom: 6px !important;
  }
  .product-card p.card-text {
    font-size: 0.8rem !important;
    margin-bottom: 8px !important;
  }
  .product-card .fw-bold.text-primary {
    font-size: 1rem !important;
  }
  .product-card .btn {
    font-size: 0.8rem !important;
    padding: 0.5rem 0.75rem !important;
  }

  /* Section Headings */
  h4 {
    font-size: 1.2rem !important;
    margin-bottom: 1rem !important;
  }

  /* Pagination */
  .pagination {
    font-size: 0.9rem !important;
  }
}

/* Small devices (tablets, 576px to 767px) */
@media (min-width: 576px) and (max-width: 767.98px) {
  .container-fluid {
    padding-left: 20px !important;
    padding-right: 20px !important;
  }

  #heroCarousel {
    height: 350px !important;
  }
  .hero-overlay h2 {
    font-size: 1.6rem !important;
  }
  .hero-overlay p {
    font-size: 1rem !important;
  }

  .feature-card {
    min-width: 200px !important;
  }

  #productsGrid {
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)) !important;
  }
}

/* Medium devices (tablets, 768px to 991px) */
@media (min-width: 768px) and (max-width: 991.98px) {
  #heroCarousel {
    height: 380px !important;
  }

  .feature-card {
    min-width: 220px !important;
  }

  #productsGrid {
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)) !important;
  }
}

/* Large devices (desktops, 992px to 1199px) */
@media (min-width: 992px) and (max-width: 1199.98px) {
  #productsGrid {
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)) !important;
  }
}

/* Extra large devices (large desktops, 1200px+) */
@media (min-width: 1200px) {
  #productsGrid {
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)) !important;
  }
}

/* General responsive utilities */
@media (max-width: 767px) {
  .d-flex {
    flex-wrap: wrap !important;
  }
  .text-center {
    text-align: center !important;
  }
  .mb-3, .mb-4, .mb-5 {
    margin-bottom: 1rem !important;
  }
  .py-2, .py-4 {
    padding-top: 0.75rem !important;
    padding-bottom: 0.75rem !important;
  }
}
</style>

@endpush


@endsection
