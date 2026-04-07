ge@extends('layouts.customer')

@section('title', 'Profile')

@section('content')
<div class="container">
    <div class="row">
        <!-- Profile Summary -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Profile Summary</h5>
                </div>
                <div class="card-body text-center">
                    <div class="avatar mb-3">
                        <img src="{{ auth('web')->user()->avatar ?: 'https://ui-avatars.com/api/?name=' . urlencode(auth('web')->user()->name) . '&background=007bff&color=fff&size=128' }}" alt="Avatar" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                    </div>
                    <h4 class="mb-1" style="color: white;">{{ auth('web')->user()->name }}</h4>
                    <p class="text-white mb-1">{{ auth('web')->user()->email }}</p>
                    <p class="text-white mb-3">{{ auth('web')->user()->phone ?? 'No phone number' }}</p>
                    
                    <!-- Stats -->
                    <div class="row text-center">
                        <div class="col-4">
                            <h6 class="text-primary">{{ $totalOrders ?? 0 }}</h6>
                            <small style="color: white;">Total Orders</small>
                        </div>
                        <div class="col-4">
                            <h6 class="text-success">${{ $totalSpent ?? 0 }}</h6>
                            <small style="color: white;">Total Spent</small>
                        </div>
                        <div class="col-4">
                            <h6 class="text-info">{{ $memberSince ?? 'N/A' }}</h6>
                            <small style="color: white;">Member Since</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Transactions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>Recent Transactions</h6>
                </div>
                <div class="card-body p-0">
                    @forelse($recentTransactions ?? [] as $transaction)
                    <div class="d-flex justify-content-between p-3 border-bottom">
                        <div>
                            <h6 class="mb-0" style="color: white;">{{ $transaction->product->name ?? 'Top-up' }}</h6>
                        </div>
                        <div class="text-end">
                            <strong style="color: white;">${{ $transaction->amount }}</strong>
                            <br>
                            <span class="badge {{ $transaction->status == 'success' ? 'bg-success' : ($transaction->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-3">
                        <small class="text-muted" style="color: white;">No recent transactions</small>
                    </div>
                    @endforelse
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('customer.history') }}" class="text-decoration-none" style="color: white;">View All Transactions</a>
                </div>
            </div>
        </div>

        <!-- Profile Edit Form -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Profile</h5>
                </div>
                <div class="card-body">
                    <form id="profileForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: white;">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', auth('web')->user()->name) }}" required style="color: white;">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: white;">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', auth('web')->user()->email) }}" required style="color: white;">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: white;">Phone</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', auth('web')->user()->phone) }}" style="color: white;">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: white;">Upload Avatar (Optional)</label>
                                <input type="file" class="form-control" name="avatar_file" accept="image/*" style="color: white;">
                                <small style="color: white;">Upload foto profil dari galeri (max 2MB)</small>
                                @error('avatar_file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: white;">New Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Leave blank to keep current" style="color: white;">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="color: white;">Confirm Password</label>
                                <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm new password" style="color: white;">
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" class="btn btn-secondary me-md-2" id="cancelEdit">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Section -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Security</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 style="color: white;">Password Security</h6>
                            <p class="text-white">Your password was last changed on {{ auth('web')->user()->updated_at->format('M d, Y') }}.</p>
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                Change Password
                            </button>
                        </div>
                        <div class="col-md-6">
                            <h6 style="color: white;">Two-Factor Authentication</h6>
                            <p class="text-white">Add an extra layer of security to your account.</p>
                            <button class="btn btn-outline-success btn-sm" id="enable2FA">
                                Enable 2FA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: #1a1a1a; color: white;">
            <div class="modal-header" style="background-color: #2d2d2d; border-bottom: 1px solid #444;">
                <h5 class="modal-title" style="color: white;">Change Password</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="background-color: #1a1a1a;">
                <form id="changePasswordForm">
                    <div class="mb-3">
                        <label class="form-label" style="color: white;">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required style="background-color: #2d2d2d; color: white; border: 1px solid #444;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="color: white;">New Password</label>
                        <input type="password" class="form-control" name="password" required style="background-color: #2d2d2d; color: white; border: 1px solid #444;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="color: white;">Confirm New Password</label>
                        <input type="password" class="form-control" name="password_confirmation" required style="background-color: #2d2d2d; color: white; border: 1px solid #444;">
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Change Password</button>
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
    // Profile form submission
    $('#profileForm').on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);

        $.ajax({
            url: '{{ route("customer.profile.update") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Update the summary section
                $('.card-body.text-center h4').text(response.name);
                $('.text-muted.mb-1').first().text(response.email);
                if (response.phone) {
                    $('.text-muted.mb-1').last().text(response.phone);
                }

                // Update avatar if uploaded
                if (response.avatar) {
                    $('.avatar img').attr('src', response.avatar);
                }

                // Show success message
                alert('Profile updated successfully!');
            },
            error: function(xhr) {
                if (xhr.responseJSON.errors) {
                    // Handle validation errors
                    Object.keys(xhr.responseJSON.errors).forEach(function(key) {
                        $(`input[name="${key}"]`).addClass('is-invalid');
                    });
                }
                alert('Error updating profile. Please try again.');
            }
        });
    });

    // Cancel edit
    $('#cancelEdit').on('click', function() {
        location.reload();
    });

    // Change password form
    $('#changePasswordForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("customer.password.update") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function() {
                $('#changePasswordModal').modal('hide');
                alert('Password changed successfully!');
            },
            error: function() {
                alert('Error changing password. Please try again.');
            }
        });
    });

    // Enable 2FA
    $('#enable2FA').on('click', function() {
        // This would initiate the 2FA setup process
        alert('2FA setup will be implemented in the next phase.');
    });

    // Remove invalid class on input
    $('input').on('input', function() {
        $(this).removeClass('is-invalid');
    });
});
</script>
@endpush
