@extends('layouts.admin')

@section('title', 'Daftar Produk Akun Game')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .content-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
    }
    .table-professional {
        margin-bottom: 0;
    }
    .table-professional thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        padding: 12px 15px;
        vertical-align: middle;
        border-top: none;
    }
    .table-professional tbody td {
        padding: 12px 15px;
        vertical-align: middle;
        border-top: 1px solid #dee2e6;
    }
    .table-professional tbody tr:hover {
        background-color: #f8f9fa;
    }
    .btn-action {
        margin: 0 2px;
        padding: 4px 8px;
        font-size: 0.8em;
    }
    .product-name {
        font-weight: 600;
        color: #495057;
    }
    .price-badge {
        background-color: #28a745;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: bold;
        font-size: 0.9em;
    }
    .stock-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: bold;
        font-size: 0.8em;
    }
    .stock-high { background-color: #d4edda; color: #155724; }
    .stock-medium { background-color: #fff3cd; color: #856404; }
    .stock-low { background-color: #f8d7da; color: #721c24; }
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
    }
    .empty-state i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .page-header {
            padding: 15px;
            text-align: center;
        }
        .page-header h1 {
            font-size: 1.5rem;
        }
        .content-card {
            padding: 15px;
        }
        .table-professional th,
        .table-professional td {
            padding: 8px 10px;
        }
        .btn-action {
            padding: 3px 6px;
            font-size: 0.75em;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h1 class="mb-1"><i class="fas fa-gamepad mr-2"></i>Daftar Produk Akun Game</h1>
                        <p class="mb-0">Kelola produk akun game Anda dengan mudah</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.products.akun.create') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-plus mr-2"></i>Tambah Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table -->
    <div class="row">
        <div class="col-12">
            <div class="content-card">
                <div class="table-responsive">
                    <table class="table table-professional">
                        <thead>
                            <tr>
                                <th><i class="fas fa-tag mr-1"></i>Nama Produk</th>
                                <th><i class="fas fa-money-bill-wave mr-1"></i>Harga</th>
                                <th><i class="fas fa-boxes mr-1"></i>Stok</th>
                                <th><i class="fas fa-cogs mr-1"></i>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                            <tr>
                                <td>
                                    <div class="product-name">{{ $product->name }}</div>
                                </td>
                                <td>
                                    <span class="price-badge">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </td>
                                <td>
                                    @php
                                        $stockClass = $product->stock > 10 ? 'stock-high' : ($product->stock > 0 ? 'stock-medium' : 'stock-low');
                                    @endphp
                                    <span class="stock-badge {{ $stockClass }}">
                                        {{ $product->stock }} unit{{ $product->stock != 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.akun.edit', $product) }}" class="btn btn-warning btn-action" title="Edit Produk">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.products.akun.destroy', $product) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-action" type="submit" title="Hapus Produk">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fas fa-gamepad"></i>
                                        <h5>Tidak ada produk Akun Game</h5>
                                        <p>Belum ada produk akun game yang ditambahkan.</p>
                                        <a href="{{ route('admin.products.akun.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus mr-1"></i>Tambah Produk Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($products->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Add any additional JavaScript functionality here if needed
});
</script>
@endpush
