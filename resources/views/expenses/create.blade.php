@extends('layouts.app')

@section('title', isset($expense) ? 'Edit Expense' : 'Create Expense')

@section('content')
    <div class="pagetitle">
        <h1>{{ isset($expense) ? 'Edit' : 'Create' }} Expense</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Expenses</li>
                <li class="breadcrumb-item active">{{ isset($expense) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ isset($expense) ? 'Edit Expense' : 'Create Expense' }} Form</h5>

                        <form class="row g-3" id="expenseForm" action="{{ isset($expense) ? route('admin.expenses.update', $expense->id) : route('admin.expenses.store') }}" method="POST">
                            @csrf
                            @if(isset($expense))
                                @method('PUT')
                            @endif

                            <div class="col-md-6">
                                <label for="account_id" class="form-label">Expense Account</label>
                                <select class="form-select @error('account_id') is-invalid @enderror" name="account_id" id="account_id" required>
                                    <option value="" disabled {{ !isset($expense) ? 'selected' : '' }}>Select Expense Account</option>
                                    @foreach($expenseAccounts as $account)
                                        <option value="{{ $account->id }}"
                                            {{ old('account_id', $expense->account_id ?? '') == $account->id ? 'selected' : '' }}>
                                            {{ $account->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('account_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="col-md-6">
                                <label for="date" class="form-label">Date</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" name="date" id="date" value="{{ old('date', $expense->date ?? '') }}">
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="account_id" class="form-label">Payment Type</label>
                                <select class="form-select @error('payment_id') is-invalid @enderror" name="payment_id" id="payment_id" required>
                                    <option value="" disabled {{ !isset($expense) ? 'selected' : '' }}>Select Asset Account</option>
                                    @foreach($paymentAccounts as $p)
                                        <option value="{{ $p->id }}"
                                            {{ old('payment_id', $expense->payment_id ?? '') == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" name="amount" id="amount" value="{{ old('amount', $expense->amount ?? '') }}">
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" rows="4">{{ old('description', $expense->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!--<fieldset class="col-md-6 mt-3">-->
                            <!--    <legend class="col-form-label pt-0">Status</legend>-->
                            <!--    <div class="form-check">-->
                            <!--        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="statusActive" value="1" {{ old('status', $expense->status ?? '1') == '1' ? 'checked' : '' }}>-->
                            <!--        <label class="form-check-label" for="statusActive">Active</label>-->
                            <!--    </div>-->
                            <!--    <div class="form-check">-->
                            <!--        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="statusInactive" value="0" {{ old('status', $expense->status ?? '') == '0' ? 'checked' : '' }}>-->
                            <!--        <label class="form-check-label" for="statusInactive">Inactive</label>-->
                            <!--    </div>-->
                            <!--    @error('status')-->
                            <!--        <div class="text-danger">{{ $message }}</div>-->
                            <!--    @enderror-->
                            <!--</fieldset>-->

                            <div class="col-12 text-center mt-5">
                                <button type="submit" class="btn btn-primary">{{ isset($expense) ? 'Update' : 'Create' }}</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let errorMessages = `
                <ul style="text-align: left;">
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