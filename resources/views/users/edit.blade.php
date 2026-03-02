@extends('layouts.app')
@section('title','Edit User')

@section('content')

<div class="pagetitle">
    <h1>Edit User</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.users.index') }}">Users</a>
            </li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<section class="section">
<div class="card shadow-sm border-0">
<div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="card-title mb-0">User Information</h5>

    @if($user->is_super_admin)
        <span class="badge bg-danger px-3 py-2">
            SUPER ADMIN (Protected)
        </span>
    @endif
</div>

<form method="POST" action="{{ route('admin.users.update', $user->id) }}">
@csrf
@method('PUT')

<div class="row g-3">

    <div class="col-md-4">
        <label class="form-label fw-semibold">Full Name</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $user->name) }}"
               required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Phone</label>
        <input type="text"
               name="phone"
               class="form-control"
               value="{{ old('phone', $user->phone) }}">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Email Address</label>
        <input type="email"
               name="email"
               class="form-control"
               value="{{ old('email', $user->email) }}"
               required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Password</label>
        <input type="password"
               name="password"
               class="form-control"
               placeholder="Leave blank to keep current password">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Role</label>

        @if($user->is_super_admin)
            <input type="text"
                   class="form-control bg-light"
                   value="Super Admin"
                   disabled>
            <input type="hidden" name="role_id" value="{{ $user->role_id }}">
        @else
            <select name="role_id" class="form-select" required>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}"
                        {{ $user->role_id == $role->id ? 'selected' : '' }}>
                        {{ $role->title }}
                    </option>
                @endforeach
            </select>
        @endif
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold d-block">Status</label>

        @if($user->is_super_admin)
            <input type="hidden" name="status" value="Active">
            <span class="text-success">Active (Super Admin)</span>
        @else
            <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       name="status"
                       value="Active"
                       {{ $user->status == 'Active' ? 'checked' : '' }}>
                <label class="form-check-label text-success">Active</label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       name="status"
                       value="Inactive"
                       {{ $user->status == 'Inactive' ? 'checked' : '' }}>
                <label class="form-check-label text-danger">Inactive</label>
            </div>
        @endif
    </div>

</div>

{{-- PERMISSIONS --}}
@if(!$user->is_super_admin)

<hr class="my-4">
<h5>Module Permissions</h5>

<div class="mb-3">
    <label>
        <input type="checkbox" id="selectAllPermissions">
        Select All Permissions
    </label>
</div>

<div class="row">

@foreach($modules as $key => $label)

    @if($key !== 'event_bookings')

        <div class="col-md-3 mb-2">
            <div class="form-check">
                <input type="checkbox"
                       class="form-check-input permission-checkbox"
                       name="permissions[]"
                       value="{{ $key }}"
                       {{ in_array($key, $userPermissions) ? 'checked' : '' }}>
                <label class="form-check-label">
                    {{ $label }}
                </label>
            </div>
        </div>

    @else

        {{-- EVENT BOOKINGS --}}
        <div class="col-md-3 mb-2">
            <div class="form-check">
                <input type="checkbox"
                       id="eventBookingCheckbox"
                       class="form-check-input permission-checkbox"
                       name="permissions[]"
                       value="event_bookings"
                       {{ in_array('event_bookings', $userPermissions) ? 'checked' : '' }}>
                <label class="form-check-label">
                    {{ $label }}
                </label>
            </div>
        </div>

        {{-- SUB PERMISSIONS --}}
        <div id="eventSubPermissions"
             class="col-md-12 ms-4 mt-2"
             style="display:none;">

            <div class="row">

                <div class="col-md-3 mb-2">
                    <div class="form-check">
                        <input type="checkbox"
                               class="form-check-input permission-checkbox sub-permission"
                               name="permissions[]"
                               value="receipt_voucher"
                               {{ in_array('receipt_voucher', $userPermissions) ? 'checked' : '' }}>
                        <label class="form-check-label">
                            Receipt Voucher
                        </label>
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <div class="form-check">
                        <input type="checkbox"
                               class="form-check-input permission-checkbox sub-permission"
                               name="permissions[]"
                               value="refund"
                               {{ in_array('refund', $userPermissions) ? 'checked' : '' }}>
                        <label class="form-check-label">
                            Refund
                        </label>
                    </div>
                </div>

            </div>
        </div>

    @endif

@endforeach

</div>

@endif

<div class="mt-4 d-flex justify-content-end">
    <a href="{{ route('admin.users.index') }}"
       class="btn btn-secondary me-2">
        Cancel
    </a>
    <button type="submit" class="btn btn-primary px-4">
        Update User
    </button>
</div>

</form>
</div>
</div>
</section>

{{-- JAVASCRIPT --}}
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

    eventCheckbox?.addEventListener("change", toggleSubPermissions);

    selectAll?.addEventListener("change", function () {
        document.querySelectorAll(".permission-checkbox").forEach(cb => {
            cb.checked = this.checked;
        });
        toggleSubPermissions();
    });

});
</script>

@endsection