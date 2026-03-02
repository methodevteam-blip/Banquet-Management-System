@extends('layouts.app')

@section('title', 'Create Journal Entries')

@section('content')
<div class="pagetitle">
    <h1>
        Create Journal Entries 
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
            <h5 class="card-title">Journal Entry Form</h5>

            <form method="POST" action="{{ route('admin.store-journal-entries') }}">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="entry_date">Date</label>
                        <input type="date" id="entry_date" name="entry_date" 
                               class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                
                

                <div id="entry-rows">
                    <div class="row entry-row mb-3">
                        <div class="col-md-3">
                            <label>Account</label>
                           <select name="entries[0][coa_id]" class="form-select select2" required>
                        <option value="">Select Account</option>
                        @foreach ($accounts as $coa)
                            <option value="{{ $coa->id }}">{{ $coa->name }} ({{ $coa->code }})</option>
                        @endforeach
                    </select>
                    
                    
                    
                    
                        </div>

                        <div class="col-md-2">
                            <label>Debit</label>
                            <input type="number" name="entries[0][debit]" class="form-control debit" step="0.01">
                        </div>

                        <div class="col-md-2">
                            <label>Credit</label>
                            <input type="number" name="entries[0][credit]" class="form-control credit" step="0.01">
                        </div>

                        <div class="col-md-3">
                            <label>Description</label>
                            <textarea type="text" name="entries[0][description]" class="form-control"></textarea>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-danger remove-row w-100">Remove</button>
                        </div>
                    </div>
                </div>

                <div class="text-end mb-3">
                    <button type="button" class="btn btn-secondary" id="add-row">+ Add Row</button>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Save Journal Entries</button>
                </div>
            </form>
        </div>
    </div>
</section>
<script>
$(document).ready(function () {
    // Initialize Select2 for first row
    $('.select2').select2({
        placeholder: "Select Account",
        allowClear: true,
        width: '100%'
    });

    let rowIndex = 1;
    function updateBalanceSummary() {
        let totalDebit = 0, totalCredit = 0;
        $('.entry-row').each(function () {
            totalDebit += parseFloat($(this).find('.debit').val()) || 0;
            totalCredit += parseFloat($(this).find('.credit').val()) || 0;
        });

        const balance = (totalDebit - totalCredit).toFixed(2);
        const summary = $('#balance-summary');
        const submitBtn = $('form button[type="submit"]');

        if (balance == 0) {
            if (totalDebit > 0 && totalCredit > 0) {
                summary.text(`(Balanced: ${balance})`).css("color", "green");
                submitBtn.prop('disabled', false);
            } else {
                summary.text(`(Invalid: Debit & Credit are 0)`).css("color", "orange");
                submitBtn.prop('disabled', true);
            }
        } else {
            summary.text(`(Balance: ${balance})`).css("color", "red");
            submitBtn.prop('disabled', true);
        }
    }

    // debit/credit logic
    function bindEvents(row) {
        row.find('.debit').on('input', function () {
            const credit = row.find('.credit');
            if (parseFloat($(this).val()) > 0) {
                credit.val('').prop('disabled', true);
            } else {
                credit.prop('disabled', false);
            }
            updateBalanceSummary();
        });

        row.find('.credit').on('input', function () {
            const debit = row.find('.debit');
            if (parseFloat($(this).val()) > 0) {
                debit.val('').prop('disabled', true);
            } else {
                debit.prop('disabled', false);
            }
            updateBalanceSummary();
        });
    }

    // Bind first row events
    bindEvents($('.entry-row'));

    // add new row
    $('#add-row').on('click', function () {
    const firstRow = $('.entry-row:first');

    // Destroy Select2 temporarily before cloning
    const select = firstRow.find('select.select2');
    select.select2('destroy');

    // Clone the row HTML
    const newRow = $('<div class="row entry-row mb-3">' + firstRow.html() + '</div>');

    // Reinitialize Select2 for the first/original row
    select.select2({
        placeholder: "Select Account",
        allowClear: true,
        width: '100%'
    });

    // Clean cloned inputs
    newRow.find('input').val('').prop('disabled', false);
    newRow.find('select').val('');

    // Update input names
    newRow.find('input, select, textarea').each(function () {
        const name = $(this).attr('name');
        if (name) {
            $(this).attr('name', name.replace(/\[\d+\]/, `[${rowIndex}]`));
        }
    });

    // Append to container
    $('#entry-rows').append(newRow);

    // Initialize Select2 only for the cloned dropdown
    newRow.find('select.select2').select2({
        placeholder: "Select Account",
        allowClear: true,
        width: '100%'
    });

    // Bind debit/credit
    bindEvents(newRow);

    rowIndex++;
    updateBalanceSummary();
});



    // Remove row
    $(document).on('click', '.remove-row', function () {
        if ($('.entry-row').length > 1) {
            $(this).closest('.entry-row').remove();
            updateBalanceSummary();
        }
    });

    // Validation
    $('form').on('submit', function (e) {
        let totalDebit = 0, totalCredit = 0;
        $('.entry-row').each(function () {
            totalDebit += parseFloat($(this).find('.debit').val()) || 0;
            totalCredit += parseFloat($(this).find('.credit').val()) || 0;
        });

        if (totalDebit !== totalCredit || totalDebit === 0) {
            e.preventDefault();
            Swal.fire({
                title: 'Invalid Entry!',
                text: `Total Debit (${totalDebit.toFixed(2)}) must equal Total Credit (${totalCredit.toFixed(2)}) and greater than 0.`,
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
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
