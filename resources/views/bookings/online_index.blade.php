@extends('layouts.app')

@section('title', 'Online Bookings')

@section('content')

<div class="pagetitle">
    <h1>Online Bookings</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Online Bookings</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Online Booking List</h5>

            <!-- Booking Table -->
            <table class="table table-striped table-hover align-middle" id="bookingTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Guests</th>
                        <th>Event Date</th>
                        <th>Event Type</th>
                        <th>Portions</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>{{ $booking->form_name }}</td>
                        <td>{{ $booking->form_phone }}</td>
                        <td>{{ $booking->form_guests }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->event_datetime)->format('d/m/Y') }}</td>
                        <td>{{ $booking->event_type }}</td>
                        <td>{{ implode(', ', $booking->portion) }}</td>
                        <td>{{ $booking->form_message }}</td>
                        <td>
                           @if($booking->status == 'confirmed')
                                <span class="badge bg-success">Confirmed</span>
                            @elseif($booking->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($booking->status == 'cancelled')
                                <span class="badge bg-danger">Cancelled</span>
                            @endif

                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                    <li>
                                        <a href="#" class="dropdown-item change-status py-1" data-id="{{ $booking->id }}" data-status="confirmed">Confirm</a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item change-status py-1" data-id="{{ $booking->id }}" data-status="pending">Pending</a>
                                    </li>
                                    <li>
                                        <a href="#" class="dropdown-item change-status py-1" data-id="{{ $booking->id }}" data-status="cancelled">Cancel</a>
                                    </li>
                                    <li>
                                        <form id="deleteForm-{{ $booking->id }}" action="{{ route('admin.delete-booking', $booking->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger py-1 delete-button" data-id="{{ $booking->id }}">Delete</button>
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

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script> 
    $(document).ready(function () {
        $('.change-status').on('click', function (e) {e.preventDefault();

            let bookingId = $(this).data('id');
            let newStatus = $(this).data('status');
            
            Swal.fire({
                title: "Are you sure?",
                text: "You want to change the status to " + newStatus + "?",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, change it!",
                cancelButtonText: "Cancel",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Disable the button to prevent multiple submissions
                    $(this).prop("disabled", true);
            
                    $.ajax({
                        url: "{{ route('admin.update-status', ['id' => '__bookingId__']) }}".replace('__bookingId__', bookingId),
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            status: newStatus
                        },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire("Success", "Status updated successfully!", "success").then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire("Error", response.message || "Failed to update status!", "error");
                            }
                        },
                        error: function () {
                            Swal.fire("Error", "Something went wrong!", "error");
                        },
                        complete: function () {
                            // Re-enable the button after request completes
                            $(this).prop("disabled", false);
                        }
                    });
                }
            });
            });
    });
</script>
<script>
    $(document).ready(function() {
        $('#bookingTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const bookingId = this.getAttribute('data-id');
                const form = document.getElementById(`deleteForm-${bookingId}`);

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
