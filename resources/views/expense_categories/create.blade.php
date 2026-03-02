@extends('layouts.app') 

@section('title', isset($expenseCategory) ? 'Edit Expense Category' : 'Create Expense Category')

@section('content')
    <div class="pagetitle">
        <h1>{{ isset($expenseCategory) ? 'Edit' : 'Create' }} Expense Category</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Expense Categories</li>
                <li class="breadcrumb-item active">{{ isset($expenseCategory) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ isset($expenseCategory) ? 'Edit Expense Category' : 'Create Expense Category' }} Form</h5>

                        <form class="row g-3" id="expenseCategoryForm" action="{{ isset($expenseCategory) ? route('admin.expense_categories.update', $expenseCategory->id) : route('admin.expense_categories.store') }}" method="POST">
                            @csrf
                            @if(isset($expenseCategory))
                                @method('PUT')
                            @endif

                            <div class="col-lg-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" value="{{ old('name', $expenseCategory->name ?? '') }}">
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <fieldset class="row mt-3">
                                <legend class="col-form-label col-sm-2 pt-0">Status</legend>
                                <div class="col-sm-10">
                                    <div class="form-check">
                                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="statusActive" value="1" {{ old('status', $expenseCategory->status ?? '1') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statusActive">
                                            Active
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input @error('status') is-invalid @enderror" type="radio" name="status" id="statusInactive" value="0" {{ old('status', $expenseCategory->status ?? '') == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statusInactive">
                                            Inactive
                                        </label>
                                    </div>
                                    @error('status')
                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </fieldset>

                            <div class="text-center mt-5">
                                <button type="submit" class="btn btn-primary">{{ isset($expenseCategory) ? 'Update' : 'Create' }}</button>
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