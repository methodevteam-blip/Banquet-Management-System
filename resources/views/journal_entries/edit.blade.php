@extends('layouts.app')

@section('title', 'Edit Journal Entries')

@section('content')
<div class="pagetitle">
    <h1>
        Edit Journal Entries 
        <span id="balance-summary" style="font-size:16px; font-weight:normal; color:#555;">
            (Balance: 0.00)
        </span>
    </h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Journal Entries</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Edit Journal Entry Form</h5>

            <form method="POST" action="{{ route('admin.journal-entries.update', $entry->id) }}">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="entry_date">Date</label>
                        <input type="date" id="entry_date" name="entry_date" 
                               class="form-control" 
                               value="{{ old('entry_date', $entry->date) }}" required>
                    </div>
                </div>

                <div id="entry-rows">
                    <div class="row entry-row mb-3">
                        <div class="col-md-3">
                            <label>Account</label>
                            <select name="coa_id" class="form-select select2" required>
                                <option value="">Select Account</option>
                                @foreach ($accounts as $coa)
                                    <option value="{{ $coa->id }}" 
                                        {{ $coa->id == old('coa_id', $entry->coa_id) ? 'selected' : '' }}>
                                        {{ $coa->name }} ({{ $coa->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Debit</label>
                            <input type="number" name="debit" class="form-control debit" step="0.01"
                                   value="{{ old('debit', $entry->debit) }}">
                        </div>

                        <div class="col-md-2">
                            <label>Credit</label>
                            <input type="number" name="credit" class="form-control credit" step="0.01"
                                   value="{{ old('credit', $entry->credit) }}">
                        </div>

                        <div class="col-md-3">
                            <label>Description</label>
                            <textarea type="text" name="description" class="form-control"> {{ old('description', $entry->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Update Journal Entry</button>
                    <a href="{{ route('admin.journal-entries') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select Account",
        allowClear: true,
        width: '100%'
    });
});
</script>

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
@endsection
