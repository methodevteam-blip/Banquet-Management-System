@php
use App\CPU\Helpers;
@endphp

@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    {{-- Date Range Filter (Improved UI) --}}
@if(Helpers::module_permission_check('dashboard'))
<div class="card shadow-sm mb-3">
    <div class="card-body py-3">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h6 class="mb-1 fw-bold">Dashboard Filters</h6>
                <div class="small text-muted">
                    Showing data:
                    <span class="badge bg-light text-dark border">
                        {{ isset($from) ? $from->format('d/m/Y') : '' }}
                    </span>
                    <span class="mx-1">to</span>
                    <span class="badge bg-light text-dark border">
                        {{ isset($to) ? $to->format('d/m/Y') : '' }}
                    </span>
                </div>
            </div>
            <div class="small text-muted">
                <i class="bi bi-info-circle"></i>
                Filter is based on <b>Booking Date</b>
            </div>
        </div>
            <div class="text-muted small mb-2">
                <i class="bi bi-info-circle me-1"></i>
                Date filter applies to all dashboard data <b>except Upcoming Events</b>.
            </div>
        <hr class="my-3">

        <form method="GET" class="row g-2 align-items-end">

            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold mb-1">
                    <i class="bi bi-calendar-event me-1"></i> From Date
                </label>
                <input type="date" name="from_date" class="form-control"
                       value="{{ request('from_date', $from->format('Y-m-d')) }}">
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold mb-1">
                    <i class="bi bi-calendar2-week me-1"></i> To Date
                </label>
                <input type="date" name="to_date" class="form-control"
                       value="{{ request('to_date', $to->format('Y-m-d')) }}">
            </div>

            <div class="col-12 col-md-4 d-flex gap-2">
                <button class="btn btn-primary w-100">
                    <i class="bi bi-funnel-fill me-1"></i> Filter
                </button>

                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </a>
            </div>

        </form>

    </div>
</div>
@endif
    <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">
                    
                    
