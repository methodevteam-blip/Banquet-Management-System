@extends('layouts.app')

@section('title', 'Bookings')

@section('content')
<style>
  .complete-event-link{
  color: #0d6efd;
  font-weight: 500;
  font-size: 16px;
  text-decoration: underline;
  text-underline-offset: 3px;
  cursor: pointer;
}

.complete-event-link:hover{
  color: #0b5ed7;
  text-decoration-thickness: 2px;
}
</style>
<div class="pagetitle">
    <h1>Complete Events</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Event Bookings</li>
            <li class="breadcrumb-item active">Complete Events</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Complete Event List</h5>

            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ route('admin.bookings.index') }}"
                   class="complete-event-link">
                    Booking List
                </a>
            
                <a href="{{ route('admin.bookings.create') }}"
                   class="btn btn-primary" style="opacity: 0.85;">
                    Add New
                </a>
            </div>

            <!-- Booking Table -->
            <table class="table table-striped table-hover align-middle" id="bookingsTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Booking No</th>
                        <th>Client Name</th>
                        <th>Event</th>
                        <th>Event Date</th>
                        <th>Portion</th>
                        <th>Event Slot</th>
                        <th>Total</th>
                        <th>Advance Amount</th>
                        <th>Due Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="7" class="text-end">Total:</td>
                            <td id="ft_total">0</td>
                            <td id="ft_recv">0</td>
                            <td id="ft_due">0</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
            </table>

        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Use modal-lg for a larger modal -->
        <div class="modal-content">
            <div class="modal-header"> 
                <h5 class="modal-title" id="receiptModalLabel">Receipt Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="receipt-modal-body">
                <!-- Table content will be populated here via AJAX -->
            </div>
        </div>
    </div>
</div>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script>
 $(document).ready(function() {
      $('#bookingsTable').DataTable({
        processing: true,
        serverSide: true,
        pageLength: 50,
        ajax: {
            url: "{{ route('getDataComplete') }}",
            data: function(d) {
                d.stats   = 'booked';
            }
        },
        columns: [
          { data: 'no', name: 'no', orderable:false, searchable:false },
          { data: 'booking_no', name: 'booking_no' },
          { data: 'client_name', name: 'client_name' },
          { data: 'event', name: 'type_program' },
          { data: 'event_date', name: 'date_program' },
          { data: 'portion', name: 'portion', orderable:false },
          { data: 'event_slot', name: 'service_type' },
          { data: 'total', name: 'grand_total' },
          { data: 'advance', name: 'advance_paid', orderable:false, searchable:false },
          { data: 'due', name: 'due', orderable:false, searchable:false },
          { data: 'status', name: 'status', orderable:false, searchable:false },
          { data: 'actions', name: 'actions', orderable:false, searchable:false },
        ],
        drawCallback: function(settings){
            const json = settings.json || {};
            const totals = json.totals || { total:0, recv:0, due:0 };
        
            const fmt = (n) => (Number(n || 0)).toLocaleString();
        
            $('#ft_total').text(fmt(totals.total));
            $('#ft_recv').text(fmt(totals.recv));
            $('#ft_due').text(fmt(totals.due));
        },
        columnDefs: [
          { targets: [8,9,10,11], render: function(data){ return data; } } // allow html
        ]
      });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-booking-button');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const bookingId = this.getAttribute('data-id');
                    const form = document.getElementById(`deleteBookingForm-${bookingId}`);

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
@if(session('info'))
<script>
  Swal.fire({ icon:'error', title:'Validation Error', text:'{{ session('info') }}', confirmButtonColor:'#d33' });
</script>
@endif
<script>
function loadReceiptData(bookingId) {
    $.ajax({
        url: "{{ route('admin.bookings.get-receipt', '') }}/" + bookingId,
        type: 'GET',
        success: function(data) {
        if (data.html) {
            $('#receipt-modal-body').html(data.html);
            $('#receiptModal').modal('show');
        }
    },
    error: function(xhr) {
        if (xhr.status == 404) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'No vouchers found for this booking',
            });
        }
    }
    });
}
function loadReceiptSummary(bookingId) {
    $.ajax({
        url: "{{ route('admin.bookings.receipt_summary', '') }}/" + bookingId,
        type: "GET",
        success: function (data) {
            if (data.html) {
                $('#receipt-modal-body').html(data.html);  // same modal body
                $('#receiptModal').modal('show');          // same modal
            }
        },
        error: function (xhr) {
            if (xhr.status == 404) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "No vouchers found for this booking",
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Something went wrong",
                });
            }
        }
    });
}


