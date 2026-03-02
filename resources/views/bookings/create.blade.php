@extends('layouts.app')
@section('title', 'Bookings')

@section('content')
<style>
/* ================== UI ================== */

/* wrapper: wider + less side gaps */
.estimate-wrap{
  max-width: 1200px;     /* pehle 900 tha */
  width: 100%;
  margin: 0 auto;
  padding: 0 12px;       /* thora breathing space */
}

.qty-box{
  width: 60px;
  text-align: center;
  border: 1px solid #bbb;
  border-radius: 6px;
  padding: 4px 6px;
  background: #fff;
  font-weight: 500;
  outline: none;
  border-color: #0d6efd;
  box-shadow: 0 0 0 2px rgba(13,110,253,.15);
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

.arrow-line {
    position: relative;
}

.arrow-input {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    padding-right: 30px;
    cursor: pointer;
}

.arrow-line::after {
    content: "▼";
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    font-size: 12px;
    color: #000;
}


/* buttons */
/* ================== ACTIONS ALIGN RIGHT ================== */

.estimate-actions{
  display:flex;
  justify-content:flex-end;   /* RIGHT SIDE */
  gap:8px;
  margin-top:12px;
}

/* responsive: mobile pe overflow na ho */
@media (max-width: 768px){
  .paper-row{ flex-wrap:wrap; }
  .paper-col.paper-small{ flex: 1 1 100%; max-width:100%; }
  .paper-xs{ max-width: 100%; }
  .estimate-actions{ justify-content:flex-end; }
}

</style>

<div class="pagetitle">
  <h1>{{ isset($booking) ? 'Edit Event Booking' : 'Create Event Booking' }}</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
      <li class="breadcrumb-item">Event Bookings</li>
      <li class="breadcrumb-item active">{{ isset($booking) ? 'Edit' : 'Create' }}</li>
    </ol>
  </nav>
</div>

<section class="section estimate-wrap">
  <div class="estimate-paper">

    <div class="estimate-header">
      <div class="estimate-logo"><img src="{{ asset('img/logo-5.png') }}" alt="Logo" class="logo-img"></div>
      <div class="estimate-title">BOOKING</div>
      <div style="width:70px;"></div>
    </div>

    {{-- ================== FORM START (POST/PUT) ================== --}}
    <form
      action="{{ isset($booking) ? route('admin.bookings.update', $booking->id) : route('admin.bookings.store') }}"
      method="POST"
      id="booking-form"
    >
      @csrf
      @if(isset($booking))
        @method('PUT')
      @endif
      
      <div class="estimate-topline">
      <div class="paper-col" style="max-width:260px;">
        <div class="paper-label">S.No.</div>
        <div class="paper-line">
           <input
            readonly
              type="text"
              id="booking-no"
              name="booking_no"
              class="paper-input"
              value="{{ old('booking_no', $booking->booking_no ?? $bookingNo ) }}" 
            >
        </div>
      </div>
      
      @php
            $dateValue = old('date') 
                ? \Carbon\Carbon::parse(old('date'))->format('d/m/Y') 
                : (isset($booking->date) ? \Carbon\Carbon::parse($booking->date)->format('d/m/Y') : now()->format('d/m/Y'));
        @endphp

      <div class="paper-col" style="max-width:260px;justify-content:flex-end;">
        <div class="paper-label">Date:</div>
        <div class="paper-line">
          <input class="paper-input" value="{{ $dateValue }}" readonly>
        </div>
      </div>
    </div>

      {{-- hidden booking date --}}
      <input type="hidden" name="date" value="{{ old('date', $booking->date ?? now()->toDateString()) }}">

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
              value="{{ old('date_program') ? date('d/m/Y', strtotime(old('date_program'))) : (isset($booking) && $booking->date_program ? date('d/m/Y', strtotime($booking->date_program)) : '') }}"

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
              value="{{ old('day_program', $booking->day_program ?? '') }}" 
            >
          </div>
        </div>

        <div class="paper-col paper-small">
          <div class="paper-label">Slot</div>
          <div class="paper-line arrow-line">
            <select name="service_type" class="paper-input arrow-input"  > 
            <option value="" selected disabled>Select Slot</option>
              <option value="Morning" {{ old('service_type', $booking->service_type ?? '')=='Morning' ? 'selected' : '' }}>
                Morning
              </option>
              <option value="Evening" {{ old('service_type', $booking->service_type ?? '')=='Evening' ? 'selected' : '' }}>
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
              value="{{ old('client_name', $booking->client_name ?? '') }}" 
            >
          </div>
        </div>
      </div>

      <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Function Organizer CNIC No.</div>
          <div class="paper-line">
            <input
              type="text"
              name="cnic"
              id="cnic"
              class="paper-input"
              placeholder="00000-0000000-0"
              value="{{ old('cnic', $booking->cnic ?? '') }}"
            >
          </div>
        </div>
      </div>

      <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Address</div>
          <div class="paper-line">
            <input
              type="text"
              name="address"
              class="paper-input"
              value="{{ old('address', $booking->address ?? '') }}"
            >
          </div>
        </div>
      </div>

      <div class="paper-row">
        <div class="paper-col">
          <div class="paper-label">Tel. Res.</div>
          <div class="paper-line">
            <input class="paper-input" name="tel_res" value="{{ old('tel_res', $booking->tel_res ?? '') }}" placeholder="">
          </div>
        </div>

        <div class="paper-col">
          <div class="paper-label">Cell</div>
          <div class="paper-line">
            <input
              type="text"
              id="client_cell1"
              name="client_cell1"
              maxlength="12"
              class="paper-input"
              value="{{ old('client_cell1', $booking->client_cell1 ?? '') }}" 
            >
          </div>
        </div>

        <div class="paper-col">
          <div class="paper-label">Office</div>
          <div class="paper-line">
            <input class="paper-input" name="office" value="{{ old('office', $booking->office ?? '') }}" placeholder="">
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
              value="{{ old('total_persons', $booking->total_persons ?? '') }}"
            >
          </div>
        </div>

        <div class="paper-col">
          <div class="paper-label">Occasion</div>
          <div class="paper-line arrow-line">
            <select name="type_program" class="paper-input arrow-input" required>
                <option value="" selected disabled>Select Occasion</option>
                @foreach($occasions as $occasion)
                    <option value="{{ $occasion->name }}"
                        {{ old('occasion', $booking->type_program ?? '') == $occasion->name ? 'selected' : '' }}>
                        {{ $occasion->name }}
                    </option>
                @endforeach
            </select>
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
                    json_decode($booking->portion ?? '[]', true)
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
      <div class="paper-col">
        <div class="paper-label">Function Type</div>
        <div class="paper-line" style="display:flex;gap:20px;align-items:center;padding:3px 0;">
          @php
            $hall_type = old('hall_type', $booking->hall_type ?? 'Mix Gathering'); // default Mix Gathering
          @endphp
    
          <label style="font-size:14px;font-weight:600;">
            <input type="radio" name="hall_type" value="Mix Gathering" {{ $hall_type == 'Mix Gathering' ? 'checked' : '' }}>
            Mix Gathering
          </label>
    
          <label style="font-size:14px;font-weight:600;">
            <input type="radio" name="hall_type" value="Partition" {{ $hall_type == 'Partition' ? 'checked' : '' }}>
            Partition
          </label>
        </div>
      </div>
      
      <div class="paper-col">
        <div class="paper-label">Sound System</div>
        <div class="paper-line" style="display:flex;gap:20px;align-items:center;padding:3px 0;">
          @php
            $sound_system = old('sound_system', $booking->sound_system ?? 'Yes'); // default Yes
          @endphp
    
          <label style="font-size:14px;font-weight:600;">
            <input type="radio" name="sound_system" value="Yes" {{ $sound_system == 'Yes' ? 'checked' : '' }}>
            Yes
          </label>
    
          <label style="font-size:14px;font-weight:600;">
            <input type="radio" name="sound_system" value="No" {{ $sound_system == 'No' ? 'checked' : '' }}>
            No
          </label>
        </div>
      </div>
    </div>

      {{-- Amounts area --}}
      <table class="amounts">
        <tr title="Grand Total = ( Subtotal = Rent + Withholding Tax ) + ( Sales Tax = Subtotal × Tax Rate ) - ( Discount = Flat ya % → subtotal se minus ) + ( Other Charges + Drink & Water )">
          <td class="label"><span>Banquet Rent</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" min="0"
       step="1" id="total_charges" name="total_charges" 
              value="{{ old('total_charges', $booking->total_charges ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label"><span>Add withholding tax</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" name="withholding_tax" min="0"
       step="1" value="{{ old('withholding_tax', $booking->withholding_tax ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label" title="Whether you enter % or not, the discount will always be calculated as a percentage."><span>Add Sales tax @ % (see note below)</span></td>
          <td class="rs" title="Whether you enter % or not, the discount will always be calculated as a percentage.">%</td>
          <td class="val">
            <input type="text" id="sales_tax" name="sales_tax" min="0"
       step="1"
              placeholder="e.g. 10 or 10%"
              value="{{ old('sales_tax', $booking->sales_tax ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label"><span >
              <select id="select-drink_and_water" class="paper-input label" style="flex:1; color:#444444">
                    <option value="">Cold Drink & Water Unlimited</option>
                    @foreach($services as $service)
                        @if($service->service_category != 'other')
                        <option value="{{ $service->id }}"
                                data-title="{{ $service->title.'- Rs.'.$service->price }}"
                                data-price="{{ $service->price }}"
                                data-unit_label="{{ $service->unit_label }}"
                                data-pricing_type="{{ $service->pricing_type }}"
                                data-service_category="{{ $service->service_category }}">
                            {{ $service->title.'- Rs.'.$service->price }}
                        </option>
                        @endif
                    @endforeach
                </select>
             </span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" name="drink_and_water" min="0"
       step="1" value="{{ old('drink_and_water', $booking->drink_and_water ?? '') }}" readonly>
          </td>
        </tr>
        
        <tr>
          <td class="label"><span >
              <select id="service-select" class="paper-input label" style="flex:1; color:#444444">
                <option value="">Other Services</option>
                @foreach($services as $service)
                @if($service->service_category == 'other')
                  <option value="{{ $service->id }}"
                          data-title="{{ $service->title.'- Rs.'.$service->price }}"
                          data-price="{{ $service->price }}"
                          data-unit_label="{{ $service->unit_label }}"
                          data-pricing_type="{{ $service->pricing_type }}"
                          data-service_category="{{ $service->service_category }}">
                    {{ $service->title.'- Rs.'.$service->price }}
                  </option>
                  @endif
                @endforeach
              </select>
             </span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="number" name="others" min="0"
       step="1" value="{{ old('others', $booking->others ?? '') }}" readonly>
          </td>
        </tr>
        
        <tr>
          <td class="label" title="If you enter %, discount will be calculated as a percentage; otherwise, a simple flat discount will be applied."><span>Discount @ %</span></td>
          <td class="rs" title="If you enter %, discount will be calculated as a percentage; otherwise, a simple flat discount will be applied.">%</td>
          <td class="val">
            <input type="text" id="total_discount" name="total_discount" min="0"
                   step="1"
                   placeholder="e.g. 5 or 5%"
                   value="{{ old('total_discount', $booking->total_discount ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label"><span>Total</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="text" id="grand_total"min="0"
       step="1" name="grand_total" readonly value="{{ old('grand_total', $booking->grand_total ?? '') }}">
          </td>
        </tr>

        <tr>
          <td class="label"><span>Less: Advance paid</span></td>
          <td class="rs">Rs</td>
          <td class="val"> 
            <input type="number" name="advance_paid" value="{{ old('advance_paid', $booking->advance_paid ?? '') }}" min="0"
       step="1" >
          </td>
        </tr>

        <tr>
          <td class="label"><span>Balance</span></td>
          <td class="rs">Rs</td>
          <td class="val">
            <input type="text" min="0"
       step="1" id="balance" name="balance" readonly value="{{ old('balance', $booking->balance ?? '') }}">
          </td>
        </tr>
        
         <tr>
          <td class="label"><span>Payment Method</span></td>
          <td class="rs"></td>
          <td class="val arrow-line">
            <select id="method" name="method" class="paper-input arrow-input" required>
                                @foreach($paymentAccounts as $acc)
                                    <option value="{{ $acc->name }}"
                                            data-acc_id="{{ $acc->id }}"
                                            {{ old('account_id', $receiptVoucher->account_id ?? '') == $acc->id ? 'selected' : '' }}>
                                        {{ $acc->name }}
                                    </option>
                                @endforeach
                            </select>
          </td>
        </tr>
      </table>
      
    {{-- Header Row --}}
    <div class="paper-row paper-head"
         style="font-weight:bold; border-bottom:1px solid #ddd; padding-bottom:5px; margin-bottom:6px;">
    
        <div class="paper-col" style="flex:2;">
            Extra Services
        </div>
    
        <div class="paper-col"
             style="flex:1; display:flex; align-items:center; gap:5px;">
            <div style="width:60px; text-align:center;">Qty</div>
            <div style="width:70px; text-align:center;">Disc</div>
            <div style="flex:1; text-align:left;">Total</div>
            <div style="width:28px;"></div>
        </div>
    </div>
    
    <div id="selected-drink_and_water" style="margin-top:10px;">
    @php
    $selectedDrinks = old('drink_and_water_services')
        ?? (isset($booking) && $booking->id
            ? $booking->drink_and_water_services()->get()->toArray()
            : []);
    @endphp

    @foreach($selectedDrinks as $i => $srv)
        <div class="paper-row"
             data-id="{{ $srv['service_id'] }}"
             data-price="{{ $srv['unit_price'] }}"
             data-type="{{ $srv['pricing_type'] }}"
             data-service_category="{{ $srv['service_category'] }}"
             style="align-items:center; margin-bottom:5px;">

            <input type="hidden" name="drink_and_water_services[{{ $i }}][service_id]" value="{{ $srv['service_id'] }}">
            <input type="hidden" name="drink_and_water_services[{{ $i }}][title]" value="{{ $srv['service_title'] ?? $srv['title'] }}">
            <input type="hidden" name="drink_and_water_services[{{ $i }}][pricing_type]" value="{{ $srv['pricing_type'] }}">
            <input type="hidden" name="drink_and_water_services[{{ $i }}][unit_price]" value="{{ $srv['unit_price'] }}">
            <input type="hidden" name="drink_and_water_services[{{ $i }}][service_category]" value="{{ $srv['service_category'] }}">
            <input type="hidden" class="drink-qty-hidden"  name="drink_and_water_services[{{ $i }}][quantity]" value="{{ $srv['quantity'] }}">
            <input type="hidden" class="drink-discount-hidden"  name="drink_and_water_services[{{ $i }}][discount]" value="{{ $srv['discount'] }}">
            <input type="hidden" class="drink-total-hidden" name="drink_and_water_services[{{ $i }}][total]" value="{{ number_format($srv['total'],2,'.','') }}">

            <div class="paper-col" style="flex:2;">
                <div class="paper-label">
                    {{ $srv['service_title'] ?? $srv['title'] }}
                </div>
            </div>

            <div class="paper-col" style="flex:1; display:flex; align-items:center;">
                
                @if($srv['pricing_type'] === 'per_head')
                        <div style="width:60px;"></div>
                    @else
                    <input type="number" class="drink-qty paper-input qty-box"
                               value="{{ $srv['quantity'] }}" min="1" step="1" style="width:60px; text-align:center;">
                        
                    @endif
                    <input type="number" class="drink-discount paper-input qty-box"
                               value="{{ $srv['discount'] }}"
                               style="width:70px; margin-right:5px;" min="0" step="1">
                <input type="text" readonly value="Rs {{ number_format($srv['total'],2,'.','') }}" class="paper-input drink-total" style="flex:1; margin-right:5px;">
                <button type="button" class="remove-drink" style="background:red; color:white; border:none; padding:2px 6px;">✕</button>
            </div>
        </div>
    @endforeach
    </div>
    
    <div id="selected-services" style="margin-top:10px;">
        @php
            $selectedServices = old('services')
                ?? (isset($booking) && $booking->id
                    ? $booking->services()->get()->toArray()
                    : []);
        @endphp
    
        @foreach($selectedServices as $i => $srv)
            <div class="paper-row"
                 data-id="{{ $srv['service_id'] }}"
                 data-price="{{ $srv['unit_price'] }}"
                 data-type="{{ $srv['pricing_type'] }}"
                 data-service_category="{{ $srv['service_category'] }}"
                 style="align-items:center; margin-bottom:5px;">
            
                {{-- Hidden Inputs --}}
                <input type="hidden" name="services[{{ $i }}][service_id]" value="{{ $srv['service_id'] }}">
                <input type="hidden" name="services[{{ $i }}][title]" value="{{ $srv['service_title'] ?? $srv['title'] }}">
                <input type="hidden" name="services[{{ $i }}][pricing_type]" value="{{ $srv['pricing_type'] }}">
                <input type="hidden" name="services[{{ $i }}][unit_price]" value="{{ $srv['unit_price'] }}">
                <input type="hidden" name="services[{{ $i }}][service_category]" value="{{ $srv['service_category'] }}">
                <input type="hidden" class="service-qty-hidden" name="services[{{ $i }}][quantity]" value="{{ $srv['quantity'] }}">
                <input type="hidden" class="service-discount-hidden" name="services[{{ $i }}][discount]"
                       value="{{ $srv['discount'] }}" step="1">
                <input type="hidden" class="service-total-hidden" name="services[{{ $i }}][total]"
                       value="{{ number_format($srv['total'],2,'.','') }}">
            
                {{-- Service Title --}}
                <div class="paper-col" style="flex:2;">
                    <div class="paper-label">
                    {{ $srv['service_title'] ?? $srv['title'] }}
                    </div>
                </div>
            
                {{-- Right Columns: Qty / Discount / Total / Remove --}}
                <div class="paper-col" style="flex:1; display:flex; align-items:center;">
            
                    {{-- Qty (flat only) --}}
                    @if($srv['pricing_type'] === 'flat')
                        <input type="number" class="service-qty paper-input qty-box"
                               value="{{ $srv['quantity'] }}" min="1" step="1" style="width:60px; text-align:center;">
                    @else
                        <div style="width:60px;"></div>
                    @endif
            
                    {{-- Discount (flat only) --}}
                    @if($srv['service_category'] === 'other')
                        <input type="number" class="service-discount paper-input qty-box"
                               value="{{ $srv['discount'] }}"
                               style="width:70px; margin-right:5px;" min="0" step="1">
                    @else
                        <div style="width:70px; margin-right:5px;"></div>
                    @endif
            
                    {{-- Total --}}
                    <input type="text" readonly class="paper-input service-total"
                           value="Rs {{ number_format($srv['total'],2,'.','') }}"
                           style="flex:1; margin-right:5px;">
            
                    {{-- Remove --}}
                    <button type="button" class="remove-service"
                            style="width:28px; background:red;color:white;border:none;">✕</button>
                </div>
            </div>
        @endforeach
    </div>
    
    {{-- Description (before Note) --}}
<div class="paper-row" style="margin-top:14px;">
  <div class="paper-col" style="width:100%; flex-direction:column; align-items:stretch;">
    <div class="paper-label">Description</div>
    <div class="paper-line" style="border:1px solid #222; border-radius:6px; padding:8px 10px; min-height:80px;">
      <textarea
        name="description"
        class="paper-input"
        style="min-height:70px; resize:vertical;"
        placeholder="Write description..."
      >{{ old('description', $booking->description ?? '') }}</textarea>
    </div>
  </div>
</div>

<div class="paper-row" style="margin-top:14px;">
  <div class="paper-col" style="width:100%; flex-direction:column; align-items:stretch;">
    <div class="paper-label">Calculation Note</div>
    <div class="paper-line" style="border:1px solid #222; border-radius:6px; padding:10px; min-height:80px; background:#f9f9f9; font-size:14px; line-height:1.5;">
      <strong>Grand Total</strong> = ( <em>Subtotal</em> = Rent + Withholding Tax ) + ( <em>Sales Tax</em> = Subtotal × Tax Rate ) - ( <em>Discount</em> = Flat ya % → subtotal se minus ) + ( Other Charges + Drink & Water )<br>
      <strong>Balance</strong> = Grand Total − Advance Paid
    </div>
  </div>
</div>
    </form>
    {{-- ================== FORM END ================== --}}
    <div class="estimate-actions">
        <!--<button type="button" class="btn btn-outline-secondary" onclick="window.print()">Print</button>-->
        <button type="submit" form="booking-form" class="btn btn-primary">
          {{ isset($booking) ? 'Update' : 'Save' }}
        </button>
    </div>
  </div>
</section>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    // let drinkIndex = {{ old('drink_and_water_services') ? count(old('drink_and_water_services')) : 0 }};
    let drinkIndex = $('#selected-drink_and_water .paper-row').length;

    function addDrink() {
        const container = $('#selected-drink_and_water');
        const guests = parseFloat($('input[name="total_persons"]').val()) || 0;
        const selectedOption = $('#select-drink_and_water option:selected');
        const serviceId = selectedOption.val();

        if (!serviceId) return;

        // Duplicate check
        if (container.find(`.paper-row[data-id="${serviceId}"]`).length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Service',
                text: 'This drink & water service is already added!',
                confirmButtonColor: '#ff6b81'
            });
            $('#select-drink_and_water').val('');
            return;
        }

        const title = selectedOption.data('title');
        const price = parseFloat(selectedOption.data('price')) || 0;
        const type  = selectedOption.data('pricing_type');
        const service_category  = selectedOption.data('service_category');

        let qty = 1;
        let subtotal = price;
        
        let discountHtml = '';
        if(type === 'per_head'){ 
            // discountHtml = `<input type="number" min="0" step="1" class="drink-discount paper-input qty-box"
            //                   value=""
            //                   style="width:70px; margin-right:5px;">`;
            qtyOrSpace = `<div style="width:60px;"></div>`;
            qty = guests;
            subtotal = price * guests;
        } else {
            // discountHtml = `<div style="width:70px; margin-right:5px;"></div>`;
            qtyOrSpace = `
                <input type="number"
                       class="drink-qty paper-input qty-box"
                       value="1" min="1" step="1"
                       style="width:60px;">
            `;
        }
        discountHtml = `<input type="number" min="0" step="1" class="drink-discount paper-input qty-box"
                              value=""
                              style="width:70px; margin-right:5px;">`;

        const row = $(`
            <div class="paper-row"
                 data-id="${serviceId}"
                 data-price="${price}"
                 data-type="${type}"
                 data-service_category="${service_category}"
                 style="align-items:center; margin-bottom:5px;">

                <input type="hidden" name="drink_and_water_services[${drinkIndex}][service_id]" value="${serviceId}">
                <input type="hidden" name="drink_and_water_services[${drinkIndex}][title]" value="${title}">
                <input type="hidden" name="drink_and_water_services[${drinkIndex}][pricing_type]" value="${type}">
                <input type="hidden" name="drink_and_water_services[${drinkIndex}][unit_price]" value="${price}">
                <input type="hidden" name="drink_and_water_services[${drinkIndex}][service_category]" value="${service_category}">
                <input type="hidden" class="drink-qty-hidden" name="drink_and_water_services[${drinkIndex}][quantity]" value="${qty}">
                <input type="hidden" class="drink-discount-hidden" name="drink_and_water_services[${drinkIndex}][discount]" value="0">
                <input type="hidden" class="drink-total-hidden" name="drink_and_water_services[${drinkIndex}][total]" value="${subtotal.toFixed(2)}">

                <div class="paper-col" style="flex:2;">
                    <div class="paper-label">
                        ${title}
                    </div>
                </div>

                <div class="paper-col" style="flex:1; display:flex; align-items:center;">
                    ${qtyOrSpace}
                    ${discountHtml}
                    <input type="text" readonly value="Rs ${subtotal.toFixed(2)}" class="paper-input drink-total" style="flex:1; margin-right:5px;">
                    <button type="button" class="remove-drink" style="background:red; color:white; border:none; padding:2px 6px;">✕</button>
                </div>
            </div>
        `);

        drinkIndex++;
        selectedOption.remove();
        $('#select-drink_and_water').val('');
        container.append(row);
        updateDrinkTotal();
    }

    // Add drink service
    $('#select-drink_and_water').on('change', addDrink);

    // total_persons change → per_head recalc
    $('input[name="total_persons"]').on('input', function () {
        const guests = parseFloat($(this).val()) || 0;

        $('#selected-drink_and_water .paper-row').each(function () {
            const price = parseFloat($(this).data('price')) || 0;
            const type  = $(this).data('type');

            // if (type === 'per_head') {
            //     // const total = price * guests;
            //     let discount = parseFloat($(this).find('.drink-discount').val()) || 0; // convert to number
            //     let total = price * guests - discount; // subtract discount safely

            //     $(this).find('.drink-total').val(`Rs ${total.toFixed(2)}`);
            //     $(this).find('.drink-qty-hidden').val(guests);
            //     $(this).find('.drink-total-hidden').val(total.toFixed(2));
            //     $(this).find('.drink-discount-hidden').val(discount.toFixed(2));

            // }
            
            if (type === 'per_head') {

    const row = $(this);
    const subtotal = price * guests;

    let discount = parseFloat(row.find('.drink-discount').val()) || 0;

    // CAP: discount cannot exceed subtotal (avoid negative totals)
    if (discount > subtotal) {
        discount = subtotal;
        row.find('.drink-discount').val(subtotal.toFixed(0)); // ya toFixed(2) if you want decimals

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: 'Discount cannot exceed service amount', 
            showConfirmButton: false,
            timer: 2000
        });
    }

    const total = Math.max(0, subtotal - discount);

    row.find('.drink-total').val(`Rs ${total.toFixed(2)}`);
    row.find('.drink-qty-hidden').val(guests);
    row.find('.drink-total-hidden').val(total.toFixed(2));
    row.find('.drink-discount-hidden').val(discount.toFixed(2));
}

        });

        updateDrinkTotal();
    });
    
    // discount input change → update total dynamically
    $(document).on('input', '.drink-discount', function() {
    const row = $(this).closest('.paper-row');
    const price = parseFloat(row.data('price')) || 0;
    const type  = row.data('type');
    const guests = parseFloat($('input[name="total_persons"]').val()) || 0;
    const qtyRaw = row.find('.drink-qty').val();
    let qty    = Number(qtyRaw) || 1;

    // Quantity based on pricing type
    qty = (type === 'per_head') ? guests : qty;

    let total = price * qty;

    let discount = parseFloat($(this).val()) || 0;

    // Discount cannot exceed total
    if (discount > total) {
        discount = total;
        $(this).val(total.toFixed(2));

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: 'Discount cannot exceed service amount',
            showConfirmButton: false,
            timer: 2000
        });
    }

    let subtotal = total - discount;

    // Update display & hidden inputs
    row.find('.drink-total').val(`Rs ${subtotal.toFixed(2)}`);
    row.find('.drink-total-hidden').val(subtotal.toFixed(2));
    row.find('.drink-qty-hidden').val(qty);
    row.find('.drink-discount-hidden').val(discount.toFixed(2));

    updateDrinkTotal();
});


