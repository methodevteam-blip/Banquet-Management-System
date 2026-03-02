@extends('layouts.app')

@section('title', 'Bookings')

@section('content')
<style>
  .shadow-top{
    box-shadow: 0 -8px 18px rgba(0,0,0,.06), 0 8px 18px rgba(0,0,0,.08) !important;
    border: 1px solid rgba(0,0,0,.06);
  }
  /*.dataTables_wrapper{*/
  /*    overflow-x: hidden !important;*/
  /*}*/
  .card-title {
     padding: 0px !important;
      
  }
</style>
<div class="pagetitle">
    <h1>Event Bookings</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Event Bookings</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
        {{-- Filters (your existing filter card) --}}
        <div class="card shadow-sm mb-3 mt-2 shadow-top" >
            <div class="card-body py-3">
        
                {{-- Header row --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <h6 class="mb-1 card-title">Booking List</h6>
                        <div class="small text-muted">Manage event bookings, payments & receipts</div>
                    </div>
        
                    {{-- Right side: Complete Event List --}}
                    <div class="d-flex align-items-center gap-2">
                        <a class="" href="{{ route('admin.bookings.complete-event') }}">
                            <i class="bi bi-check2-square me-1"></i> Complete Event List
                        </a>
                    </div>
                </div>
        
                <hr class="my-3">
        
                <form id="dateFilterForm" method="GET" class="row g-2 align-items-end">
        
                    <div class="col-12 col-md-2">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-calendar-event me-1"></i> From
                        </label>
                        <input type="date" name="from_date" class="form-control"
                               value="{{ request('from_date') }}">
                    </div>
        
                    <div class="col-12 col-md-2">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-calendar2-week me-1"></i> To
                        </label>
                        <input type="date" name="to_date" class="form-control"
                               value="{{ request('to_date') }}">
                    </div>
        
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-clock-history me-1"></i> Date Type
                        </label>
                        <div class="d-flex gap-3 pt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="date_type" id="eventDate" value="event"
                                       {{ request('date_type') == 'event' ? 'checked' : '' }}>
                                <label class="form-check-label" for="eventDate">Event Date</label>
                            </div>
        
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="date_type" id="bookingDate" value="booking"
                                       {{ request('date_type', 'booking') == 'booking' ? 'checked' : '' }}>
                                <label class="form-check-label" for="bookingDate">Booking Date</label>
                            </div>
                        </div>
                    </div>
        
                    <div class="col-12 col-md-2">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-sunrise me-1"></i> Slot
                        </label>
                        <select name="slot" class="form-select">
                            <option value="both" {{ request('slot', 'both') == 'both' ? 'selected' : '' }}>Both</option>
                            <option value="Morning" {{ request('slot') == 'Morning' ? 'selected' : '' }}>Morning</option>
                            <option value="Evening" {{ request('slot') == 'Evening' ? 'selected' : '' }}>Evening</option>
                        </select>
                    </div>
        
                    <div class="col-12 col-md-2">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-flag me-1"></i> Status
                        </label>
                        <select name="status" class="form-select">
                            <option value="both" {{ request('status', 'both') == 'both' ? 'selected' : '' }}>Both</option>
                            <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Confirmed</option>
                            <option value="shift" {{ request('status') == 'shift' ? 'selected' : '' }}>Shifted</option>
                            <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
                        </select>
                    </div>
        
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold mb-1">
                            <i class="bi bi-building me-1"></i> Portion
                        </label>
                        <select name="portion" class="form-select">
                            <option value="">Select Portion</option>
                            <option value="both" {{ request('portion') == 'both' ? 'selected' : '' }}>Both</option>
                            @foreach($portions as $portion)
                                <option value="{{ $portion->name }}"
                                    {{ request('portion') == $portion->name ? 'selected' : '' }}>
                                    {{ $portion->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
        
                    {{-- Filter + Reset --}}
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
        
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                        </a>
                    </div>
        
                    {{-- Add New (RIGHT SIDE - Yellow marked area) --}}
                    <div class="col-12 col-md-3 ms-auto text-end">
                        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary px-4">
                            <i class="bi bi-plus-circle me-1"></i> Add New Booking
                        </a>
                    </div>
        
                </form>
        
            </div>
        </div>

            <div class="table-responsive">
                <table class="table table-striped align-middle" id="bookingsTable">
                    <thead class="table-primary">
                        <tr>
                            <!--<th>#</th>-->
                            <th>B.#</th>
                            <th>B.Date</th>
                            <th>C.Name</th>
                            <th>Event</th>
                            <th>E.Date</th>
                            <th>Portion</th>
                            <th>Slot</th>
                            <th>Total</th>
                            <th>Received</th>
                            <th>Due</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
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

    // Initialize DataTable with AJAX
    var table = $('#bookingsTable').DataTable({
        processing: true,
        serverSide: true,
        pageLength: 10,
        ajax: {
            url: "{{ route('getData') }}",
            data: function(d) {
                d.from_date = $('input[name=from_date]').val();
                d.to_date   = $('input[name=to_date]').val();
                d.slot   = $('select[name=slot]').val();
                d.stats   = $('select[name=status]').val();
                d.date_type  = $('input[name=date_type]:checked').val();
                d.portion  = $('select[name=portion]').val();
            }
        },
        columns: [
            // { data: 'no', name: 'no', orderable:false, searchable:false },
            { data: 'booking_no', name: 'booking_no' },
            { data: 'booking_date', name: 'booking_date' },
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
        }
    });

    // On filter submit, reload table
    $('#dateFilterForm').on('submit', function(e){
        e.preventDefault();
        table.ajax.reload();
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

$(document).on('click', '.change-status-button', function () {

    let bookingId = $(this).data('id');
    let newStatus = ($(this).data('status') || '').toString();
    let statusTd  = $('.booking-status-text[data-booking-id="' + bookingId + '"]');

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
                    statusTd
                      .removeClass('badge-success badge-danger badge-warning')
                      .addClass(newStatus === 'booked' ? 'badge-success' :
                                newStatus === 'canceled' ? 'badge-danger' : 'badge-warning');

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
