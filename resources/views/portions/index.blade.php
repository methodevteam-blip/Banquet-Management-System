@extends('layouts.app')

@section('title', 'Portions')

@section('content')

<div class="pagetitle">
    <h1>Portions</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Portions</li>
            <li class="breadcrumb-item active">Index</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Portion List</h5>

            <!-- Add New Portion Button -->
            <div class="text-end mb-3">
                <button class="btn btn-primary" onclick="openAddModal()">Add Portion</button>
            </div>

            <!-- Portions Table -->
            <table class="table table-bordered" id="portionsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Portion</th>
                        <th>Guest Limit</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($portions as $portion)
                        <tr id="portion-row-{{ $portion->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $portion->name }}</td>
                             <td>{{ $portion->guest_limit }}</td>
                            <td>
                                <span class="badge {{ $portion->is_active ? 'bg-success' : 'bg-danger' }}" id="portion-status-{{ $portion->id }}">
                                    {{ $portion->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>
                              
                                
                                <button class="btn btn-sm btn-warning edit-portion-btn"
                                    data-id="{{ $portion->id }}"
                                    data-name="{{ $portion->name }}"
                                    data-guest-limit="{{ $portion->guest_limit }}">
                                Edit
                            </button>


                                <a href="javascript:void(0)"
                                   class="btn btn-sm btn-secondary toggle-status-btn"
                                   data-id="{{ $portion->id }}">
                                    Toggle
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No portions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</section>

<!-- Add/Edit Portion Modal -->
<div class="modal fade" id="portionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="portionForm">
            @csrf
            <input type="hidden" id="portion_id">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Portion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <label for="portion_name" class="form-label">Portion Name</label>
                    <input type="text" id="portion_name" class="form-control"
                           placeholder="Enter portion (A, B, C, D)" required>
                     <label for="guest_limit" class="form-label">Guest Limit</label>
                    <input type="number" id="guest_limit" class="form-control"
                           placeholder="No of Guest" required>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Portion</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).ready(function() {

    // ======= Toggle Status =======
    $(document).on('click', '.toggle-status-btn', function() {
        let id = $(this).data('id');

        $.ajax({
            url: "{{ route('admin.portions.status', ':id') }}".replace(':id', id),
            type: 'GET',
            data: { _token: '{{ csrf_token() }}' },
            success: function(response) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });

                let badge = $('#portion-status-' + id);
                if(response.is_active){
                    badge.removeClass('bg-danger').addClass('bg-success');
                    badge.text('Active');
                } else {
                    badge.removeClass('bg-success').addClass('bg-danger');
                    badge.text('Inactive');
                }
            },
            error: function() {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: 'Something went wrong!',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
            }
        });
    });


    // ======= Open Add Portion Modal =======
    window.openAddModal = function() {
        $('#portion_id').val('');
        $('#portion_name').val('');
        $('#guest_limit').val('');
        $('#portionModal .modal-title').text('Add Portion');
        new bootstrap.Modal(document.getElementById('portionModal')).show();
    }

    // ======= Open Edit Portion Modal =======
    $(document).on('click', '.edit-portion-btn', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        let guestLimit = $(this).data('guest-limit');
        

        $('#portion_id').val(id);
        $('#portion_name').val(name);
        $('#guest_limit').val(guestLimit);
        $('#portionModal .modal-title').text('Edit Portion');
        new bootstrap.Modal(document.getElementById('portionModal')).show();
    });

    // ======= Add/Edit Portion Form Submit via AJAX =======
    $('#portionForm').submit(function(e) {
        e.preventDefault();

        let id     = $('#portion_id').val();
        let url    = id ? `/admin/portions/${id}` : `/admin/portions`;
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            type: method,
        data: {
                _token: '{{ csrf_token() }}',
                name: $('#portion_name').val(),
                guest_limit: $('#guest_limit').val()
            },

            success: function(response) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: response.message,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });

                // modal close
                bootstrap.Modal.getInstance(document.getElementById('portionModal')).hide();

                // ======= Live Table Update =======
                let rowHtml = `
<tr id="portion-row-${response.data.id}">
    <td>${id ? $('#portion-row-' + id + ' td:first').text() : ($('#portionsTable tbody tr').length + 1)}</td>
    <td>${response.data.name}</td>
    <td>${response.data.guest_limit}</td>
    <td>
        <span class="badge ${response.data.is_active ? 'bg-success' : 'bg-danger'}" id="portion-status-${response.data.id}">
            ${response.data.is_active ? 'Active' : 'Inactive'}
        </span>
    </td>
    <td>
       <button class="btn btn-sm btn-warning edit-portion-btn"
        data-id="${response.data.id}"
        data-name="${response.data.name}"
        data-guest-limit="${response.data.guest_limit}">
    Edit
</button>

        <a href="javascript:void(0)"
           class="btn btn-sm btn-secondary toggle-status-btn"
           data-id="${response.data.id}">
            Toggle
        </a>
    </td>
</tr>
`;


                if(id){
                    // update existing row
                    $('#portion-row-' + id).replaceWith(rowHtml);
                } else {
                    // add new row
                    $('#portionsTable tbody').append(rowHtml);
                }
            },
            error: function(xhr) {
                let msg = 'Something went wrong';
            
                if(xhr.status === 422){
                    // Check if validation errors exist
                    if(xhr.responseJSON.errors && xhr.responseJSON.errors.name){
                        msg = xhr.responseJSON.errors.name[0];
                    }
                    // Otherwise check for custom message (future booking)
                    else if(xhr.responseJSON.message){
                        msg = xhr.responseJSON.message;
                    }
                }
            
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    title: msg,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            }
        });
    });

});
</script>

@endsection
