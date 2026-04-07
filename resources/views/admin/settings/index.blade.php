@extends('layouts.admin')

@section('title', 'Settings')
@section('breadcrumb', 'Settings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title neon-text">System Settings</h3>
            </div>
            <div class="card-body">
                <form id="settingsForm">
                    @csrf

                    <!-- API Keys Section -->
                    <div class="card mb-4" style="background-color: #1e1e1e; border: 1px solid #333;">
                        <div class="card-header">
                            <h4 class="card-title neon-text">API Keys</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="neon-text">Digiflazz API Key</label>
                                        <input type="password" class="form-control" name="digiflazz_api_key" value="{{ config('services.digiflazz.api_key') }}" placeholder="Enter Digiflazz API Key" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="neon-text">Digiflazz Username</label>
                                        <input type="text" class="form-control" name="digiflazz_username" value="{{ config('services.digiflazz.username') }}" placeholder="Enter Digiflazz Username" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="neon-text">Tripay API Key</label>
                                        <input type="password" class="form-control" name="tripay_api_key" value="{{ config('services.tripay.api_key') }}" placeholder="Enter Tripay API Key" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="neon-text">Tripay Private Key</label>
                                        <input type="password" class="form-control" name="tripay_private_key" value="{{ config('services.tripay.private_key') }}" placeholder="Enter Tripay Private Key" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications Section -->
                    <div class="card mb-4" style="background-color: #1e1e1e; border: 1px solid #333;">
                        <div class="card-header">
                            <h4 class="card-title neon-text">Notifications</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="email_notifications" name="email_notifications" {{ config('app.email_notifications', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label neon-text" for="email_notifications">Enable Email Notifications</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="sms_notifications" name="sms_notifications" {{ config('app.sms_notifications', false) ? 'checked' : '' }}>
                                    <label class="custom-control-label neon-text" for="sms_notifications">Enable SMS Notifications</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="order_notifications" name="order_notifications" {{ config('app.order_notifications', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label neon-text" for="order_notifications">Notify on New Orders</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="payment_notifications" name="payment_notifications" {{ config('app.payment_notifications', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label neon-text" for="payment_notifications">Notify on Payment Updates</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- General Settings -->
                    <div class="card mb-4" style="background-color: #1e1e1e; border: 1px solid #333;">
                        <div class="card-header">
                            <h4 class="card-title neon-text">General Settings</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="neon-text">Site Name</label>
                                        <input type="text" class="form-control" name="site_name" value="{{ config('app.name') }}" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="neon-text">Admin Email</label>
                                        <input type="email" class="form-control" name="admin_email" value="{{ config('app.admin_email') }}" style="background-color: #2a2a2a; color: #e0e0e0; border: 1px solid #555;">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="neon-text">Maintenance Mode</label>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="maintenance_mode" name="maintenance_mode" {{ app()->isDownForMaintenance() ? 'checked' : '' }}>
                                    <label class="custom-control-label neon-text" for="maintenance_mode">Enable Maintenance Mode</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-lg" style="box-shadow: 0 0 10px #00ff88;">
                            <i class="fas fa-save"></i> Save Settings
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
$(function () {
    $('#settingsForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("admin.settings.update") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                // Show success notification
                alert('Settings saved successfully!');
            },
            error: function() {
                alert('Error saving settings. Please try again.');
            }
        });
    });
});
</script>
@endpush
@endsection
