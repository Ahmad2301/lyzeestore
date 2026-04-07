@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .welcome-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .stats-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    .small-box {
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 0;
    }
    .chart-container {
        background: white;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-bottom: 15px;
    }
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
    .status-badge {
        padding: 3px 6px;
        border-radius: 3px;
        font-size: 0.75em;
        font-weight: bold;
    }
    .status-pending { background-color: #ffc107; color: #212529; }
    .status-success { background-color: #28a745; color: white; }
    .status-failed { background-color: #dc3545; color: white; }
    .status-processing { background-color: #17a2b8; color: white; }

    /* Responsive breakpoints */
    @media (max-width: 576px) {
        .welcome-header {
            padding: 10px;
            text-align: center;
        }
        .welcome-header h2 {
            font-size: 1.2rem;
        }
        .welcome-header p {
            font-size: 0.9rem;
        }
        .stats-card {
            margin-bottom: 8px;
        }
        .small-box .inner {
            padding: 10px;
        }
        .small-box .inner h3 {
            font-size: 1.2rem;
            margin-bottom: 2px;
        }
        .small-box .inner p {
            font-size: 0.8rem;
            margin-bottom: 0;
        }
        .small-box .icon {
            font-size: 1.5rem;
            top: 8px;
            right: 8px;
        }
        .chart-container {
            padding: 10px;
            margin-bottom: 10px;
        }
        .chart-container h4 {
            font-size: 1rem;
            margin-bottom: 10px;
        }
        .table-responsive {
            font-size: 0.85rem;
        }
        .table th, .table td {
            padding: 8px 4px;
        }
    }

    @media (min-width: 577px) and (max-width: 768px) {
        .welcome-header {
            padding: 12px;
        }
        .chart-container {
            padding: 12px;
        }
        .small-box .inner h3 {
            font-size: 1.4rem;
        }
    }

    @media (min-width: 769px) and (max-width: 992px) {
        .small-box .inner h3 {
            font-size: 1.6rem;
        }
        .chart-container {
            padding: 18px;
        }
    }

    @media (min-width: 993px) {
        .small-box .inner h3 {
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Welcome Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="mb-1">Dashboard Admin</h2>
                        <p class="mb-0">{{ now()->format('l, d F Y') }}</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <button onclick="location.reload()" class="btn btn-light btn-sm mr-2" title="Refresh Dashboard">
                            <i class="fas fa-sync-alt mr-1"></i>Refresh
                        </button>
                        <i class="fas fa-chart-line fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stats-card">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ number_format($totalProducts ?? 0) }}</h3>
                        <p>Total Produk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stats-card">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ number_format($totalProdukJoki ?? 0) }}</h3>
                        <p>Total Produk Joki</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stats-card">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ number_format($totalProdukAkun ?? 0) }}</h3>
                        <p>Total Produk Akun</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stats-card">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ number_format($totalOrders ?? 0) }}</h3>
                        <p>Total Orders</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stats-card">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ number_format($totalCustomers ?? 0) }}</h3>
                        <p>Total Pelanggan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-4 col-6 mb-3">
            <div class="stats-card">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ number_format($totalAdmins ?? 0) }}</h3>
                        <p>Total Admin</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-lg-8 col-12">
            <div class="chart-container">
                <h4 class="mb-3"><i class="fas fa-chart-bar mr-2"></i>Pesanan Bulanan</h4>
                <div style="height: 250px;">
                    <canvas id="monthlyOrdersChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-12">
            <div class="chart-container">
                <h4 class="mb-3"><i class="fas fa-pie-chart mr-2"></i>Distribusi Produk</h4>
                <div style="height: 250px;">
                    <canvas id="productDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0"><i class="fas fa-list mr-2"></i>Pesanan Terbaru</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3"><i class="fas fa-hashtag mr-1"></i>ID</th>
                                <th class="py-3"><i class="fas fa-user mr-1"></i>Pelanggan</th>
                                <th class="py-3"><i class="fas fa-info-circle mr-1"></i>Status</th>
                                <th class="py-3"><i class="fas fa-money-bill-wave mr-1"></i>Total</th>
                                <th class="py-3"><i class="fas fa-calendar mr-1"></i>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders ?? [] as $order)
                            <tr>
                                <td class="py-3">#{{ $order->id }}</td>
                                <td class="py-3">{{ $order->customer->name ?? 'N/A' }}</td>
                                <td class="py-3">
                                    @php
                                        $statusClass = match($order->status) {
                                            'pending' => 'status-pending',
                                            'success' => 'status-success',
                                            'failed' => 'status-failed',
                                            'processing' => 'status-processing',
                                            default => 'status-secondary'
                                        };
                                    @endphp
                                    <span class="status-badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                </td>
                                <td class="py-3 font-weight-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td class="py-3">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                    Tidak ada pesanan
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Monthly Orders Chart
    var monthlyOrdersCtx = document.getElementById('monthlyOrdersChart').getContext('2d');
    var monthlyOrdersData = @json($monthlyOrders ?? []);
    var monthlyOrdersChart = new Chart(monthlyOrdersCtx, {
        type: 'line',
        data: {
            labels: monthlyOrdersData.map(item => item.label),
            datasets: [{
                label: 'Jumlah Pesanan',
                data: monthlyOrdersData.map(item => item.count),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });

    // Product Distribution Chart
    var productDistributionCtx = document.getElementById('productDistributionChart').getContext('2d');
    var productDistributionChart = new Chart(productDistributionCtx, {
        type: 'doughnut',
        data: {
            labels: ['Total Produk', 'Produk Joki', 'Produk Akun'],
            datasets: [{
                data: [
                    {{ $totalProducts ?? 0 }},
                    {{ $totalProdukJoki ?? 0 }},
                    {{ $totalProdukAkun ?? 0 }}
                ],
                backgroundColor: [
                    '#17a2b8',
                    '#007bff',
                    '#6c757d'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush
