@extends('layouts.app')

@section('title', 'Products')

@section('content')

<div class="pagetitle">
    <h1>Products</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Products</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Product List</h5>

            <div class="text-end mb-3">
                <button class="btn btn-primary" onclick="openProductModal()">Add Product</button>
            </div>

            <table class="table table-bordered" id="productsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Stock</th>
                        <th>Avg Cost</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr id="product-row-{{ $product->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->current_stock ?? 0 }}</td>
                            <td>{{ number_format($product->cost_price ?? 0, 2) }}</td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-danger' }}"
                                      id="product-status-{{ $product->id }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-product-btn"
                                        data-id="{{ $product->id }}"
                                        data-name="{{ $product->name }}">
                                    Edit
                                </button>

                                <a href="javascript:void(0)"
                                   class="btn btn-sm btn-secondary toggle-product-btn"
                                   data-id="{{ $product->id }}">
                                    Toggle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No products found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="productForm">
            @csrf
            <input type="hidden" id="product_id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Product</h5>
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

<script>
$(document).ready(function() {

    const productModal = new bootstrap.Modal(document.getElementById('productModal'));

    // ================== TOGGLE ==================
    $(document).on('click', '.toggle-product-btn', function() {

        let id = $(this).data('id');

        $.ajax({
            url: "{{ route('admin.products.status', ':id') }}".replace(':id', id),
            type: 'GET',
            success: function(response) {

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 2000
                });

                let badge = $('#product-status-' + id);

                if(response.is_active){
                    badge.removeClass('bg-danger').addClass('bg-success').text('Active');
                } else {
                    badge.removeClass('bg-success').addClass('bg-danger').text('Inactive');
                }
            }
        });

    });

    // ================== ADD ==================
    window.openProductModal = function(){
        $('#product_id').val('');
        $('#product_name').val('');
        $('#productModal .modal-title').text('Add Product');
        productModal.show();
    };

    // ================== EDIT ==================
    $(document).on('click', '.edit-product-btn', function(){

        $('#product_id').val($(this).data('id'));
        $('#product_name').val($(this).data('name'));
        $('#productModal .modal-title').text('Edit Product');
        productModal.show();
    });

    // ================== SAVE ==================
    $('#productForm').submit(function(e){
        e.preventDefault();

        let id = $('#product_id').val();
        let url = id ? `/admin/products/${id}` : `/admin/products`;
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: {
                _token: '{{ csrf_token() }}',
                name: $('#product_name').val()
            },
            success: function(response){

                productModal.hide();

                let rowNumber = id
                    ? $('#product-row-'+id+' td:first').text()
                    : ($('#productsTable tbody tr').length + 1);

                let rowHtml = `
<tr id="product-row-${response.data.id}">
<td>${rowNumber}</td>
<td>${response.data.name}</td>
<td>${response.data.current_stock ?? 0}</td>
<td>${parseFloat(response.data.cost_price ?? 0).toFixed(2)}</td>
<td>
<span class="badge ${response.data.is_active ? 'bg-success' : 'bg-danger'}"
id="product-status-${response.data.id}">
${response.data.is_active ? 'Active' : 'Inactive'}
</span>
</td>
<td>
<button class="btn btn-sm btn-warning edit-product-btn"
data-id="${response.data.id}"
data-name="${response.data.name}">
Edit
</button>
<a href="javascript:void(0)"
class="btn btn-sm btn-secondary toggle-product-btn"
data-id="${response.data.id}">
Toggle
</a>
</td>
</tr>`;

                if(id){
                    $('#product-row-'+id).replaceWith(rowHtml);
                } else {
                    $('#productsTable tbody').append(rowHtml);
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        });

    });

});
</script>

@endsection