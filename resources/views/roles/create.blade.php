@extends('layouts.app')
@section('title','Create Role')

@section('content')
<div class="pagetitle">
<h1>Create Role</h1>
<nav>
<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
<li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
<li class="breadcrumb-item active">Create</li>
</ol>
</nav>
</div>

<section class="section">
<div class="card">
<div class="card-body">
<h5 class="card-title">Role Details</h5>

<form method="POST" action="{{ route('admin.roles.store') }}">
@csrf

<div class="row">
<div class="col-md-4">
<div class="mb-3">
<label class="form-label">Role Name</label>
<input type="text" name="title"
class="form-control @error('title') is-invalid @enderror"
placeholder="e.g. Manager"
required>
@error('title')
<div class="invalid-feedback">{{ $message }}</div>
@enderror
</div>
</div>
</div>

<button class="btn btn-primary">Save</button>
<a href="{{ route('admin.roles.index') }}" class="btn btn-secondary ms-2">Cancel</a>

</form>
</div>
</div>
</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Validation Errors
    @if ($errors->any())
        Swal.fire({
            toast:true,
            position:'top-end',
            icon:'error',
            title:`{!! implode('', $errors->all('<div>• :message</div>')) !!}`,
            showConfirmButton:false,
            timer:3000
        });
    @endif

    // Success Message
    @if(session('success'))
        Swal.fire({
            toast:true,
            position:'top-end',
            icon:'success',
            title:'{{ session('success') }}',
            showConfirmButton:false,
            timer:3000
        });
    @endif

    // Error Message
    @if(session('error'))
        Swal.fire({
            toast:true,
            position:'top-end',
            icon:'error',
            title:'{{ session('error') }}',
            showConfirmButton:false,
            timer:3000
        });
    @endif

});
</script>
@endsection
