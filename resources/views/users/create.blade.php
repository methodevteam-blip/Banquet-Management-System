@extends('layouts.app')
@section('title','Create User')

@section('content')

<div class="pagetitle">
    <h1>Create User</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.users.index') }}">Users</a>
            </li>
            <li class="breadcrumb-item active">Create</li>
        </ol>
    </nav>
</div>

<section class="section">
<div class="card">
<div class="card-body">

<h5 class="card-title">User Details</h5>

<form method="POST" action="{{ route('admin.users.store') }}">
@csrf

{{-- USER BASIC INFO --}}
<div class="row">

    <div class="col-md-4 mb-3">
        <label class="form-label">Name</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}"
               required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Phone</label>
        <input type="text"
               name="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone') }}">
        @error('phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Email</label>
        <input type="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}"
               required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Password</label>
        <input type="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror"
               required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Role</label>
        <select name="role_id"
                class="form-control @error('role_id') is-invalid @enderror"
                required>
            <option value="">Select Role</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}"
                    {{ old('role_id') == $role->id ? 'selected' : '' }}>
                    {{ $role->title }}
                </option>
            @endforeach
        </select>
        @error('role_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

<hr>

{{-- MODULE ACCESS --}}
<h5 class="card-title">Module Access</h5>

<div class="mb-3">
    <label class="fw-semibold">
        <input type="checkbox" id="selectAllPermissions">
        Select All Permissions
    </label>
</div>

<div class="row">

    @foreach($modules as $key => $label)

        @if($key !== 'event_bookings')

            <div class="col-md-3 mb-2">
                <label class="form-check-label">
                    <input type="checkbox"
                           class="form-check-input permission-checkbox"
                           name="permissions[]"
                           value="{{ $key }}"
                           {{ is_array(old('permissions')) && in_array($key, old('permissions')) ? 'checked' : '' }}>
                    {{ $label }}
                </label>
            </div>

        @else

            {{-- EVENT BOOKING --}}
            <div class="col-md-3 mb-2">
                <label class="form-check-label fw-bold">
                    <input type="checkbox"
                           id="eventBookingCheckbox"
                           class="form-check-input permission-checkbox"
                           name="permissions[]"
                           value="event_bookings"
                           {{ is_array(old('permissions')) && in_array('event_booking', old('permissions')) ? 'checked' : '' }}>
                    {{ $label }}
                </label>
            </div>

            {{-- SUB OPTIONS --}}
            <div id="eventSubPermissions"
                 class="col-md-12 ms-4 mt-2"
                 style="display:none;">

                <div class="row">

                    <div class="col-md-3 mb-2">
                        <label class="form-check-label">
                            <input type="checkbox"
                                   class="form-check-input permission-checkbox sub-permission"
                                   name="permissions[]"
                                   value="receipt_voucher"
                                   {{ is_array(old('permissions')) && in_array('receipt_voucher', old('permissions')) ? 'checked' : '' }}>
                            Receipt Voucher
                        </label>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label class="form-check-label">
                            <input type="checkbox"
                                   class="form-check-input permission-checkbox sub-permission"
                                   name="permissions[]"
                                   value="refund"
                                   {{ is_array(old('permissions')) && in_array('refund', old('permissions')) ? 'checked' : '' }}>
                            Refund
                        </label>
                    </div>

                </div>
            </div>

        @endif

    @endforeach

</div>

<div class="mt-4">
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary ms-2">
        Cancel
    </a>
</div>

</form>

</div>
</div>
</section>

{{-- SUCCESS TOAST --}}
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

{{-- SCRIPTS --}}
<script>
document.addEventListener("DOMContentLoaded", function () {

    const eventCheckbox = document.getElementById("eventBookingCheckbox");
    const subPermissions = document.getElementById("eventSubPermissions");
    const selectAll = document.getElementById("selectAllPermissions");

    function toggleSubPermissions() {
        if (!eventCheckbox) return;

        if (eventCheckbox.checked) {
            subPermissions.style.display = "block";
        } else {
            subPermissions.style.display = "none";
            subPermissions.querySelectorAll(".sub-permission").forEach(cb => {
                cb.checked = false;
            });
        }
    }

    toggleSubPermissions();

    if (eventCheckbox) {
        eventCheckbox.addEventListener("change", toggleSubPermissions);
    }

    selectAll.addEventListener("change", function () {
        document.querySelectorAll(".permission-checkbox").forEach(cb => {
            cb.checked = this.checked;
        });
        toggleSubPermissions();
    });

});
</script>

@endsection