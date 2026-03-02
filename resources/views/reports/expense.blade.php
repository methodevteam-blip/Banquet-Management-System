@extends('layouts.app')

@section('title', 'Expense Report')

@section('content')
<style>
  .shadow-top{
    box-shadow: 0 -8px 18px rgba(0,0,0,.06), 0 8px 18px rgba(0,0,0,.08) !important;
    border: 1px solid rgba(0,0,0,.06);
  }
  .dataTables_wrapper{
      overflow-x: hidden !important;
  }
  .card-title {
     padding: 0px !important;
      
  }
</style>
<div class="pagetitle">
    <h1>Expense Report</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Reports</li>
            <li class="breadcrumb-item active">Expense Report</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            {{-- ✅ Event Report Filters (Improved UI) --}}
            <div class="card shadow-sm mb-3 mt-2 shadow-top">
                <div class="card-body py-3">
            
                    {{-- ✅ Header row --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="mb-1 card-title">Expense Report</h6>
                            <div class="small text-muted">Filter report by expense date range</div>
                        </div>
            
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Expense Date filter
                        </div>
                    </div>
            
                    <hr class="my-3">
            
                    {{-- ✅ Filter row --}}
                    <div class="row g-2 align-items-end">
            
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="start_date" class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar-event me-1"></i> Start Date
                            </label>
                            <input type="date" id="start_date" class="form-control">
                        </div>
            
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="end_date" class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar2-week me-1"></i> End Date
                            </label>
                            <input type="date" id="end_date" class="form-control">
                        </div>
            
                        <div class="col-12 col-md-4 col-lg-4 d-flex gap-2">
                            <button id="filterBtn" class="btn btn-primary w-100">
                                <i class="bi bi-funnel-fill me-1"></i> Filter
                            </button>
            
                            <button id="resetBtn" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                            </button>
                        </div>
            
                    </div>
            
                </div>
            </div>

            <!-- Expense Table -->
            <table class="table table-striped table-hover align-middle" id="expenseTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Expense Account</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                    <tr>
                        <td>{{ $expense->id }}</td>
                        <td>{{ $expense->account['name'] ?? '-' }}</td>
                        <td>{{ $expense->amount }}</td>
                        <td>{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                        <td>{{ $expense->description }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="2" class="text-end">Total:</th>
                        <th id="totalAmount">0</th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</section>

<!-- DataTables & Export Buttons -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

<script>
    $(document).ready(function () {
    var table = $('#expenseTable').DataTable({
        dom: 'Bfrtip', 
        buttons: ['excelHtml5', 'pdfHtml5'],
        footerCallback: function (row, data, start, end, display) {
            var api = this.api();
            var total = api
                .column(2, { page: 'current' }) // Amount wali column
                .data()
                .reduce(function (a, b) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);
            
            // Total amount update karein
            $('#totalAmount').html(total.toFixed(2));
        }
    });

    // Custom filtering function for date range
    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
        var startDate = $('#start_date').val();
        var endDate = $('#end_date').val();
        var expenseDate = data[3]; // Date ka column index

        if (startDate && endDate) {
            var expenseDateObj = new Date(expenseDate.split('/').reverse().join('-'));
            var start = new Date(startDate);
            var end = new Date(endDate);

            return expenseDateObj >= start && expenseDateObj <= end;
        }
        return true;
    });

    // Filter button click event
    $('#filterBtn').click(function () {
        table.draw(); // Table ko dobara render karein
    });
    
    $('#resetBtn').click(function () {
        $('#start_date').val('');
        $('#end_date').val('');
        $.fn.dataTable.ext.search.pop(); // Custom filter hatayein
        table.search('').columns().search('').draw(); // Table ko reset karein
    });

    // Table reload hone par bhi total amount update ho
    table.on('draw', function () {
        var total = table
            .column(2, { page: 'current' }) // Amount wali column
            .data()
            .reduce(function (a, b) {
                return parseFloat(a) + parseFloat(b);
            }, 0);

        $('#totalAmount').html(total.toFixed(2));
    });
});

</script>

@endsection