$(document).on('input', '.drink-qty', function () {
    const row = $(this).closest('.paper-row');
    const price = parseFloat(row.data('price')) || 0;
    const qty   = parseFloat($(this).val()) || 1;
    const total = price * qty;

    row.find('.drink-total').val(`Rs ${total.toFixed(2)}`);
    row.find('.drink-qty-hidden').val(qty);
    row.find('.drink-total-hidden').val(total.toFixed(2));

    updateDrinkTotal();
});


});

// Remove drink
$(document).on('click', '.remove-drink', function () {
    const row = $(this).closest('.paper-row');
    const serviceId = row.data('id');
    const title = row.find('.paper-label').text().trim();
    const price = row.data('price');
    const type = row.data('type');
    const service_category = row.data('service_category');

    if ($('#select-drink_and_water option[value="' + serviceId + '"]').length === 0) {
        $('#select-drink_and_water').append(`
            <option value="${serviceId}"
                data-title="${title}"
                data-price="${price}"
                data-pricing_type="${type}"
                data-service_category="${service_category}">
                ${title}
            </option>
        `);
    }

    row.remove();
    updateDrinkTotal();
});

function updateDrinkTotal() {
    let totalDrinks = 0;

    $('#selected-drink_and_water .paper-row').each(function () {
        const val = $(this).find('.drink-total').val().replace('Rs ', '');
        totalDrinks += parseFloat(val) || 0;
    });

    $('input[name="drink_and_water"]').val(totalDrinks.toFixed(2));
    calcTotals(); // agar aapke main total update function ko call karna hai
}
</script>
<script>
$(document).ready(function () {
    // let serviceIndex = {{ old('services') ? count(old('services')) : 0 }};
    let serviceIndex = $('#selected-services .paper-row').length;

    function addService() {

        const container = $('#selected-services');
        const guests = parseFloat($('input[name="total_persons"]').val()) || 0;
        const selectedOption = $('#service-select option:selected');
        const serviceId = selectedOption.val();

        if (!serviceId) return;

        // Duplicate check
        if (container.find(`.paper-row[data-id="${serviceId}"]`).length > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Duplicate Service',
                text: 'This service is already added!',
                confirmButtonColor: '#ff6b81'
            });
            $('#service-select').val('');
            return;
        }

        const title = selectedOption.data('title');
        const price = parseFloat(selectedOption.data('price')) || 0;
        const unit  = selectedOption.data('unit_label');
        const type  = selectedOption.data('pricing_type');
        const service_category  = selectedOption.data('service_category');
        

        let qtyOrSpace = '';
        let discountHtml = '';
        let subtotal  = 0;
        let qty       = 1;

        if (service_category === 'other') {
            discountHtml = `<input type="number" min="0" step="1" class="service-discount paper-input qty-box"
                            value=""
                            style="width:70px; margin-right:5px;">`;
        } else {
            // per_head → spacer
            discountHtml = `<div style="width:70px; margin-right:5px;"></div>`;
        }
        
        if(type === 'per_head'){
            qtyOrSpace = `<div style="width:60px;"></div>`;
            subtotal = price * guests;
            qty = guests;
        }else{
            qtyOrSpace = `
                <input type="number"
                       class="service-qty paper-input qty-box"
                       value="1" min="1" step="1"
                       style="width:60px;">
            `;
            subtotal = price * 1;
        }

        const row = $(`
            <div class="paper-row"
                 data-id="${serviceId}"
                 data-price="${price}"
                 data-type="${type}"
                 data-service_category="${service_category}"
                 style="align-items:center; margin-bottom:5px;">

                <!-- Hidden inputs (SUBMIT PURPOSE) -->
                <input type="hidden" name="services[${serviceIndex}][service_id]" value="${serviceId}">
                <input type="hidden" name="services[${serviceIndex}][title]" value="${title}">
                <input type="hidden" name="services[${serviceIndex}][pricing_type]" value="${type}">
                <input type="hidden" name="services[${serviceIndex}][unit_price]" value="${price}">
                 <input type="hidden" name="services[${serviceIndex}][service_category]" value="${service_category}">
                <input type="hidden" class="service-qty-hidden"
                       name="services[${serviceIndex}][quantity]" value="${qty}">
                <input type="hidden" class="service-discount-hidden"
                   name="services[${serviceIndex}][discount]" value="0" min="1" step="1">
                <input type="hidden" class="service-total-hidden"
                       name="services[${serviceIndex}][total]" value="${subtotal.toFixed(2)}">

                <div class="paper-col" style="flex:2;">
                    <div class="paper-label">
                        ${title}
                    </div>
                </div>

                <div class="paper-col" style="flex:1; display:flex; align-items:center;">
                    ${qtyOrSpace}
                    ${discountHtml}
                    <input type="text" readonly
                           value="Rs ${subtotal.toFixed(2)}"
                           class="paper-input service-total"
                           style="flex:1; margin-right:5px;">
                    <button type="button" class="remove-service"
                            style="background:red; color:white; border:none; padding:2px 6px;">
                        ✕
                    </button>
                </div>
            </div>
        `);

        serviceIndex++;

        // remove option from select
        selectedOption.remove();
        $('#service-select').val('');

        container.append(row);
        updateTotal();
    }
    
    // Recalculate row
