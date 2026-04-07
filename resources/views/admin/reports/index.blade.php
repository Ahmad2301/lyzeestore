@extends('layouts.admin')

@section('title', 'Reports')
@section('breadcrumb', 'Reports')

@push('styles')
<style>
    .report-card {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title neon-text">Sales Reports</h3>
                <div class="card-tools">
                    <button class="btn btn-success" id="exportCsv">
                        <i class="fas fa-download"></i> Export CSV
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Date Range Picker -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label class="neon-text">Start Date</label>
                        <input type="date" class="form-control" id="startDate" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                    </div>
                    <div class="col-md-4">
                        <label class="neon-text">End Date</label>
                        <input type="date" class="form-control" id="endDate" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary btn-block" id="generateReport">
                            <i class="fas fa-chart-line"></i> Generate Report
                        </button>
                    </div>
                </div>

                <!-- Report Summary -->
                <div class="row" id="reportSummary">
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">${{ $totalSales ?? 0 }}</h4>
                            <p>Total Sales</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">{{ $totalOrders ?? 0 }}</h4>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">${{ $avgOrderValue ?? 0 }}</h4>
                            <p>Avg Order Value</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">{{ $totalCustomers ?? 0 }}</h4>
                            <p>New Customers</p>
                        </div>
                    </div>
                </div>

                <!-- Sales Chart -->
                <div class="row">
                    <div class="col-12">
                        <div class="report-card">
                            <h4 class="neon-text mb-4">Sales Trend</h4>
                            <canvas id="salesChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Detailed Table -->
                <div class="row">
                    <div class="col-12">
                        <div class="report-card">
                            <h4 class="neon-text mb-4">Detailed Sales Report</h4>
                            <table id="salesTable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Orders</th>
                                        <th>Sales</th>
                                        <th>Customers</th>
                                    </tr>
                                </thead>
                                <tbody id="salesTableBody">
                                    @forelse($salesData ?? [] as $data)
                                    <tr>
                                        <td>{{ $data['date'] }}</td>
                                        <td>{{ $data['orders'] }}</td>
                                        <td>${{ $data['sales'] }}</td>
                                        <td>{{ $data['customers'] }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No data available</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('adminlte/plugins/chart.js/Chart.min.js') }}"></script>
<script>
$(function () {
    // Initialize chart
    var ctx = document.getElementById('salesChart').getContext('2d');
    var salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {{ json_encode($chartLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']) }},
            datasets: [{
                label: 'Sales',
                data: {{ json_encode($chartData ?? [12, 19, 3, 5, 2, 3]) }},
                borderColor: '#00ff88',
                backgroundColor: 'rgba(0, 255, 136, 0.1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#333'
                    },
                    ticks: {
                        color: '#e0e0e0'
                    }
                },
                x: {
                    grid: {
                        color: '#333'
                    },
                    ticks: {
                        color: '#e0e0e0'
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#e0e0e0'
                    }
                }
            }
        }
    });

    // Generate report
    $('#generateReport').on('click', function() {
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();
        $.get('{{ url("admin/reports/generate") }}', { start: startDate, end: endDate })
            .done(function(data) {
                // Update summary
                $('#reportSummary').html(`
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">$${data.totalSales}</h4>
                            <p>Total Sales</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">${data.totalOrders}</h4>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">$${data.avgOrderValue}</h4>
                            <p>Avg Order Value</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="report-card">
                            <h4 class="neon-text">${data.totalCustomers}</h4>
                            <p>New Customers</p>
                        </div>
                    </div>
                `);

                // Update chart
                salesChart.data.labels = data.chartLabels;
                salesChart.data.datasets[0].data = data.chartData;
                salesChart.update();

                // Update table
                var tableHtml = '';
                data.salesData.forEach(function(item) {
                    tableHtml += `<tr>
                        <td>${item.date}</td>
                        <td>${item.orders}</td>
                        <td>$${item.sales}</td>
                        <td>${item.customers}</td>
                    </tr>`;
                });
                $('#salesTableBody').html(tableHtml);
            });
    });

    // Export CSV
    $('#exportCsv').on('click', function() {
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();
        window.location.href = '{{ url("admin/reports/export") }}?start=' + startDate + '&end=' + endDate;
    });
});
</script>
@endpush
@endsection
