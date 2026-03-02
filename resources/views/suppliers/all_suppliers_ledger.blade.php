@extends('layouts.app')

@section('title', 'Supplier Ledger')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
@endpush

@section('content')

<div class="pagetitle">
    <h1>Supplier Ledger</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Ledger</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Supplier Ledger</h5>

            <!-- Supplier Selection -->
            <form method="GET" id="supplierForm" class="row g-3 align-items-center mb-4">
                <div class="col-md-4">
                    <select name="supplier_id" id="supplier_id" class="form-select" onchange="document.getElementById('supplierForm').submit()" required>
                        <option value="">Select Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            @if($selectedSupplier)
            <!-- Export Buttons -->
            <div class="d-flex justify-content-end mb-2">
                <button id="exportPrint" class="btn btn-secondary me-2">🖨️ Print</button>
                <button id="exportExcel" class="btn btn-success me-2">📤 Excel</button>
                <button id="exportPdf" class="btn btn-danger">📄 PDF</button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="supplierLedgerTable">
                    <thead class="table-primary">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Amount (SAR)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $balance = 0; @endphp
                        @foreach($ledgerEntries as $entry)
                            @php
                                $balance += $entry->type === 'Purchase' ? $entry->amount : -$entry->amount;
                            @endphp
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                                <td>{{ $entry->type }}</td>
                                <td class="{{ $entry->type === 'Purchase' ? 'text-danger' : 'text-success' }}">
                                    {{ number_format($entry->amount, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="2">Outstanding Balance</td>
                            <td>{{ number_format($balance, 2) }} SAR</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
                <div class="text-muted mt-4">Please select a supplier from the dropdown to view their ledger.</div>
            @endif

        </div>
    </div>
</section>

<!-- DataTables + Export Scripts -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script>
    $(document).ready(function () {
        const table = $('#supplierLedgerTable').DataTable({
            dom: 'Bfrtip',
            paging: false,
            searching: false,
            ordering: false,
            info: false,
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'd-none',
                    title: 'Supplier Ledger - {{ $selectedSupplier->name ?? '' }}'
                },
                {
                    extend: 'pdfHtml5',
                    className: 'd-none',
                    title: 'Supplier Ledger - {{ $selectedSupplier->name ?? '' }}',
                    orientation: 'portrait',
                    pageSize: 'A4'
                },
                {
                    extend: 'print',
                    className: 'd-none',
                    title: 'Supplier Ledger - {{ $selectedSupplier->name ?? '' }}'
                }
            ]
        });

        $('#exportExcel').click(() => table.button('.buttons-excel').trigger());
        $('#exportPdf').click(() => table.button('.buttons-pdf').trigger());
        $('#exportPrint').click(() => table.button('.buttons-print').trigger());
    });
</script>

@endsection
