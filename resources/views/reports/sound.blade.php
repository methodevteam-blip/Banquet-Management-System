@extends('layouts.app')

@section('title', 'Portion-wise Sound Bookings')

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
    <h1>Portion-wise Sound Bookings</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Reports</li>
            <li class="breadcrumb-item active">Sound Bookings</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            {{-- ✅ Filter by Month & Year (Improved UI Card) --}}
            <div class="card shadow-sm mb-3 mt-2 shadow-top">
                <div class="card-body py-3">
            
                    {{-- Header --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="mb-1 card-title">Portion-wise Sound Bookings Count</h6>
                            <div class="small text-muted">Select a month and year to filter sound booking report data</div>
                        </div>
            
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Applies on listing + totals
                        </div>
                    </div>
            
                    <hr class="my-3">
            
                    <div class="row g-2 align-items-end">
            
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="filterMonth" class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar3 me-1"></i> Month
                            </label>
                            <select id="filterMonth" class="form-select">
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
            
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="filterYear" class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar2 me-1"></i> Year
                            </label>
                            <select id="filterYear" class="form-select">
                                @foreach(range(now()->year-5, now()->year+1) as $y)
                                    <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
            
                        <div class="col-12 col-md-4 col-lg-3 d-flex gap-2">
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


            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="portionCountTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Portion Name</th>
                            <th>Bookings Sound System</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($portionWise as $portionName => $count)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $portionName }}</td>
                                <td>{{ $count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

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
$(document).ready(function() {
    // Initialize DataTable
    let table = $('#portionCountTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['excelHtml5','pdfHtml5'],
    });

    // Filter AJAX
    $('#filterBtn').click(function() {
        let month = $('#filterMonth').val();
        let year  = $('#filterYear').val();

        $.ajax({
            url: "{{ route('admin.reports.sound') }}",
            data: { month: month, year: year },
            success: function(data) {
                table.clear();
                let i = 1;
                for (let portion in data) {
                    table.row.add([
                        i,
                        portion,
                        data[portion]
                    ]);
                    i++;
                }
                table.draw();
            }
        });
    });

    // Reset filter
    $('#resetBtn').click(function() {
        $('#filterMonth').val('{{ now()->month }}');
        $('#filterYear').val('{{ now()->year }}');
        $('#filterBtn').click();
    });
});
</script>

@endsection
