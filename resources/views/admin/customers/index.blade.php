@extends('layouts.admin')

@section('title', 'Customers')
@section('breadcrumb', 'Customers')

@push('styles')
<link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('adminlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title neon-text">Customer Management</h3>
            </div>
            <div class="card-body">
                <table id="customersTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Total Orders</th>
                            <th>Total Spent</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers ?? [] as $customer)
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->phone ?? 'N/A' }}</td>
                            <td>{{ $customer->orders_count ?? 0 }}</td>
                            <td>${{ $customer->total_spent ?? 0 }}</td>
                            <td>{{ $customer->created_at->format('M d, Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-info view-profile-btn" data-id="{{ $customer->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning edit-customer-btn" data-id="{{ $customer->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No customers found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- View Profile Modal -->
<div class="modal fade" id="viewProfileModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: #1e1e1e; color: #e0e0e0;">
            <div class="modal-header">
                <h4 class="modal-title neon-text">Customer Profile</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="profileDetails">
                <!-- Details loaded via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- Edit Customer Modal -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="background-color: #1e1e1e; color: #e0e0e0;">
            <div class="modal-header">
                <h4 class="modal-title neon-text">Edit Customer</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editCustomerForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="customer_id" id="editCustomerId">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control" name="name" id="editName" required style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" id="editEmail" required style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" class="form-control" name="phone" id="editPhone" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('adminlte/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
<script>
$(function () {
    $("#customersTable").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false
    });

    // View profile
    $('.view-profile-btn').on('click', function() {
        var id = $(this).data('id');
        $.get('{{ url("admin/customers") }}/' + id)
            .done(function(data) {
                $('#profileDetails').html(`
                    <p><strong>Name:</strong> ${data.name}</p>
                    <p><strong>Email:</strong> ${data.email}</p>
                    <p><strong>Phone:</strong> ${data.phone || 'N/A'}</p>
                    <p><strong>Total Orders:</strong> ${data.orders_count || 0}</p>
                    <p><strong>Total Spent:</strong> $${data.total_spent || 0}</p>
                    <p><strong>Joined:</strong> ${data.created_at}</p>
                `);
                $('#viewProfileModal').modal('show');
            });
    });

    // Edit customer
    $('.edit-customer-btn').on('click', function() {
        var id = $(this).data('id');
        $.get('{{ url("admin/customers") }}/' + id + '/edit')
            .done(function(data) {
                $('#editCustomerId').val(data.id);
                $('#editName').val(data.name);
                $('#editEmail').val(data.email);
                $('#editPhone').val(data.phone);
                $('#editCustomerModal').modal('show');
            });
    });

    $('#editCustomerForm').on('submit', function(e) {
        e.preventDefault();
        var id = $('#editCustomerId').val();
        $.ajax({
            url: '{{ url("admin/customers") }}/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function() {
                location.reload();
            }
        });
    });
});
</script>
@endpush
