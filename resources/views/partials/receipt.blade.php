@if(isset($booking) || isset($purchase))
@php
    $model = $booking ?? $purchase;
    $isBooking = isset($booking);
    $addPaymentRoute = $isBooking
        ? route('admin.receipt_vouchers.create',['id'=>$model->id])
        : route('admin.purchase_payments.create',['id'=>$model->id]);

    $totalAmount = $isBooking ? $model->grand_total : $model->total_amount;
    $paidAmount = $isBooking ? $model->advance_paid : $model->received_amount;
    $dueAmount = $totalAmount - $paidAmount;
@endphp
@endif

<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:25px;
    padding:18px 22px;
    background:#f9fbfd;
    border:1px solid #e0e6ed;
    border-radius:10px;
    box-shadow:0 3px 8px rgba(0,0,0,0.08);
">

    {{-- Left: Booking / Purchase Info --}}
    <div>
        <h5 style="margin:0; font-weight:400; color:#2c3e50;">
            {{ $isBooking ? 'Booking No:' : 'Purchase No:' }}
            <span style="color:#3498db;">
                {{ $isBooking ? $model->booking_no : $model->id }}
            </span>
        </h5>
    </div>

    {{-- Right: Add Payment --}}
    <div>
        <a href="{{ $addPaymentRoute }}"
           class="btn {{ $dueAmount > 0 ? 'btn-primary' : 'btn-secondary disabled' }}"
           style="
                padding:10px 22px;
                font-size:15px;
                font-weight:600;
                border-radius:6px;
                box-shadow:0 2px 6px rgba(0,0,0,0.15);
           ">
            <i class="bi bi-plus-circle"></i>
            Add Payment
        </a>
    </div>

</div>


<div style="display: flex; justify-content: space-between; margin-top: 20px; padding: 10px; background-color: #f7f7f7; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); gap: 15px;">
    <div style="flex: 1; text-align: center; padding: 10px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
        <h4>Total Amount</h4>
        <p style="font-size: 18px; font-weight: bold; color: #2c3e50;">{{ number_format(($totalAmount) ?? 0, 0) }}</p>
    </div>
    <div style="flex: 1; text-align: center; padding: 10px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
        <h4>Paid Amount</h4>
        <p style="font-size: 18px; font-weight: bold; color: #27ae60;">{{ number_format(($paidAmount) ?? 0, 0) }}</p>
    </div>
    <div style="flex: 1; text-align: center; padding: 10px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
        <h4>Due Amount</h4>
        <p style="font-size: 18px; font-weight: bold; color: #e74c3c;">{{ number_format(($dueAmount) ?? 0, 0) }}</p>
    </div>
</div>

<table class="table table-bordered" style="width: 100%; border-collapse: collapse; margin-top: 30px;">
    <thead class="table-primary">
        <tr style="background-color: #f2f2f2; text-align: left;">
            <th style="padding: 15px; border: 1px solid #ddd; font-weight: bold; font-size: 14px; text-align: center;">Rv No</th>
            <th style="padding: 15px; border: 1px solid #ddd; font-weight: bold; font-size: 14px; text-align: center;">Received From</th>
            <th style="padding: 15px; border: 1px solid #ddd; font-weight: bold; font-size: 14px; text-align: center;">Date</th>
            <th style="padding: 15px; border: 1px solid #ddd; font-weight: bold; font-size: 14px; text-align: center;">Received Amount</th>
            <th style="padding: 15px; border: 1px solid #ddd; font-weight: bold; font-size: 14px; text-align: center;">Method</th>
            <th style="padding: 15px; border: 1px solid #ddd; font-weight: bold; font-size: 14px; text-align: center;">Invoice</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($vouchers as $voucher)
            <tr style="text-align: left;">
                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">{{ $voucher->rv_number }}</td>
                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">{{ $voucher->received_from }}</td>
                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">{{ \Carbon\Carbon::parse($voucher->date)->format('d/m/Y') }}</td>
                <td style="padding: 12px; border: 1px solid #ddd; text-align: right;">{{ number_format($voucher->amount, 0) }}</td>
                <td style="padding: 12px; border: 1px solid #ddd; text-align: right;">{{ ucfirst($voucher->method) }}</td>
                <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                    <a class="btn btn-secondary btn-sm" href="{{ $isBooking ? route('admin.receipt_vouchers.show', $voucher->id) : route('admin.purchase_payments.show', $voucher->id) }}" target="_blank" style="text-decoration: none; padding: 5px 15px; font-size: 14px;">
                        <i class="bi bi-receipt"></i> Receipt
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
