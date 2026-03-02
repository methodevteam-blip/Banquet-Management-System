@extends('layouts.app')

@section('title', isset($account) ? 'Edit Account' : 'Create Account')

@section('content')

<div class="pagetitle">
    <h1>{{ isset($account) ? 'Edit' : 'Create' }} Chart of Account</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.chart_of_accounts.index') }}">Chart of Accounts</a></li>
            <li class="breadcrumb-item active">{{ isset($account) ? 'Edit' : 'Create' }}</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ isset($account) ? 'Edit' : 'Create' }} Account Form</h5>

                    <form class="row g-3" method="POST" action="{{ isset($account) ? route('admin.chart_of_accounts.update', $account->id) : route('admin.chart_of_accounts.store') }}">
                        @csrf
                        @if(isset($account))
                            @method('PUT')
                        @endif

                        <div class="col-md-6">
                            <label class="form-label">Account Name</label>
                            <input type="text" name="name" value="{{ old('name', $account->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Account Code</label>
                            <input type="text" name="code" value="{{ old('code', $account->code ?? '') }}" class="form-control @error('code') is-invalid @enderror" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Account Type</label>
                            <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                <option value="">Select</option>
                                @foreach(['asset','liability','equity','income','expense'] as $type)
                                    <option value="{{ $type }}" {{ (old('type', $account->type ?? '') == $type) ? 'selected' : '' }}>
                                        {{ ucfirst($type) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Balance Type</label>
                            <select name="balance_type" class="form-select @error('balance_type') is-invalid @enderror" required>
                                <option value="debit" {{ old('balance_type', $account->balance_type ?? '') == 'debit' ? 'selected' : '' }}>Debit</option>
                                <option value="credit" {{ old('balance_type', $account->balance_type ?? '') == 'credit' ? 'selected' : '' }}>Credit</option>
                            </select>
                            @error('balance_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Is Group?</label>
                            <select name="is_group" class="form-select @error('is_group') is-invalid @enderror" required>
                                <option value="0" {{ old('is_group', $account->is_group ?? 0) == 0 ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('is_group', $account->is_group ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('is_group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Parent Account (Optional)</label>
                            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">None</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id', $account->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }} ({{ $parent->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="1" {{ old('status', $account->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $account->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6" title="If set to Yes, this account will appear in the payment method selection list.">
                            <label class="form-label">Display as Payment Method?</label>
                            <select name="is_payment_method" class="form-select @error('is_payment_method') is-invalid @enderror" required>
                                <option value="0" {{ old('is_payment_method', $account->is_payment_method ?? 0) == 0 ? 'selected' : '' }}>No</option>
                                <option value="1" {{ old('is_payment_method', $account->is_payment_method ?? 0) == 1 ? 'selected' : '' }}>Yes</option>
                            </select>
                            @error('is_payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 text-center mt-5">
                            <button type="submit" class="btn btn-primary">{{ isset($account) ? 'Update' : 'Create' }}</button>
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
