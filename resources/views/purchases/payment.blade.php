@extends('layouts.app')
@section('title', 'Purchase Payment Vouchers')
@section('content')
<div class="pagetitle">
    <h1>{{ isset($purchasePayment) ? 'Edit Purchase Payment Voucher' : 'Create Purchase Payment Voucher' }}</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Purchase Payment</li>
            <li class="breadcrumb-item active">{{ isset($purchasePayment) ? 'Edit' : 'Create' }}</li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ isset($purchasePayment) ? 'Edit Purchase Payment Voucher' : 'Create Purchase Payment Voucher' }} Form</h5>
            <form action="{{ isset($purchasePayment) ? route('admin.purchase_payments.update', $purchasePayment->id) : route('admin.purchase_payments.store') }}" method="POST">
                @csrf
                @if(isset($purchasePayment))
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="rv_number" class="form-label">Voucher #</label>
                            <input type="text" readonly name="rv_number" class="form-control" value="{{ old('rv_number', $nextVoucherNo ?? $purchasePayment->rv_number) }}">
                            @error('rv_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="purchase_id" class="form-label">Select Purchase</label>
                            <select name="purchase_id" id="purchase_id" class="form-select @error('purchase_id') is-invalid @enderror">
                                <option value="" disabled selected>Select Purchase</option>
                                @foreach($purchases as $purchase)
                                    <option value="{{ $purchase->id }}" {{ old('purchase_id', $purchasePayment->purchase_id ?? '') == $purchase->id ? 'selected' : '' }}>
                                        Purchase #{{ $purchase->id }} - {{ $purchase->supplier_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('purchase_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="received_from" class="form-label">Received From</label>
                            <input type="text" name="received_from" class="form-control @error('received_from') is-invalid @enderror" value="{{ old('received_from', $purchasePayment->received_from ?? '') }}">
                            @error('received_from') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="amount" class="form-label">Received Amount</label>
                            <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $purchasePayment->amount ?? '') }}" step="0.01" min="0">
                            @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $purchasePayment->date ?? '') }}">
                            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="on_account_of" class="form-label">On Account Of</label>
                            <input type="text" name="on_account_of" class="form-control" value="{{ old('on_account_of', $purchasePayment->on_account_of ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="method" class="form-label">Payment Method</label>
                            <select name="method" id="method" class="form-select">
                                <option value="cash" {{ old('method', $purchasePayment->method ?? '') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="online" {{ old('method', $purchasePayment->method ?? '') == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="cheque" {{ old('method', $purchasePayment->method ?? '') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                <option value="po" {{ old('method', $purchasePayment->method ?? '') == 'po' ? 'selected' : '' }}>PO</option>
                            </select>
                            @error('method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3" id="chequeNumberField" style="display: none;">
                            <label for="cheque_number" class="form-label">Cheque Number</label>
                            <input type="text" name="cheque_number" class="form-control" value="{{ old('cheque_number', $purchasePayment->cheque_number ?? '') }}">
                        </div>
                        <div class="mb-3" id="poNumberField" style="display: none;">
                            <label for="po_number" class="form-label">PO Number</label>
                            <input type="text" name="po_number" class="form-control" value="{{ old('po_number', $purchasePayment->po_number ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3" id="bankField" style="display: none;">
                            <label for="bank" class="form-label">Bank</label>
                            <input type="text" name="bank" class="form-control" value="{{ old('bank', $purchasePayment->bank ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3" id="dateField" style="display: none;">
                            <label for="bank_date" class="form-label">Bank/PO Date</label>
                            <input type="date" name="bank_date" class="form-control" value="{{ old('bank_date', $purchasePayment->bank_date ?? '') }}">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">{{ isset($purchasePayment) ? 'Update' : 'Create' }}</button>
            </form>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const methodSelect = document.getElementById('method');
        const chequeNumberField = document.getElementById('chequeNumberField');
        const poNumberField = document.getElementById('poNumberField');
        const bankField = document.getElementById('bankField');
        const dateField = document.getElementById('dateField');

        function toggleFields() {
            const method = methodSelect.value;
            chequeNumberField.style.display = method === 'cheque' ? 'block' : 'none';
            poNumberField.style.display = method === 'po' ? 'block' : 'none';
            bankField.style.display = (method === 'cheque' || method === 'po') ? 'block' : 'none';
            dateField.style.display = (method === 'cheque' || method === 'po') ? 'block' : 'none';
        }

        methodSelect.addEventListener('change', toggleFields);
        toggleFields(); // on load
    });
</script>

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Validation Error',
                html: `
                    <ul style="text-align: left;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
    </script>
@endif
@endsection
