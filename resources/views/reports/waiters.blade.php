@extends('layouts.app')

@section('title', 'Date-wise Waiter Report')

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
    <h1>Date-wise Waiter Report</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Reports</li>
            <li class="breadcrumb-item active">Waiters</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">

            {{-- ✅ Filters (Improved UI Card) --}}
            <div class="card shadow-sm mb-3 mt-2 shadow-top">
                <div class="card-body py-3">
            
                    {{-- Header --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="mb-1 card-title">Filters</h6>
                            <div class="small text-muted">Filter waiter report by month/year or custom date range</div>
                        </div>
            
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Select month/year OR start/end dates
                        </div>
                    </div>
            
                    <hr class="my-3">
            
                    {{-- Filters Row --}}
                    <div class="row g-2 align-items-end">
            
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar3 me-1"></i> Month
                            </label>
                            <select id="month" class="form-select">
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
            
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar2 me-1"></i> Year
                            </label>
                            <select id="year" class="form-select">
                                @foreach(range(now()->year-5, now()->year+1) as $y)
                                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>
                                        {{ $y }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
            
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar-event me-1"></i> Start Date
                            </label>
                            <input type="date" id="start_date" class="form-control">
                        </div>
            
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar2-week me-1"></i> End Date
                            </label>
                            <input type="date" id="end_date" class="form-control">
                        </div>
            
                        {{-- Buttons --}}
                        <div class="col-12 col-md-4 col-lg-3 d-flex gap-2 mt-2">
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

            {{-- Booking-wise Detail Table --}}
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="detailTable">
                    <thead class="table-primary">
                        <tr>
                            <th>Date</th>
                            <th>Booking No</th>
                            <th>Total Persons</th>
                            <th>Slot</th>
                            <th>Portions</th>
                            <th>Head Waiter</th>
                            <th>Waiters</th>
                            <th>Darban</th>
                            <th>Valet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookingRows as $row)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($row['date'])->format('d-m-Y') }}</td>
                                <td>{{ $row['booking_no'] }}</td>
                                <td>{{ $row['total_persons'] }}</td>
                                <td>{{ $row['service_type'] }}</td>
                                <td>{{ $row['portion'] }}</td>
                                <td>{{ $row['head_waiters'] }}</td>
                                <td>{{ $row['waiters'] }}</td>
                                <td>{{ $row['darban'] }}</td>
                                <td>{{ $row['valet'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <th colspan="5" style="text-align:right">Totals:</th>
                        <th id="total_head_waiters">0</th>
                        <th id="total_waiters">0</th>
                        <th id="total_darban">0</th>
                        <th id="total_valet">0</th>
                    </tr>
                </tfoot>
                </table>
            </div>
        </div>
    </div>
</section>

{{-- DataTables CSS & JS --}}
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

    let detailTable = $('#detailTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['excelHtml5','pdfHtml5'],
        footerCallback: function ( row, data, start, end, display ) {
            let api = this.api();

            // Totals
            let totalHeadWaiters = 0,
                totalWaiters = 0,
                totalDarban = 0,
                totalValet = 0;

            // Loop through data to sum columns (head_waiters=5, waiters=6, darban=7, valet=8)
            data.forEach(function(row){
                totalHeadWaiters += parseInt(row[5]) || 0;
                totalWaiters += parseInt(row[6]) || 0;
                totalDarban += parseInt(row[7]) || 0;
                totalValet += parseInt(row[8]) || 0;
            });

            // Update footer
            $(api.column(5).footer()).html(totalHeadWaiters);
            $(api.column(6).footer()).html(totalWaiters);
            $(api.column(7).footer()).html(totalDarban);
            $(api.column(8).footer()).html(totalValet);
        }
    });

    // Filter AJAX
    $('#filterBtn').click(function(){
        $.ajax({
            url: "{{ route('admin.reports.waiters') }}",
            data: {
                month: $('#month').val(),
                year: $('#year').val(),
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val()
            },
            success: function(data){
                detailTable.clear();
                $.each(data.details, function(index, row){
                    detailTable.row.add([
                        new Date(row.date).toLocaleDateString('en-GB'),
                        row.booking_no,
                        row.total_persons,
                        row.service_type,
                        row.portion,
                        row.head_waiters,
                        row.waiters,
                        row.darban,
                        row.valet
                    ]);
                });
                detailTable.draw(); // footerCallback automatically updates totals
            }
        });
    });

    // Reset Filter
    $('#resetBtn').click(function(){
        $('#start_date').val('');
        $('#end_date').val('');
        $('#month').val('{{ now()->month }}');
        $('#year').val('{{ now()->year }}');
        $('#filterBtn').click();
    });

});

</script>

@endsection
