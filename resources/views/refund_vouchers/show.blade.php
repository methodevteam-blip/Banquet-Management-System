@extends('layouts.app')
@section('title', 'Refund Voucher')

@section('content')
<section class="rv-wrapper">

<div class="rv-paper" id="printableArea">

    {{-- HEADER --}}
    <div class="rv-header">
        <div class="rv-header-left">
            <img src="{{ asset('img/logo-5.png') }}" class="rv-logo">
        </div>

        <div class="rv-header-center text-danger">
            REFUND VOUCHER
            <div class="rv-subtitle">Official Refund Receipt</div>
        </div>

        <div class="rv-header-right">
            <div><span>RF No:</span> {{ $refund->rf_number }}</div>
            <div><span>Booking No:</span> {{ $refund->booking->booking_no }}</div>
            <div>
                <span>Date:</span>
                {{ \Carbon\Carbon::parse($refund->date)->format('d/m/Y') }}
            </div>
        </div>
    </div>

    <hr class="rv-divider">

    {{-- PAID TO --}}
    <div class="rv-row single">
        <div class="rv-col">
            <span>Paid To</span>
            <div class="uppercase">{{ strtoupper($refund->paid_to) }}</div>
        </div>
    </div>

    {{-- EVENT DETAILS --}}
    <div class="rv-row">
        <div class="rv-col">
            <span>Event Date</span>
            <div>
                {{ $refund->booking->date_program
                    ? \Carbon\Carbon::parse($refund->booking->date_program)->format('d/m/Y')
                    : '-' }}
            </div>
        </div>

        <div class="rv-col">
            <span>Event Day</span>
            <div>{{ $refund->booking->day_program ?? '-' }}</div>
        </div>

        <div class="rv-col">
            <span>Slot</span>
            <div>{{ $refund->booking->service_type ?? '-' }}</div>
        </div>
    </div>

    {{-- AMOUNTS --}}
    <div class="rv-row">
        <div class="rv-col">
            <span>Total Received Amount</span>
            <div>{{ number_format($refund->booking->advance_paid + $refund->amount ?? 0, 0) }}</div>
        </div>

        <div class="rv-col highlight text-danger">
            <span>Refund Amount</span>
            <div>{{ number_format($refund->amount ?? 0, 0) }}</div>
        </div>

        <div class="rv-col balance">
            <span>Balance</span>
            <div>
                @if($refund->booking->advance_paid <= 0)
                    <span class="text-success fw-bold">Cleared</span>
                @else
                    <span class="text-danger fw-bold">{{ number_format($refund->booking->advance_paid ?? 0, 0) }}</span>
                @endif
            </div>
        </div>
    </div>

    {{-- AMOUNT IN WORDS --}}
    <div class="rv-words">
        <b>Amount in Words:</b>
        {{ \App\CPU\Helpers::convertNumberToWords($refund->amount) }} Only
    </div>

    {{-- PAYMENT METHOD --}}
    <div class="rv-payment">
        Payment Method:
        <span class="rv-badge text-danger border-danger">
            {{ strtoupper($refund->method) }}
        </span>
    </div>

    {{-- CHEQUE DETAILS --}}
    @if(in_array(strtolower($refund->method), ['cheque','po']))
    <div class="rv-row">
        <div class="rv-col">
            <span>{{ strtoupper($refund->method) }} No</span>
            <div>{{ $refund->cheque_number }}</div>
        </div>

        <div class="rv-col">
            <span>Bank</span>
            <div>{{ $refund->bank }}</div>
        </div>

        <div class="rv-col">
            <span>Date</span>
            <div>{{ $refund->bank_date }}</div>
        </div>
    </div>
    @endif

    {{-- SIGNATURES --}}
    <div class="rv-signs">
        <div>Prepared By</div>
        <div>Approved By</div>
        <div>Received By</div>
    </div>

</div>

{{-- PRINT BUTTON --}}
<div class="rv-actions">
    <button onclick="window.print()" class="btn btn-danger">
        Print Refund Voucher
    </button>
</div>

</section>

{{-- STYLES --}}
<style>
.rv-wrapper{max-width:950px;margin:auto;font-family:Arial}
.rv-paper{border:1px solid #000;padding:26px;background:#fff}

/* HEADER */
.rv-header{display:flex;align-items:flex-start;margin-bottom:15px}
.rv-header-left{width:120px}
.rv-logo{width:90px}
.rv-header-center{flex:1;text-align:center;font-size:24px;font-weight:700}
.rv-subtitle{font-size:12px;font-weight:400}
.rv-header-right{width:190px;text-align:right;font-size:13px}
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
.highlight div{font-weight:700}
.balance div{font-weight:700}

/* FOOTER */
.rv-words{margin:16px 0;font-size:14px}
.rv-payment{text-align:center;font-size:15px;font-weight:600;margin:18px 0}
.rv-badge{
    display:inline-block;
    padding:4px 14px;
    border:1px solid #000;
    margin-left:6px;
    font-weight:700;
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
    .rv-actions{display:none !important;}
}
</style>
@endsection
