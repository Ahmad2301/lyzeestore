@extends('layouts.customer')

@section('title', 'Products')

@section('content')
<div class="container-fluid">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="card game-card text-white text-center py-5">
                <div class="card-body">
                    <h1 class="display-4 fw-bold">Top Up Your Games</h1>
                    <p class="lead">Instant top-ups for all your favorite games</p>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" placeholder="Search games...">
                                <button class="btn btn-light" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <select class="form-select" id="categoryFilter">
                                <option value="">All Categories</option>
                                <option value="Mobile Legends">Mobile Legends</option>
                                <option value="Free Fire">Free Fire</option>
                                <option value="PUBG">PUBG</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="priceFilter">
                                <option value="">All Prices</option>
                                <option value="0-10">$0 - $10</option>
                                <option value="10-50">$10 - $50</option>
                                <option value="50-100">$50 - $100</option>
                                <option value="100+">$100+</option>
                            </select>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="btn-group" role="group">
                                <input type="radio" class="btn-check" name="viewMode" id="gridView" autocomplete="off" checked>
                                <label class="btn btn-outline-primary" for="gridView"><i class="fas fa-th"></i></label>
                                <input type="radio" class="btn-check" name="viewMode" id="listView" autocomplete="off">
                                <label class="btn btn-outline-primary" for="listView"><i class="fas fa-list"></i></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="row" id="productsGrid">
        @forelse($products ?? [] as $product)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 product-item" data-category="{{ $product->category }}" data-price="{{ $product->price }}">
            <div class="card h-100 product-card">
                <div class="card-img-top text-center py-4" style="background: linear-gradient(135deg, #667eea, #764ba2); color: white;">
                    <i class="fas fa-gamepad fa-3x"></i>
                    <h5 class="mt-2">{{ $product->name }}</h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <p class="card-text" style="color: white;">{{ Str::limit($product->description ?? 'Top up your game account instantly', 50) }}</p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h4 text-primary fw-bold">${{ $product->price }}</span>
                            <span class="badge bg-success">{{ $product->category }}</span>
                        </div>
                        @if(auth('web')->check())
                            <a href="{{ route('customer.checkout', ['product_id' => $product->id, 'quantity' => 1, 'product_name' => urlencode($product->name), 'product_price' => $product->price, 'product_description' => urlencode($product->description ?? ''), 'product_category' => urlencode($product->category ?? '')]) }}" class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-shopping-cart me-2"></i>Buy Now
                            </a>
                        @else
                            <a href="{{ route('customer.login') }}?redirect={{ urlencode(route('customer.checkout', ['product_id' => $product->id, 'quantity' => 1, 'product_name' => urlencode($product->name), 'product_price' => $product->price, 'product_description' => urlencode($product->description ?? ''), 'product_category' => urlencode($product->category ?? '')])) }}" class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-shopping-cart me-2"></i>Login to Buy
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your filters</p>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="row">
        <div class="col-12">
            <nav aria-label="Products pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Quick Buy Modal -->
<div class="modal fade" id="quickBuyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quick Purchase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <h6 id="modalProductName"></h6>
                    <p class="text-primary fw-bold" id="modalProductPrice"></p>
                </div>
                <form id="quickBuyForm">
                    <div class="mb-3">
                        <label class="form-label">Player ID / Username</label>
                        <input type="text" class="form-control" id="playerId" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" value="1" min="1" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
<script>
$(document).ready(function() {
    // Search
    $('#searchInput').on('input', function() {
        var searchTerm = $(this).val().toLowerCase();
        $('.product-item').each(function() {
            var productName = $(this).find('.card h5').text().toLowerCase();
            $(this).toggle(productName.includes(searchTerm));
        });
    });

    // Category filter
    $('#categoryFilter').on('change', function() {
        var category = $(this).val();
        $('.product-item').each(function() {
            $(this).toggle(!category || $(this).data('category') === category);
        });
    });

    // Price filter
    $('#priceFilter').on('change', function() {
        var range = $(this).val();
        $('.product-item').each(function() {
            var price = parseFloat($(this).data('price'));
            var show = range === '' ||
                (range === '0-10' && price <= 10) ||
                (range === '10-50' && price > 10 && price <= 50) ||
                (range === '50-100' && price > 50 && price <= 100) ||
                (range === '100+' && price > 100);
            $(this).toggle(show);
        });
    });

    // Buy button
    $('.buy-btn').on('click', function() {
        var name = $(this).data('name');
        var price = $(this).data('price');
        $('#modalProductName').text(name);
        $('#modalProductPrice').text('$' + price);
        $('#quickBuyModal').modal('show');
    });

    // Quick buy
    $('#quickBuyForm').on('submit', function(e) {
        e.preventDefault();
        var playerId = $('#playerId').val();
        var quantity = $('#quantity').val();
        window.location.href = '{{ route("customer.checkout") }}?player_id=' + playerId + '&quantity=' + quantity;
    });

    // View toggle
    $('input[name="viewMode"]').on('change', function() {
        if ($('#listView').is(':checked')) {
            $('.product-card').addClass('flex-row');
            $('.product-card .card-img-top').removeClass('w-100').addClass('w-25');
        } else {
            $('.product-card').removeClass('flex-row');
            $('.product-card .card-img-top').removeClass('w-25').addClass('w-100');
        }
    });
});
</script>
@endpush
