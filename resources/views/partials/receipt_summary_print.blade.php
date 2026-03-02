
@php
    $totalAmount = $booking->grand_total ?? 0;
    $paidAmount  = $booking->advance_paid ?? 0;
    $dueAmount   = $totalAmount - $paidAmount;

    $totalRvAmount = $vouchers->sum('amount'); // total received via vouchers
@endphp

<section class="rv-wrapper">

<div class="rv-paper" id="printableArea">

    {{-- HEADER --}}
    <div class="rv-header">
        <div class="rv-header-left">
            <img src="{{ asset('img/logo-5.png') }}" class="rv-logo">
        </div>

        <div class="rv-header-center">
            RECEIPT SUMMARY
            <div class="rv-subtitle">Booking Payment Summary</div>
        </div>

        <div class="rv-header-right">
            <div><span>Booking No:</span> {{ $booking->booking_no }}</div>
            <div>
                <span>Event Date:</span>
                {{ $booking->date_program ? \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') : '-' }}
            </div>
            <div><span>Slot:</span> {{ $booking->service_type ?? '-' }}</div>
        </div>
    </div>

    <hr class="rv-divider">

    {{-- RECEIVED FROM --}}
    <div class="rv-row single">
        <div class="rv-col">
            <span>Customer</span>
            <div class="uppercase">{{ strtoupper($booking->client_name ?? ($booking->client_name ?? '-')) }}</div>
        </div>
    </div>

    {{-- EVENT DETAILS --}}
    <div class="rv-row">
        <div class="rv-col">
            <span>Event Day</span>
            <div>{{ $booking->day_program ?? '-' }}</div>
        </div>
        <div class="rv-col">
            <span>Guests</span>
            <div>{{ $booking->total_persons ?? '-' }}</div>
        </div>
        <div class="rv-col">
            <span>Sales Tax</span>
            <div>{{ rtrim(rtrim($booking->sales_tax ?? 0, '0'), '.') }}%</div>
        </div>
    </div>

    {{-- AMOUNTS --}}
    <div class="rv-row">
        <div class="rv-col">
            <span>Total Amount</span>
            <div>{{ number_format($totalAmount, 0) }}</div>
        </div>

        <div class="rv-col highlight">
            <span>Total Received (RV)</span>
            <div>{{ number_format($totalRvAmount, 0) }}</div>
        </div>

        <div class="rv-col balance">
            <span>Due / Balance</span>
            <div>
                @if($dueAmount > 0)
                    {{ number_format($dueAmount, 0) }}
                @else
                    <span style="color:#198754; font-weight:700;">Cleared</span>
                @endif
            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="rv-table-wrap">
        <table class="rv-table">
            <thead>
                <tr>
                    <th>RV No</th>
                    <th>Received From</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Method</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vouchers as $v)
                <tr>
                    <td>{{ $v->rv_number }}</td>
                    <td>{{ $v->received_from }}</td>
                    <td>{{ $v->date ? \Carbon\Carbon::parse($v->date)->format('d/m/Y') : '-' }}</td>
                    <td style="text-align:right; font-weight:700;">{{ number_format($v->amount ?? 0, 0) }}</td>
                    <td style="text-align:center;">{{ strtoupper($v->method ?? '-') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- SIGNATURES --}}
    <div class="rv-signs">
        <div>Prepared By</div>
        <div>Approved By</div>
        <div>Received By</div>
    </div>

</div>

{{-- PRINT BUTTON --}}
<div class="rv-actions noprint">
    <button onclick="window.print()" class="btn btn-primary">Print</button>
</div>

</section>

<style>
.rv-wrapper{max-width:950px;margin:auto;font-family:Arial}
.rv-paper{border:1px solid #000;padding:26px;background:#fff}

/* HEADER */
.rv-header{display:flex;align-items:flex-start;margin-bottom:15px}
.rv-header-left{width:120px}
.rv-logo{width:90px}
.rv-header-center{flex:1;text-align:center;font-size:24px;font-weight:700}
.rv-subtitle{font-size:12px;font-weight:400}
.rv-header-right{width:240px;text-align:right;font-size:13px}
.rv-header-right span{font-weight:600}

.rv-divider{border:0;border-top:1px solid #000;margin:12px 0 18px}

/* BODY */
.rv-row{display:flex;gap:14px;margin-bottom:14px}
.rv-row.single .rv-col{flex:1}
.rv-col{flex:1}
.rv-col span{font-size:13px;font-weight:600}
.rv-col div{
    border-bottom:1px solid #000;
    padding:5px 4px;
    font-size:14px;
    min-height:26px;
}
.uppercase{text-transform:uppercase}
.highlight div{font-weight:800}
.balance div{color:#b30000;font-weight:800}

/* TABLE */
.rv-table-wrap{margin-top:18px}
.rv-table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}
.rv-table th, .rv-table td{
    border:1px solid #000;
    padding:9px 8px;
}
.rv-table th{
    background:#f2f2f2;
    font-weight:800;
    text-align:center;
}

/* SIGNATURES */
.rv-signs{display:flex;margin-top:45px}
.rv-signs div{
    flex:1;
    text-align:center;
    border-top:1px solid #000;
    padding-top:8px;
    font-size:13px;
}

/* ACTIONS */
.rv-actions{text-align:right;margin-top:15px}

/* PRINT */
@media print {
    body *{visibility:hidden !important;}
    #printableArea, #printableArea *{visibility:visible !important;}
    #printableArea{position:absolute;left:0;top:0;width:100%;}
    .noprint{display:none !important;}
}
</style>
