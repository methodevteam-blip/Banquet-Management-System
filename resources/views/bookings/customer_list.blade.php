@extends('layouts.app')

@section('title', 'Customer List')

@section('content')

<div class="pagetitle">
    <h1>Customer List</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item">Reports</li>
            <li class="breadcrumb-item active">Customer List</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Customer List</h5>
            
                <table class="table table-striped align-middle mt-4" id="customerTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Client Name</th>
                        <th>Cell</th>
                        <th>CNIC</th>
                        <th>Address</th>
                        <th>Booking</th>
                        <th>Tel / Office</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $i => $customer)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ $customer->client_name }}</td>
                        <td>{{ $customer->client_cell1 }}</td>
                        <td>
                            @if(!empty($customer->cnic) && $customer->cnic != '00000-0000000-0')
                               {{ $customer->cnic }}
                            @else
                            N/A
                            @endif
                        </td>
                        <td>{{ $customer->address }}</td>
                        <td>
                            @php
                            $color = $customer->total_bookings >= 4 ? 'success' :
                                     ($customer->total_bookings >= 2 ? 'primary' : 'secondary');
                            @endphp
                            @if($customer->total_bookings > 0)
                            <a href="#"
                               class="badge bg-{{ $color }}"
                               data-bs-toggle="modal"
                               data-bs-target="#cnicBookingModal"
                               data-bookings='@json($customer->booking_details)'>
                                 ({{ $customer->total_bookings }}) Bookings
                            </a>
                            @else
                               No Bookings
                            @endif
                        </td>
                        <td>
                            {{ $customer->tel_res ?? '-' }} 
                            @if($customer->office) / {{ $customer->office }} @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="modal fade" id="cnicBookingModal" tabindex="-1">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content shadow">
                  <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="bi bi-person-lines-fill"></i> Customer Booking History
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
            
                  <div class="modal-body p-0">
                    <table class="table table-striped mb-0">
                      <thead class="table-secondary">
                        <tr>
                          <th>Booking No</th>
                          <th>Date</th>
                        </tr>
                      </thead>
                      <tbody id="modalBookingBody"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    $('#customerTable').DataTable({
        pageLength: 10,
        searching: true,
        ordering: true,
        responsive: true
    });

    var modal = document.getElementById('cnicBookingModal');

    modal.addEventListener('show.bs.modal', function (event) {
        let link = event.relatedTarget;
        let bookings = JSON.parse(link.getAttribute('data-bookings'));
        let tbody = modal.querySelector('#modalBookingBody');

        tbody.innerHTML = '';

        bookings.forEach(function (b) {
            tbody.innerHTML += `
                <tr>
                    <td>
                        <a href="/admin/bookings/${b.id}"
                           target="_blank"
                           class="btn btn-sm btn-outline-success">
                            <i class="bi bi-receipt"></i> ${b.booking_no}
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">
                            ${b.date}
                        </span>
                    </td>
                </tr>`;
        });
    });
});
</script>
@endsection
