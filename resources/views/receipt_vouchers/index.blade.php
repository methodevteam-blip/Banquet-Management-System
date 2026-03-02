@extends('layouts.app')

@section('title', 'Receipt Vouchers')

@section('content')
<style>
  .shadow-top{
    box-shadow: 0 -8px 18px rgba(0,0,0,.06), 0 8px 18px rgba(0,0,0,.08) !important;
    border: 1px solid rgba(0,0,0,.06);
  }
  .dataTables_wrapper{
      overflow-x: hidden !important;
  }
  .card-title {
     padding: 0px !important;
      
  }
</style>
<div class="pagetitle">
    <h1>Receipts Vouchers</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Receipt Voucher</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            {{-- Receipt Voucher Filters (Improved UI) --}}
<div class="card shadow-sm mb-3 mt-2 shadow-top">
    <div class="card-body py-3">

        {{-- Header row --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h6 class="mb-1 card-title">Receipt Voucher List</h6>
                <div class="small text-muted">Filter vouchers by date range & payment method</div>
            </div>

            {{-- Right side: Add New --}}
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.receipt_vouchers.create') }}" class="btn btn-primary px-4">
                    <i class="bi bi-plus-circle me-1"></i> Add New Voucher
                </a>
            </div>
        </div>

        <hr class="my-3">

        {{-- Filter form --}}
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

            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold mb-1">
                    <i class="bi bi-credit-card-2-front me-1"></i> Payment Method
                </label>
                <select id="method" name="method" class="form-select">
                    <option value="">-- All Payment Methods --</option>
                    @foreach($paymentAccounts as $acc)
                        <option value="{{ $acc->name }}" {{ request('method') == $acc->name ? 'selected' : '' }}>
                            {{ $acc->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>

                <a href="{{ route('admin.receipt_vouchers.index') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            </div>

        </form>

    </div>
</div>


            <!-- Receipt Voucher Table -->
             <table class="table table-striped table-hover align-middle" id="receiptVouchersTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>RV No</th>
                        <th>Booking No</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Received From</th>
                        <th>Method</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vouchers as $voucher)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $voucher->rv_number }}</td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $voucher->booking_id) }}" 
                               class="btn btn-sm btn-outline-primary fw-bold text-decoration-none" target="_blank">
                                <i class="bi bi-receipt"></i> 
                                {{ \App\CPU\Helpers::get_booking_by_id($voucher->booking_id)->booking_no ?? 'N/A' }}
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($voucher->date)->format('d/m/Y') }}</td>
                        <td>{{ number_format($voucher->amount ?? 0, 0) }}</td>
                        <td>{{ strtoupper($voucher->received_from)}}</td>
                        <td>{{ ucfirst($voucher->method) }}</td>
                        
                        <td>
                            <!-- Compact Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle p-1" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                    <!-- View Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.receipt_vouchers.show', $voucher->id) }}" target="_blank">Invoice</a>
                                    </li>
                                    <!-- Edit Button -->
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.receipt_vouchers.edit', $voucher->id) }}">Edit</a>
                                    </li>
                                    <!-- Delete Button -->
                                    <!--<li>-->
                                    <!--    <form id="deleteVoucherForm-{{ $voucher->id }}" action="{{ route('admin.receipt_vouchers.destroy', $voucher->id) }}" method="POST" style="display:inline;">-->
                                    <!--        @csrf-->
                                    <!--        @method('DELETE')-->
                                    <!--        <button type="button" class="dropdown-item text-danger py-1 delete-voucher-button" data-id="{{ $voucher->id }}">Delete</button>-->
                                    <!--    </form>-->
                                    <!--</li>-->
                                </ul>
                            </div>
                        </td>


                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-light fw-bold">
                        <th colspan="4" class="text-end">Total:</th>
                        <th colspan="4" id="totalAmountCell"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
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
<script>
$(document).ready(function () {

    function parseNumber(val){
        if(!val) return 0;
        // "12,345" => 12345
        return parseFloat(String(val).replace(/,/g,'').trim()) || 0;
    }

    $('#receiptVouchersTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,

        footerCallback: function (row, data, start, end, display) {
            const api = this.api();

            // Amount column index = 4 (0-based)
            const totalAllFiltered = api
                .column(4, { search: 'applied' })
                .data()
                .reduce(function (a, b) {
                    return parseNumber(a) + parseNumber(b);
                }, 0);

            const totalPage = api
                .column(4, { page: 'current' })
                .data()
                .reduce(function (a, b) {
                    return parseNumber(a) + parseNumber(b);
                }, 0);

            // page total + overall filtered total
            $('#totalAmountCell').html(
                totalPage.toLocaleString() +
                ' <span class="text-muted fw-normal" style="font-size:12px;">(All: ' +
                totalAllFiltered.toLocaleString() + ')</span>'
            );
        }
    });

});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-voucher-button');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const voucherId = this.getAttribute('data-id');
                    const form = document.getElementById(`deleteVoucherForm-${voucherId}`);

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
