@extends('layouts.app')

@section('title', 'Chart of Accounts')

@section('content')

<div class="pagetitle">
    <h1>Chart of Accounts</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Chart of Accounts List</h5>

            <!-- Add New Account Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.chart_of_accounts.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>

            <!-- Chart of Accounts Table -->
            <table class="table table-striped table-hover align-middle" id="chartOfAccountsTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Group?</th>
                        <th>Parent</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accounts as $acc)
                    <tr>
                        <td>{{ $acc->id }}</td>
                        <td>{{ $acc->code }}</td>
                        <td>{{ $acc->name }}</td>
                        <td>{{ ucfirst($acc->type) }}</td>
                        <td>{{ $acc->is_group ? 'Yes' : 'No' }}</td>
                        <td>{{ $acc->parent?->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $acc->status ? 'bg-success' : 'bg-danger' }}">
                                {{ $acc->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                    <!-- Edit Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.chart_of_accounts.edit', $acc->id) }}">Edit</a>
                                    </li>
                                    <!-- Delete Button -->
                                    <li>
                                        <form id="deleteForm-{{ $acc->id }}" action="{{ route('admin.chart_of_accounts.destroy', $acc->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger py-1 delete-button" data-id="{{ $acc->id }}">Delete</button>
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

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        $('#chartOfAccountsTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const accountId = this.getAttribute('data-id');
                const form = document.getElementById(`deleteForm-${accountId}`);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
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