$(document).ready(function () {
    
    $('.receipt-button').on('click', function (event) {
        let bookingStatus = $(this).data('status');

        if (bookingStatus != 'booked') {
            event.preventDefault(); 
            Swal.fire({
                icon: 'warning',
                title: 'Please update status first!',
                text: `You cannot generate a receipt for a ${bookingStatus} booking.`,
            });
        }
    });
    
//     $(document).on('click', '.change-status-button', function () {
//     let bookingId = $(this).data('id');
//     let newStatus = $(this).data('status');
//     let statusTd = $('td.booking-status-text[data-booking-id="' + bookingId + '"]');

//     $.ajax({
//         url: "{{ route('admin.bookings.update-status', '') }}/" + bookingId,
//         type: "POST",
//         headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         data: { status: newStatus },
//         success: function (response) {
//             if (response.success) {
//                 // Update TD text dynamically
//                 let displayText = (newStatus == 'booked') ? 'Booked' : (newStatus == 'canceled' ? 'Canceled' : 'Shifted');
//                 statusTd.text(displayText);
                
//                  let receiptButton = $('.receipt-button[data-id="' + bookingId + '"]');
//                 receiptButton.data('status', newStatus);

//                 Swal.fire({
//                     icon: 'success',
//                     title: 'Success!',
//                     text: 'Booking status updated.',
//                     timer: 1500,
//                     showConfirmButton: false
//                 });
//             } else {
//                 Swal.fire({
//                     icon: 'error',
//                     title: 'Oops...',
//                     text: response.message || 'Status update failed!',
//                 });
//             }
//         },
//         error: function () {
//             Swal.fire({
//                 icon: 'error',
//                 title: 'Oops...',
//                 text: 'Something went wrong!',
//             });
//         }
//     });
// });
$(document).on('click', '.change-status-button', function () {

    let bookingId = $(this).data('id');
    let newStatus = ($(this).data('status') || '').toString();
    let statusTd  = $('td.booking-status-text[data-booking-id="' + bookingId + '"]');

    // display text mapping
    let displayText = (newStatus === 'booked')
        ? 'Confirmed'
        : (newStatus === 'canceled' ? 'Canceled' : 'Shifted');

    // existing reason (prefill from button)
    let existingReason = '';
    if (newStatus === 'shift') {
        existingReason = ($(this).data('shift-reason') || '').toString();
    } else if (newStatus === 'canceled') {
        existingReason = ($(this).data('cancel-reason') || '').toString();
    }

    let needsReason = (newStatus === 'shift' || newStatus === 'canceled');

    Swal.fire({
        icon: 'warning',
        title: 'Change Status?',
        text: 'Are you sure you want to change booking status to "' + displayText + '"?',

        // show textarea only for shift/canceled
        input: needsReason ? 'textarea' : null,
        inputLabel: needsReason ? (newStatus === 'shift' ? 'Shift Reason' : 'Cancel Reason') : null,
        inputPlaceholder: needsReason ? 'Write reason...' : null,
        inputValue: needsReason ? existingReason : '',     // prefill
        inputAttributes: needsReason ? { maxlength: 2000 } : null,

        inputValidator: (value) => {
            if (needsReason && (!value || value.trim() === '')) {
                return 'Reason is required!';
            }
        },

        showCancelButton: true,
        confirmButtonText: 'Save',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33'
    }).then((result) => {

        if (!result.isConfirmed) return;

        // payload
        let payload = { status: newStatus };

        if (newStatus === 'shift') {
            payload.shift_reason = (result.value || '').trim();
        } else if (newStatus === 'canceled') {
            payload.cancel_reason = (result.value || '').trim();
        }

        $.ajax({
            url: "{{ route('admin.bookings.update-status', '') }}/" + bookingId,
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: payload,
            success: function (response) {

                if (response.success) {

                    // Update TD status text
                    statusTd.text(displayText);

                    // Update receipt button status
                    let receiptButton = $('.receipt-button[data-id="' + bookingId + '"]');
                    receiptButton.data('status', newStatus);

                    // Update button stored reasons so next click prefill works
                    // (same booking id ke saare status buttons update)
                    let allBtns = $('.change-status-button[data-id="' + bookingId + '"]');
                    if (newStatus === 'shift') {
                        allBtns.data('shift-reason', payload.shift_reason);
                        allBtns.data('cancel-reason', ''); // optional clear
                    }
                    if (newStatus === 'canceled') {
                        allBtns.data('cancel-reason', payload.cancel_reason);
                        allBtns.data('shift-reason', ''); // optional clear
                    }
                    if (newStatus === 'booked') {
                        allBtns.data('shift-reason', '');
                        allBtns.data('cancel-reason', '');
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Booking status updated.',
                        timer: 1500,
                        showConfirmButton: false
                    });

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message || 'Status update failed!',
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong!',
                });
            }
        });

    });

});


});
</script>
@endsection