$(document).on('input', '.service-qty, .service-discount, input[name="total_persons"]', function () {
    recalcRow($(this).closest('.paper-row'));
});

function recalcRow(row) {

    const price  = Number(row.data('price')) || 0;
    const type   = row.data('type');
    const service_category = row.data('service_category');

    const guests = Number($('input[name="total_persons"]').val()) || 0;
    const qtyRaw = row.find('.service-qty').val();
    const qty    = Number(qtyRaw) || 1;

    // subtotal first
    let subtotal = (type === 'per_head')
        ? price * guests
        : price * qty;

    // discount handling
    let discount = 0;

    if (service_category === 'other') {

        let rawDiscount = row.find('.service-discount').val();

        // allow typing like 02500
        rawDiscount = rawDiscount.replace(/[^\d.]/g, '');

        discount = Number(rawDiscount) || 0;

        // discount cannot exceed subtotal
        if (discount > subtotal) {
            discount = subtotal;
            row.find('.service-discount').val(subtotal.toFixed(0));

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'Discount cannot exceed service amount',
                showConfirmButton: false,
                timer: 2000
            });
        }
    }

    // final total
    let total = Math.max(0, subtotal - discount);

    // write values
    row.find('.service-total').val(`Rs ${total.toFixed(2)}`);
    row.find('.service-total-hidden').val(total.toFixed(2));
    row.find('.service-discount-hidden').val(discount.toFixed(2));
    row.find('.service-qty-hidden').val(type === 'per_head' ? guests : qty);

    updateTotal();
}


    // Add service
    $('#service-select').on('change', addService);

    // total_persons change → per_head recalc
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

