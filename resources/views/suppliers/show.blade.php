@extends('layouts.app')

@section('title', 'View Supplier')

@section('content')

<div class="pagetitle">
    <h1>View Supplier</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.suppliers.index') }}">Suppliers</a></li>
            <li class="breadcrumb-item active">Details</li>
        </ol>
    </nav>
</div>

<section class="section profile">
    <div class="card">
        <div class="card-body pt-3">
            <h5 class="card-title">Supplier Information</h5>

            <div class="row mb-3">
                <div class="col-lg-3 fw-bold">Name:</div>
                <div class="col-lg-9">{{ $supplier->name }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-3 fw-bold">Email:</div>
                <div class="col-lg-9">{{ $supplier->email ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-3 fw-bold">Phone:</div>
                <div class="col-lg-9">{{ $supplier->phone ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-3 fw-bold">Address:</div>
                <div class="col-lg-9">{{ $supplier->address ?? '-' }}</div>
            </div>

            <div class="row mb-3">
                <div class="col-lg-3 fw-bold">Status:</div>
                <div class="col-lg-9">
                    @if($supplier->status)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-secondary">Back to List</a>
            </div>

        </div>
    </div>
</section>

@endsection