@if(Helpers::module_permission_check('dashboard'))
<div class="col-xxl-3 col-md-6">
    <div class="card info-card sales-card">
        <div class="card-body">
            <h5 class="card-title">Total Booking</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $total_booking }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xxl-3 col-md-6">
    <div class="card info-card revenue-card">
        <div class="card-body">
            <h5 class="card-title">Online Booking</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $online_booking }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xxl-3 col-md-6">
    <div class="card info-card customers-card">
        <div class="card-body">
            <h5 class="card-title">Cancelled Booking</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-x-circle" style="color: red;"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $cancelBookings }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xxl-3 col-md-6">
    <div class="card info-card customers-card">
        <div class="card-body">
            <h5 class="card-title">Pending Shift Booking</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-hourglass"></i>
                </div>
                <div class="ps-3">
                    <h6>{{ $pendingBookings }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xxl-12 col-md-12">
            <div class="card info-card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="card-title mb-1">Total Booking Amount</h5>
                            <h6 class="text-primary fw-bold">Rs. {{ number_format($totalCharges, 0) }}</h6>
                        </div>
                        <div class="card-icon rounded-circle bg-light shadow d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-graph-up-arrow text-warning fs-4"></i>
                        </div>
                    </div>
        
                    <!-- Mini Sparkline Chart -->
                    <div id="totalSalesChart" style="height: 80px;"></div>
                </div>
            </div>
        </div>

<div class="col-xxl-6 col-md-6">
    <div class="card info-card revenue-card">
        <div class="card-body">
            <h5 class="card-title">Total Revenue in this Month</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-wallet2 text-success fs-2"></i>
                </div>
                <div class="ps-3">
                    <h6>Rs. {{ number_format($totalReceivedAmount,0) }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-xxl-6 col-md-6">
    <div class="card info-card customers-card">
        <div class="card-body">
            <h5 class="card-title">Due Amount in this Month</h5>
            <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                    <i class="bi bi-exclamation text-warning fs-2"></i>
                </div>
                <div class="ps-3">
                    <h6>Rs. {{ number_format($dueAmount, 0) }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<!--{{-- Cancel Booking Total --}}-->
<!--<div class="col-xxl-4 col-md-6">-->
<!--    <div class="card info-card customers-card">-->
<!--        <div class="card-body">-->
<!--            <h5 class="card-title">Cancel Booking - Total</h5>-->
<!--            <div class="d-flex align-items-center">-->
<!--                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">-->
<!--                    <i class="bi bi-x-circle text-danger fs-2"></i>-->
<!--                </div>-->
<!--                <div class="ps-3">-->
<!--                    <h6>Rs. {{ number_format($cancelBookingtotal ?? 0, 0) }}</h6>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--{{-- Cancel Booking Received --}}-->
<!--<div class="col-xxl-4 col-md-6">-->
<!--    <div class="card info-card revenue-card">-->
<!--        <div class="card-body">-->
<!--            <h5 class="card-title">Cancel Booking - Received</h5>-->
<!--            <div class="d-flex align-items-center">-->
<!--                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">-->
<!--                    <i class="bi bi-wallet2 text-success fs-2"></i>-->
<!--                </div>-->
<!--                <div class="ps-3">-->
<!--                    <h6>Rs. {{ number_format($cancelBookingreceived ?? 0, 0) }}</h6>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!--{{-- Cancel Booking Due --}}-->
<!--<div class="col-xxl-4 col-md-6">-->
<!--    <div class="card info-card customers-card">-->
<!--        <div class="card-body">-->
<!--            <h5 class="card-title">Cancel Booking - Due</h5>-->
<!--            <div class="d-flex align-items-center">-->
<!--                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">-->
<!--                    <i class="bi bi-exclamation text-warning fs-2"></i>-->
<!--                </div>-->
<!--                <div class="ps-3">-->
<!--                    <h6>Rs. {{ number_format($cancelBookingdueAmount ?? 0, 0) }}</h6>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->





        <!-- Recent Sub Categories -->
        <!--<div class="col-12">-->
        <!--    <div class="card recent-sales overflow-auto">-->
        <!--        <div class="filter">-->
        <!--            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>-->
        <!--            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">-->
        <!--                <li class="dropdown-header text-start">-->
        <!--                    <h6>Filter</h6>-->
        <!--                </li>-->
        <!--                <li><a class="dropdown-item" href="#">Today</a></li>-->
        <!--                <li><a class="dropdown-item" href="#">This Month</a></li>-->
        <!--                <li><a class="dropdown-item" href="#">This Year</a></li>-->
        <!--            </ul>-->
        <!--        </div>-->
               
        <!--    </div>-->
        <!--</div>-->

        <!-- Recent Articles -->
        <!--<div class="col-12">-->
        <!--    <div class="card recent-sales overflow-auto">-->
        <!--        <div class="filter">-->
        <!--            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>-->
        <!--            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">-->
        <!--                <li class="dropdown-header text-start">-->
        <!--                    <h6>Filter</h6>-->
        <!--                </li>-->
        <!--                <li><a class="dropdown-item" href="#">Today</a></li>-->
        <!--                <li><a class="dropdown-item" href="#">This Month</a></li>-->
        <!--                <li><a class="dropdown-item" href="#">This Year</a></li>-->
        <!--            </ul>-->
        <!--        </div>-->
                
        <!--    </div>-->
        <!--</div>-->
        
<div class="col-12">
    <div class="card shadow-sm rounded-lg overflow-hidden">
        <div class="card-body">
            <h5 class="card-title text-primary">Upcoming Events</h5>
            <div class="table-responsive">
                <table id="eventsTable" class="table table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Client Name</th>
                            <th scope="col">Booking NO</th>
                            <th scope="col">Event</th>
                            <th scope="col">Event Date</th>
                            <th scope="col">Event Status</th>
                            <th scope="col">Hall</th>
                            <th scope="col">Slot</th>
                            <th scope="col">Persons</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Paid Amount</th>
                            <th scope="col">Due Amount</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $today = \Carbon\Carbon::today();
                            // Sort bookings: today's date at the top
                            $sortedBookings = $bookings->sortByDesc(function ($booking) use ($today) {
                                return \Carbon\Carbon::parse($booking->date_program)->isSameDay($today) ? 1 : 0;
                            });
                        @endphp
                    
                        @foreach($sortedBookings as $booking)
                            <tr 
                                @if(\Carbon\Carbon::parse($booking->date_program)->isSameDay($today))
                                    class="table-warning" {{-- Highlight the row --}}
                                    style="font-weight: bold;" {{-- Add bold styling --}}
                                @endif
                            >
                                <td scope="row">{{ $loop->iteration }}</td>
                                <td>{{ strtoupper($booking->client_name) }}</td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                       class="btn btn-sm btn-primary fw-bold text-decoration-none" target="_blank">
                                        <i class="bi bi-receipt"></i> 
                                        {{ $booking->booking_no }}
                                    </a>
                                </td>
                                <td>{{ $booking->type_program }}</td>
                                
                                <td data-order="{{ \Carbon\Carbon::parse($booking->date_program)->format('Y-m-d') }}">
                                    @if(\Carbon\Carbon::parse($booking->date_program)->isSameDay($today))
                                        <marquee>{{ \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') }}</marquee>
                                    @else
                                        {{ \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') }}
                                    @endif
                                </td>

                                <td>
                                    @if($booking->balance > 0)
                                        <span class="badge bg-warning text-dark">Pending Payment</span>
                                    
                                    @elseif(\Carbon\Carbon::parse($booking->date_program)->isPast())
                                        <span class="badge bg-secondary">Completed</span>
                                    
                                    @elseif(\Carbon\Carbon::parse($booking->date_program)->isToday())
                                        <span class="badge bg-success">Today</span>
                                    
                                    @else
                                        <span class="badge bg-primary">Upcoming</span>
                                    @endif
                                </td>

                                <td>{{ is_array(json_decode($booking->portion)) ? implode(', ', json_decode($booking->portion)) : $booking->portion }}</td>
                                 <td>{{ $booking->service_type }}</td>
                                <td>{{ $booking->total_persons }}</td>
                                <td>
                                    <span class="fw-semibold text-dark">
                                        {{ number_format($booking->grand_total ?? 0, 0) }}
                                    </span>
                                </td>

                                <td>
                                    @if($booking->advance_paid > 0)
                                        <span class="badge bg-success-subtle text-success fw-semibold px-3 py-2">
                                            {{ number_format($booking->advance_paid, 0) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">
                                            0
                                        </span>
                                    @endif
                                </td>

                                @php
                                    $due = ($booking->grand_total ?? 0) - ($booking->advance_paid ?? 0);
                                @endphp
                                
                                <td>
                                    @if($due > 0)
                                        <a href="{{ route('admin.receipt_vouchers.create',['id'=>$booking->id]) }}"
                                           class="btn btn-danger btn-sm fw-semibold receipt-button"
                                           data-id="{{ $booking->id }}"
                                           data-status="{{ $booking->status }}">
                                            {{ number_format($due, 0) }}
                                        </a>
                                    @else
                                        <span class="badge bg-success text-white px-3 py-2">
                                            Cleared
                                        </span>
                                    @endif
                                </td>

                              
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@if(Helpers::module_permission_check('dashboard'))
<div class="col-12">
    <div class="card shadow-sm rounded-lg overflow-hidden">
        <div class="card-body">
            <h5 class="card-title text-secondary">Completed Events with Pending Payments</h5>
            <div class="table-responsive">
                <table id="completeTable" class="table table-striped table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Client Name</th>
                            <th scope="col">Booking NO</th>
                            <th scope="col">Event</th>
                            <th scope="col">Event Date</th>
                            <th scope="col">Hall</th>
                            <th scope="col">Slot</th>
                            <th scope="col">Persons</th>
                            <th scope="col">Total Amount</th>
                            <th scope="col">Paid Amount</th>
                            <th scope="col">Due Amount</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $today = \Carbon\Carbon::today();
                            // Sort bookings: today's date at the top
                            $sortedCompleteBookings = $completebookings->sortByDesc(function ($booking) use ($today) {
                                return \Carbon\Carbon::parse($booking->date_program)->isSameDay($today) ? 1 : 0;
                            });
                        @endphp
                    
                        @foreach($sortedCompleteBookings as $booking)
                            <tr 
                                @if(\Carbon\Carbon::parse($booking->date_program)->isSameDay($today))
                                    class="table-warning" {{-- Highlight the row --}}
                                    style="font-weight: bold;" {{-- Add bold styling --}}
                                @endif
                            >
                                <td scope="row">{{ $loop->iteration }}</td>
                                <td>{{ strtoupper($booking->client_name) }}</td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                       class="btn btn-sm btn-secondary fw-bold text-decoration-none" target="_blank">
                                        <i class="bi bi-receipt"></i> 
                                        {{ $booking->booking_no }}
                                    </a>
                                </td>
                                <td>{{ $booking->type_program }}</td>
                                
                                <td data-order="{{ \Carbon\Carbon::parse($booking->date_program)->format('Y-m-d') }}">
                                    @if(\Carbon\Carbon::parse($booking->date_program)->isSameDay($today))
                                        <marquee>{{ \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') }}</marquee>
                                    @else
                                        {{ \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td>{{ is_array(json_decode($booking->portion)) ? implode(', ', json_decode($booking->portion)) : $booking->portion }}</td>
                                 <td>{{ $booking->service_type }}</td>
                                <td>{{ $booking->total_persons }}</td>
                                <td>
                                    <span class="fw-semibold text-dark">
                                        {{ number_format($booking->grand_total ?? 0, 0) }}
                                    </span>
                                </td>

                                <td>
                                    @if($booking->advance_paid > 0)
                                        <span class="badge bg-success-subtle text-success fw-semibold px-3 py-2">
                                            {{ number_format($booking->advance_paid, 0) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">
                                            0
                                        </span>
                                    @endif
                                </td>

                                @php
                                    $due = ($booking->grand_total ?? 0) - ($booking->advance_paid ?? 0);
                                @endphp
                                
                                <td>
                                    @if($due > 0)
                                        <a href="{{ route('admin.receipt_vouchers.create',['id'=>$booking->id]) }}"
                                           class="btn btn-danger btn-sm fw-semibold receipt-button"
                                           data-id="{{ $booking->id }}"
                                           data-status="{{ $booking->status }}">
                                            {{ number_format($due, 0) }}
                                        </a>
                                    @else
                                        <span class="badge bg-success text-white px-3 py-2">
                                            Cleared
                                        </span>
                                    @endif
                                </td>

                              
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="col-12">
    <div class="card shadow-sm rounded-lg overflow-hidden border-success">
        <div class="card-body">

            <h5 class="card-title text-success">
                Current Month Bookings ({{ now()->format('F Y') }}) —
                {{ ($currentMonthBookings ?? collect())->count() }}
            </h5>

            <div class="table-responsive">
                <table id="bookingTable" class="table table-striped table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>Client Name</th>
                            <th>Booking NO</th>
                            <th>Event</th>
                            <th>Event Date</th>
                            <th>Hall</th>
                            <th>Slot</th>
                            <th>Persons</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Due</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse(($currentMonthBookings ?? collect()) as $booking)
                            @php
                                $eventDate = \Carbon\Carbon::parse($booking->date_program);
                                $due = ($booking->grand_total ?? 0) - ($booking->advance_paid ?? 0);
                            @endphp

                            <tr class="
                                {{ $eventDate->isToday() ? 'table-warning fw-semibold' : '' }}
                                {{ $eventDate->isPast() ? 'table-light text-muted' : '' }}
                            ">
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-uppercase fw-semibold">
                                    {{ $booking->client_name }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                       class="btn btn-sm btn-success fw-bold text-decoration-none" target="_blank">
                                        <i class="bi bi-receipt"></i> 
                                        {{ $booking->booking_no }}
                                    </a>
                                </td>

                                <td>{{ $booking->type_program }}</td>

                                <td>
                                    {{ $eventDate->format('d/m/Y') }}
                                    @if($eventDate->isToday())
                                        <span class="badge bg-success ms-2">Today</span>
                                    @endif
                                </td>

                                <td>
                                    {{ is_array(json_decode($booking->portion))
                                        ? implode(', ', json_decode($booking->portion))
                                        : $booking->portion }}
                                </td>

                                <td>{{ $booking->service_type }}</td>

                                <td>{{ $booking->total_persons }}</td>

                                {{-- Total --}}
                                <td>
                                    <span class="badge bg-light text-dark px-3 py-2">
                                        {{ number_format($booking->grand_total ?? 0, 0) }}
                                    </span>
                                </td>

                                {{-- Paid --}}
                                <td>
                                    @if($booking->advance_paid > 0)
                                        <span class="badge bg-success-subtle text-success px-3 py-2">
                                            {{ number_format($booking->advance_paid, 0) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">0</span>
                                    @endif
                                </td>

                                {{-- Due --}}
                                <td>
                                    @if($due > 0)
                                        <a href="{{ route('admin.receipt_vouchers.create',['id'=>$booking->id]) }}"
                                           class="btn btn-danger btn-sm fw-semibold receipt-button"
                                           data-id="{{ $booking->id }}"
                                           data-status="{{ $booking->status }}">
                                            {{ number_format($due, 0) }}
                                        </a>
                                    @else
                                        <span class="badge bg-success text-white px-3 py-2">
                                            Cleared
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No bookings found for current month
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<div class="col-12">
    <div class="card shadow-sm rounded-lg overflow-hidden border-warning">
        <div class="card-body">

            <h5 class="card-title text-warning">
                Pending Shift Bookings (Date Not Assigned) —
                {{ ($shiftbookings ?? collect())->count() }}
            </h5>

            <div class="table-responsive">
                <table id="shiftTable" class="table table-striped table-hover align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>Client Name</th>
                            <th>Booking NO</th>
                            <th>Event</th>
                            <th>Shift Reason</th>
                            <th>Hall</th>
                            <th>Slot</th>
                            <th>Persons</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse(($shiftbookings ?? collect()) as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-uppercase fw-semibold">
                                    {{ $booking->client_name }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.edit', $booking->id) }}" 
                                       class="btn btn-sm btn-warning fw-bold text-decoration-none">
                                       <i class="bi bi-receipt"></i> 
                                        Assigned Date (Booking #{{ $booking->booking_no }})
                                    </a>
                                </td>

                                <td>{{ $booking->type_program }}</td>
                                <td>
                                    <a href="javascript:void(0)"
                                       class="text-decoration-none text-dark"
                                       data-bs-toggle="modal"
                                       data-bs-target="#reasonModal{{ $booking->id }}">
                                        {{ \Illuminate\Support\Str::limit($booking->shift_reason, 15, '...') }}
                                    </a>
                                
                                    <!-- Modal -->
                                    <div class="modal fade" id="reasonModal{{ $booking->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Shift Reason</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    {{ $booking->shift_reason }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                

                                <td>
                                    {{ is_array(json_decode($booking->portion))
                                        ? implode(', ', json_decode($booking->portion))
                                        : $booking->portion }}
                                </td>

                                <td>{{ $booking->service_type }}</td>

                                <td>{{ $booking->total_persons }}</td>

                                <td>
                                    <span class="badge bg-light text-dark px-3 py-2">
                                        {{ number_format($booking->grand_total ?? 0, 0) }}
                                    </span>
                                </td>

                                <td>
                                    @if(($booking->advance_paid ?? 0) > 0)
                                        <span class="badge bg-success-subtle text-success px-3 py-2">
                                            {{ number_format($booking->advance_paid, 0) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">
                                            0
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-warning text-dark px-3 py-2">
                                        Pending Date
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No pending shift bookings found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<div class="col-12">
    <div class="card shadow-sm rounded-lg overflow-hidden border-danger">
        <div class="card-body">
            <h5 class="card-title text-danger">
                Cancelled Bookings ({{ now()->format('F Y') }}) — {{ count($currentMonthCancelBookings) }}
            </h5>

            <div class="table-responsive">
                <table id="cancelTable" class="table table-striped table-hover align-middle">
                    <thead class="table-danger">
                        <tr>
                            <th>#</th>
                            <th>Client Name</th>
                            <th>Booking NO</th>
                            <th>Event</th>
                            <th>Cancel Reason</th>
                            <th>Event Date</th>
                            <th>Hall</th>
                            <th>Slot</th>
                            <th>Persons</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($currentMonthCancelBookings as $booking)
                            @php
                                $eventDate = \Carbon\Carbon::parse($booking->date_program);
                            @endphp

                            <tr class="text-muted">
                                <td>{{ $loop->iteration }}</td>

                                <td class="text-uppercase fw-semibold">
                                    {{ $booking->client_name }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $booking->id) }}" 
                                       class="btn btn-sm btn-danger fw-bold text-decoration-none" target="_blank">
                                        <i class="bi bi-receipt"></i> 
                                        {{ $booking->booking_no }}
                                    </a>
                                </td>

                                <td>{{ $booking->type_program }}</td>
                                <td>
                                    <a href="javascript:void(0)"
                                       class="text-decoration-none text-dark"
                                       data-bs-toggle="modal"
                                       data-bs-target="#CancelModal{{ $booking->id }}">
                                        {{ \Illuminate\Support\Str::limit($booking->cancel_reason, 15, '...') }}
                                    </a>
                                
                                    <!-- Modal -->
                                    <div class="modal fade" id="CancelModal{{ $booking->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Cancel Reason</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>  
                                                <div class="modal-body">
                                                    {{ $booking->cancel_reason }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>{{ $eventDate->format('d/m/Y') }}</td>

                                <td>
                                    {{ is_array(json_decode($booking->portion))
                                        ? implode(', ', json_decode($booking->portion))
                                        : $booking->portion }}
                                </td>

                                <td>{{ $booking->service_type }}</td>

                                <td>{{ $booking->total_persons }}</td>

                                <td>
                                    <span class="badge bg-light text-dark px-3 py-2">
                                        {{ number_format($booking->grand_total ?? 0, 0) }}
                                    </span>
                                </td>

                                <td>
                                    @if($booking->advance_paid > 0)
                                        <span class="badge bg-secondary px-3 py-2">
                                            {{ number_format($booking->advance_paid, 0) }}
                                        </span>
                                    @else
                                        <span class="badge bg-light text-muted px-3 py-2">0</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        Cancelled
                                    </span>
                                </td>
                            </tr>
                        @endforeach

                        @if(count($currentMonthCancelBookings) === 0)
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    No cancelled bookings for this month
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<div class="col-6">
    <div class="card recent-sales overflow-auto">
        <div class="card-body" style="background-color: #34495e; color: white;">
            <h5 class="card-title" style="font-weight: bold; color: #ecf0f1;">Booking Amount Breakdown (Bar)</h5>
            <canvas id="bookingBarChart1" style="height: 250px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<div class="col-6">
    <div class="card recent-sales overflow-auto">
        <div class="card-body" style="background-color: #f4f7fa;">
            <h5 class="card-title" style="font-weight: bold; color: #333;">Booking Status Breakdown (Bar)</h5>
            <canvas id="bookingBarChart2" style="height: 250px; width: 100%;"></canvas>
        </div>
    </div>
</div>
@endif

                </div>
            </div>

        </div>
    </section>
@if(Helpers::module_permission_check('dashboard'))
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Bar Chart for Booking Amount Breakdown (Light Theme)
    var ctx1 = document.getElementById('bookingBarChart1').getContext('2d');
    var bookingBarChart1 = new Chart(ctx1, {
        type: 'bar', // Bar chart type
        data: {
            labels: ['Total Amount', 'Discount Amount', 'Received Amount', 'Due Amount'], // Chart labels
            datasets: [{
                label: 'Booking Amounts',
                data: [{{ $totalCharges }}, {{ $discountAmount }}, {{ $totalReceivedAmount }}, {{ $dueAmount }}], // Data from controller
                backgroundColor: ['#FFA500', '#FF0000', '#32CD32', '#00BFFF'], // Colors for each bar
                borderColor: ['#fff', '#fff', '#fff', '#fff'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'x', // Horizontal bar chart
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.label + ': ' + tooltipItem.raw; // Display value in tooltips
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 12,
                            family: 'Arial',
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 12,
                            family: 'Arial',
                        }
                    }
                }
            }
        }
    });

    // Bar Chart for Booking Status Breakdown (Dark Theme)
    const ctx2 = document.getElementById('bookingBarChart2').getContext('2d');
    const bookingBarChart2 = new Chart(ctx2, {
        type: 'bar', // Bar chart type
        data: {
            labels: ['Pending Bookings', 'Cancelled Bookings', 'Online Bookings', 'Total Bookings'],
            datasets: [{
                label: 'Bookings',
                data: [
                    {{ $pendingBookings }},
                    {{ $cancelBookings }},
                    {{ $online_booking }},
                    {{ $total_booking }}
                ],
                backgroundColor: [
                    '#f39c12',
                    '#e74c3c',
                    '#27ae60',
                    '#2980b9' 
                ],
                borderColor: [
                    '#f39c12', 
                    '#e74c3c', 
                    '#27ae60', 
                    '#2980b9'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'x', // Horizontal bar chart
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.label + ': ' + tooltipItem.raw; // Display value in tooltips
                        }
                    }
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 12,
                            family: 'Arial',
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: 12,
                            family: 'Arial',
                        }
                    }
                }
            }
        }
    });
</script>
<script>
    $(document).ready(function () {
    $('#eventsTable, #bookingTable, #shiftTable, #cancelTable').DataTable({
        paging: true,
        searching: true,
        lengthChange: true,
        order: [[4, 'asc']],
        pageLength: 5,
        ordering: true,
        info: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Search events...",
        },
    });
});

</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const totalSalesChart = new ApexCharts(document.querySelector("#totalSalesChart"), {
            chart: {
                type: 'area',
                height: 80,
                sparkline: { enabled: true }
            },
            series: [{
                name: 'Sales',
                data: [1.2, 2.4, 2.1, 3.3, 2.7, 4.8] // example sales trend
            }],
            stroke: {
                curve: 'smooth',
                width: 2
            },
            fill: {
                opacity: 0.3,
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.5,
                    opacityTo: 0.1,
                    stops: [0, 90, 100]
                }
            },
            colors: ['#0d6efd'],
            tooltip: { enabled: false }
        });

        totalSalesChart.render();
    });
</script>
@endif
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
