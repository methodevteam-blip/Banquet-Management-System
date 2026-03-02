@extends('layouts.app')

@section('title', 'Profit & Loss')

@section('content')
<div class="pagetitle">
    <h1>Profit & Loss</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Chart of Accounts</li>
            <li class="breadcrumb-item active">Profit & Loss</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Profit & Loss Sheet</h5>

            <!-- Filter -->
            <form method="GET" class="row g-3 my-3">
                <div class="col-md-4">
                    <input type="date" name="from_date" class="form-control" value="{{ request('from_date', $from->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <input type="date" name="to_date" class="form-control" value="{{ request('to_date', $to->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <!-- Export Buttons -->
            <div class="d-flex justify-content-end mt-4 gap-2">
                <button id="printBtn" class="btn btn-secondary">🖨️ Print</button>
                <button id="excelBtn" class="btn btn-success">📥 Excel</button>
                <button id="pdfBtn" class="btn btn-danger">📄 PDF</button>
            </div>

            <!-- Results -->
            <section id="printableArea">
                <div class="row my-4">
                <div class="col-md-6">
                    <h5 class="text-success">Income</h5>
                    <table class="table table-bordered">
                        <thead class="table-success">
                            <tr>
                                <th>Account</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($incomeGrouped as $acc => $amt)
                                <tr>
                                    <td>{{ $acc }}</td>
                                    <td>{{ number_format($amt, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2">No income entries.</td></tr>
                            @endforelse
                            <tr class="table-success fw-bold">
                                <td>Total Income</td>
                                <td>{{ number_format($incomeTotal, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="col-md-6">
                    <h5 class="text-danger">Expenses</h5>
                    <table class="table table-bordered">
                        <thead class="table-danger">
                            <tr>
                                <th>Account</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expenseGrouped as $acc => $amt)
                                <tr>
                                    <td>{{ $acc }}</td>
                                    <td class="text-danger">{{ number_format($amt, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="2">No expense entries.</td></tr>
                            @endforelse
                            <tr class="table-danger fw-bold">
                                <td>Total Expense</td>
                                <td>{{ number_format($expenseTotal, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

                <h4 class="text-center mt-3">
                    Net Profit: <span class="fw-bold text-{{ $netProfit >= 0 ? 'success' : 'danger' }}">
                        {{ number_format($netProfit, 2) }}
                    </span>
                </h4>
            </section>
        </div>
    </div>
</section>

<!-- Export Libraries -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<!-- Export + Print Scripts -->
<script>
    // PRINT
    document.getElementById("printBtn").addEventListener("click", function () {
        const content = document.getElementById("printableArea").innerHTML;

        let printWindow = window.open('', '', 'height=700,width=900');
        printWindow.document.write('<html><head><title>Profit & Loss</title>');
        printWindow.document.write(`
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
                h5, h4 { margin-top: 30px; }
                .text-success { color: green; }
                .text-danger { color: red; }
                .fw-bold { font-weight: bold; }
                .text-center { text-align: center; }
            </style>
        `);
        printWindow.document.write('</head><body>');
        printWindow.document.write(content);
        printWindow.document.write('</body></html>');
        printWindow.document.close();

        printWindow.onload = function () {
            printWindow.focus();
            printWindow.print();
            printWindow.close();
        };
    });

    // EXCEL
    document.getElementById("excelBtn").addEventListener("click", function () {
        const tables = document.querySelectorAll("#printableArea table");
        const wb = XLSX.utils.book_new();
        tables.forEach((table, index) => {
            const ws = XLSX.utils.table_to_sheet(table);
            XLSX.utils.book_append_sheet(wb, ws, index === 0 ? "Income" : "Expenses");
        });
        XLSX.writeFile(wb, "profit_loss.xlsx");
    });

    // PDF
    document.getElementById("pdfBtn").addEventListener("click", function () {
        const element = document.getElementById("printableArea");
        html2pdf().from(element).set({
            filename: 'profit_loss.pdf',
            html2canvas: { scale: 2 },
            jsPDF: { orientation: 'portrait' }
        }).save();
    });
</script>
@endsection
