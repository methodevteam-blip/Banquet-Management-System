@extends('layouts.app')
@section('title', 'Service Card')

@section('content')

<div class="pagetitle">
    <h1>Service Card</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Service Card</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
  <div class="card">
    <div class="card-body">
        <h5 class="card-title">Service Items</h5>
        <div class="text-end mb-3">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#serviceModal" id="btnAdd">
              Add Service Item
            </button>
        </div>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="serviceCard">
           <thead class="table-primary">
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Type</th>
              <th>Price</th>
              <th>Active</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($items as $i => $item)
              <tr>
                <td>{{ $i+1 }}</td>
                <td>
                  <b>{{ $item->title }}</b>
                  @if($item->description)
                    <div class="text-muted small">{{ $item->description }}</div>
                  @endif
                </td>
                <td>{{ $item->pricing_type === 'per_head' ? 'Per Head' : 'Flat' }}</td>
                <td>Rs {{ number_format($item->price,2) }} 
                    @if($item->unit_label) / {{ $item->unit_label }} @elseif($item->pricing_type==='per_head') / per head @endif
                </td>
                <td>
                  {!! $item->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>' !!}
                </td>
                <td>
                  <button class="btn btn-sm btn-warning edit-product-btn" data-id="{{ $item->id }}">Edit</button>

                 <form id="deleteItemForm-{{ $item->id }}" action="{{ route('admin.service-card.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-sm btn-danger btnDeleteItem" data-id="{{ $item->id }}">
                        Delete
                    </button>
                </form>

                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted">No items found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

    </div>
  </div>
</section>

{{-- Modal --}}
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="serviceForm" method="POST">
        @csrf
        <input type="hidden" id="formMethod" value="POST">

        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Service Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3">

            <div class="col-md-8">
              <label class="form-label">Title</label>
              <input type="text" class="form-control" name="title" id="title" required>
            </div>

            <div class="col-md-4">
              <label class="form-label">Pricing Type</label>
              <select class="form-select" name="pricing_type" id="pricing_type" required>
                <option value="flat">Flat</option>
                <option value="per_head">Per Head</option>
              </select>
            </div>
            
            <div class="col-md-12">
              <label class="form-label d-block">Show By</label>
            
              <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       name="service_category"
                       id="cat_other"
                       value="other"
                       checked>
                <label class="form-check-label" for="cat_other">
                  Other Services
                </label>
              </div>
            
              <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       name="service_category"
                       id="cat_drink"
                       value="drink_water">
                <label class="form-check-label" for="cat_drink">
                  Drink & Water
                </label>
              </div>
            </div>

            <div class="col-md-12">
              <label class="form-label">Description (optional)</label>
              <textarea class="form-control" name="description" id="description" rows="2"></textarea>
            </div>

            <div class="col-md-4">
              <label class="form-label">Price (Rs)</label>
              <input type="number" step="0.01" min="0" class="form-control" name="price" id="price" required>
            </div>

            <div class="col-md-4">
              <label class="form-label">Unit Label (optional)</label>
              <input type="text" class="form-control" name="unit_label" id="unit_label" placeholder="per head / per hour / each">
            </div>

            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                <label class="form-check-label">Active</label>
              </div>
            </div>

            <div class="col-md-12">
              <div class="alert alert-info py-2 mb-0">
                <b>Preview:</b> <span id="previewText">Rs 0.00</span>
              </div>
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
          <button class="btn btn-primary" type="submit" id="btnSave">Save</button>
        </div>

      </form>
    </div>
  </div>
</div>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#serviceCard').DataTable({
            "paging": true,  // pagination
            "searching": true,  // search
            "ordering": true,  // sorting
            // "scrollX": true
        });
    });
</script>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteButtons = document.querySelectorAll('.btnDeleteItem');

    deleteButtons.forEach(button => {
        button.addEventListener('click', function () {
            const itemId = this.getAttribute('data-id');
            const form = document.getElementById(`deleteItemForm-${itemId}`);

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

document.addEventListener('DOMContentLoaded', function () {

  const form = document.getElementById('serviceForm');
  const modalTitle = document.getElementById('modalTitle');

  function updatePreview(){
      let price = parseFloat(document.getElementById('price').value || 0);
      let unit  = document.getElementById('unit_label').value.trim();
      let type  = document.getElementById('pricing_type').value;

      if(!unit && type === 'per_head') unit = 'per head';

      document.getElementById('previewText').innerText =
          'Rs ' + price.toFixed(2) + (unit ? ' / ' + unit : '');
  }

  ['price','unit_label','pricing_type'].forEach(id => {
      document.getElementById(id).addEventListener('input', updatePreview);
  });

  // Add
  document.getElementById('btnAdd').addEventListener('click', () => {
      modalTitle.innerText = 'Add Service Item';
      form.action = "{{ route('admin.service-card.store') }}";

      const put = form.querySelector('input[name="_method"]');
      if(put) put.remove();
        
      form.reset();
      document.getElementById('is_active').checked = true;
      document.getElementById('cat_other').checked = true;
      updatePreview();
  });

  // Edit
  document.querySelectorAll('.edit-product-btn').forEach(btn => {
      btn.addEventListener('click', async function(){
          const id = this.dataset.id;
          const res = await fetch(`{{ url('admin/service-card') }}/${id}/edit`);
          const json = await res.json();
          const item = json.data;

          modalTitle.innerText = 'Edit Service Item';
          form.action = `{{ url('admin/service-card') }}/${id}`;

          let put = form.querySelector('input[name="_method"]');
          if(!put){
              put = document.createElement('input');
              put.type = 'hidden';
              put.name = '_method';
              put.value = 'PUT';
              form.appendChild(put);
          }

          title.value = item.title;
          description.value = item.description;
          pricing_type.value = item.pricing_type;
          price.value = item.price;
          unit_label.value = item.unit_label ?? '';
          is_active.checked = item.is_active == 1;
          
        document.querySelectorAll('input[name="service_category"]').forEach(r => {
            r.checked = (r.value === item.service_category);
        });

          updatePreview();
          new bootstrap.Modal(document.getElementById('serviceModal')).show();
      });
  });

  updatePreview();

});
</script>

@endsection
