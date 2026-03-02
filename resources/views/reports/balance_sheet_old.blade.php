@extends('layouts.app')
@section('title', 'Balance Sheet')
 
@section('content')
<div class="pagetitle">
    <h1>Balance Sheet</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Balance Sheet</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Balance Sheet</h5>
            
            <form method="GET" class="row g-2 my-3">
                <div class="col-md-4">
                    <input type="date" name="as_of_date" class="form-control" value="{{ $asOfDate }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Show</button>
                </div>
            </form>

            <div class="d-flex justify-content-end mb-2">
                <button id="printReport" class="btn btn-secondary me-2">🖨️ Print</button>
                <button id="exportExcel" class="btn btn-success me-2">📤 Excel</button>
                <button id="exportPdf" class="btn btn-danger">📄 PDF</button>
            </div>

            <div id="balanceSheetContent">
                <h5 class="text-center mb-3">Balance Sheet as of {{ \Carbon\Carbon::parse($asOfDate)->format('d M Y') }}</h5>

                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr><th colspan="2">Assets</th></tr>
                    </thead>
                    <tbody>
                        @foreach($assetDetails as $asset)
                        <tr>
                            <td>{{ $asset['name'] }}</td>
                            <td>{{ number_format($asset['balance'], 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-light fw-bold">
                            <td>Total Assets</td>
                            <td>{{ number_format($totalAssets, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr><th colspan="2">Liabilities</th></tr>
                    </thead>
                    <tbody>
                        @foreach($liabilityDetails as $liability)
                        <tr>
                            <td>{{ $liability['name'] }}</td>
                            <td>{{ number_format($liability['balance'], 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-light fw-bold">
                            <td>Total Liabilities</td>
                            <td>{{ number_format($totalLiabilities, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered">
                    <thead class="table-primary">
                        <tr><th colspan="2">Equity</th></tr>
                    </thead>
                    <tbody>
                        @foreach($equityDetails as $equity)
                        <tr>
                            <td>{{ $equity['name'] }}</td>
                            <td>{{ number_format($equity['balance'], 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-light fw-bold">
                            <td>Total Equity</td>
                            <td>{{ number_format($totalEquity, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</section>

<!-- Export/Print Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
document.getElementById("printReport")?.addEventListener("click", function () {
    let content = document.getElementById("balanceSheetContent").innerHTML;
    let win = window.open('', '', 'height=700,width=900');
    win.document.write('<html><head><title>Balance Sheet</title></head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
});

document.getElementById("exportExcel")?.addEventListener("click", function () {
    let table = document.querySelectorAll("table");
    let wb = XLSX.utils.book_new();
    table.forEach((tbl, index) => {
        let ws = XLSX.utils.table_to_sheet(tbl);
        XLSX.utils.book_append_sheet(wb, ws, "Sheet" + (index+1));
    });
    XLSX.writeFile(wb, "balance_sheet.xlsx");
});

document.getElementById("exportPdf")?.addEventListener("click", function () {
    let element = document.getElementById("balanceSheetContent");
    html2pdf().set({
        margin: 0.5,
        filename: 'balance_sheet.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a4', orientation: 'portrait' }
    }).from(element).save();
});
</script>
@endsection
