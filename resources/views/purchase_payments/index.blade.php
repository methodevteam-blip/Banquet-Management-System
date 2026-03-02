@extends('layouts.app')

@section('title', 'Purchase Payment Vouchers')

@section('content')

<div class="pagetitle">
    <h1>Purchase Payment Vouchers</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Purchase Payment</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Purchase Payment Voucher List</h5>

            <!-- Add New Voucher Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.purchase_payments.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>

            <!-- Voucher Table -->
            <table class="table table-striped table-hover align-middle" id="purchasePaymentsTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Voucher No</th>
                        <th>Purchase ID</th>
                        <th>Supplier</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Received From</th>
                        <th>Method</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $payment->rv_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->purchase->purchase_date)->format('dmY') . $payment->purchase->id }}</td>
                        <td>{{ $payment->purchase->supplier->name ?? 'N/A' }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->date)->format('d/m/Y') }}</td>
                        <td>{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->received_from }}</td>
                        <td>{{ ucfirst($payment->method) }}</td>

                        <td>
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle p-1" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.purchase_payments.show', $payment->id) }}">Invoice</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.purchase_payments.edit', $payment->id) }}">Edit</a>
                                    </li>
                                    <!--<li>-->
                                    <!--    <form id="deletePaymentForm-{{ $payment->id }}" action="{{ route('admin.purchase_payments.destroy', $payment->id) }}" method="POST" style="display:inline;">-->
                                    <!--        @csrf-->
                                    <!--        @method('DELETE')-->
                                    <!--        <button type="button" class="dropdown-item text-danger py-1 delete-payment-button" data-id="{{ $payment->id }}">Delete</button>-->
                                    <!--    </form>-->
                                    <!--</li>-->
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</section>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#purchasePaymentsTable').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-payment-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const paymentId = this.getAttribute('data-id');
                const form = document.getElementById(`deletePaymentForm-${paymentId}`);

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>

@endsection
