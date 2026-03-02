@extends('layouts.app')

@section('title', 'Opening Balances')

@section('content')

<div class="pagetitle">
    <h1>Opening Balances</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Opening Balances</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Opening Balance List</h5>

            <!-- Add New Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.opening_balances.create') }}" class="btn btn-primary" style="opacity: 0.85;">+ Add Opening Balance</a>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle" id="openingBalancesTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Account</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($balances as $balance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $balance->account->name }}</td>
                            <td>
                                @if($balance->type == 'opening_balance')
                                    Opening Balance
                                @elseif($balance->type == 'owners_capital')
                                    Owner's Capital
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($balance->as_of_date)->format('d M Y') }}</td>
                            <td class="text-success">{{ number_format($balance->debit, 2) }}</td>
                            <td class="text-danger">{{ number_format($balance->credit, 2) }}</td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                        <li>
                                            <a class="dropdown-item py-1" href="{{ route('admin.opening_balances.edit', $balance->id) }}">Edit</a>
                                        </li>
                                        <li>
                                            <form action="{{ route('admin.opening_balances.destroy', $balance->id) }}" method="POST" class="d-inline delete-form" id="deleteForm-{{ $balance->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="dropdown-item text-danger py-1 delete-btn" data-id="{{ $balance->id }}">Delete</button>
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
    </div>
</section>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Initialize DataTable
    $(document).ready(function () {
        $('#openingBalancesTable').DataTable({
            paging: true,
            searching: true,
            ordering: true
        });
    });

    // Delete Confirmation
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                const balanceId = this.getAttribute('data-id');
                const form = document.getElementById(`deleteForm-${balanceId}`);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e3342f',
                    cancelButtonColor: '#6c757d',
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

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif

@endsection
