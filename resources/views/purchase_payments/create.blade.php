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
                                    @php
                                        $alreadyReceived = $purchase->received_amount;
                                        $currentEditAmount = isset($purchasePayment) && $purchasePayment->purchase_id == $purchase->id ? $purchasePayment->amount : 0;
                                        $adjustedReceived = $alreadyReceived - $currentEditAmount;
                                        $due = $purchase->total_amount - $adjustedReceived;
                                    @endphp
                                    <option @if(isset($id) && $id == $purchase->id) selected @endif
                                        value="{{ $purchase->id }}" 
                                        data-due="{{ $due }}"
                                        {{ old('purchase_id', $purchasePayment->purchase_id ?? '') == $purchase->id ? 'selected' : '' }}
                                    >
                                        Purchase #{{ $purchase->id }} - {{ $purchase->supplier->name }} - {{ number_format($due, 2) }}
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
                            <input type="number" id="amount" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount', $purchasePayment->amount ?? '') }}" step="0.01" min="0">
                            @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="due_amount" class="form-label">Due Amount</label>
                            <input type="text" id="due_amount" class="form-control" readonly>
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
                            <select id="method" name="method" class="form-select" required>
                                @foreach($paymentAccounts as $acc)
                                    <option value="{{ $acc->name }}"
                                            data-acc_id="{{ $acc->id }}"
                                            {{ old('account_id', $purchasePayment->account_id ?? '') == $acc->id ? 'selected' : '' }}>
                                        {{ $acc->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('account_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    
                    <!-- Hidden field for account_id -->
                    <input type="hidden" name="account_id" id="account_id" value="{{ old('account_id', $purchasePayment->account_id ?? '') }}">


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
        const purchaseSelect = document.getElementById('purchase_id');
        const dueAmountField = document.getElementById('due_amount');
        const amountField = document.getElementById('amount');
        const accountIdInput = document.getElementById('account_id');

    function toggleFields() {
        const selectedOption = methodSelect.options[methodSelect.selectedIndex];
        const method = selectedOption.value;
        const accId = selectedOption.getAttribute('data-acc_id');

        // Show/hide fields based on selected method
        chequeNumberField.style.display = method === 'Cheque' ? 'block' : 'none';
        poNumberField.style.display = method === 'PO' ? 'block' : 'none';
        bankField.style.display = (method === 'Cheque' || method === 'PO') ? 'block' : 'none';
        dateField.style.display = (method === 'Cheque' || method === 'PO') ? 'block' : 'none';

        // Set account_id in hidden input
        accountIdInput.value = accId;
    }

        function updateDueAmount() {
            const selectedOption = purchaseSelect.options[purchaseSelect.selectedIndex];
            const dueAmount = parseFloat(selectedOption?.getAttribute('data-due')) || 0;
            const enteredAmount = parseFloat(amountField.value) || 0;

            dueAmountField.value = dueAmount.toFixed(2);

            if (enteredAmount > dueAmount) {
                amountField.setCustomValidity('Received amount cannot exceed due amount.');
            } else {
                amountField.setCustomValidity('');
            }

            amountField.reportValidity(); // Show validation message immediately
        }

        methodSelect.addEventListener('change', toggleFields);
        toggleFields();

        purchaseSelect.addEventListener('change', updateDueAmount);
        amountField.addEventListener('input', updateDueAmount);
        updateDueAmount();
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
