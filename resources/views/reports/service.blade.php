@extends('layouts.app')

@section('title', 'Service Report')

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
    <h1>Service Report</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Reports</li>
            <li class="breadcrumb-item active">Service Report</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            {{-- ✅ Services Summary Filters (Improved UI) --}}
            <div class="card shadow-sm mb-3 mt-2 shadow-top">
                <div class="card-body py-3">
            
                    {{-- ✅ Header row --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div>
                            <h6 class="mb-1 card-title">Services Summary</h6>
                            <div class="small text-muted">Filter services summary by date, service & view mode</div>
                        </div>
            
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Filters apply on summary output
                        </div>
                    </div>
            
                    <hr class="my-3">
            
                    <form id="serviceFilterForm" method="GET" class="row g-2 align-items-end">
            
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar-event me-1"></i> From
                            </label>
                            <input type="date" name="from_date" class="form-control"
                                   value="{{ request('from_date') }}">
                        </div>
            
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar2-week me-1"></i> To
                            </label>
                            <input type="date" name="to_date" class="form-control"
                                   value="{{ request('to_date') }}">
                        </div>
            
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-wrench-adjustable me-1"></i> Service
                            </label>
                            <select name="service_id" class="form-select select2">
                                <option value="">All Services</option>
                                @foreach($allServices as $s)
                                    <option value="{{ $s->id }}" {{ request('service_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
            
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold mb-1">
                                <i class="bi bi-layers me-1"></i> View Mode
                            </label>
                            <select name="group_by" class="form-select">
                                <option value="yes" {{ request('group_by','yes')=='yes'?'selected':'' }}>
                                    Group by Service
                                </option>
                                <option value="no" {{ request('group_by')=='no'?'selected':'' }}>
                                    Show All Bookings
                                </option>
                            </select>
                        </div>
            
                        <div class="col-12 col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel-fill me-1"></i> Filter
                            </button>
                        </div>
            
                    </form>
            
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle" id="serviceReportTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Service Title</th>
                            <th>Pricing Type</th>
                            <th>Unit Price</th>
                            <th>Total Bookings</th>
                            <th>Total Quantity</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $i => $service)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $service->title }}</td>
                            <td>{{ ucfirst($service->pricing_type) }}</td>
                            <td>{{ rtrim(rtrim(number_format($service->price,2), '0'), '.') }}</td>
                            <td>{{ $service->total_bookings }}</td>
                            <td>{{ $service->total_quantity }}</td>
                            <td>{{ rtrim(rtrim(number_format($service->total_revenue,2), '0'), '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted">No services found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>



<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<!-- Include Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function(){
    $('.select2').select2({
        placeholder: "Select a service",
        allowClear: true,
        width: '100%'
    });
});
</script>
<script>
$(document).ready(function(){
    $('#serviceReportTable').DataTable({
        pageLength: 10,
        searching: true,
        ordering: true,
        responsive: true
    });
});
</script>
@endsection
