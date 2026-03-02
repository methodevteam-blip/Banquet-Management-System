@extends('layouts.app')

@section('title', 'Estimates')

@section('content')

<div class="pagetitle">
    <h1>Event Estimates</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Event Estimates</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Estimate List</h5>

            <!-- Add New estimate Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.estimates.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>


            <!-- estimate Table -->
            <table class="table table-striped table-hover align-middle" id="estimatesTable">
                <thead class="table-primary">
                    <tr>
                        <th>Client Name</th>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Event Slot</th>
                        <th>Total</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estimates as $estimate)
                    <tr>
                        <td>{{ strtoupper($estimate->client_name) }}</td>
                        <td>{{ $estimate->type_program }}</td>
                        <td>{{ \Carbon\Carbon::parse($estimate->date_program)->format('d/m/Y') }}</td>
                        <td>{{ $estimate->service_type }}</td>
                        <td>{{ number_format($estimate->grand_total ?? 0, 0) }}</td>
                        
                        <td>
                            <!-- Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="dropdownMenuButton">
                                    <!-- View Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.estimates.show', $estimate->id) }}" target="_blank">Invoice</a>
                                    </li>
                                    <!-- Edit Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.estimates.edit', $estimate->id) }}">Edit</a>
                                    </li>
                                   
                                    <li>
                                        <form id="deleteestimateForm-{{ $estimate->id }}" action="{{ route('admin.estimates.destroy', $estimate->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger py-1 delete-estimate-button" data-id="{{ $estimate->id }}">Delete</button>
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
        $('#estimatesTable').DataTable({
            "paging": true,  // Enable pagination
            "searching": true,  // Enable search
            "ordering": true,  // Enable sorting
            // "scrollX": true
        });
    });
    
    document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-estimate-button');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const estimateId = this.getAttribute('data-id');
                    const form = document.getElementById(`deleteestimateForm-${estimateId}`);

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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end', // top right
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
@endif
@if(session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end', // top right
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
@endif
@endsection
