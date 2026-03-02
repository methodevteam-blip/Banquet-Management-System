@extends('layouts.app')

@section('title', 'Occasions')

@section('content')

<div class="pagetitle">
    <h1>Occasions</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Occasions</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Occasion List</h5>

            <!-- Add New Occasion Button -->
            <div class="text-end mb-3">
                <button class="btn btn-primary" onclick="openAddModal()">Add Occasion</button>
            </div>
 <div class="table-responsive">
            <!-- Occasions Table -->
            <table class="table table-striped table-hover align-middle" id="occasionsTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Occasion Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($occasions as $occasion)
                        <tr id="occasion-row-{{ $occasion->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $occasion->name }}</td>
                            <td>
                                <span class="badge {{ $occasion->status ? 'bg-success' : 'bg-danger' }}"
                                      id="occasion-status-{{ $occasion->id }}">
                                    {{ $occasion->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-occasion-btn"
                                    data-id="{{ $occasion->id }}"
                                    data-name="{{ $occasion->name }}">
                                    Edit
                                </button>

                                <a href="javascript:void(0)"
                                   class="btn btn-sm btn-secondary toggle-status-btn"
                                   data-id="{{ $occasion->id }}">
                                    Toggle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No occasions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
</div>
        </div>
    </div>
</section>

<!-- Add/Edit Occasion Modal -->
<div class="modal fade" id="occasionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="occasionForm">
            @csrf
            <input type="hidden" id="occasion_id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Occasion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Occasion Name</label>
                    <input type="text" id="occasion_name" class="form-control"
                           placeholder="Enter occasion name" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Occasion</button>
                </div>
            </div>
        </form>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function () {
    $('#occasionsTable').DataTable({
        "paging": true,  // pagination
            "searching": true,  // search
            "ordering": true,  // sorting
    });
});
</script>

<script>
$(document).ready(function () {

    // ===== Toggle Status =====
    $(document).on('click', '.toggle-status-btn', function () {
        let id = $(this).data('id');

    $.get(`/admin/occasions/status/${id}`, function (response) {
    let badge = $('#occasion-status-' + id);

    if (response.status_value) {   // <- yaha response.status_value use karo
        badge.removeClass('bg-danger').addClass('bg-success').text('Active');
    } else {
        badge.removeClass('bg-success').addClass('bg-danger').text('Inactive');
    }

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: response.message,
        showConfirmButton: false,
        timer: 2000
    });
});

    });

    // ===== Open Add Modal =====
    window.openAddModal = function () {
        $('#occasion_id').val('');
        $('#occasion_name').val('');
        $('#occasionModal .modal-title').text('Add Occasion');
        new bootstrap.Modal(document.getElementById('occasionModal')).show();
    };

    // ===== Open Edit Modal =====
    $(document).on('click', '.edit-occasion-btn', function () {
        $('#occasion_id').val($(this).data('id'));
        $('#occasion_name').val($(this).data('name'));
        $('#occasionModal .modal-title').text('Edit Occasion');
        new bootstrap.Modal(document.getElementById('occasionModal')).show();
    });

    // ===== Add / Update =====
    $('#occasionForm').submit(function (e) {
        e.preventDefault();

        let id = $('#occasion_id').val();
        let url = id ? `/admin/occasions/${id}` : `/admin/occasions`;
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
            data: {
                _token: '{{ csrf_token() }}',
                name: $('#occasion_name').val()
            },
            success: function (response) {

                let row = `
<tr id="occasion-row-${response.data.id}">
<td>${id ? $('#occasion-row-' + id + ' td:first').text() : ($('#occasionsTable tbody tr').length + 1)}</td>
<td>${response.data.name}</td>
<td>
<span class="badge ${response.data.status ? 'bg-success' : 'bg-danger'}"
id="occasion-status-${response.data.id}">
${response.data.status ? 'Active' : 'Inactive'}
</span>
</td>
<td>
<button class="btn btn-sm btn-warning edit-occasion-btn"
data-id="${response.data.id}"
data-name="${response.data.name}">Edit</button>
<a href="javascript:void(0)" class="btn btn-sm btn-secondary toggle-status-btn"
data-id="${response.data.id}">Toggle</a>
</td>
</tr>`;

                id ? $('#occasion-row-' + id).replaceWith(row)
                   : $('#occasionsTable tbody').append(row);

                bootstrap.Modal.getInstance(document.getElementById('occasionModal')).hide();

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
