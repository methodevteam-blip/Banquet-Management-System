@extends('layouts.app')
@section('title', isset($openingBalance) ? 'Edit Opening Balance' : 'Add Opening Balance')

@section('content')

<div class="pagetitle">
    <h1>{{ isset($openingBalance) ? 'Edit' : 'Add' }} Opening Balance</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.opening_balances.index') }}">Opening Balances</a></li>
            <li class="breadcrumb-item active">{{ isset($openingBalance) ? 'Edit' : 'Add' }}</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ isset($openingBalance) ? 'Edit' : 'Add' }} Opening Balance Form</h5>
                    <small class="d-block mb-2" style="color: green; font-size: 12px;">Note: "/" Enter either <strong>Debit</strong> or <strong>Credit</strong>. Both cannot be filled at the same time.</small>

                    <form class="row g-3" action="{{ isset($openingBalance) ? route('admin.opening_balances.update', $openingBalance->id) : route('admin.opening_balances.store') }}" method="POST">
                        @csrf
                        @if(isset($openingBalance)) @method('PUT') @endif

                        <div class="col-md-6">
                            <label class="form-label">Account</label>
                            <select name="account_id" id="account_id" class="form-select select2 @error('account_id') is-invalid @enderror" required>
                                <option value="">-- Select Account --</option>
                                @foreach($accounts as $acc)
                                    <option value="{{ $acc->id }}" {{ old('account_id', $openingBalance->account_id ?? '') == $acc->id ? 'selected' : '' }}>
                                        {{ Strtoupper($acc->name) }} ({{ Strtoupper($acc->type) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('account_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Date</label>
                            <input type="date" name="as_of_date" class="form-control @error('as_of_date') is-invalid @enderror" value="{{ old('as_of_date', $openingBalance->as_of_date ?? now()->format('Y-m-d')) }}" required>
                            @error('as_of_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Debit</label>
                            <input type="number" step="0.01" name="debit" class="form-control @error('debit') is-invalid @enderror" value="{{ old('debit', $openingBalance->debit ?? 0) }}">
                            @error('debit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Credit</label>
                            <input type="number" step="0.01" name="credit" class="form-control @error('credit') is-invalid @enderror" value="{{ old('credit', $openingBalance->credit ?? 0) }}">
                            @error('credit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="opening_balance" {{ old('type', $openingBalance->type ?? 'opening_balance') == 'opening_balance' ? 'selected' : '' }}>
                                    Opening Balance
                                </option>
                                <option value="owners_capital" {{ old('type', $openingBalance->type ?? '') == 'owners_capital' ? 'selected' : '' }}>
                                    Owner's Capital
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary">{{ isset($openingBalance) ? 'Update' : 'Save' }}</button>
                            <a href="{{ route('admin.opening_balances.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#account_id').select2({
            placeholder: "-- Select Account --",
            allowClear: true,
            width: '100%'
        });

        // Jab select khule to search box par focus ho jaye
        $('#account_id').on('select2:open', function() {
            let searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                searchField.focus();
            }
        });
    });
</script>
<script>
$(document).ready(function(){

    // Jab Debit change ho
    $('input[name="debit"]').on('input', function(){
        let debitVal = parseFloat($(this).val()) || 0;
        if(debitVal > 0){
            $('input[name="credit"]').val(0).prop('readonly', true); // Credit disable
        } else {
            $('input[name="credit"]').prop('readonly', false); // Credit enable
        }
    });

    // Jab Credit change ho
    $('input[name="credit"]').on('input', function(){
        let creditVal = parseFloat($(this).val()) || 0;
        if(creditVal > 0){
            $('input[name="debit"]').val(0).prop('readonly', true); // Debit disable
        } else {
            $('input[name="debit"]').prop('readonly', false); // Debit enable
        }
    });

});
</script>


@endsection
