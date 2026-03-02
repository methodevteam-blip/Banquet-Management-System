@extends('layouts.app')
@section('title', 'Estimate')

@section('content')

<style>
  :root{ --ink:#111; --muted:#444; }

  body{ background:#f3f6fb; font-family: Arial, Helvetica, sans-serif; }

  .a4-wrap{ max-width: 100%; padding: 18px 10px; }

  /* Print button bar */
  .top-actions{
    width:210mm;
    margin:0 auto 10px;
    display:flex;
    justify-content:flex-end;
    gap:10px;
  }

  /* ================= A4 ================= */
  .a4{
    width: 210mm;
    min-height: 297mm;
    margin: 0 auto;
    background:#fff;
    color: var(--ink);
    box-shadow: 0 10px 28px rgba(0,0,0,.12);
    border:1px solid #e7e7e7;
    padding: 6mm 12mm 7mm;
    position: relative;

    /* Overall font slightly bigger */
    font-size: 13px; /* pehle mostly 11px */
  }

  /* ================= HEADER ================= */
  .top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:10px;
    margin-bottom: 3.5mm;
  }
  .brand-left{
    display:flex;
    align-items:center;
    gap:8px;
    min-width: 55mm;
  }
  .logo-box{
  width: 22mm;
  height: 14mm;
  border:1px solid #bbb;
  border-radius:4px;
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;          /* image box se bahar na nikle */
  background:#fff;
}

.logo-img{
  width: 100%;
  height: 100%;
  object-fit: contain;      /* logo stretch nahi hoga */
  display:block;
}

  .brand-text{
    font-size:12px; /* bigger */
    font-weight:700;
    line-height:1.1;
  }
  .title-mid{
    flex:1;
    text-align:center;
    font-weight:900;
    letter-spacing:1px;
    font-size: 22px; /* bigger */
    margin-top: 1.5mm !important;   /* pehle 0 tha */
    padding-top: 1mm; 
    line-height: 1.05;
  }
  
  .date-right{
    min-width: 55mm;
    display:flex;
    justify-content:flex-end;
    gap:6px;
    font-size:13px; /* bigger */
    margin-top: 2mm;
  }

  /* ================= LINES / FIELDS ================= */
  .rowline{
    display:flex;
    align-items:flex-end;
    gap:10mm;
    margin: 4mm 0;
    font-size:16px; /* bigger */
  }
  .field{
    display:flex;
    align-items:flex-end;
    gap:5px;
    flex:1;
  }
  .label{
    white-space:nowrap;
    font-weight:700;
    line-height:1;
  }
  .line{
    flex:1;
    border-bottom:1px solid #222;
    min-height: 4.6mm; /* slight increase */
    position:relative;
  }
  .val{
    position:absolute;
    left:2mm;
    bottom:0.35mm;
    font-weight:400;
    font-size:16px; /* bigger */
    line-height:1;
  }

  .small{ flex:0 0 55mm; }
  .smaller{ flex:0 0 40mm; }
  .xs{ flex:0 0 32mm; }

  /* ================= AMOUNTS CENTER + COMPACT ================= */
  .amounts-wrap{
    width:100%;
    margin-top: 3.2mm; /* little more */
  }

  .amounts{
    width:100%;
    border-collapse:collapse;
    font-size:14px; /* bigger */
    margin:0;
  }
  .dropdown-row{ margin:0 !important; }

  .amounts td{
    padding: 1.25mm 0;
    vertical-align:bottom;
    line-height:1.1;
  }
  .amt-label{
    width: 56%;
    position:relative;
    font-weight:400;
    padding-right: 6mm;
  }
  .amt-label:after{
    content:"........................................................................................................";
    position:absolute;
    left:0; right:0;
    bottom: 1.2mm;
    color:#555;
    white-space:nowrap;
    overflow:hidden;
    pointer-events:none;
  }
  .amt-label span{
    background:#fff;
    position:relative;
    z-index:1;
    padding-right: 8px;
  }
  .amt-rs{
    width: 8%;
    text-align:left;
    font-weight:700;
  }
  .amt-val{
    width: 36%;
    border-bottom:1px solid #222;
    position:relative;
    min-height: 4.2mm; /* a bit bigger */
  }
  .amt-val .val{
    bottom:0.25mm;
  }

  /* ================= NOTE ================= */
  .note{
    margin-top: 2.2mm;
    font-size:12px; /* bigger */
    color:#333;
    line-height:1.25;
  }

  /* ================= TERMS ================= */
  .terms-title{
    margin-top: 3mm;
    font-size:13px; /* bigger */
    font-weight:900;
    color:#333;
    letter-spacing:.5px;
  }
  .terms{
    margin-top: 1.5mm;
    font-size:11.5px; /* bigger */
    line-height:1.3;
    color:#222;
  }
  .terms ol{
    margin:0;
    padding-left: 16px;
  }
  .terms li{
    margin: 1mm 0;
  }

  .cold-note{
    margin-top: 3mm;
    font-size:12px; /* bigger */
    font-weight:900;
    text-align:center;
    color:#6f3aa8;
    line-height:1.15;
  }

  /* ================= AGREE ================= */
  .agree{
    margin-top: 3.8mm;
    background:#2b2b2b;
    color:#fff;
    font-size:11.5px; /* bigger */
    font-weight:900;
    text-align:center;
    padding: 2mm 3mm;
    letter-spacing:.35px;
  }

  /* ================= BOTTOM ================= */
  .bottom{
    margin-top: 4.2mm;
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap: 7mm;
  }
  .sign{
    width: 60mm;
    font-size:12px; /* bigger */
    text-align:center;
  }
  .sign .sline{
    border-top:1px solid #111;
    height: 8mm;
  }
  .ac-box{
    width: 55mm;
    border:1px solid #111;
    padding: 2.8mm 2mm;
    font-size:12px; /* bigger */
    font-weight:900;
    text-align:center;
    line-height:1.15;
  }

  /* ================= PRINT ================= */
  @media print{
    @page{ size:A4; margin:0; }

    html, body{
      margin:0 !important;
      padding:0 !important;
      background:#fff !important;
      height:auto !important;
      -webkit-print-color-adjust: exact !important;
      print-color-adjust: exact !important;
    }

    main, #main, .main,
    .container, .container-fluid,
    .card, .card-body, section.section{
      margin:0 !important;
      padding:0 !important;
      border:0 !important;
      box-shadow:none !important;
    }

    .pagetitle, nav, .breadcrumb, .sidebar, .header, .footer, .btn, .noprint, .top-actions{
      display:none !important;
    }

    .a4-wrap{ padding:0 !important; margin:0 !important; }

    .a4{
      margin:0 !important;
      width:210mm !important;
      min-height:297mm !important;
      box-shadow:none !important;
      border:0 !important;
      padding: 5.5mm 13mm 8mm !important;
    }

    .top{ margin-bottom: 5px !important;
        margin-top: 5px !important;}
  }
  
  /* ================= SERVICES ================= */
  /* ===== Includes block ===== */
.includes-wrap{
  margin: 4mm 0 5mm;
  display:flex;
  gap:8mm;
}

.includes-box{
  flex:1;
  border:1px solid #111;
  border-radius:10px;
  padding:4mm 5mm;
}

.includes-title{
  font-weight:900;
  letter-spacing:.5px;
  text-transform:uppercase;
  margin-bottom:2.5mm;
  font-size:13px;
}

.includes-list{
  margin:0;
  padding-left:18px;
  font-size:12.2px;
  line-height:1.35;
}

.includes-list li{
  margin:1.2mm 0;
}

/* Header */
.service-head{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:10mm;
  border-bottom: 2px solid #111;
  padding-bottom: 4mm;
  margin-bottom: 5mm;
}

.service-brand{
  display:flex;
  align-items:center;
  gap:8px;
}
.service-brand .logo-box{
  width: 18mm;
  height: 12mm;
  border:1px solid #bbb;
  border-radius:4px;
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  background:#fff;
}
.service-brand .logo-img{
  width:100%;
  height:100%;
  object-fit:contain;
  display:block;
}
.service-brand .brand-text{
  font-weight:900;
  font-size:12px;
  line-height:1.05;
  letter-spacing:.3px;
}

.service-title{
  flex:1;
  text-align:center;
  font-size:20px;
  font-weight:900;
  letter-spacing:1px;
  margin-top: 1mm;
}

.service-meta{
  min-width: 55mm;
  text-align:right;
  font-size:12px;
  line-height:1.35;
}
.service-meta b{ font-weight:900; }
.service-meta .pill{
  display:inline-block;
  border:1px solid #111;
  padding:1.2mm 2.5mm;
  border-radius: 30px;
  font-weight:900;
}

/* Summary chips */
.service-summary {
  display: flex;
  flex-wrap: wrap; /* responsive layout ke liye */
  gap: 10px;       /* chips ke beech spacing */
  margin-bottom: 15px;
}

.sum-chip {
  flex: 1 1 22%;  /* 4 chips per row: approx 25% each with gap */
  min-width: 120px; /* small screens pe bhi fit ho */
  background: #f5f5f5;
  border-radius: 6px;
  padding: 8px 12px;
  text-align: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

.sum-chip .k {
  font-weight: 700;
  font-size: 13px;
  color: #444;
  margin-bottom: 4px;
}

.sum-chip .v {
  font-weight: 900;
  font-size: 16px;
  color: #111;
}

/* Table */
.service-table{
  width:100%;
  border-collapse:collapse;
  font-size:12.5px;
}
.service-table thead th{
  background:#111;
  color:#fff;
  font-weight:900;
  padding: 3mm 2.5mm;
  text-transform:uppercase;
  letter-spacing:.4px;
  font-size:11.5px;
  border: 1px solid #111;
}
.service-table tbody td{
  border:1px solid #222;
  padding: 2.6mm 2.5mm;
  vertical-align:top;
}
.service-table tbody tr:nth-child(even){
  background:#f7f7f7;
}

/* Alignments */
.t-right{ text-align:right; }
.t-center{ text-align:center; }
.muted{ color:#444; font-size:11.5px; }

/* Totals box */
.service-totals{
  margin-top: 5mm;
  display:flex;
  justify-content:flex-end;
}
.totals-box{
  width: 75mm;
  border:1px solid #111;
  border-radius: 8px;
  overflow:hidden;
}
.totals-box .row{
  display:flex;
  justify-content:space-between;
  padding: 2.5mm 3mm;
  border-bottom:1px solid #ddd;
  background:#fff;
}
.totals-box .row:last-child{
  border-bottom:0;
  background:#111;
  color:#fff;
  font-weight:900;
}
.totals-box .row .k{ font-weight:700; }
.totals-box .row:last-child .k{ font-weight:900; }

/* Notes */
.service-note{
  margin-top: 4mm;
  padding: 3mm;
  border:1px dashed #555;
  border-radius: 8px;
  font-size:11.5px;
  color:#222;
  line-height:1.35;
}
.service-note b{ font-weight:900; }

.service-page{
  width: 210mm;
  min-height: 297mm;
  background:#fff;
  padding: 8mm 12mm 10mm;
  box-shadow: 0 10px 28px rgba(0,0,0,.12);
  border:1px solid #e7e7e7;
  font-size: 12.5px;
  color:#111;
  margin: 0 auto;
  position: relative;
  page-break-before: auto;   /* default */
}

/* print only: break before service page */
@media print{
  .a4, .service-page{
    margin:0 !important;
  }
  
  .service-card-page {
     margin:0 !important;
    box-shadow: none; 
    margin: 0;
    border: none;
  }
}


/* ================= SERVICE CARD PAGE ================= */
.notice-box {
  background: #f9f9f9;
  padding: 15px;
  margin-top: 15px;
  border-left: 4px solid #c9a24e;
}

.service-card-page{
  width: 210mm;
  min-height: 297mm;
  background:#fff;
  padding: 10mm 14mm;
  margin: 15px auto;
  box-shadow: 0 10px 28px rgba(0,0,0,.12);
  border:1px solid #e7e7e7;
  font-size:12.5px;
  page-break-before: always; /* new page */
}

.service-card-title{
  text-align:center;
  font-size:22px;
  font-weight:900;
  margin-bottom:8mm;
}

.card-section{
  margin-bottom:6mm;
}

.card-section h4{
  font-size:14px;
  font-weight:900;
  margin-bottom:3mm;
  background:#f2f2f2;
  padding:4px 6px;
  border-left:4px solid #111;
}

.card-section ul{
  margin:0;
  padding-left:18px;
  line-height:1.4;
}

.card-section li{
  margin:2mm 0;
}

.card-note{
  font-size:12px;
  line-height:1.5;
  margin-top:5mm;
}

.card-footer{
  margin-top:10mm;
  font-size:12px;
  text-align:center;
  font-weight:700;
}
</style>

@php
  
  $grandTotal = (float)($estimate->grand_total ?? 0);
  $wht = (float)($estimate->withholding_tax ?? 0);
  $others = (float)($estimate->others ?? 0);

  $rawSalesTax = $estimate->sales_tax ?? '';

  if ($rawSalesTax === null || $rawSalesTax === '') {
      $salesTax = '';
  } else {
      $t = trim((string)$rawSalesTax);

      // already like "10%" or "10.5%"
      if (str_contains($t, '%')) {
          $salesTax = $t;
      } else {
          // numeric like 10 or 10.00
          $num = (float)$t;

          // 10.00 => 10% , 10.50 => 10.5%
          $salesTax = rtrim(rtrim(number_format($num, 2, '.', ''), '0'), '.') . '%';
      }
  }
@endphp


<div class="a4-wrap">
    
    

  @if(!empty($estimate->services) && count($estimate->services) > 0)
  @php
    $svcCount = count($estimate->services);
    $sumTotal = 0;

    // Services subtotal (unit_label based)
    foreach($estimate->services as $s){
      $unit = (float)($s->unit_price ?? 0);
      $qty = (int)($s->quantity ?? 1);
      $persons = (int)($s->persons ?? 0);

      $unitLabelRaw = (string)optional($s->cardItem)->unit_label;
      $label = strtolower(trim($unitLabelRaw));

      $calc = str_contains($label, 'head') ? ($unit * $persons) : ($unit * $qty);
      $sumTotal += (float)($s->total ?? $calc);
    }

    // Banquet + taxes
    $banquetRent = (float)($estimate->total_charges ?? 0);
    $wht         = (float)($estimate->withholding_tax ?? 0);

    // sales tax percent normalize ( "10" / "10.00" / "10%" )
    $rawSalesTax = $estimate->sales_tax ?? '';
    $salesTaxPercent = 0;

    if ($rawSalesTax !== null && $rawSalesTax !== '') {
      $t = trim((string)$rawSalesTax);
      $t = str_replace('%', '', $t);
      $salesTaxPercent = (float)$t;
    }

    // Sales tax amount (base = rent + wht)  (agar sirf rent chahiye to $banquetRent kar dein)
    $salesTaxBase   = $banquetRent + $wht;
    $salesTaxAmount = ($salesTaxPercent > 0) ? (($salesTaxBase * $salesTaxPercent) / 100) : 0;

    // Final payable total
    $payableTotal = $banquetRent + $wht + $salesTaxAmount + $sumTotal;
    
    $selectedPortions = json_decode($estimate->portion ?? '[]', true) ?: [];
  $portionText = implode(' ', $selectedPortions);

    // Includes list (static)
    $includes = [
      'Fully Air-Conditioned Environment',
      'Valet Parking Service',
      'Uninterrupted Power Backup',
      'Head Waiter & Team',
      'Elegant Cutlery & Premium Crockery',
      'Stylish Sofa Seating Arrangements',
      'Live Music & Lighting',
      'Comfortable Lounge Areas',
      'Elegant Buffet Display',
      'Artistic Floral Arrangements',
      'Theme Setup',
      'Elevator (Guest & Cargo Separate)',
    ];
  @endphp

  <div class="service-page mt-2">
    <div class="service-head">
      <div class="service-brand">
        <div class="logo-box">
          <img src="{{ asset('img/logo-5.png') }}" alt="Logo" class="logo-img">
        </div>
        <div class="brand-text">OVATION<br>BANQUET</div>
      </div>

      <div class="service-title">ESTIMATE</div>

      {{-- meta: estimate date + function date + event --}}
      <div class="service-meta">
        <div><b>Date:</b>
          {{ $estimate->date ? \Carbon\Carbon::parse($estimate->date)->format('d/m/Y') : '-' }}
        </div>
      </div>
    </div>
        <div class="rowline">
              <div class="field">
                <div class="label">Function date</div>
                <div class="line"><span class="val">{{ $estimate->date_program ? \Carbon\Carbon::parse($estimate->date_program)->format('d/m/Y') : '' }}</span></div>
              </div>
        
              <div class="field xs">
                <div class="label">Day</div>
                <div class="line"><span class="val">{{ $estimate->day_program ?? '' }}</span></div>
              </div>
        
              <div class="field smaller">
                    <div class="label"><span>
            Morning
            @if(($estimate->service_type ?? '') == 'Morning')
                <span class="text-success fw-bold">✔</span>
            @endif
        </span>
        /
        <span>
            Evening
            @if(($estimate->service_type ?? '') == 'Evening')
                <span class="text-success fw-bold">✔</span>
            @endif
        </span>
        </div>
                </div>
            </div>
            <div class="rowline">
      <div class="field">
        <div class="label">Function Organizer Name</div>
        <div class="line"><span class="val">{{ strtoupper($estimate->client_name) ?? 'N/A' }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field">
        <div class="label">Cell</div>
        <div class="line"><span class="val">{{ strtoupper($estimate->client_cell1) ?? 'N/A' }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field small">
        <div class="label">Number of Guests</div>
        <div class="line"><span class="val">{{ $estimate->total_persons ?? '' }}</span></div>
      </div>

      <div class="field">
        <div class="label">Occasion</div>
        <div class="line"><span class="val">{{ $estimate->type_program ?? '' }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field">
        <div class="label">Hall</div>
        <div class="line"><span class="val hall-val">{{ $portionText }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field small">
        <div class="label">Banquet Rent</div>
        <div class="line"><span class="val">Rs {{ number_format($banquetRent, 0) }}</span></div>
      </div>

      <div class="field">
        <div class="label">Withholding Tax</div>
        <div class="line"><span class="val">Rs {{ number_format($wht, 0) }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field small">
        <div class="label">Sales Tax ({{ rtrim(rtrim(number_format($salesTaxPercent, 0, '.', ''), '0'), '.') }}%)</div>
        <div class="line"><span class="val">Rs {{ number_format($salesTaxAmount, 0) }}</span></div>
      </div>

      <div class="field">
        <div class="label">Other Services</div>
        <div class="line"><span class="val">Rs {{ number_format($sumTotal, 0) }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field">
        <div class="label">Grand Total (Payable)</div>
        <div class="line"><span class="val hall-val">Rs {{ number_format($payableTotal, 0) }}</span></div>
      </div>
    </div>
  
    <!--<div class="service-summary">-->
    <!--  <div class="sum-chip">-->
    <!--    <div class="k">Event</div>-->
    <!--    <div class="v">{{ $estimate->type_program ?? '-' }}</div>-->
    <!--  </div>-->

    <!--  <div class="sum-chip">-->
    <!--    <div class="k">Guests</div>-->
    <!--    <div class="v">{{ $estimate->total_persons ?? '-' }}</div>-->
    <!--  </div>-->

    <!--  <div class="sum-chip">-->
    <!--    <div class="k">Slot</div>-->
    <!--    <div class="v">{{ $estimate->service_type ?? '-' }}</div>-->
    <!--  </div>-->

    <!--  <div class="sum-chip">-->
    <!--    <div class="k">Function Date</div>-->
    <!--    <div class="v">-->
    <!--      {{ $estimate->date_program ? \Carbon\Carbon::parse($estimate->date_program)->format('d/m/Y') : '-' }}-->
    <!--    </div>-->
    <!--  </div>-->
    <!--</div>-->

    {{-- Includes block --}}
    <div class="includes-wrap">
      <div class="includes-box">
        <div class="includes-title">Includes</div>
        <ul class="includes-list">
          @foreach($includes as $inc)
            <li>{{ $inc }}</li>
          @endforeach
        </ul>
      </div>
    </div>

<div class="includes-title">Excludes</div>
    <table class="service-table">
      <thead>
        <tr>
          <th style="width:7%">#</th>
          <th>Service</th>
          
          <th style="width:14%">Price</th>
          <th style="width:9%">Qty / Hours</th>
          <th style="width:10%">Persons</th>
          <th style="width:16%">Discount</th>
          <th style="width:16%">Line Total</th>
        </tr>
      </thead>

      <tbody>
        @foreach($estimate->services as $i => $service)
          @php
            $unit = (float)($service->unit_price ?? 0);
            $qty = (int)($service->quantity ?? 1);
            $persons = (int)($service->persons ?? 0);
            $discount = (float)($service->discount ?? 0);

            $unitLabelRaw = (string)optional($service->cardItem)->unit_label;
            $unitLabel = ucfirst(strtolower(trim($unitLabelRaw)));
            $label = strtolower(trim($unitLabelRaw));

            $isPerHead = str_contains($label, 'head');
            $isPerHour = str_contains($label, 'hour');

            // calculations
            $calcTotal = $isPerHead ? ($unit * $persons) : ($unit * $qty);
            $lineTotal = (float)($service->total ?? $calcTotal);

            // display rules
            $qtyDisplay = $isPerHead ? '-' : $qty;
            $personsDisplay = $isPerHead ? $persons : '-';

            if($isPerHour && !$isPerHead){
              $qtyDisplay = $qty . ' Hr';
            }
          @endphp

          <tr>
            <td class="t-center">{{ $i + 1 }}</td>

            <td>
              <div>
                {{ $service->service_title ?? optional($service->cardItem)->title ?? ($service->name ?? '-') }}
              </div>

              @if(!empty(optional($service->cardItem)->description))
                <div class="muted">{{ optional($service->cardItem)->description }}</div>
              @endif

              @if(!empty($service->notes))
                <div class="muted">{{ $service->notes }}</div>
              @endif
            </td>

            <td class="t-left">Rs {{ number_format($unit, 0).' ('.$unitLabel }})</td>

            <td class="t-center">{{ $qtyDisplay }}</td>

            <td class="t-center">{{ $personsDisplay }}</td>
            
            <td class="{{ isset($discount) && $discount > 0 ? 't-left ' : 't-center' }}">{{ isset($discount) && $discount > 0 ? 'Rs ' . number_format($discount, 0) : '-' }}</td>

            <td class="t-right">Rs {{ number_format($lineTotal, 0) }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{-- Totals --}}
    <div class="service-totals" style="margin-top:6mm;">
        <table class="totals-table" style="width:100%; border-collapse:collapse;">
            <tbody>
                <tr>
                    <td style="border:1px solid #111; padding:8px 10px; font-weight:900; font-size:13px;">
                        Banquet Rent <span style="font-weight:700;">Rs {{ number_format($banquetRent, 0) }}</span> &nbsp; + &nbsp;
                        Withholding Tax <span style="font-weight:700;">Rs {{ number_format($wht, 0) }}</span> &nbsp; + &nbsp;
                        Sales Tax ({{ rtrim(rtrim(number_format($salesTaxPercent, 0, '.', ''), '0'), '.') }}%) <span style="font-weight:700;">Rs {{ number_format($salesTaxAmount, 0) }}</span> &nbsp; + &nbsp;
                        Other Services <span style="font-weight:700;">Rs {{ number_format($sumTotal, 0) }}</span>
                    </td>
                </tr>

                <tr>
                    <td style="border:1px solid #111; padding:10px; font-weight:900; font-size:14px; background:#111; color:#fff; text-align:right;">
                        Grand Total (Payable): Rs {{ number_format($payableTotal, 0) }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
  </div>
@endif



{{-- ================= SERVICE CARD PAGE ================= --}}
<div class="service-card-page">

  <div class="service-card-title">
    Service Card
  </div>

  {{-- Cold Drinks --}}
  <div class="card-section">
    <h4>Excludes: Cold Drink & Water Packages (Unlimited)</h4>
    <ul>
      <li>Pepsi & 7Up (Regular) + 1.5L Abe Dubai Water Bottle – Rs.150 per head</li>
      <li>Gourmet Pakistan Black & White + 1.5L Abe Dubai Water Bottle – Rs.150 per head</li>
      <li>Next Cola & Fizup + 1.5L Abe Dubai Water Bottle – Rs.180 per head</li>
      <li>Pepsi & 7Up (Cans) + 1.5L Abe Dubai Water Bottle – Rs.250 per head</li>
    </ul>
  </div>

  {{-- Add Ons --}}
  <div class="card-section">
    <h4>Excludes: Add-On Services</h4>
    <ul>
      <li>Cool Fire Anar (2 Pieces) – Rs.2,500 each</li>
      <li>Cool Fire Anar (4 or more) – Rs.2,000 each</li>
      <li>Fresh Flower Stage Décor – Rs.30,000</li>
      <li>Walkway Fresh Flowers – Rs.18,000</li>
      <li>Welcome Entry Stand (Bride & Groom Name) – Rs.2,500</li>
      <li>Pangifex Dance Floor with Farshi Setup – Rs.25,000</li>
      <li>LED Dance Floor – Rs.45,000</li>
      <li>Matka Entry (Minimum 6 Required) – Rs.1,800 per Matka</li>
      <li>Female Waiters – Rs.1,800 each</li>
      <li>Table Service – Rs.10,000 per 100 Guests</li>
    </ul>
  </div>

  {{-- Timing --}}
  <div class="card-section">
      <h4>Timing & Extra Charges</h4>
    
      <p><strong>Function Timings:</strong></p>
      <ul>
        <li>Slot 1: 8:30 PM – 11:30 PM</li>
        <li>Slot 2: 9:00 PM – 12:05 AM</li>
      </ul>
    
      <p><strong>Extra Charges:</strong></p>
      <ul>
        <li>Extra Hour (Advance Booking Required) – Rs. 30,000 per hour</li>
        <li>Extra Hour Sound Charges – Rs. 5,000 per hour</li>
        <li>Extra Hour Drinks & Water – Charged Separately</li>
      </ul>
    
      <hr>
    
      <div class="notice-box">
        <p><strong>Booked Function Hours:</strong></p>
        <p>The operating hours for your booked function are:</p>
        <p><strong>9:00 PM to 12:05 AM</strong></p>
        
      </div>
    </div>

  {{-- Notes --}}
  <div class="card-section">
    <h4>Additional Service Notes</h4>
    <ul>
      <li><strong>Welcome Drinks:</strong> Glasses are provided by the vendor. However, if you order welcome drinks through us, we will provide the serving glasses.</li>
      <li><strong>Starters:</strong> Extra cutlery not included. Small plates or separate cutlery charged separately.</li>
      <li><strong>Special Requests:</strong> Please inform booking office in advance for arrangements.</li>
    </ul>
  </div>

  {{-- Important --}}
    <div class="card-note">
      <strong>Important Note:</strong>
    
      <p>
        All above services are charged separately. Prices are subject to change without prior notice.
        Kindly book in advance or contact our booking office for assistance.
        If you require any other service, please contact the booking office.
      </p>
    
      <ul>
        <li>Only food is allowed from outside.</li>
        <li>Cold Drink & Water are charged separately @ Rs. 150 per head (Unlimited).</li>
        <li>Outside Cold Drink & Water are NOT allowed.</li>
        <li>Cash Payment Only.</li>
      </ul>
    </div>

  <div class="card-footer">
    <p>Thank you.</p>
    <!--<p><strong>Management<br>Ovation Banquets</strong></p>-->
    Contact: +92 321 3014411
  </div>

</div>

<!-- PRINT BUTTON -->
  <div class="top-actions noprint">
    <button type="button" class="btn btn btn-primary mt-2" onclick="window.print()">Print</button>
  </div>
</div>

@endsection
