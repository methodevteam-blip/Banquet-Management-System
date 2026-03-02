@extends('layouts.app')
@section('title', 'Receipt Vouchers')
@section('content')

<div class="pagetitle">
    <h1>{{ isset($receiptVoucher) ? 'Edit Receipt Voucher' : 'Create Receipt Voucher' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Receipt Voucher</li>
            <li class="breadcrumb-item active">{{ isset($receiptVoucher) ? 'Edit' : 'Create' }}</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ isset($receiptVoucher) ? 'Edit Receipt Voucher' : 'Create Receipt Voucher' }} Form</h5>

            <form action="{{ isset($receiptVoucher) ? route('admin.receipt_vouchers.update', $receiptVoucher->id) : route('admin.receipt_vouchers.store') }}" method="POST">
                @csrf
                @if(isset($receiptVoucher))
                    @method('PUT')
                @endif

                <div class="row">

                    {{-- RV Number --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="rv_number" class="form-label">Receipt Voucher #</label>
                            <input type="text" readonly name="rv_number" class="form-control"
                                   value="{{ old('rv_number', $nextReceiptNo ?? $receiptVoucher->rv_number) }}">
                            @error('rv_number')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Booking --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="booking_id" class="form-label">Booking Form</label>

                            <select class="form-select @error('booking_id') is-invalid @enderror"
                                    name="booking_id"
                                    id="booking_id"
                                    {{ isset($receiptVoucher) ? 'disabled' : '' }}>

                                @if(!isset($id) || empty($id))
                                    <option value="" disabled {{ old('booking_id', $receiptVoucher->booking_id ?? '') == '' ? 'selected' : '' }}>
                                        Select Booking No
                                    </option>
                                @endif

                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->id }}"
                                            data-details='@json($booking)'
                                            {{ old('booking_id', $receiptVoucher->booking_id ?? '') == $booking->id ? 'selected' : '' }}>
                                        {{ $booking->booking_no }}
                                    </option>
                                @endforeach
                            </select>

                            @error('booking_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    {{-- Date --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date"
                                   name="date"
                                   class="form-control @error('date') is-invalid @enderror"
                                   value="{{ old('date', isset($receiptVoucher) ? \Carbon\Carbon::parse($receiptVoucher->date)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Grand Total --}}
                    <div class="col-md-4 booking-details" style="display:none;">
                        <div class="mb-3">
                            <label for="grand_total" class="form-label">Grand Total</label>
                            <input type="text" id="grand_total" name="grand_total" class="form-control" readonly>
                        </div>
                    </div>

                    {{-- Advance Paid (REPLACED total_received_amount) --}}
                    <div class="col-md-4 booking-details" style="display:none;">
                        <div class="mb-3">
                            <label for="advance_paid" class="form-label">Advance Paid</label>
                            <input type="text"
                                   id="advance_paid"
                                   class="form-control"
                                   readonly
                                   data-previous="{{ $receiptVoucher->amount ?? 0 }}">
                        </div>
                    </div>

                    {{-- Due Amount --}}
                    <div class="col-md-4 booking-details" style="display:none;">
                        <div class="mb-3">
                            <label for="due_amount" class="form-label">Due Amount</label>
                            <input type="text" id="due_amount" class="form-control" readonly>
                        </div>
                    </div>
                    
                    {{-- Amount --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="amount" class="form-label">Received Amount</label>
                            <input type="number"
                                   step="0.01"
                                   name="amount"
                                   id="amount"
                                   class="form-control @error('amount') is-invalid @enderror"
                                   value="{{ old('amount', $receiptVoucher->amount ?? '') }}">
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Received From --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="received_from" class="form-label">Received From</label>
                            <input type="text"
                                   name="received_from"
                                   class="form-control @error('received_from') is-invalid @enderror"
                                   value="{{ old('received_from', $receiptVoucher->received_from ?? '') }}">
                            @error('received_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    {{-- Payment Method --}}
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="method" class="form-label">Payment Method</label>
                            <select id="method" name="method" class="form-select" required>
                                @foreach($paymentAccounts as $acc)
                                    <option value="{{ $acc->name }}"
                                            data-acc_id="{{ $acc->id }}"
                                            {{ old('account_id', $receiptVoucher->account_id ?? '') == $acc->id ? 'selected' : '' }}>
                                        {{ $acc->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('account_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <input type="hidden" name="account_id" id="account_id" value="{{ old('account_id', $receiptVoucher->account_id ?? '') }}">

                    {{-- Cheque/PO --}}
                    <div class="col-md-4">
                        <div class="mb-3" id="chequeNumberField" style="display:none;">
                            <label for="cheque_number" class="form-label">Cheque Number</label>
                            <input type="text" name="cheque_number" class="form-control" value="{{ old('cheque_number', $receiptVoucher->cheque_number ?? '') }}">
                        </div>

                        <div class="mb-3" id="poNumberField" style="display:none;">
                            <label for="po_number" class="form-label">PO Number</label>
                            <input type="text" name="po_number" class="form-control" value="{{ old('po_number', $receiptVoucher->po_number ?? '') }}">
                        </div>
                    </div>

               
                    <div class="col-md-4">
                        <div class="mb-3" id="bankField" style="display:none;">
                            <label for="bank" class="form-label">Bank</label>
                            <input type="text" name="bank" class="form-control" value="{{ old('bank', $receiptVoucher->bank ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3" id="dateField" style="display:none;">
                            <label for="date_field" class="form-label">Bank/PO Date</label>
                            <input type="date" name="bank_date" class="form-control" value="{{ old('bank_date', $receiptVoucher->bank_date ?? '') }}">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">{{ isset($receiptVoucher) ? 'Update' : 'Save' }}</button>
            </form>
        </div>
    </div>
</section>

<script>
$(document).ready(function () {

    // ✅ select2
    $('#booking_id').select2({
        placeholder: "Select Booking No",
        allowClear: true
    });

    function toNum(v){
        var n = parseFloat(v);
        return isNaN(n) ? 0 : n;
    }

    function fillBooking(bookingDetails) {

    var grandTotal  = toNum(bookingDetails.grand_total ?? 0);

    // paid till now (excluding current receipt in edit mode ideally backend se ayega)
    var advancePaid = toNum(
        bookingDetails.advance_paid ??
        bookingDetails.total_received_amount ??
        0
    );

    // previous receipt amount (ONLY exists in edit mode)
    var previous = toNum($('#advance_paid').data('previous') || 0);

    // due without considering current receipt
    var due = grandTotal - advancePaid;
    if (due < 0) due = 0;

    // max allowed logic
    var maxAllowed = previous > 0
        ? due + previous   // EDIT
        : due;             // ADD

    $('#grand_total').val(grandTotal.toFixed(2));

    // advance_paid field shows total already received INCLUDING current receipt (UX friendly)
    $('#advance_paid').val(advancePaid.toFixed(2));

    $('#due_amount').val(due.toFixed(2));

    // ✅ IMPORTANT: max attribute correct for add/edit
    $('#amount').attr('max', maxAllowed.toFixed(2));

    // safety re-validation
    validateAmountWithDue();

    $('.booking-details').slideDown();
}


    function clearBooking(){
        $('#grand_total, #advance_paid, #due_amount').val('');
        $('#amount').removeAttr('max');
        $('.booking-details').slideUp();
    }

    // ✅ on load (edit / old selected)
    var selectedOption = $('#booking_id').find(':selected');
    var bookingDetails = selectedOption.data('details');
    if(bookingDetails){
        fillBooking(bookingDetails);
    }else{
        clearBooking();
    }

    // ✅ on change
    // $('#booking_id').on('change', function () {
    //     var opt = $(this).find(':selected');
    //     var details = opt.data('details');
    //     if(details) fillBooking(details);
    //     else clearBooking();
    // });

    // // ✅ validate amount not greater than due
    // $('#amount').on('input', function(){
    //     var due = toNum($('#due_amount').val());
    //     var entered = toNum($(this).val());
    //     if(entered > due){
    //         $(this).val(due.toFixed(2));
    //     }
    //     if(entered < 0){
    //         $(this).val('0.00');
    //     }
    // });
    function validateAmountWithDue() {
    var due       = toNum($('#due_amount').val());
    var previous  = toNum($('#advance_paid').data('previous') || 0);
    var entered   = toNum($('#amount').val());

    // ✅ edit mode max = due + previous
    var maxAllowed = due + previous;

    if (entered > maxAllowed) {
        $('#amount').val(maxAllowed.toFixed(2));
    }

    if (entered < 0) {
        $('#amount').val('0.00');
    }
}

    
    $('#amount').on('input', function () {
        validateAmountWithDue();
    });
    
    $('#booking_id').on('change', function () {
        var opt     = $(this).find(':selected');
        var details = opt.data('details');
    
        if (details) {
            fillBooking(details);
        } else {
            clearBooking();
        }
    
        // ✅ booking change hote hi amount re-validate
        validateAmountWithDue();
    });

});

// ✅ Payment method fields + account_id
document.addEventListener('DOMContentLoaded', function () {
    const methodSelect = document.getElementById('method');
    const chequeNumberField = document.getElementById('chequeNumberField');
    const poNumberField = document.getElementById('poNumberField');
    const bankField = document.getElementById('bankField');
    const dateField = document.getElementById('dateField');
    const accountIdInput = document.getElementById('account_id');

    function toggleFields() {
        const selectedOption = methodSelect.options[methodSelect.selectedIndex];
        const method = selectedOption.value;
        const accId = selectedOption.getAttribute('data-acc_id');

        chequeNumberField.style.display = method === 'Cheque' ? 'block' : 'none';
        poNumberField.style.display = method === 'PO' ? 'block' : 'none';
        bankField.style.display = (method === 'Cheque' || method === 'PO') ? 'block' : 'none';
        dateField.style.display = (method === 'Cheque' || method === 'PO') ? 'block' : 'none';

        accountIdInput.value = accId || '';
    }

    methodSelect.addEventListener('change', toggleFields);
    toggleFields();
});
</script>

@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    let errorMessages = `
        <ul style="text-align:left;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    `;
    Swal.fire({
        title: 'Validation Error',
        html: errorMessages,
        icon: 'error',
        confirmButtonText: 'OK'
    });
});
</script>
@endif

@endsection
