@extends('layouts.app')

@section('title', 'Expense')

@section('content')

<div class="pagetitle">
    <h1>Expense</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Expense</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Expense List</h5>

            <!-- Add New Expense Category Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>

            <!-- Expense Category Table -->
            <table class="table table-striped table-hover align-middle" id="expenseCategoriesTable">
                <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Expense Account</th>
                <th>Amount</th>
                <th>Payment Type</th>
                <th>Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->id }}</td>
               <td>{{ $expense->account['name'] ?? '-' }}</td>
                <td>{{ $expense->amount }}</td>
                <td>{{ $expense->payment['name'] ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                <td>{{ $expense->description }}</td>
                <td>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                            <!-- Edit Button -->
                            <li>
                                <a class="dropdown-item py-1" href="{{ route('admin.expenses.edit', $expense->id) }}">Edit</a>
                            </li>
                            <!-- Delete Button -->
                            <li>
                                <form id="deleteForm-{{ $expense->id }}" action="{{ route('admin.expenses.destroy', $expense->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="dropdown-item text-danger py-1 delete-button" data-id="{{ $expense->id }}">Delete</button>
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
        $('#expenseCategoriesTable').DataTable({
            "paging": true,  // pagination
            "searching": true,  // search
            "ordering": true,  // sorting
        });
    });
    
    
document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-button');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const expenseId = this.getAttribute('data-id');
                    const form = document.getElementById(`deleteForm-${expenseId}`);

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
