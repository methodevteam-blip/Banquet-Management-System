@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')

<div class="pagetitle">
    <h1>Suppliers</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Suppliers</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Supplier List</h5>

            <!-- Add New Supplier Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>

            <!-- Supplier Table -->
            <table class="table table-striped table-hover align-middle" id="suppliersTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suppliers as $supplier)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><a href="{{ route('admin.purchases.index',['id' => $supplier->id]) }}">{{ $supplier->name }}</a></td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->phone }}</td>
                        @php
                            $balanceInfo = \App\CPU\Helpers::get_supplier_balance_by_id($supplier->id);
                            $balance = $balanceInfo['balance'];
                            $bgColor = $balance > 0 ? 'background-color: #f8d7da;' : 'background-color: #d4edda;';
                        @endphp
                        
                        <td style="{{ $bgColor }}">
                            {{ number_format($balance,2) }}
                        </td>

                        <td>
                            @if($supplier->status)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <!-- Compact Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle p-1" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                    <!-- Edit Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.suppliers.edit', $supplier->id) }}">Edit</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.suppliers.show', $supplier->id) }}">Details</a>
                                    </li>
                                    <!-- Delete Button -->
                                    <li>
                                        <form id="deleteSupplierForm-{{ $supplier->id }}" action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger py-1 delete-supplier-button" data-id="{{ $supplier->id }}">Delete</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</section>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#suppliersTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-supplier-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const supplierId = this.getAttribute('data-id');
                const form = document.getElementById(`deleteSupplierForm-${supplierId}`);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

@endsection
