@extends('layouts.app')
@section('title','Balance Sheet')

@section('content')

<div class="pagetitle">
    <h1>Balance Sheet</h1>
</div>

<section class="section">
<div class="card">
<div class="card-body">

<form method="GET" class="row g-2 my-3">
    <div class="col-md-4">
        <input type="date" name="as_of_date" class="form-control" value="{{ $asOfDate }}">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary w-100">Show</button>
    </div>
</form>

<div id="balanceSheetContent">

<h4 class="text-center fw-bold">
    Balance Sheet as of {{ \Carbon\Carbon::parse($asOfDate)->format('d M Y') }}
</h4>

<hr>

<div class="row">

    <!-- LEFT SIDE ASSETS -->
    <div class="col-md-6">
        <h5 class="fw-bold">Assets</h5>
        <table class="table table-sm">
            @foreach($assetDetails as $asset)
            <tr>
                <td>{{ $asset['name'] }}</td>
                <td class="text-end">{{ number_format($asset['balance'],2) }}</td>
            </tr>
            @endforeach
            <tr class="fw-bold border-top">
                <td>Total Assets</td>
                <td class="text-end">{{ number_format($totalAssets,2) }}</td>
            </tr>
        </table>
    </div>

    <!-- RIGHT SIDE -->
    <div class="col-md-6">

        <h5 class="fw-bold">Liabilities</h5>
        <table class="table table-sm">
            @foreach($liabilityDetails as $liability)
            <tr>
                <td>{{ $liability['name'] }}</td>
                <td class="text-end">{{ number_format($liability['balance'],2) }}</td>
            </tr>
            @endforeach
            <tr class="fw-bold border-top">
                <td>Total Liabilities</td>
                <td class="text-end">{{ number_format($totalLiabilities,2) }}</td>
            </tr>
        </table>

        <h5 class="fw-bold mt-4">Equity</h5>
        <table class="table table-sm">
            @foreach($equityDetails as $equity)
            <tr>
                <td>{{ $equity['name'] }}</td>
                <td class="text-end">{{ number_format($equity['balance'],2) }}</td>
            </tr>
            @endforeach
            <tr class="fw-bold border-top">
                <td>Total Equity</td>
                <td class="text-end">{{ number_format($totalEquity,2) }}</td>
            </tr>
        </table>

        <table class="table table-bordered mt-3">
            <tr class="fw-bold bg-light">
                <td>Total Liabilities + Equity</td>
                <td class="text-end">
                    {{ number_format($totalLiabilities + $totalEquity,2) }}
                </td>
            </tr>
        </table>

    </div>

</div>

</div>
</div>
</div>
</section>

@endsection
