@extends('layouts.app')

@section('title', 'Purchase Invoice')

@section('content')
<style>
    .rv-logo{
    height:30px;
    object-fit:contain
}

.invoice-title{
    font-size:26px;
    font-weight:700;
}
</style>
<div class="pagetitle">
    <h1>Invoice</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.purchases.index') }}">Purchases</a></li>
            <li class="breadcrumb-item active">Invoice</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body p-5" id="printInvoice">
            
            <!-- Header Section -->
<div class="d-flex justify-content-between align-items-start mb-4">

    <!-- Left Logo -->
    <div style="width: 33%;">
        <img src="{{ asset('img/logo-5.png') }}" style="height:30px;">
    </div>

    <!-- Center Title -->
    <div style="width: 34%;" class="text-center">
        <h3 class="fw-bold mb-1">Purchase Invoice</h3>
        <div style="font-size:14px;">
            Invoice # 
            {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('dmY') . $purchase->id }}
        </div>
    </div>

    <!-- Right Reference -->
    <div style="width: 33%;" class="text-end">
         <div style="font-size:14px;">Date: {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}</div>
         <div style="font-size:14px;">Reference ID: {{ $purchase->ref_id ?: 'NA' }}</div>
         <div style="font-size:14px;">Status : @if ($purchase->status == 1)
                            Paid
                        @elseif ($purchase->status == 0)
                            Unpaid
                        @else
                            Due
                        @endif</div>
         
    </div>

</div>
            <hr>
            <!-- Supplier & Invoice Info -->
            <div class="row mt-4">
                <div class="col-12">
                    <div style="font-size:14px;">Supplier Name: {{ $purchase->supplier->name }}</div>
                    <div style="font-size:14px;">Phone #: {{ $purchase->supplier->phone ?? '' }}</div>
                    <div style="font-size:14px;">Address: {{ $purchase->supplier->address ?? '' }}</div>
                </div>
            </div>

            <!-- Items Table -->
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Quantity</th>
                        <th>Price (PKR)</th>
                        <th>Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchase->items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Grand Total (PKR):</th>
                        <th>{{ number_format($purchase->total_amount, 2) }}</th>
                    </tr>
                     <tr>
                        <th colspan="4" class="text-end">Received Amount (PKR):</th>
                        <th>{{ number_format($purchase->received_amount, 2) }}</th>
                    </tr>
                     <tr>
                        <th>Total Balance (PKR):</th>
                        <th>{{number_format(\App\CPU\Helpers::get_supplier_balance_by_id($purchase->supplier->id)['balance'],2)}}</th>
                        <th colspan="2" class="text-end">Balance (PKR):</th>
                        <th>{{ number_format($purchase->total_amount - $purchase->received_amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>

            <!-- Note and Print Date Section -->
            <div class="row mt-3">
                <div class="col-6">
                    <h6>Note:</h6>
                    <p>{{ $purchase->note ?? '—' }}</p>
                </div>
                <div class="col-6 text-end">
                    <h6>Print Date:</h6>
                    <p>{{ \Carbon\Carbon::now()->format('d/m/Y h:i A') }}</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-4 d-print-none mb-4">
            <button class="btn btn-secondary" onclick="printInvoice()">Print Invoice</button>
        </div>
    </div>
</section>

<!-- Print Function and Styles -->
<style>
    @media print {
        body {
            margin: 0;
            padding: 0;
        }

        body * {
            visibility: hidden;
        }

        #printInvoice, #printInvoice * {
            visibility: visible;
        }

        #printInvoice {
            position: absolute;
            left: 20mm;
            right: 20mm;
            top: 0;
            width: calc(100% - 40mm);
            font-size: 10px;
            line-height: 1.2;
        }

        table th, table td {
            padding: 2px !important;
            font-size: 10px;
        }

        .btn, nav, .pagetitle, .breadcrumb, .d-print-none {
            display: none !important;
        }

        .card {
            box-shadow: none;
            border: none;
        }
    }

    @media screen and (max-width: 480px) {
        #printInvoice {
            font-size: 12px;
        }
    }
</style>

<script>
    function printInvoice() {
        var printContents = document.getElementById('printInvoice').innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload();
    }
</script>
@endsection
