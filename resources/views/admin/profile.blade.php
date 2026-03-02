@extends('layouts.app')

@section('title', 'Profile Settings')

@section('content')

<div class="pagetitle">
    <h1>Profile Settings</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Home</a>
            </li>
            <li class="breadcrumb-item active">Profile Settings</li>
        </ol>
    </nav>
</div>

<section class="section">

    {{-- USER SUMMARY CARD --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1 fw-bold mt-2">{{ auth()->user()->name }}</h5>
                <div class="text-muted small">
                    {{ auth()->user()->email }} |
                    {{ auth()->user()->phone ?? 'No phone added' }}
                </div>
            </div>
            <div>
                <span class="badge bg-primary px-3 py-2">
                    {{ auth()->user()->role->title ?? 'User' }}
                </span>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-6">

            {{-- Change Password --}}
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3 mt-2">
                        <i class="bi bi-lock me-2 text-primary"></i>
                        Change Password
                    </h5>

                    <form action="{{ route('admin.updatePassword') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label">Old Password</label>
                            <input type="password"
                                   class="form-control @error('old_password') is-invalid @enderror"
                                   name="old_password" required>
                            @error('old_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password"
                                   class="form-control @error('new_password') is-invalid @enderror"
                                   name="new_password" required>
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password"
                                   class="form-control"
                                   name="new_password_confirmation" required>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-6">

            {{-- Change Name --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3 mt-2">
                        <i class="bi bi-person me-2 text-info"></i>
                        Update Name
                    </h5>

                    <form action="{{ route('admin.updateName') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name') ?? auth()->user()->name }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-info text-white px-4">
                                Update Name
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Change Phone --}}
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3 mt-2">
                        <i class="bi bi-telephone me-2 text-secondary"></i>
                        Update Phone
                    </h5>

                    <form action="{{ route('admin.updatePhone') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   name="phone"
                                   value="{{ old('phone') ?? auth()->user()->phone }}"
                                   required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-secondary px-4">
                                Update Phone
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

    </div>

</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if ($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true
    });

    @foreach ($errors->all() as $error)
        Toast.fire({
            icon: 'error',
            title: "{{ $error }}"
        });
    @endforeach

});
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    @if(session('success'))
        Toast.fire({
            icon: 'success',
            title: "{{ session('success') }}"
        });
    @endif

    @if(session('error'))
        Toast.fire({
            icon: 'error',
            title: "{{ session('error') }}"
        });
    @endif

});
</script>

@endsection
