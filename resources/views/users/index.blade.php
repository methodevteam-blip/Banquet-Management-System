@extends('layouts.app')
@section('title','User Management')

@section('content')

<div class="pagetitle">
    <h1>User Management</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">Users</li>
        </ol>
    </nav>
</div>

<section class="section">
<div class="card">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3 mt-2">
    <div>
        <h5 class="card-title mb-0">Users List</h5>
        <small class="text-muted">Manage system users & access</small>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add User
    </a>
</div>

<table class="table table-striped table-hover align-middle">
<thead class="table-primary">
<tr>
    <th>#</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Role</th>
    <th>Status</th>
    <th width="120">Action</th>
</tr>
</thead>

<tbody>
@forelse($users as $user)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td class="fw-semibold">{{ $user->name }}</td>
    <td>{{ $user->email }}</td>
    <td>{{ $user->phone }}</td>
    <td>{{ $user->role->title ?? '-' }}</td>
    <td>
        @if($user->status === 'Active')
            <span class="badge bg-success">Active</span>
        @else
            <span class="badge bg-secondary">Inactive</span>
        @endif
    </td>
    <td>
        <a href="{{ route('admin.users.edit',$user->id) }}"
           class="btn btn-sm btn-outline-primary">
            Edit
        </a>
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center text-muted">
        No users found
    </td>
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
@if(session('error'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '{{ session('error') }}',
    showConfirmButton: false,
    timer: 4000
});
</script>
@endif

@endsection
