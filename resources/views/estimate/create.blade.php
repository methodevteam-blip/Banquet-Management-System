@extends('layouts.app')
@section('title', 'Estimates')

@section('content')
<style>
/* ================== ESTIMATE PAPER UI ================== */

/* wrapper: wider + less side gaps */
.estimate-wrap{
  max-width: 1200px;     /* pehle 900 tha */
  width: 100%;
  margin: 0 auto;
  padding: 0 12px;       /* thora breathing space */
}

/* paper */
.estimate-paper{
  background:#fff;
  border:1px solid #e5e5e5;
  box-shadow:0 8px 22px rgba(0,0,0,.08);
  padding:28px 28px 18px;
  border-radius:6px;
  position:relative;
  font-size:15px;
}

/* header */
.estimate-header{
  display:flex;
  align-items:center;
  justify-content:space-between;
  margin-bottom:10px;
}

.estimate-title{
  flex:1;
  text-align:center;
  font-weight:800;
  letter-spacing:2px;
  font-size:28px;
}
.estimate-topline{
  display:flex;
  justify-content:space-between;
  gap:12px;
  font-size:15px;
  margin-bottom:10px;
}

/* paper rows */
.paper-row{
  display:flex;
  gap:12px;
  align-items:flex-end;
  margin:8px 0;
}
.paper-col{
  flex:1;
  display:flex;
  gap:10px;
  align-items:flex-end;
  min-width: 0; /* important for flex overflow issues */
}
.paper-label{
  white-space:nowrap;
  font-size:15px;
  color:#111;
  font-weight:600;
}
.paper-line{
  flex:1;
  position:relative;
  min-height:28px;
  border-bottom:1px solid #222;
  min-width: 0;
}
.paper-input{
  width:100%;
  border:0;
  outline:none;
  background:transparent;
  padding:4px 2px 4px;
  font-size:15px;
}
.paper-input[readonly]{color:#111;}
.paper-input::placeholder{color:#999;}

/* FIX: Morning/Evening cut issue */
.paper-small{ max-width: 240px; }   /* pehle 160 tha */
.paper-xs{ max-width: 140px; }      /* thora widen */
.paper-xxs{ max-width: 100px; }

/* select styling */
.paper-line select.paper-input{
  -webkit-appearance:none;
  -moz-appearance:none;
  appearance:none;
  padding-right:28px;     /* arrow space */
  overflow:visible;
  text-overflow:ellipsis;
  white-space:nowrap;
}

/* optional: dropdown ko aur stable banane ke liye */
.paper-col.paper-small{
  flex: 0 0 240px;        /* fixed width column */
}

/* amounts table */
.amounts{
  margin-top:12px;
  width:100%;
  border-collapse:collapse;
  font-size:15px;
}
.amounts td{padding:7px 0;vertical-align:bottom;}
.amounts .label{
  width:55%;
  position:relative;
  padding-right:10px;
  font-weight:600;
}
.amounts .label:after{
  content:"........................................................................";
  position:absolute;left:0;right:0;bottom:7px;
  color:#777;pointer-events:none;
  white-space:nowrap;overflow:hidden;
}
.amounts .label span{
  background:#fff;
  position:relative;
  z-index:1;
  padding-right:8px;
}
.amounts .rs{
  width:60px;
  text-align:right;
  font-weight:700;
  font-size:15px;
}
.amounts .val{
  width:35%;
  border-bottom:1px solid #222;
  padding-left:6px;
}
.amounts .val input{
  width:100%;
  border:0;
  outline:none;
  background:transparent;
  font-size:15px;
  padding:4px 2px 4px;
}

/* note + terms */
.note-line{
  margin-top:10px;
  font-size:13.5px;
  color:#333;
  border-top:1px solid #ddd;
  padding-top:8px;
}
.terms-title{
  margin-top:14px;
  font-weight:800;
  letter-spacing:1px;
  color:#444;
  font-size:14.5px;
}
.terms{
  margin:8px 0 10px;
  font-size:13.5px;
  line-height:1.45;
  color:#111;
}
.terms ol{margin:0;padding-left:18px;}
.terms li{margin:4px 0;}
.coldrink{
  text-align:center;
  font-size:12.5px;
  font-weight:800;
  color:#6f3aa8;
  margin-top:8px;
}
.agree-bar{
  margin:12px 0 8px;
  background:#2b2b2b;
  color:#fff;
  text-align:center;
  font-size:12.5px;
  font-weight:700;
  padding:7px 10px;
  border-radius:3px;
  letter-spacing:.4px;
}
.bottom-row{
  display:flex;
  justify-content:space-between;
  gap:14px;
  margin-top:12px;
  align-items:flex-end;
}
.sign{
  width:42%;
  font-size:12.5px;
}
.sign .line{
  border-top:1px solid #222;
  margin-top:28px;
}
.sign .cap{
  text-align:center;
  margin-top:6px;
  font-weight:700;
}
.ac-box{
  width:32%;
  border:1px solid #222;
  padding:10px;
  text-align:center;
  font-size:13px;
  font-weight:800;
}

.estimate-logo{
  width: 100px;       /* increase width for better logo visibility */
  height: 60px;       /* increase height proportionally */
  border: 1px dashed #bbb;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #fff;
  padding: 4px;       /* optional: give some spacing around image */
}

.estimate-logo img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain; /* ensures the logo fits without cropping */
}

/* buttons */


/* ================== PRINT ================== */
@media print{
  @page{ size:A4; margin:10mm; }
  .pagetitle, .estimate-actions, .btn, nav, .breadcrumb, .sidebar, .header, .footer, .noprint { display:none !important; }
  .estimate-paper{ box-shadow:none;border:0;border-radius:0;padding:0; }
  body{ background:#fff !important; }
}

/* responsive: mobile pe overflow na ho */
@media (max-width: 768px){
  .paper-row{ flex-wrap:wrap; }
  .paper-col.paper-small{ flex: 1 1 100%; max-width:100%; }
  .paper-xs{ max-width: 100%; }
}

</style>

<div class="pagetitle">
  <h1>{{ isset($estimate) ? 'Edit Event Estimate' : 'Create Event Estimate' }}</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Event Estimate</li>
      <li class="breadcrumb-item active">{{ isset($estimate) ? 'Edit' : 'Create' }}</li>
    </ol>
  </nav>
</div>

<section class="section estimate-wrap">
  <div class="estimate-paper">

    <div class="estimate-header">
      <div class="estimate-logo"><img src="{{ asset('img/logo-5.png') }}" alt="Logo" class="logo-img"></div>
      <div class="estimate-title">ESTIMATE</div>
      <div style="width:70px;"></div>
    </div>

    {{-- ================== FORM START (POST/PUT) ================== --}}
    <form
      action="{{ isset($estimate) ? route('admin.estimates.update', $estimate->id) : route('admin.estimates.store') }}"
      method="POST"
      id="estimate-form"
    >
      @csrf
      @if(isset($estimate))
        @method('PUT')
      @endif
      
      <div class="estimate-topline">
        @php
            $dateValue = old('date') 
                ? \Carbon\Carbon::parse(old('date'))->format('d/m/Y') 
                : (isset($estimate->date) ? \Carbon\Carbon::parse($estimate->date)->format('d/m/Y') : now()->format('d/m/Y'));
        @endphp

      <div class="paper-col" style="max-width:260px;justify-content:flex-end;">
        <div class="paper-label">Date:</div>
        <div class="paper-line">
          <input class="paper-input" value="{{ $dateValue }}" readonly>
        </div>
      </div>
    </div>

      {{-- hidden estimate date --}}
      <input type="hidden" name="date" value="{{ old('date', $estimate->date ?? now()->toDateString()) }}">

      <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Function date</div>
          <div class="paper-line">
            <input
              type="text"
              id="date-program"
              name="date_program"
              maxlength="10"
              class="paper-input"
              placeholder="DD/MM/YYYY"
              value="{{ old('date_program', isset($estimate) && $estimate->date_program ? date('d/m/Y', strtotime($estimate->date_program)) : '') }}"
              autocomplete="off"
            >
          </div>
        </div>

        <div class="paper-col paper-xs">
          <div class="paper-label">Day</div>
          <div class="paper-line">
            <input
              type="text"
              id="day-program"
              name="day_program"
              class="paper-input"
              value="{{ old('day_program', $estimate->day_program ?? '') }}"
            >
          </div>
        </div>

        <div class="paper-col paper-small">
          <div class="paper-label">Slot</div>
          <div class="paper-line">
            <select name="service_type" class="paper-input">
              <option value="Morning" {{ old('service_type', $estimate->service_type ?? '')=='Morning' ? 'selected' : '' }}>
                Morning
              </option>
              <option value="Evening" {{ old('service_type', $estimate->service_type ?? '')=='Evening' ? 'selected' : '' }}>
                Evening
              </option>
            </select>
          </div>
        </div>
      </div>

      <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Function Organizer Name</div>
          <div class="paper-line">
            <input
              type="text"
              name="client_name"
              class="paper-input"
              value="{{ old('client_name', $estimate->client_name ?? '') }}"
            >
          </div>
        </div>
      </div>


      

      <div class="paper-row">

        <div class="paper-col">
          <div class="paper-label">Cell</div>
          <div class="paper-line">
            <input
              type="text"
              name="client_cell1"
              class="paper-input"
              value="{{ old('client_cell1', $estimate->client_cell1 ?? '') }}"
            >
          </div>
        </div>

      </div>

      <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Number of Guests</div>
          <div class="paper-line">
            <input
              type="number"
              name="total_persons"
              class="paper-input"
              value="{{ old('total_persons', $estimate->total_persons ?? '') }}"
            >
          </div>
        </div>

        <div class="paper-col">
          <div class="paper-label">Occasion</div>
          <div class="paper-line">
            <input
              type="text"
              name="type_program"
              class="paper-input"
              value="{{ old('type_program', $estimate->type_program ?? '') }}"
            >
          </div>
        </div>
      </div>
      
       <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Hall</div>
          <div class="paper-line">
              <div style="display:flex;gap:14px;align-items:center;padding:3px 0;flex-wrap:wrap;">
            
                {{-- Select All / Both --}}
                <label style="font-size:12px;font-weight:700;">
                  <input type="checkbox" id="select_all_portions">
                  Both
                </label>
            
                @php
                  $selected_portions = old(
                    'portion',
                    json_decode($estimate->portion ?? '[]', true)
                  );
                  $selected_portions = is_array($selected_portions) ? $selected_portions : [];
                @endphp
            
                @foreach($portions as $portion)
                  <label style="font-size:12px;font-weight:700;">
                    <input
                      type="checkbox"
                      class="portion-checkbox"
                      name="portion[]"
                      value="{{ $portion->name }}"
                      data-guest-limit="{{ $portion->guest_limit }}"
                      {{ in_array($portion->name, $selected_portions) ? 'checked' : '' }}
                    >
                    {{ $portion->name }} (Max {{ $portion->guest_limit }})
                  </label>
                @endforeach
            
              </div>
            </div>
        </div>
      </div>
      
      <div class="paper-row">
          <div class="paper-col" style="flex:1;">
            <div class="paper-label">Select Service</div>
            <div class="paper-line" style="display:flex; gap:5px; align-items:center;">
              <select id="service-select" class="paper-input" style="flex:1;">
                <option value="">-- Choose a Service --</option>
                @foreach($services as $service)
                  <option value="{{ $service->id }}"
                          data-title="{{ $service->title }}"
                          data-price="{{ $service->price }}"
                          data-unit_label="{{ $service->unit_label }}"
                          data-pricing_type="{{ $service->pricing_type }}">
                    {{ $service->title }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        
        <div id="selected-services" style="margin-top:10px;">
    @php
    $selectedServices = old('services')
        ?? (isset($estimate) && $estimate->id
            ? $estimate->services()->get()->toArray()
            : []);
@endphp


    {{-- Header Row --}}
<div class="paper-row paper-head"
     style="font-weight:bold; border-bottom:1px solid #ddd; padding-bottom:5px; margin-bottom:6px;">

    <div class="paper-col" style="flex:2;">
        Service
    </div>

    <div class="paper-col"
         style="flex:1; display:flex; align-items:center; gap:5px;">
        <div style="width:60px; text-align:center;">Qty</div>
        <div style="width:70px; text-align:center;">Disc</div>
        <div style="flex:1; text-align:right;">Total</div>
        <div style="width:28px;"></div>
    </div>
</div>

{{-- Existing Services --}}
@foreach($selectedServices as $i => $srv)
<div class="paper-row"
     data-id="{{ $srv['service_id'] }}"
     data-price="{{ $srv['unit_price'] }}"
     data-type="{{ $srv['pricing_type'] }}"
     style="align-items:center; margin-bottom:5px;">

    {{-- Hidden Inputs --}}
    <input type="hidden" name="services[{{ $i }}][service_id]" value="{{ $srv['service_id'] }}">
    <input type="hidden" name="services[{{ $i }}][title]" value="{{ $srv['service_title'] ?? $srv['title'] }}">
    <input type="hidden" name="services[{{ $i }}][pricing_type]" value="{{ $srv['pricing_type'] }}">
    <input type="hidden" name="services[{{ $i }}][unit_price]" value="{{ $srv['unit_price'] }}">
    <input type="hidden" class="service-qty-hidden" name="services[{{ $i }}][quantity]" value="{{ $srv['quantity'] }}">
    <input type="hidden" class="service-discount-hidden" name="services[{{ $i }}][discount]"
           value="{{ $srv['pricing_type'] === 'flat' ? ($srv['discount'] ?? 0) : 0 }}">
    <input type="hidden" class="service-total-hidden" name="services[{{ $i }}][total]"
           value="{{ number_format($srv['total'],2,'.','') }}">

    {{-- Service Title --}}
    <div class="paper-col" style="flex:2;">
        {{ $srv['service_title'] ?? $srv['title'] }}
        <strong>- Rs {{ number_format($srv['unit_price'],2,'.','').' '.$srv['pricing_type'] }}</strong>
    </div>

    {{-- Right Columns: Qty / Discount / Total / Remove --}}
    <div class="paper-col" style="flex:1; display:flex; align-items:center; gap:5px;">

        {{-- Qty (flat only) --}}
        @if($srv['pricing_type'] === 'flat')
            <input type="number" class="service-qty paper-input"
                   value="{{ $srv['quantity'] }}" min="1" style="width:60px; text-align:center;">
        @else
            <div style="width:60px;"></div>
        @endif

        {{-- Discount (flat only) --}}
        @if($srv['pricing_type'] === 'flat')
            <input type="number" class="service-discount paper-input"
                   value="{{ $srv['discount'] ?? 0 }}" min="0" step="0.01"
                   style="width:70px; text-align:center;">
        @else
            <div style="width:70px;"></div>
        @endif

        {{-- Total --}}
        <input type="text" readonly class="paper-input service-total"
               value="Rs {{ number_format($srv['total'],2,'.','') }}"
               style="flex:1; text-align:right;">

        {{-- Remove --}}
        <button type="button" class="remove-service"
                style="width:28px; background:red;color:white;border:none;">✕</button>
    </div>
</div>
@endforeach


</div>


      {{-- Amounts area --}}
      <table class="amounts">
        <tr>
          <td class="label"><span>Banquet Rent</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" id="total_charges" name="total_charges"
              value="{{ old('total_charges', $estimate->total_charges ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label"><span>Add withholding tax</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" name="withholding_tax" value="{{ old('withholding_tax', $estimate->withholding_tax ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label"><span>Add Sales tax @ % (see note below)</span></td>
          <td class="rs">%</td>
          <td class="val">
            <input type="text" id="sales_tax" name="sales_tax"
              placeholder="e.g. 10 or 10%"
              value="{{ old('sales_tax', $estimate->sales_tax ?? '') }}">
          </td>
        </tr>


        <tr>
          <td class="label"><span>Others</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" name="others" value="{{ old('others', $estimate->others ?? '') }}" readonly>
          </td>
        </tr>

        <tr>
          <td class="label"><span>Total</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="text" id="grand_total" name="grand_total" readonly value="{{ old('grand_total', $estimate->grand_total ?? '') }}">
          </td>
        </tr>

      </table>
    </form>
    {{-- ================== FORM END ================== --}}
    <div class="estimate-actions noprint">
        <!--<button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>-->
        <button type="submit" form="estimate-form" class="btn btn-primary">
          {{ isset($estimate) ? 'Update' : 'Save' }}
        </button>
    </div>
  </div>
</section>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    let serviceIndex = {{ old('services') ? count(old('services')) : 0 }};

    // Add Service
    $('#service-select').on('change', function () {
        const opt    = $(this).find(':selected');
        const id     = opt.val();
        if (!id) return;

        // Duplicate check
        if ($('#selected-services .paper-row[data-id="'+id+'"]').length) {
            Swal.fire('Duplicate','Service already added','warning');
            $(this).val('');
            return;
        }

        const title  = opt.data('title');
        const price  = parseFloat(opt.data('price')) || 0;
        const type   = opt.data('pricing_type');
        const guests = parseFloat($('input[name="total_persons"]').val()) || 0;

        let qty = 1;
        let subtotal = 0;

        // Columns
        let qtyHtml = '';
        let discountHtml = '';

        if(type === 'flat'){
            qtyHtml = `<input type="number" class="service-qty paper-input"
                        value="1" min="1" style="width:60px; text-align:center;">`;

            discountHtml = `<input type="number" class="service-discount paper-input"
                            value="0" min="0" step="0.01"
                            style="width:70px; text-align:center;">`;

            subtotal = price;

        } else {
            qtyHtml = `<div style="width:60px;"></div>`;
            discountHtml = `<div style="width:70px;"></div>`;
            subtotal = price * guests;
            qty = guests;
        }

        const row = `
        <div class="paper-row" data-id="${id}" data-price="${price}" data-type="${type}"
             style="display:flex; align-items:center; margin-bottom:5px;">

            <input type="hidden" name="services[${serviceIndex}][service_id]" value="${id}">
            <input type="hidden" name="services[${serviceIndex}][title]" value="${title}">
            <input type="hidden" name="services[${serviceIndex}][pricing_type]" value="${type}">
            <input type="hidden" name="services[${serviceIndex}][unit_price]" value="${price}">
            <input type="hidden" class="service-qty-hidden"
                   name="services[${serviceIndex}][quantity]" value="${qty}">
            <input type="hidden" class="service-discount-hidden"
                   name="services[${serviceIndex}][discount]" value="0">
            <input type="hidden" class="service-total-hidden"
                   name="services[${serviceIndex}][total]" value="${subtotal.toFixed(2)}">

            <!-- Left column: Service title + price -->
            <div class="paper-col" style="flex:2; padding-right:5px;">
                ${title} <strong>- Rs ${price.toFixed(2)}</strong>
            </div>

            <!-- Right column: Qty | Discount | Total | Remove -->
            <div class="paper-col" style="flex:1; display:flex; align-items:center; gap:5px;">
                ${qtyHtml}
                ${discountHtml}
                <input type="text" readonly class="paper-input service-total"
                       value="Rs ${subtotal.toFixed(2)}" style="flex:1; text-align:right;">
                <button type="button" class="remove-service"
                        style="background:red; color:white; border:none; padding:2px 6px; cursor:pointer;">
                    ✕
                </button>
            </div>
        </div>`;

        $('#selected-services').append(row);
        opt.remove();
        $('#service-select').val('');
        serviceIndex++;
        
        updateTotal();
    });

    // Recalculate row
    $(document).on('input', '.service-qty, .service-discount, input[name="total_persons"]', function () {
        recalcRow($(this).closest('.paper-row'));
    });

    // Remove service
    $(document).on('click', '.remove-service', function () {
        $(this).closest('.paper-row').remove();
        updateTotal();
    });

    function recalcRow(row) {
        const price  = parseFloat(row.data('price')) || 0;
        const type   = row.data('type');
        const guests = parseFloat($('input[name="total_persons"]').val()) || 0;
        const qty    = parseFloat(row.find('.service-qty').val()) || 1;

        let discount = 0;
        if(type === 'flat'){
            discount = parseFloat(row.find('.service-discount').val()) || 0;
        }

        let subtotal = (type === 'per_head') ? price * guests : price * qty;
        let total = Math.max(0, subtotal - discount);

        row.find('.service-total').val(`Rs ${total.toFixed(2)}`);
        row.find('.service-total-hidden').val(total.toFixed(2));
        row.find('.service-discount-hidden').val(discount);
        row.find('.service-qty-hidden').val(type === 'per_head' ? guests : qty);

        updateTotal();
    }

    function updateTotal() {
        let sum = 0;
        $('.service-total').each(function () {
            sum += parseFloat($(this).val().replace('Rs ','')) || 0;
        });
        $('input[name="others"]').val(sum.toFixed(2));
        calcTotals();
    }
    
     $('input[name="total_persons"]').on('input', function () {

        const guests = parseFloat($(this).val()) || 0;

        $('#selected-services .paper-row').each(function () {

            const price = parseFloat($(this).data('price')) || 0;
            const type  = $(this).data('type');

            if (type === 'per_head') {
                const total = price * guests;

                $(this).find('.service-total')
                    .val(`Rs ${total.toFixed(2)}`);

                $(this).find('.service-qty-hidden').val(guests);
                $(this).find('.service-total-hidden').val(total.toFixed(2));
            }
        });
        
        updateTotal();
    });

});

  // auto add slashes DD/MM/YYYY
  document.getElementById('date-program').addEventListener('input', function (e) {
    let value = e.target.value.replace(/[^0-9]/g, "");
    if (value.length > 2) value = value.slice(0, 2) + "/" + value.slice(2);
    if (value.length > 5) value = value.slice(0, 5) + "/" + value.slice(5);
    e.target.value = value;
  });

  $(document).ready(function() {

    function isValidDate(d, m, y) {
    // JS months: 0-11
    const date = new Date(y, m - 1, d);
    return date.getFullYear() === y &&
           date.getMonth() === m - 1 &&
           date.getDate() === d;
}

function checkAvailability(skipswal = true) {
    const dateInput = $('#date-program').val();
    if(dateInput.length !== 10) return;

    const parts = dateInput.split('/');
    const day = parseInt(parts[0], 10);
    const month = parseInt(parts[1], 10);
    const year = parseInt(parts[2], 10);

    // strict format check
    if(!isValidDate(day, month, year)) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Date',
            text: 'Please enter a valid date in DD/MM/YYYY format!',
            confirmButtonColor: '#d33'
        });
        $('#date-program').val('');
        $('#day-program').val('');
        return;
    }

    const selectedDate = new Date(year, month - 1, day);
    const today = new Date();
    today.setHours(0,0,0,0);

    // future date check
    if(selectedDate < today) {
        Swal.fire({
            icon: 'error',
            title: 'Invalid Date',
            text: 'Please select a future date only!',
            confirmButtonColor: '#d33'
        });
        $('#date-program').val('');
        $('#day-program').val('');
        return;
    }

    // day name set
    const days = ["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
    $('#day-program').val(days[selectedDate.getDay()]);

    // AJAX call for portions
    const serviceType = $('select[name="service_type"]').val();
    $.ajax({
        url: '{{ route("getBookedPortions") }}',
        type: 'POST',
        data: {
            date_program: `${year}-${parts[1]}-${parts[0]}`,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            $('.portion-checkbox').prop('disabled', false);
            $('#select_all_portions').prop('disabled', false);
            
            let bookedSelected = response[serviceType]?.booked || [];
            bookedSelected.forEach(function(p) {
                $('input[value="' + p + '"]').prop('disabled', true).prop('checked', false);
                $('#select_all_portions').prop('disabled', true).prop('checked', false);
            });
            
            if (typeof syncPortionsWithBoth === 'function') {
                syncPortionsWithBoth();
            }
            
            // generateBookingNo();
            let msg =
            "Morning Available: " + (response.Morning.available.length ? response.Morning.available.join(', ') : 'None') + "<br>" +
            "Evening Available: " + (response.Evening.available.length ? response.Evening.available.join(', ') : 'None');
        if(skipswal){
            Swal.fire({
                icon: 'info',
                title: 'Availability',
                html: msg,          // use html instead of text
                showConfirmButton: true
            });
          }

        }
    });
}

$('#date-program').on('keyup', checkAvailability);

$('select[name="service_type"]').on('change', checkAvailability);

// ======= TOTALS (WITHHOLDING -> SUBTOTAL -> SALES TAX % -> OTHERS) =======



// bind once (works always)
$(document).on('input', '#total_charges, input[name="withholding_tax"], #sales_tax, input[name="others"], input[name="advance_paid"]', calcTotals);

// run on load
calcTotals();



  });
  
  function calcTotals(){
  const rent = toNumber($('#total_charges').val());                 // Banquet
  const wht  = toNumber($('input[name="withholding_tax"]').val());  // Rs
  const oth  = toNumber($('input[name="others"]').val());           // Rs
  const adv  = toNumber($('input[name="advance_paid"]').val());     // Rs

  // subtotal after withholding
  const subtotal = rent + wht;

  // sales tax % applied on subtotal
  const stRate = parsePercent($('#sales_tax').val());               // "10" or "10%"
  const stAmount = (subtotal * stRate) / 100;

  // final total
  const total = subtotal + stAmount + oth;

  // write values
  $('#grand_total').val(total.toFixed(2));
  $('#balance').val((total - adv).toFixed(2));
}

function toNumber(val){
  if(val === undefined || val === null) return 0;
  // remove commas and spaces
  val = val.toString().replace(/,/g,'').trim();
  const n = parseFloat(val);
  return isNaN(n) ? 0 : n;
}

function parsePercent(val){
  if(val === undefined || val === null) return 0;
  val = val.toString().replace(/,/g,'').trim();  // 1,0 -> 10
  if(!val) return 0;
  val = val.replace('%','').trim();              // "10%" -> "10"
  const n = parseFloat(val);
  return isNaN(n) ? 0 : n;
}
  
  $('#cnic').on('input', function () {
  let value = $(this).val().replace(/\D/g, ''); // sirf numbers

  if (value.length > 13) {
    value = value.substring(0, 13);
  }

  let formatted = value;

  if (value.length > 5) {
    formatted = value.substring(0, 5) + '-' + value.substring(5);
  }
  if (value.length > 12) {
    formatted = value.substring(0, 5) + '-' +
                value.substring(5, 12) + '-' +
                value.substring(12);
  }

  $(this).val(formatted);
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const portionCheckboxes = document.querySelectorAll('.portion-checkbox');
    const guestInput = document.querySelector('input[name="total_persons"]');
    const selectAll  = document.getElementById('select_all_portions');

    function getTotalLimit() {
        let total = 0;
        portionCheckboxes.forEach(cb => {
            if (cb.checked) {
                total += parseInt(cb.dataset.guestLimit) || 0;
            }
        });
        return total;
    }

    function showError(msg) {
        Swal.fire({
            icon: 'error',
            title: 'Guest Limit Warning',
            text: msg,
        });
    }

    function showSuccess(msg) {
        Swal.fire({
            icon: 'success',
            title: 'Guest Limit OK',
            text: msg,
        });
    }
    
    // Reusable function
    function syncPortionsWithBoth() {
        if (!selectAll || !selectAll.checked) return;
    
        portionCheckboxes.forEach(cb => {
          if (!cb.disabled) {
            cb.checked = true;
          }
        });
        
        const totalLimit = getTotalLimit();
          const guests = parseInt(guestInput.value) || 0;
    
          if (guests > totalLimit) {
              showError(
                `The selected portions allow a maximum of ${totalLimit} guests. You have entered ${guests} guests.`
              );
          } else if (guests > 0) {
              showSuccess(
                `The selected portions can accommodate ${guests} guests (Total capacity: ${totalLimit}).`
              );
          }
    
          // update max attribute
        //   guestInput.max = totalLimit > 0 ? totalLimit : '';
      }
      
    if (selectAll) {
    selectAll.addEventListener('change', function () {
      if (this.checked) {
        syncPortionsWithBoth();
      } else {
        portionCheckboxes.forEach(cb => {
          if (!cb.disabled) {
            cb.checked = false;
          }
        });
        // guestInput.max = getTotalLimit();
      }
    });
  }

    // Guest input restriction
    guestInput.addEventListener('input', function () {
        const totalLimit = getTotalLimit();
        let guests = parseInt(this.value) || 0;

        if (totalLimit > 0 && guests > totalLimit) {
            // this.value = totalLimit;
            showError(`The maximum allowed guests for the selected portions is ${totalLimit}.`);
        }
    });

    // Portion checkbox logic
    portionCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {

            const guests = parseInt(guestInput.value) || 0;
            const totalLimit = getTotalLimit();

            if (guests === 0) return;

            if (guests > totalLimit) {
                const extra = guests - totalLimit;

                showError(
                    `The selected portions allow a maximum of ${totalLimit} guests. You have entered ${guests} guests (${extra} extra).`
                );
            } else {
                showSuccess(
                    `The selected portions can accommodate ${guests} guests (Total capacity: ${totalLimit}).`
                );
            }

            // guestInput.max = totalLimit > 0 ? totalLimit : '';
        });
    });

    // guestInput.max = getTotalLimit();
    
    window.syncPortionsWithBoth = syncPortionsWithBoth;
});
</script>

@if ($errors->any())
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let errorMessages = `
      <ul style="text-align:left;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    `;
    Swal.fire({ title:'Validation Error', html:errorMessages, icon:'error', confirmButtonText:'OK' });
  });
</script>
@endif

@if(session('swal_error'))
<script>
  Swal.fire({ icon:'error', title:'Validation Error', text:'{{ session('swal_error') }}', confirmButtonColor:'#d33' });
</script>
@endif

@endsection