// Qty change (flat type) - document ready me sirf ek bar bind karo
$(document).on('input', '.service-qty', function () {
    const row = $(this).closest('.paper-row');
    const price = parseFloat(row.data('price')) || 0;
    const qty   = parseFloat($(this).val()) || 1;
    const total = price * qty;

    row.find('.service-total').val(`Rs ${total.toFixed(2)}`);
    row.find('.service-qty-hidden').val(qty);
    row.find('.service-total-hidden').val(total.toFixed(2));

    updateTotal();
});



$(document).on('click', '.remove-service', function () {

    const row = $(this).closest('.paper-row');

    const serviceId = row.data('id');
    const title     = row.find('.paper-label').text().trim();
    const price     = row.data('price');
    const type      = row.data('type');
    const service_category = row.data('service_category');
    const unit      = '';

    // option wapas select me add karo
    if ($('#service-select option[value="' + serviceId + '"]').length === 0) {
        $('#service-select').append(`
            <option value="${serviceId}"
                    data-title="${title}"
                    data-price="${price}"
                    data-pricing_type="${type}"
                    data-service_category="${service_category}">
                ${title}
            </option>
        `);
    }

    row.remove();
    updateTotal();
});


function updateTotal() {
    let totalOthers = 0;

    $('#selected-services .paper-row').each(function () {
        const val = $(this).find('.service-total')
            .val().replace('Rs ', '');
        totalOthers += parseFloat(val) || 0;
    });

    $('input[name="others"]').val(totalOthers.toFixed(2));
    calcTotals();
}



  // auto add slashes DD/MM/YYYY
  document.getElementById('date-program').addEventListener('input', function (e) {
    let value = e.target.value.replace(/[^0-9]/g, "");
    if (value.length > 2) value = value.slice(0, 2) + "/" + value.slice(2);
    if (value.length > 5) value = value.slice(0, 5) + "/" + value.slice(5);
    e.target.value = value;
  });

  $(document).ready(function() {
      
    @if(isset($booking) && $booking->status === 'shift' || $errors->any())
        setTimeout(() => { checkAvailability(false); }, 200);
    @endif
 
    // ===== booking no logic  =====
    const bookingCount = @json($count ?? 1);

    function generateBookingNo() {
      const dateInput = $('#date-program').val();
      if (dateInput.length !== 10) return;

      const parts = dateInput.split('/');
      const formattedDate1 = `${parts[2]}-${parts[1]}-${parts[0]}`;
      const formattedDate = new Date(formattedDate1);

      const monthNames = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
      const day = ('0' + formattedDate.getDate()).slice(-2);
      const month = monthNames[formattedDate.getMonth()];
      const year = formattedDate.getFullYear();

      let selectedPortions = '';
      $('.portion-checkbox:checked').each(function() { selectedPortions += $(this).val(); });

      let bookingNo = day + month + year;
      if (selectedPortions) bookingNo += '-' + selectedPortions;
      bookingNo += '-' + bookingCount;

    //   $('#booking-no').val(bookingNo);
    }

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
            
            generateBookingNo();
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


    $(document).on('change', '.portion-checkbox', function() {
      generateBookingNo();
    });
    
// ======= TOTALS (WITHHOLDING -> SUBTOTAL -> SALES TAX % -> OTHERS) =======



// bind once (works always)
$(document).on('input', '#total_charges, input[name="withholding_tax"], #sales_tax, #total_discount, input[name="others"], input[name="drink_and_water"], input[name="advance_paid"]', calcTotals);

// run on load
calcTotals();
  });
  
