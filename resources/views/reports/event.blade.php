@extends('layouts.app')

@section('title', 'Event Report')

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
    <h1>Event Report</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Reports</li>
            <li class="breadcrumb-item active">Event Report</li>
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
                            <h6 class="mb-1 card-title">Event Report</h6>
                            <div class="small text-muted">Filter report by receipt date range</div>
                        </div>
            
                        <div class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i>
                            Receipt Date filter
                        </div>
                    </div>
            
                    <hr class="my-3">
            
                    {{-- ✅ Filter row --}}
                    <div class="row g-2 align-items-end">
            
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="start_date" class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar-event me-1"></i> Start Receipt Date
                            </label>
                            <input type="date" id="start_date" class="form-control">
                        </div>
            
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="end_date" class="form-label fw-semibold mb-1">
                                <i class="bi bi-calendar2-week me-1"></i> End Receipt Date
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

            <!-- Receipt Voucher Table -->
            <table class="table table-striped table-hover align-middle" id="receiptVouchersTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>RV No</th>
                        <th>Booking No</th>
                        <th>Booking Date</th>
                        <th>Receipt Date</th>
                        <th>Amount</th>
                        <th>Received Amount</th>
                        <th>Balance</th>
                        <th>Pay By</th>
                    </tr>
                </thead>
                <tbody> 
                    @php
                        $receivedAmounts = [];
                        $bookingDisplayed = [];
                        $totalReceived = 0;
                        $totalAmount = 0;
                
                        $sortedVouchers = $vouchers->sortBy(function ($voucher) {
                            $booking = \App\CPU\Helpers::get_booking_by_id($voucher->booking_id);
                            return $booking->booking_no ?? 'ZZZZ';
                        });
                    @endphp
                
                    @foreach($sortedVouchers as $voucher)
                        @php
                            $booking = \App\CPU\Helpers::get_booking_by_id($voucher->booking_id);
                            $bookingNo = $booking->booking_no ?? 'N/A';
                
                            if (!isset($receivedAmounts[$bookingNo])) {
                                $receivedAmounts[$bookingNo] = 0;
                            }
                
                            $receivedAmounts[$bookingNo] += $voucher->amount;
                
                            $dueAmount = $booking->grand_total - $receivedAmounts[$bookingNo];
                
                            $amount = $booking->grand_total ?? 0;
                
                            $totalReceived += $voucher->amount;
                
                            if (!isset($bookingDisplayed[$bookingNo])) {
                                $totalAmount += $amount;
                            }
                
                            $isFirstEntry = !isset($bookingDisplayed[$bookingNo]);
                            $bookingDisplayed[$bookingNo] = true;
                        @endphp
                
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $voucher->rv_number }}</td>
                            <td>{{ $bookingNo }}</td>
                            <td>{{ \Carbon\Carbon::parse($booking->date)->format('d/m/Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($voucher->date)->format('d/m/Y') }}</td>
                            
                            @if($isFirstEntry)
                                <td class="amount">{{ number_format($amount, 2,'.', '') }}</td>
                            @else
                                <td> - </td>
                            @endif
                            
                            <td class="received-amount">{{ number_format($voucher->amount, 2,'.', '') }}</td>
                            <td class="due-amount">{{ number_format($dueAmount, 2,'.', '') }}</td>
                            <td>{{ ucfirst($voucher->method) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                
                <!-- FOOTER ROW -->
                <tfoot>
                    <tr class="table-secondary">
                        <th colspan="5" class="text-end">Total:</th>
                        <th id="totalAmount">{{ number_format($totalAmount, 2,'.', '') }}</th>
                        <th id="totalReceived">{{ number_format($totalReceived, 2,'.', '') }}</th>
                        <th id="totalDue">{{ number_format($totalAmount - $totalReceived, 2,'.', '') }}</th>
                        <th></th>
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
        function cleanNumber(value) {
            if (typeof value === 'number') return value;
            if (typeof value === 'string') return parseFloat(value.replace(/,/g, '')) || 0;
            return 0;
        }

        var table = $('#receiptVouchersTable').DataTable({
            dom: 'Bfrtip', 
            buttons: ['excelHtml5', 'pdfHtml5'],
            footerCallback: function (row, data, start, end, display) {
                var api = this.api();

                var totalAmount = api.column(5, { page: 'current' }).data().reduce((a, b) => cleanNumber(a) + cleanNumber(b), 0);
                var totalReceived = api.column(6, { page: 'current' }).data().reduce((a, b) => cleanNumber(a) + cleanNumber(b), 0);
                var totalDue = totalAmount - totalReceived;

                $('#totalAmount').text(totalAmount.toFixed(2));
                $('#totalReceived').text(totalReceived.toFixed(2));
                $('#totalDue').text(totalDue.toFixed(2));
            }
        });

        // Custom filtering for date range
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            var startDate = $('#start_date').val();
            var endDate = $('#end_date').val();
            var voucherDate = data[4];

            if (startDate && endDate) {
                var voucherDateObj = new Date(voucherDate.split('/').reverse().join('-'));
                var start = new Date(startDate);
                var end = new Date(endDate);
                return voucherDateObj >= start && voucherDateObj <= end;
            }
            return true;
        });

        $('#filterBtn').click(function () { table.draw(); });
        $('#resetBtn').click(function () {
            $('#start_date').val('');
            $('#end_date').val('');
            $.fn.dataTable.ext.search.pop();
            table.search('').columns().search('').draw();
        });
    });
</script>

@endsection
