@extends('layouts.app')

@section('title', 'Add Purchase')

@section('content')

<div class="pagetitle">
    <h1>Add Purchase</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Purchases</li>
            <li class="breadcrumb-item active">Add Purchase</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Purchase Form</h5>
                     @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('admin.purchases.store') }}">
                        @csrf
                        <div class="row">
                            <!-- Purchase Date -->
                            <div class="col-md-4">
                                <label for="purchase_date" class="form-label">Purchase Date</label>
                                <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" name="purchase_date" id="purchase_date" value="{{ old('purchase_date') }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Ref ID -->
                            <div class="col-md-4">
                                <label for="ref_id" class="form-label">Reference ID</label>
                                <input type="text" class="form-control @error('ref_id') is-invalid @enderror" name="ref_id" id="ref_id" value="{{ old('ref_id') }}" placeholder="Enter Reference ID">
                                @error('ref_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Supplier -->
                            <div class="col-md-4">
                                <label for="supplier_id" class="form-label">Supplier</label>
                                <select class="form-control @error('supplier_id') is-invalid @enderror" name="supplier_id" id="supplier_id">
                                    <option value="">Select Supplier</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="col-md-12 position-relative">
                                <label class="form-label">Search Product</label>
                            
                                <div class="input-group">
                                    <input type="text" id="productSearch"
                                           class="form-control"
                                           placeholder="Type product name...">
                            
                                    <button type="button"
                                            class="btn btn-success"
                                            id="openProductModalBtn"
                                            title="Add New Product">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            
                                <div id="productResults"
                                     class="list-group position-absolute w-100"
                                     style="z-index:1000;"></div>
                            </div>
                        </div>
                        <hr>
                        
                        <div id="itemsContainer"></div>

                        
                        <hr>
                        
                        <div class="row mt-3">
                            <!-- Status -->
                            <div class="col-md-4">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control @error('status') is-invalid @enderror" name="status" id="status" disabled>
                                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Paid</option>
                                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Due</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <input type="hidden" name="status" id="status_hidden">
                            
                            <!-- Payment Method -->
                            <div class="col-md-4">
                                    <label for="method" class="form-label">Payment Method</label>
                                    <select id="method" name="method" class="form-select" required>
                                        @foreach($paymentAccounts as $acc)
                                            <option value="{{ $acc->name }}"
                                                    data-acc_id="{{ $acc->id }}"
                                                    {{ old('account_id', $purchasePayment->account_id ?? '') == $acc->id ? 'selected' : '' }}>
                                                {{ $acc->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('account_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            
                            <!-- Grand Total -->
                            <div class="col-md-4">
                                <label for="grand_total" class="form-label fw-bold">Grand Total (PKR)</label>
                                <input type="number" name="total_amount" id="grand_total" class="form-control" readonly>
                            </div>
                        </div>
                        
                        <div class="row  mt-2">
                            <div class="col-md-8">
                                <label for="note" class="form-label">Note</label>
                                <textarea name="note" id="note" class="form-control" rows="4"></textarea>
                            </div>
                            
                            <div class="row col-md-4">
                                <div class="col-md-12">
                                    <label for="received_amount" class="form-label fw-bold">Received Amount (PKR)</label>
                                    <input type="number" name="received_amount" id="received_amount" class="form-control" min="0" value="0">
                                </div>
                            
                                <div class="col-md-12">
                                    <label for="balance" class="form-label fw-bold">Balance (PKR)</label>
                                    <input type="number" id="balance" class="form-control" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary">Create Purchase</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="productForm">
            @csrf
            <input type="hidden" id="product_id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Product Name</label>
                    <input type="text" id="product_name" class="form-control" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Product</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function(){

    const productModal = new bootstrap.Modal(document.getElementById('productModal'));

    // OPEN MODAL
    document.getElementById('openProductModalBtn').addEventListener('click', function(){
        document.getElementById('product_id').value = '';
        document.getElementById('product_name').value = '';
        productModal.show();
    });

    // SAVE PRODUCT
    document.getElementById('productForm').addEventListener('submit', function(e){
        e.preventDefault();

        let name = document.getElementById('product_name').value.trim();

        if(name === ''){
            alert('Product name required');
            return;
        }

        fetch("{{ route('admin.products.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ name: name })
        })
        .then(res => res.json())
        .then(response => {

            productModal.hide();

            // Add new product to JS product array
            products.push(response.data);

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Product Added Successfully',
                showConfirmButton: false,
                timer: 2000
            });

        })
        .catch(error => {
            alert("Something went wrong");
        });

    });

});
</script>
<script>
    const products = @json($products);

document.getElementById('productSearch').addEventListener('input', function() {

    const keyword = this.value.toLowerCase();
    const resultsBox = document.getElementById('productResults');
    resultsBox.innerHTML = '';

    if(keyword.length < 1) return;

    const filtered = products.filter(p =>
        p.name.toLowerCase().includes(keyword)
    );

    filtered.forEach(product => {

        const item = document.createElement('a');
        item.href = "#";
        item.className = "list-group-item list-group-item-action";
        item.innerText = product.name;

        item.addEventListener('click', function(e){
            e.preventDefault();
            addProductRow(product);
            resultsBox.innerHTML = '';
            document.getElementById('productSearch').value = '';
        });

        resultsBox.appendChild(item);
    });
});

function addProductRow(product){

    const container = document.getElementById('itemsContainer');

    const row = document.createElement('div');
    row.className = "row mb-3 itemRow";

    row.innerHTML = `
        <input type="hidden" name="product_id[]" value="${product.id}">
        <input type="hidden" name="item_name[]" value="${product.name}">
        
        <div class="col-lg-4">
            <label class="form-label">Product</label>
            <input type="text" class="form-control" value="${product.name}" readonly>
        </div>

        <div class="col-lg-2">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity[]" class="form-control quantity" required>
        </div>

        <div class="col-lg-2">
            <label class="form-label">Price</label>
            <input type="number" name="price[]" class="form-control price" required>
        </div>

        <div class="col-lg-2">
            <label class="form-label">Total</label>
            <input type="number" name="total[]" class="form-control total" readonly>
        </div>

        <div class="col-lg-2 d-flex align-items-end">
            <button type="button" class="btn btn-danger removeItemBtn">Remove</button>
        </div>
    `;

    container.appendChild(row);
}

document.getElementById('itemsContainer').addEventListener('input', function(e){

    if(e.target.classList.contains('quantity') || e.target.classList.contains('price')){

        const row = e.target.closest('.itemRow');
        const qty = parseFloat(row.querySelector('.quantity').value) || 0;
        const price = parseFloat(row.querySelector('.price').value) || 0;

        const total = qty * price;
        row.querySelector('.total').value = total.toFixed(2);

        calculateGrandTotal();
    }
});

document.getElementById('itemsContainer').addEventListener('click', function(e){

    if(e.target.classList.contains('removeItemBtn')){
        e.target.closest('.itemRow').remove();
        calculateGrandTotal();
    }
});

document.getElementById('received_amount').addEventListener('input', function () {
        calculateBalance();
    });

        function calculateItemTotal(row) {
            const quantity = row.querySelector('input[name="quantity[]"]').value || 0;
            const price = row.querySelector('input[name="price[]"]').value || 0;
            const totalField = row.querySelector('input[name="total[]"]');
            const total = parseFloat(quantity) * parseFloat(price);
            totalField.value = isNaN(total) ? 0 : total.toFixed(2);
        }
        
        function calculateGrandTotal() {
            const totalFields = document.querySelectorAll('input[name="total[]"]');
            let grandTotal = 0;
            totalFields.forEach(field => {
                const val = parseFloat(field.value);
                if (!isNaN(val)) {
                    grandTotal += val;
                }
            });
            document.getElementById('grand_total').value = grandTotal.toFixed(2);
            calculateBalance(); // Call balance + status update here
        }
            
            function calculateBalance() {
            
                const grandTotal = parseFloat(document.getElementById('grand_total').value) || 0;
                let receivedAmount = parseFloat(document.getElementById('received_amount').value) || 0;
            
                // Prevent received > grand total
                if (receivedAmount > grandTotal) {
                    receivedAmount = grandTotal;
                    document.getElementById('received_amount').value = grandTotal.toFixed(2);
                }
            
                const balance = grandTotal - receivedAmount;
            
                document.getElementById('balance').value = balance.toFixed(2);
            
                // Auto-set status
                let statusValue = "0"; // Default: Due
            
                if (balance <= 0 && grandTotal !== 0) {
                    statusValue = "1"; // Paid
                }
            
                document.getElementById('status').value = statusValue;
                document.getElementById('status_hidden').value = statusValue;
            }
</script>

@endsection
