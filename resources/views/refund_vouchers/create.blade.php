@extends('layouts.app')
@section('title', 'Refund Voucher')

@section('content')

<div class="pagetitle">
    <h1>{{ isset($refundVoucher) ? 'Edit Refund Voucher' : 'Create Refund Voucher' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">Refund Voucher</li>
            <li class="breadcrumb-item active">
                {{ isset($refundVoucher) ? 'Edit' : 'Create' }}
            </li>
        </ol>
    </nav>
</div>

<section class="section">
<div class="card">
<div class="card-body">

<h5 class="card-title">
    {{ isset($refundVoucher) ? 'Edit Refund Voucher' : 'Create Refund Voucher' }} Form
</h5>

<form method="POST"
      action="{{ isset($refundVoucher)
            ? route('admin.refund_vouchers.update', $refundVoucher->id)
            : route('admin.refund_vouchers.store') }}">

    @csrf
    @if(isset($refundVoucher))
        @method('PUT')
    @endif

    <div class="row">

        {{-- RF NUMBER --}}
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Refund Voucher #</label>
                <input type="text" class="form-control" readonly
                       name="rf_number"
                       value="{{ old('rf_number', $nextNo ?? $refundVoucher->rf_number) }}">
            </div>
        </div>

        {{-- BOOKING (UI) --}}
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Cancelled Booking</label>
                <select class="form-select"
                        id="booking_id"
                        {{ isset($refundVoucher) ? 'disabled' : '' }}>

                    <option value="">Select Booking</option>

                    @foreach($bookings as $booking)
                        <option value="{{ $booking->id }}"
                                data-details='@json($booking)'
                                {{ old('booking_id', $refundVoucher->booking_id ?? '') == $booking->id ? 'selected' : '' }}>
                            {{ $booking->booking_no }}
                        </option>
                    @endforeach
                </select>

                {{-- REAL SUBMITTED VALUE --}}
                <input type="hidden"
                       name="booking_id"
                       id="booking_id_hidden"
                       value="{{ old('booking_id', $refundVoucher->booking_id ?? '') }}">
            </div>
        </div>

        {{-- DATE --}}
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control"
                       name="date"
                       value="{{ old('date',
                            isset($refundVoucher)
                            ? \Carbon\Carbon::parse($refundVoucher->date)->format('Y-m-d')
                            : now()->format('Y-m-d')) }}">
            </div>
        </div>

        {{-- BOOKING DETAILS --}}
        <div class="col-md-4 booking-details" style="display:none;">
            <div class="mb-3">
                <label class="form-label">Advance Received</label>
                <input type="text" class="form-control" id="advance_paid" readonly
                       data-previous="{{ old('amount', $refundVoucher->amount ?? 0) }}">
            </div>
        </div>

        <div class="col-md-4 booking-details" style="display:none;">
            <div class="mb-3">
                <label class="form-label">Refundable Amount</label>
                <input type="text" class="form-control" id="refundable" readonly>
            </div>
        </div>

        {{-- PAID TO --}}
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Paid To</label>
                <input type="text"
                       name="paid_to"
                       class="form-control"
                       value="{{ old('paid_to', $refundVoucher->paid_to ?? '') }}">
            </div>
        </div>

        {{-- AMOUNT --}}
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Refund Amount</label>
                <input type="number" step="0.01"
                       name="amount"
                       id="amount"
                       class="form-control"
                       value="{{ old('amount', $refundVoucher->amount ?? '') }}">
            </div>
        </div>

        {{-- PAYMENT METHOD --}}
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Payment Method</label>
                <select id="method" name="method" class="form-select">
                    @foreach($paymentAccounts as $acc)
                        <option value="{{ $acc->name }}"
                                data-acc_id="{{ $acc->id }}"
                                {{ old('account_id', $refundVoucher->account_id ?? '') == $acc->id ? 'selected' : '' }}>
                            {{ $acc->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <input type="hidden" name="account_id" id="account_id"
               value="{{ old('account_id', $refundVoucher->account_id ?? '') }}">

        {{-- CHEQUE --}}
        <div class="col-md-4">
            <div class="mb-3" id="chequeField" style="display:none;">
                <label class="form-label">Cheque No</label>
                <input type="text" name="cheque_number"
                       class="form-control"
                       value="{{ old('cheque_number', $refundVoucher->cheque_number ?? '') }}">
            </div>
        </div>

        {{-- BANK --}}
        <div class="col-md-4">
            <div class="mb-3" id="bankField" style="display:none;">
                <label class="form-label">Bank</label>
                <input type="text" name="bank"
                       class="form-control"
                       value="{{ old('bank', $refundVoucher->bank ?? '') }}">
            </div>
        </div>

        {{-- BANK DATE --}}
        <div class="col-md-4">
            <div class="mb-3" id="dateField" style="display:none;">
                <label class="form-label">Bank / Cheque Date</label>
                <input type="date" name="bank_date"
                       class="form-control"
                       value="{{ old('bank_date', $refundVoucher->bank_date ?? '') }}">
            </div>
        </div>

    </div>

    <button class="btn btn-danger">
        {{ isset($refundVoucher) ? 'Update Refund' : 'Save Refund' }}
    </button>

</form>

</div>
</div>
</section>

{{-- ================= JS ================= --}}
<script>
$(document).ready(function () {

    function num(v){ return parseFloat(v) || 0; }

    function fillBooking(details){
        let advance  = num(details.advance_paid ?? 0);
        let previous = num($('#advance_paid').data('previous') || 0);

        let refundable = previous > 0
            ? advance + previous
            : advance;

        $('#advance_paid').val(advance.toFixed(2));
        $('#refundable').val(refundable.toFixed(2));
        $('#amount').attr('max', refundable.toFixed(2));

        $('.booking-details').slideDown();
    }

    function clearBooking(){
        $('.booking-details').slideUp();
        $('#amount').removeAttr('max');
    }

    // ON CHANGE
    $('#booking_id').on('change', function(){
        let val = $(this).val();
        $('#booking_id_hidden').val(val);

        let details = $(this).find(':selected').data('details');
        if(details) fillBooking(details);
        else clearBooking();
    });

    // ON PAGE LOAD (edit / error case)
    let selected = $('#booking_id').find('option:selected');
    let details  = selected.data('details');
    if(details) fillBooking(details);

    // amount safety
    $('#amount').on('input', function(){
        let max = num($(this).attr('max'));
        let val = num($(this).val());
        if(val > max) $(this).val(max.toFixed(2));
        if(val < 0) $(this).val('0.00');
    });
});
</script>

{{-- PAYMENT METHOD --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const method = document.getElementById('method');
    const cheque = document.getElementById('chequeField');
    const bank   = document.getElementById('bankField');
    const date   = document.getElementById('dateField');
    const acc    = document.getElementById('account_id');

    function toggle(){
        let opt = method.options[method.selectedIndex];
        acc.value = opt.getAttribute('data-acc_id');

        let isCheque = opt.value.toLowerCase() === 'cheque';
        cheque.style.display = isCheque ? 'block' : 'none';
        bank.style.display   = isCheque ? 'block' : 'none';
        date.style.display   = isCheque ? 'block' : 'none';
    }

    method.addEventListener('change', toggle);
    toggle();
});
</script>

{{-- ERRORS --}}
@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        title: 'Validation Error',
        html: `{!! implode('<br>', $errors->all()) !!}`,
        icon: 'error'
    });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'error',
        title: '{{ session('error') }}'
    });
});
</script>
@endif

@endsection
