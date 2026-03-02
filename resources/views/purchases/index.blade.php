@extends('layouts.app')

@section('title', 'Purchases')

@section('content')

<div class="pagetitle">
    <h1>Purchases</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Purchases</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
             
            <h5 class="card-title">Purchases List</h5>

            <!-- Add New Purchase Button -->
            <div class="text-end mb-3">
                <a href="{{ route('admin.purchases.create') }}" class="btn btn-primary" style="opacity: 0.85;">Add New</a>
            </div>

            <!-- Purchase Table -->
            <table class="table table-striped table-hover align-middle" id="purchasesTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Supplier</th>
                        <th>Purchase Date</th>
                        <th>Reference ID</th>
                        <th>Total Amount</th>
                        <th>Received Amount</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchases as $purchase)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $purchase->supplier->name }}</td>
                        <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}</td>
                        <td>{{ $purchase->ref_id ?? 'N/A' }}</td>
                        <td>{{ number_format($purchase->total_amount,2) }}</td>
                        <td>{{ number_format($purchase->received_amount,2) }}</td>
                        <td>{{ number_format($purchase->total_amount - $purchase->received_amount,2) }}</td>
                        <td>
                            @if($purchase->status)
                                <span class="badge bg-success">Paid</span>
                            @else
                                <a href="{{ route('admin.purchase_payments.create',['id'=>$purchase->id]) }}" ><span class="badge bg-danger">Due</span></a>
                            @endif
                        </td>
                        <td>
                            <!-- Edit & Delete Buttons -->
                            <div class="dropdown">
                                <button class="btn btn-secondary btn-sm dropdown-toggle p-1" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-sm p-1" aria-labelledby="actionsDropdown">
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.purchases.invoice', $purchase->id) }}">Invoice</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-1" href="{{ route('admin.purchases.edit', $purchase->id) }}">Edit</a>
                                    </li>
                                    
                                    <li>
                                       <a class="dropdown-item py-1" href="javascript:void(0)" onclick="loadReceiptData({{ $purchase->id }})">
                                        Payment Receipt
                                        </a>
                                    </li>
                                    <li>
                                        <form id="deletePurchaseForm-{{ $purchase->id }}" action="{{ route('admin.purchases.destroy', $purchase->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="dropdown-item text-danger py-1 delete-purchase-button" data-id="{{ $purchase->id }}">Delete</button>
                                        </form>
                                    </li>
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

<!-- Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Use modal-lg for a larger modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="receiptModalLabel">Payment Receipt Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="receipt-modal-body">
                <!-- Table content will be populated here via AJAX -->
            </div>
        </div>
    </div>
</div>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
@if(session('success'))
<script>
Swal.fire({
    toast:true,
    position:'top-end',
    icon:'success',
    title:'{{ session('success') }}',
    showConfirmButton:false,
    timer:3000
});
</script>
@endif
@if(session('error'))
<script>
Swal.fire({
    toast: true,
    position: 'top-end',
    icon: 'error',
    title: '{{ session('error') }}',
    showConfirmButton: false,
    timer: 4000
});
</script>
@endif
<script>
function loadReceiptData(Id) {
    $.ajax({
        url: "{{ route('admin.purchase_payments.get-receipt', '') }}/" + Id,
        type: 'GET',
        success: function(data) {
        if (data.html) {
            $('#receipt-modal-body').html(data.html);
            $('#receiptModal').modal('show');
        }
    },
    error: function(xhr) {
        if (xhr.status == 404) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'No vouchers found for this purchase',
            });
        }
    }
    });
}
    $(document).ready(function() {
        $('#purchasesTable').DataTable({
            "paging": true,  // pagination
            "searching": true,  // search
            "ordering": true,  // sorting
        });
    });
    
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-purchase-button');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const purchaseId = this.getAttribute('data-id');
                const form = document.getElementById(`deletePurchaseForm-${purchaseId}`);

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
