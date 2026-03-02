@extends('layouts.app')
@section('title','Role Management')

@section('content')
<div class="pagetitle">
    <h1>Role Management</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Roles</li>
        </ol>
    </nav>
</div>

<section class="section">
<div class="card">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3 mt-2">
    <div>
        <h5 class="card-title mb-0">Roles List</h5>
        <small class="text-muted">Manage system roles</small>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Role
    </a>
</div>

<table class="table table-striped table-hover align-middle">
<thead class="table-primary">
<tr>
    <th>#</th>
    <th>Role</th>
    <th>Status</th>
    <th>Created</th>
    <th width="120">Action</th>
</tr>
</thead>
<tbody>
@forelse($roles as $role)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td class="fw-semibold">{{ $role->title }}</td>
    <td>
        @if($role->is_active)
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-secondary">Inactive</span>
        @endif
    </td>
    <td>{{ \Carbon\Carbon::parse($role->created_datetime)->format('d/m/Y') }}</td>
    <td>
        <a href="{{ route('admin.roles.edit',$role->id) }}"
           class="btn btn-sm btn-outline-primary">Edit</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center text-muted">No roles found</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>
</section>

@if(session('success'))
<script>
Swal.fire({
toast:true,
position:'top-end',
icon:'success',
title:'{{ session('success') }}',
showConfirmButton:false,
timer:3000
});
</script>
@endif
@endsection
