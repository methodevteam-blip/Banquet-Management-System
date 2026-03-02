@extends('layouts.app')
@section('title', 'Trial Balance')

@section('content')
<div class="pagetitle">
    <h1>Trial Balance</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Trial Balance</li>
        </ol>
    </nav>
</div>
<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Trial Balance List</h5>

            <!-- Filter -->
            <form method="GET" class="row g-2 mt-3 mb-3">
                <div class="col-md-5">
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                </div>
                <div class="col-md-5">
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            @if(count($data))
            <div class="d-flex justify-content-end mb-2">
                <button id="printTrial" class="btn btn-secondary me-2">🖨️ Print</button>
                <button id="exportExcel" class="btn btn-success me-2">📤 Excel</button>
                <button id="exportPdf" class="btn btn-danger">📄 PDF</button>
            </div>

            <div class="table-responsive" id="trialContent">
                <table class="table table-striped table-hover align-middle" id="trialTable">
                    <thead class="table-light">
                        <tr>
                            <th>Account</th>
                            <th>Debit</th>
                            <th>Credit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $entry)
                        <tr>
                            <td>{{ $entry['name'] }}</td>
                            <td class="text-success">{{ $entry['debit'] > 0 ? number_format($entry['debit'], 2) : '-' }}</td>
                            <td class="text-danger">{{ $entry['credit'] > 0 ? number_format($entry['credit'], 2) : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="fw-bold table-secondary">
                        <tr>
                            <td>Total</td>
                            <td>{{ number_format($totalDebit, 2) }}</td>
                            <td>{{ number_format($totalCredit, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @else
                <p class="text-muted mt-3">No entries found.</p>
            @endif

        </div>
    </div>
</section>

<!-- Export Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#trialTable').DataTable({
            "paging": false,  // Enable pagination
            "searching": true,  // Enable search
            "ordering": true,  // Enable sorting
        });
    });
    
document.getElementById("printTrial")?.addEventListener("click", function () {
    let content = document.getElementById("trialContent").innerHTML;
    let win = window.open('', '', 'height=700,width=900');
    win.document.write('<html><head><title>Trial Balance</title></head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
});

document.getElementById("exportExcel")?.addEventListener("click", function () {
    let table = document.getElementById("trialTable");
    let wb = XLSX.utils.table_to_book(table, {sheet:"Trial Balance"});
    XLSX.writeFile(wb, "trial_balance.xlsx");
});

document.getElementById("exportPdf")?.addEventListener("click", function () {
    let element = document.getElementById("trialContent");
    html2pdf().set({
        margin: 0.5,
        filename: 'trial_balance.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).from(element).save();
});
</script>
@endsection