function calcTotals(){

  const rent = toNumber($('#total_charges').val());
  const wht  = toNumber($('input[name="withholding_tax"]').val());
  const oth  = toNumber($('input[name="others"]').val());
  const daw  = toNumber($('input[name="drink_and_water"]').val());
  let   adv  = toNumber($('input[name="advance_paid"]').val());

  // subtotal
  const subtotal = rent + wht;

  // sales tax
  const stRate   = parsePercent($('#sales_tax').val());
  const stAmount = (subtotal * stRate) / 100;

  // discount (flat or %)
  const discInput = $('#total_discount').val().toString().trim();
  let discAmount = 0;

  if (discInput.endsWith('%')) {
      // percentage discount
      let rate = parseFloat(discInput.slice(0, -1)) || 0;
      discAmount = ((subtotal) * rate) / 100;
  } else {
      // flat discount
      discAmount = parseFloat(discInput) || 0;
  }
  
  if (discAmount > subtotal) {
    discAmount = subtotal;
    $('#total_discount').val(subtotal.toFixed(2));

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'warning',
            title: 'Discount cannot exceed Subtotal',
            showConfirmButton: false,
            timer: 2000
        });
    }
}

  // final total
  const total = subtotal + stAmount - discAmount + oth + daw;

  // Advance cap
  if (adv > total) {
    adv = total;
    $('input[name="advance_paid"]').val(total.toFixed(2));

    if (typeof Swal !== 'undefined') {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'warning',
        title: 'Advance amount cannot exceed Grand Total',
        showConfirmButton: false,
        timer: 2000
      });
    }
  }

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
// Bind on all number inputs
$(document).on('input', 'input[type="number"]', function() {
    let val = $(this).val();

    // Agar first digit 0 ho aur length > 1, sirf 0 allow karo
    if(val.length > 1 && val.startsWith('0')) {
        $(this).val('0');
    }

    // Agar user sirf 0 type kar raha ho, allow
    if(val === '') $(this).val('');
});

</script>
 
<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('client_cell1');

    input.addEventListener('input', function () {
        let val = this.value.replace(/\D/g, '');

        // exactly 11 digits max
        val = val.substring(0, 11);

        // dash after 4 digits
        if (val.length > 4) {
            val = val.slice(0, 4) + '-' + val.slice(4);
        }

        this.value = val;
    });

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
