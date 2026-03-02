@extends('layouts.app')

@section('title', 'Expense Categories')

@section('content')

<div class="pagetitle">
    <h1>Expense Categories</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Expense Categories</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Expense Category List</h5>

            <!-- Add New Expense Category Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.expense_categories.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>

            <!-- Expense Category Table -->
            <table class="table table-striped table-hover align-middle" id="expenseCategoriesTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            @if($category->status)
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
                                        <a class="dropdown-item py-1" href="{{ route('admin.expense_categories.edit', $category->id) }}">Edit</a>
                                    </li>
                                    <!-- Delete Button -->
                                    <li>
                                        <form id="deleteCategoryForm-{{ $category->id }}" action="{{ route('admin.expense_categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger py-1 delete-category-button" data-id="{{ $category->id }}">Delete</button>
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
            "paging": true,  // Enable pagination
            "searching": true,  // Enable search
            "ordering": true,  // Enable sorting
        });
    });
    
    document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-category-button');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const categoryId = this.getAttribute('data-id');
                    const form = document.getElementById(`deleteCategoryForm-${categoryId}`);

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
