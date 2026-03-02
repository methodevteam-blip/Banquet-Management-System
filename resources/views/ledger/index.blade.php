@extends('layouts.app')
@section('title', 'Ledger by Account')

@section('content')
<div class="pagetitle">
    <h1>Ledger by Account</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Account Ledger</li>
        </ol>
    </nav>
</div>
<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Accounts List</h5>

            <!-- Filter -->
            <form method="GET" class="row g-2 my-3">
                <div class="col-md-4">
                    <select name="coa_id" class="form-select select2" required>
                        <option value="">Select Account</option>
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}" {{ $coa_id == $acc->id ? 'selected' : '' }}>{{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="from_date" class="form-control" value="{{ $from_date }}">
                </div>
                <div class="col-md-3">
                    <input type="date" name="to_date" class="form-control" value="{{ $to_date }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Show</button>
                </div>
            </form>

            @if($entries->count())
            <div class="d-flex justify-content-end mb-2">
                <button id="printLedger" class="btn btn-secondary me-2">🖨️ Print</button>
                <button id="exportExcel" class="btn btn-success me-2">📤 Excel</button>
                <button id="exportPdf" class="btn btn-danger">📄 PDF</button>
            </div>

            <div class="table-responsive" id="ledgerContent">
                <table class="table table-striped table-hover align-middle" id="ledgerTable">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Description</th>
                            <th>Debit</th>
                            <th>Credit</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $balance = $openingBalance; @endphp
                        <tr class="table-secondary fw-bold">
                            <td colspan="4">Opening Balance</td>
                            <td>{{ number_format($openingBalance, 2) }}</td>
                        </tr>

                        @foreach($entries as $entry)
                            @php $balance += $entry->debit - $entry->credit; @endphp
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</td>
                                <td>{{ $entry->description }}</td>
                                <td class="text-success">{{ $entry->debit > 0 ? number_format($entry->debit, 2) : '-' }}</td>
                                <td class="text-danger">{{ $entry->credit > 0 ? number_format($entry->credit, 2) : '-' }}</td>
                                <td><strong>{{ number_format($balance, 2) }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

        </div>
    </div>
</section>

<!-- Export JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#ledgerTable').DataTable({
            "paging": true,  // pagination
            "searching": true,  // search
            "ordering": true,  // sorting
        });
    });
    
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select Account",
        allowClear: true,
        width: '100%'
    });
});
</script>
<script>
document.getElementById("printLedger")?.addEventListener("click", function () {
    let content = document.getElementById("ledgerContent").innerHTML;
    let win = window.open('', '', 'height=700,width=900');
    win.document.write('<html><head><title>Ledger</title>');
    win.document.write('</head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
});

document.getElementById("exportExcel")?.addEventListener("click", function () {
    let table = document.getElementById("ledgerTable");
    let wb = XLSX.utils.table_to_book(table, {sheet:"Ledger"});
    XLSX.writeFile(wb, "ledger_export.xlsx");
});

document.getElementById("exportPdf")?.addEventListener("click", function () {
    let element = document.getElementById("ledgerContent");
    html2pdf().set({
        margin: 0.5,
        filename: 'ledger_export.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).from(element).save();
});
</script>
@endsection
