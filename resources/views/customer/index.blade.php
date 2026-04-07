@extends('layouts.customer')

@section('title', 'LyzeeStore - Top Up Game Terpercaya')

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

            <div class="ms-auto text-muted small" id="visibleCount">Menampilkan {{ count($products ?? []) }} produk</div>
        </div>
    </section>

    <!-- FEATURED HORIZONTAL SCROLLER -->
    <section class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Produk Unggulan</h4>
                <a href="{{ route('customer.products.index') }}" class="small text-decoration-none">Lihat semua <i class="fas fa-angle-right ms-1"></i></a>
            </div>

            <div class="horizontal-scroll py-2">
                @foreach(array_slice($products ?? [], 0, 10) as $p)
                <div class="feature-card me-3 card p-2" style="width:220px;">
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
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold small">{{ Str::limit($p->name, 28) }}</div>
                                <div class="small text-muted">{{ $p->meta['category'] ?? 'Uncategorized' }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-primary">Rp {{ number_format($p->price,0,',','.') }}</div>
                                @if($p->meta['promo_price'] ?? false)
                                    <div class="small text-decoration-line-through text-muted">Rp {{ number_format($p->meta['promo_price'],0,',','.') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-2 d-grid gap-2">
                            <button class="btn btn-outline-primary btn-sm quick-view-btn" data-product='@json($p)'><i class="fas fa-eye me-1"></i>Quick View</button>
                            <a href="{{ route('customer.checkout', ['product_id' => $p->id, 'quantity' => 1, 'product_name' => urlencode($p->name), 'product_price' => $p->price, 'product_description' => urlencode($p->meta['description'] ?? ''), 'product_category' => urlencode($p->meta['category'] ?? '')]) }}" class="btn btn-primary btn-sm"><i class="fas fa-shopping-cart me-1"></i> Beli</a>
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
            <div class="row g-3" id="productsGrid">
                @forelse($products ?? [] as $product)
                <div class="col-xl-3 col-lg-4 col-md-6 product-item" data-category="{{ $product->meta['category'] ?? 'Uncategorized' }}">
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
                            <span class="badge bg-danger position-absolute top-2 start-2">-Promo-</span>
                            @endif
                        </div>

                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title mb-1" style="color: white;">{{ $product->name }}</h6>
                            <p class="card-text small text-muted mb-2" style="color: white;">{{ Str::limit($product->meta['description'] ?? 'Keterangan singkat produk', 80) }}</p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold text-primary">Rp {{ number_format($product->price,0,',','.') }}</div>
                                    @if($product->meta['promo_price'] ?? false)
                                    <div class="small text-decoration-line-through text-muted">Rp {{ number_format($product->meta['promo_price'],0,',','.') }}</div>
                                    @endif
                                </div>
                                <div class="d-flex flex-column align-items-end">
                                    <button class="btn btn-sm btn-outline-secondary mb-1 quick-view-btn" data-product='@json($product)'><i class="fas fa-eye"></i></button>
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

<!-- Quick Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-dark">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Keranjang Belanja
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="cartContent">
                    <div class="text-center py-4">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <p>Keranjang kosong</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Lanjut Belanja</button>
                <button type="button" class="btn btn-primary" id="checkoutBtn" style="display: none;">
                    <i class="fas fa-credit-card me-2"></i>
                    Checkout
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    // HERO CAROUSEL (simple)
    let slides = $('#heroCarousel .hero-slide');
    let idx = 0;
    function showSlide(i) {
        slides.removeClass('active').eq(i).addClass('active');
    }
    $('#nextHero').on('click', function(){ idx = (idx+1) % slides.length; showSlide(idx); });
    $('#prevHero').on('click', function(){ idx = (idx-1+slides.length) % slides.length; showSlide(idx); });
    setInterval(()=> { idx = (idx+1)%slides.length; showSlide(idx); }, 6000);

    // FILTER CHIPS
    $('.filter-chip').on('click', function(){
        $('.filter-chip').removeClass('active');
        $(this).addClass('active');
        let cat = $(this).data('cat');
        let visible = 0;
        $('.product-item').each(function(){
            let itemCat = $(this).data('category') || 'Uncategorized';
            let show = (cat === 'all') ? true : (itemCat === cat);
            $(this).toggle(show);
            if(show) visible++;
        });
        $('#visibleCount').text(visible);
    });

    // QUICK VIEW
    $('.quick-view-btn').on('click', function(){
        let p = $(this).data('product');
        // sometimes stored as object string from Blade; ensure object
        if(typeof p === 'string') p = JSON.parse(p);
        let imgHtml = '';
        if(p.meta?.photo) {
            imgHtml = `<img src="${p.meta.photo.startsWith('http') ? p.meta.photo : ('{{ url('/') }}' + '/' + p.meta.photo.replace(/^\/+/,'') )}" alt="${p.name}" class="img-fluid rounded">`;
        } else {
            imgHtml = `<div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="height:240px;"><i class="fas fa-gamepad fa-3x"></i></div>`;
        }
        $('#qv-image').html(imgHtml);
        $('#qv-name').text(p.name || '');
        $('#qv-category').text(p.meta?.category || 'Uncategorized');
        $('#qv-price').text('Rp ' + (p.price ? Number(p.price).toLocaleString('id-ID') : '-'));
        $('#qv-desc').text(p.meta?.description || '');
        $('#quickViewModal').modal('show');
    });

    // SEARCH (global)
    $('#searchInput').on('input', function(){
        let term = $(this).val().toLowerCase();
        $('.product-item').each(function(){
            let text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(term));
        });
        // update visible count quickly
        $('#visibleCount').text($('.product-item:visible').length);
    });
});
</script>
@endpush
@endsection
