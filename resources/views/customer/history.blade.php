@extends('layouts.customer')

@section('title', 'Transaction History')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card game-card text-white">
                <div class="card-body">
                    <h1 class="h3 mb-0"><i class="fas fa-history me-2"></i>Transaction History</h1>
                    <p class="mb-0">Track your game top-up orders and payments</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-white">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="form-control text-white" id="searchInput" placeholder="Search transactions..." style="color: white; --bs-secondary-color: white;">
                        </div>
                        <div class="col-md-3">
                            <select class="form-control text-white" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="success">Success</option>
                                <option value="failed">Failed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control text-white" id="dateFilter">
                                <option value="">All Time</option>
                                <option value="today">Today</option>
                                <option value="week">This Week</option>
                                <option value="month">This Month</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" id="refreshBtn">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div id="transactionsList">
                        @forelse($transactions ?? [] as $transaction)
                        <div class="transaction-item border-bottom py-3" data-id="{{ $transaction->id }}" data-status="{{ $transaction->status }}">
                            <div class="row align-items-center">
                                <div class="col-md-2">
                                    <div class="d-flex align-items-center">
                                        <div class="transaction-icon me-3">
                                            <i class="fas fa-gamepad fa-2x text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-white">{{ $transaction->product->name ?? 'Game Top-up' }}</h6>
                                            <small class="text-white">ID: {{ $transaction->id }}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <span class="badge bg-secondary">{{ $transaction->product->category ?? 'N/A' }}</span>
                                </div>
                                <div class="col-md-2">
                                    <strong class="text-primary">${{ $transaction->amount }}</strong>
                                </div>
                                <div class="col-md-2">
                                    <span class="status-badge badge {{ $transaction->status == 'success' ? 'bg-success' : ($transaction->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </div>
                                <div class="col-md-2">
                                    <small class="text-white">{{ $transaction->created_at->format('M d, Y H:i') }}</small>
                                </div>
                        <div class="col-md-2">
                            <a href="{{ route('customer.history.details', $transaction->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Details
                            </a>
                        </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-white mb-3"></i>
                            <h4 class="text-white">No transactions found</h4>
                            <p class="text-white">Your transaction history will appear here</p>
                            <a href="{{ route('customer.products.index') }}" class="btn btn-primary">
                                <i class="fas fa-shopping-cart me-2"></i>Start Shopping
                            </a>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    <div class="row mt-4">
        <div class="col-12">
            <nav aria-label="Transactions pagination">
                <ul class="pagination justify-content-center" id="pagination">
                    <!-- Pagination will be generated by JavaScript -->
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-receipt me-2"></i>Transaction Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="transactionDetails">
                <!-- Details loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Status Update Notification -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="statusToast" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-check-circle me-2"></i>
                <span id="toastMessage">Transaction status updated!</span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let currentPage = 1;
    let autoRefreshInterval;

    // Initialize
    startAutoRefresh();

    // Search functionality
    $('#searchInput').on('input', function() {
        filterTransactions();
    });

    // Status filter
    $('#statusFilter').on('change', function() {
        filterTransactions();
    });

    // Date filter
    $('#dateFilter').on('change', function() {
        filterTransactions();
    });

    // Refresh button
    $('#refreshBtn').on('click', function() {
        refreshTransactions();
    });

    // View details
    $(document).on('click', '.view-details-btn', function() {
        const transactionId = $(this).data('id');
        loadTransactionDetails(transactionId);
    });

    function filterTransactions() {
        const searchTerm = $('#searchInput').val().toLowerCase();
        const statusFilter = $('#statusFilter').val();
        const dateFilter = $('#dateFilter').val();

        $('.transaction-item').each(function() {
            const item = $(this);
            const productName = item.find('h6').text().toLowerCase();
            const status = item.data('status');
            const date = item.find('.text-white').text();

            let show = true;

            // Search filter
            if (searchTerm && !productName.includes(searchTerm)) {
                show = false;
            }

            // Status filter
            if (statusFilter && status !== statusFilter) {
                show = false;
            }

            // Date filter
            if (dateFilter) {
                const itemDate = new Date(date);
                const now = new Date();
                let dateMatch = false;

                switch(dateFilter) {
                    case 'today':
                        dateMatch = itemDate.toDateString() === now.toDateString();
                        break;
                    case 'week':
                        const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
                        dateMatch = itemDate >= weekAgo;
                        break;
                    case 'month':
                        const monthAgo = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
                        dateMatch = itemDate >= monthAgo;
                        break;
                }

                if (!dateMatch) {
                    show = false;
                }
            }

            if (show) {
                item.show();
            } else {
                item.hide();
            }
        });
    }

    function refreshTransactions() {
        $.get('{{ route("customer.history.refresh") }}')
            .done(function(data) {
                updateTransactionsList(data.transactions);
                checkForStatusUpdates(data.updates);
            })
            .fail(function() {
                console.log('Failed to refresh transactions');
            });
    }

    function updateTransactionsList(transactions) {
        let html = '';
        transactions.forEach(function(transaction) {
            html += `
                <div class="transaction-item border-bottom py-3" data-id="${transaction.id}" data-status="${transaction.status}">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <div class="d-flex align-items-center">
                                <div class="transaction-icon me-3">
                                    <i class="fas fa-gamepad fa-2x text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 text-white">${transaction.product?.name || 'Game Top-up'}</h6>
                                    <small class="text-white">ID: ${transaction.id}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <span class="badge bg-secondary">${transaction.product?.category || 'N/A'}</span>
                        </div>
                        <div class="col-md-2">
                            <strong class="text-primary">$${transaction.amount}</strong>
                        </div>
                        <div class="col-md-2">
                            <span class="status-badge badge ${transaction.status == 'success' ? 'bg-success' : (transaction.status == 'pending' ? 'bg-warning' : 'bg-danger')}">
                                ${transaction.status.charAt(0).toUpperCase() + transaction.status.slice(1)}
                            </span>
                        </div>
                        <div class="col-md-2">
                            <small class="text-white">${new Date(transaction.created_at).toLocaleString()}</small>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-sm btn-outline-primary view-details-btn" data-id="${transaction.id}">
                                <i class="fas fa-eye"></i> Details
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        if (transactions.length === 0) {
            html = `
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No transactions found</h4>
                    <p class="text-muted">Your transaction history will appear here</p>
                    <a href="{{ route('customer.products.index') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-cart me-2"></i>Start Shopping
                    </a>
                </div>
            `;
        }

        $('#transactionsList').html(html);
    }

    function loadTransactionDetails(id) {
        $.get(`{{ url('customer/history') }}/${id}`)
            .done(function(data) {
                $('#transactionDetails').html(`
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-white">Transaction Information</h6>
                            <p class="text-white"><strong class="text-white">ID:</strong> ${data.id}</p>
                            <p class="text-white"><strong class="text-white">Product:</strong> ${data.product?.name || 'N/A'}</p>
                            <p class="text-white"><strong class="text-white">Amount:</strong> $${data.amount}</p>
                            <p class="text-white"><strong class="text-white">Status:</strong> <span class="badge ${data.status == 'success' ? 'bg-success' : (data.status == 'pending' ? 'bg-warning' : 'bg-danger')}">${data.status}</span></p>
                            <p class="text-white"><strong class="text-white">Created:</strong> ${new Date(data.created_at).toLocaleString()}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-white">Payment Information</h6>
                            <p class="text-white"><strong class="text-white">Reference:</strong> ${data.payment?.reference || 'N/A'}</p>
                            <p class="text-white"><strong class="text-white">Method:</strong> ${data.payment?.payment_method || 'N/A'}</p>
                            <p class="text-white"><strong class="text-white">Paid At:</strong> ${data.payment?.paid_at ? new Date(data.payment.paid_at).toLocaleString() : 'Not paid'}</p>
                        </div>
                    </div>
                `);
                $('#transactionModal').modal('show');
            });
    }

    function checkForStatusUpdates(updates) {
        if (updates && updates.length > 0) {
            updates.forEach(function(update) {
                showStatusNotification(`Transaction ${update.id} status changed to ${update.status}`);
            });
            refreshTransactions();
        }
    }

    function showStatusNotification(message) {
        $('#toastMessage').text(message);
        const toast = new bootstrap.Toast(document.getElementById('statusToast'));
        toast.show();
    }

    function startAutoRefresh() {
        autoRefreshInterval = setInterval(function() {
            refreshTransactions();
        }, 30000); // Refresh every 30 seconds
    }

    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    }

    // Stop auto-refresh when page is not visible
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            stopAutoRefresh();
        } else {
            startAutoRefresh();
        }
    });
});
</script>
@endpush
