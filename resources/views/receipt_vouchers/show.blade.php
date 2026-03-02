@extends('layouts.app')
@section('title', 'Receipt Voucher')

@section('content')
<section class="rv-wrapper">

<div class="rv-paper" id="printableArea">

    {{-- HEADER --}}
    <div class="rv-header">
        <div class="rv-header-left">
            <img src="{{ asset('img/logo-5.png') }}" class="rv-logo">
        </div>

        <div class="rv-header-center">
            RECEIPT VOUCHER
            <div class="rv-subtitle">Official Payment Receipt</div>
        </div>

        <div class="rv-header-right">
            <div><span>RV No:</span> {{ $receiptVoucher->rv_number }}</div>
            <div><span>Booking No:</span> {{ $receiptVoucher->booking->booking_no  }}</div>
            <div>
                <span>Date:</span>
                {{ \Carbon\Carbon::parse($receiptVoucher->date)->format('d/m/Y') }}
            </div>
        </div>
    </div>

    <hr class="rv-divider">

    {{-- RECEIVED FROM --}}
    <div class="rv-row single">
        <div class="rv-col">
            <span>Received From</span>
            <div class="uppercase">{{ strtoupper($receiptVoucher->received_from) }}</div>
        </div>
    </div>

    {{-- EVENT DETAILS --}}
    <div class="rv-row">
        <div class="rv-col">
            <span>Event Date</span>
            <div>{{ $receiptVoucher->booking->date_program ? \Carbon\Carbon::parse($receiptVoucher->booking->date_program)->format('d/m/Y') : '' }}</div>
        </div>
        <div class="rv-col">
            <span>Event Day</span>
            <div>{{ $receiptVoucher->booking->day_program ?? '-' }}</div>
        </div>
        <div class="rv-col">
            <span>Slot</span>
            <div>{{ $receiptVoucher->booking->service_type ?? '-' }}</div>
        </div>
    </div>

    {{-- AMOUNTS --}}
    <div class="rv-row">
        <div class="rv-col">
            <span>Total Amount</span>
            <div>{{ number_format($receiptVoucher->booking->grand_total ?? 0, 0) }}</div>
        </div>

        <div class="rv-col">
            <span>Sales Tax</span>
            <div>{{ rtrim(rtrim($receiptVoucher->booking->sales_tax ?? 0, '0'), '.') }}%</div>
        </div>

        <div class="rv-col highlight">
            <span>Received Amount</span>
            <div>{{ number_format($receiptVoucher->amount ?? 0, 0) }}</div>
        </div>
    </div>

    <div class="rv-row">
        <div class="rv-col">
            <span>Advance Received</span>
            <div>{{ number_format($receiptVoucher->booking->advance_paid ?? 0, 0) }}</div>
        </div>

        @php
    $balance = $receiptVoucher->booking->balance ?? 0;
@endphp

<div class="rv-col balance">
    <span>Balance</span>
    <div>
        @if($balance > 0)
            {{ number_format($balance, 0) }}
        @else
            <span style="color: #198754; font-weight: 600;">
                Cleared
            </span>
        @endif
    </div>
</div>

    </div>

    {{-- AMOUNT IN WORDS --}}
    <div class="rv-words">
        <b>Amount in Words:</b>
        {{ \App\CPU\Helpers::convertNumberToWords($receiptVoucher->amount) }} Only
    </div>

    {{-- PAYMENT METHOD --}}
    <div class="rv-payment">
        Payment Method:
        <span class="rv-badge">{{ strtoupper($receiptVoucher->method) }}</span>
    </div>

    {{-- CHEQUE / PO DETAILS --}}
    @if(in_array(strtolower($receiptVoucher->method), ['cheque','po']))
    <div class="rv-row">
        <div class="rv-col">
            <span>{{ strtoupper($receiptVoucher->method) }} No</span>
            <div>{{ $receiptVoucher->cheque_number ?? $receiptVoucher->po_number }}</div>
        </div>

        <div class="rv-col">
            <span>Bank</span>
            <div>{{ $receiptVoucher->bank }}</div>
        </div>

        <div class="rv-col">
            <span>Date</span>
            <div>{{ $receiptVoucher->bank_date }}</div>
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
    <button onclick="window.print()" class="btn btn-primary">Print</button>
</div>

</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end', // top right
            icon: 'success',
            title: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
@endif
@if(session('error'))
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end', // top right
            icon: 'error',
            title: '{{ session('error') }}',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
@endif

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
.balance div{color:#b30000;font-weight:700}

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

/* PRINT SPECIFIC */
@media print {
    body *{visibility:hidden !important;}
    #printableArea, #printableArea *{visibility:visible !important;}
    #printableArea{position:absolute;left:0;top:0;width:100%;}
    .rv-actions{display:none !important;}
}
</style>
@endsection
