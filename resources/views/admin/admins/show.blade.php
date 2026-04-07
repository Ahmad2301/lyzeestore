@extends('layouts.admin')

@section('title', 'Detail Admin')
@section('breadcrumb', 'Detail Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Admin: {{ $admin->name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>ID</th>
                            <td>{{ $admin->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>{{ $admin->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $admin->email }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Dibuat</th>
                            <td>{{ $admin->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Update</th>
                            <td>{{ $admin->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
