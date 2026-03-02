@extends('layouts.app')

@section('title', 'Refund Vouchers')

@section('content')
<style>
  .shadow-top{
    box-shadow: 0 -8px 18px rgba(0,0,0,.06), 0 8px 18px rgba(0,0,0,.08) !important;
    border: 1px solid rgba(0,0,0,.06);
  }
  .dataTables_wrapper{
      overflow-x: hidden !important;
  }
  .card-title { padding:0 !important; }
</style>

<div class="pagetitle">
    <h1>Refund Vouchers</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Refund Voucher</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
<div class="card">
<div class="card-body">

{{-- ================= FILTER CARD ================= --}}
<div class="card shadow-sm mb-3 mt-2 shadow-top">
<div class="card-body py-3">

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
    <div>
        <h6 class="mb-1 card-title">Refund Voucher List</h6>
        <div class="small text-muted">Filter refunds by date range & payment method</div>
    </div>

    <a href="{{ route('admin.refund_vouchers.create') }}" class="btn btn-danger px-4">
        <i class="bi bi-plus-circle me-1"></i> Add Refund
    </a>
</div>

<hr class="my-3">

<form method="GET" class="row g-2 align-items-end">

    <div class="col-12 col-md-2">
        <label class="form-label fw-semibold mb-1">From</label>
        <input type="date" name="from_date" class="form-control"
               value="{{ request('from_date') }}">
    </div>

    <div class="col-12 col-md-2">
        <label class="form-label fw-semibold mb-1">To</label>
        <input type="date" name="to_date" class="form-control"
               value="{{ request('to_date') }}">
    </div>

    <div class="col-12 col-md-4">
        <label class="form-label fw-semibold mb-1">Payment Method</label>
        <select name="method" class="form-select">
            <option value="">-- All Payment Methods --</option>
            @foreach($paymentAccounts as $acc)
                <option value="{{ $acc->name }}" {{ request('method')==$acc->name?'selected':'' }}>
                    {{ $acc->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12 col-md-4 d-flex gap-2">
        <button class="btn btn-danger w-100">
            <i class="bi bi-funnel-fill me-1"></i> Filter
        </button>

        <a href="{{ route('admin.refund_vouchers.index') }}"
           class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
        </a>
    </div>

</form>
</div>
</div>

{{-- ================= TABLE ================= --}}
<table class="table table-striped table-hover align-middle" id="refundTable">
<thead class="table-danger">
<tr>
    <th>#</th>
    <th>RF No</th>
    <th>Booking No</th>
    <th>Date</th>
    <th>Amount</th>
    <th>Paid To</th>
    <th>Method</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>
@foreach($refunds as $refund)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $refund->rf_number }}</td>
    <td>
        <a href="{{ route('admin.bookings.show',$refund->booking_id) }}"
           class="btn btn-sm btn-outline-danger fw-bold"
           target="_blank">
            {{ optional($refund->booking)->booking_no ?? 'N/A' }}
        </a>
    </td>
    <td>{{ \Carbon\Carbon::parse($refund->date)->format('d/m/Y') }}</td>
    <td>{{ number_format($refund->amount,0) }}</td>
    <td>{{ strtoupper($refund->paid_to) }}</td>
    <td>{{ ucfirst($refund->method) }}</td>

    <td>
        <div class="dropdown">
            <button class="btn btn-secondary btn-sm dropdown-toggle"
                    data-bs-toggle="dropdown">
                Actions
            </button>

            <ul class="dropdown-menu p-1">
                <li>
                    <a class="dropdown-item py-1"
                       href="{{ route('admin.refund_vouchers.show',$refund->id) }}"
                       target="_blank">
                        Print
                    </a>
                </li>

                <li>
                    <a class="dropdown-item py-1"
                       href="{{ route('admin.refund_vouchers.edit',$refund->id) }}">
                        Edit
                    </a>
                </li>

                <li>
                    <form id="deleteRefundForm-{{ $refund->id }}"
                          method="POST"
                          action="{{ route('admin.refund_vouchers.destroy',$refund->id) }}">
                        @csrf
                        @method('DELETE')

                        <button type="button"
                                class="dropdown-item text-danger py-1 delete-refund-btn"
                                data-id="{{ $refund->id }}">
                            Delete
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </td>
</tr>
@endforeach
</tbody>

<tfoot>
<tr class="table-light fw-bold">
    <th colspan="4" class="text-end">Total:</th>
    <th colspan="4" id="totalRefund"></th>
</tr>
</tfoot>
</table>

</div>
</div>
</section>

{{-- ================= DATATABLE ================= --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {

    function parseNumber(val){
        return parseFloat(String(val).replace(/,/g,'')) || 0;
    }

    $('#refundTable').DataTable({
        paging:true,
        searching:true,
        ordering:true,
        footerCallback:function(){
            const api = this.api();
            const total = api
                .column(4,{search:'applied'})
                .data()
                .reduce((a,b)=>parseNumber(a)+parseNumber(b),0);

            $('#totalRefund').html(total.toLocaleString());
        }
    });

});
</script>

{{-- ================= DELETE SWAL ================= --}}
<script>
document.querySelectorAll('.delete-refund-btn').forEach(btn=>{
    btn.addEventListener('click',function(){
        let id = this.dataset.id;
        Swal.fire({
            title:'Are you sure?',
            text:'This refund will be permanently deleted!',
            icon:'warning',
            showCancelButton:true,
            confirmButtonColor:'#d33',
            confirmButtonText:'Yes, delete it!'
        }).then(res=>{
            if(res.isConfirmed){
                document.getElementById('deleteRefundForm-'+id).submit();
            }
        });
    });
});
</script>

{{-- ================= TOASTS ================= --}}
@if(session('success'))
<script>
Swal.fire({
    toast:true,
    position:'top-end',
    icon:'success',
    title:'{{ session('success') }}',
    showConfirmButton:false,
    timer:3000,
    timerProgressBar:true
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    toast:true,
    position:'top-end',
    icon:'error',
    title:'{{ session('error') }}',
    showConfirmButton:false,
    timer:3000,
    timerProgressBar:true
});
</script>
@endif

@endsection
