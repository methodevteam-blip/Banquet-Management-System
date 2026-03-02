@extends('layouts.app')
@section('title', 'Booking Invoice')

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
  
/* ================= WAITER MENU ================= */
.waiter-desc{
  margin-top: 4mm;
  border: 1px solid #111;
  /*border-radius: 8px;*/
  padding: 3mm 4mm;
  background: #fff;
  font-size: 12px;
  line-height: 1.35;
}
.waiter-desc .wd-title{
  font-weight: 900;
  font-size: 12.5px;
  margin-bottom: 2mm;
  text-transform: uppercase;
  letter-spacing: .3px;
}
.waiter-desc .wd-text{
  color:#111;
  white-space: pre-wrap;   /* line breaks maintain */
  word-break: break-word;
}

.waiter-menu{
  border: 1px solid #111;
  padding: 3mm 4mm;      /* thora compact */
  margin: 3mm 0 4mm;
  background:#fff;
}

.waiter-menu .wm-title{
  font-weight: 900;
  display: inline-block;
  padding: 1mm 2.5mm;    /* compact */
  border: 1px solid #111;
  margin-bottom: 2mm;    /* gap kam */
  font-size: 13px;
  line-height: 1;
}

.waiter-menu .wm-grid{
  display:flex;
  gap: 10mm;             /* columns gap kam */
}

.waiter-menu .wm-col{
  flex:1;
}

.waiter-menu .wm-row{
  display:flex;
  align-items:flex-end;
  gap: 3mm;              /* number & line gap */
  padding: 0.7mm 0;      /* line gap kam */
  font-size: 12px;
  line-height: 1;
}

.waiter-menu .wm-no{
  width: 12mm;
  font-weight: 700;
  text-align:left;
}

.waiter-menu .wm-line{
  flex:1;
  border-bottom: 1px dotted #444;
  min-height: 3.6mm;     /* row height kam */
  position: relative;
}

.waiter-menu .wm-text{
  position:absolute;
  left: 1.2mm;
  bottom: 0.2mm;         /* text line ke qareeb */
  background:#fff;
  padding: 0 1.5mm;      /* compact */
  font-size: 11.5px;
  line-height: 1;
  white-space: nowrap;   /* 1 line me */
  overflow: hidden;      /* long text cut */
  text-overflow: ellipsis;
  max-width: 95%;
}

.waiter-menu .wm-total{
  margin-top: 3mm;
  padding-top: 2mm;
  border-top: 1px solid #111;
  font-weight: 900;
  display:flex;
  justify-content:space-between;
  font-size: 12px;
  line-height: 1;
}

/* Print me same rahe */
@media print{
  .waiter-menu{
    border: 1px solid #111 !important;
  }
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
    margin: 2.5mm 0;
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
}



</style>

@php
  $selectedPortions = json_decode($booking->portion ?? '[]', true) ?: [];
  $portionText = implode(' ', $selectedPortions);

  $grandTotal = (float)($booking->grand_total ?? 0);
  $wht = (float)($booking->withholding_tax ?? 0);
  $others = (float)($booking->others ?? 0);
  $daw = (float)($booking->drink_and_water ?? 0);
  $adv = (float)($booking->advance_paid ?? 0);
  $totaldiscount = (float)($booking->total_discount ?? 0);
  $balance = max($grandTotal - $adv, 0);

  $rawSalesTax = $booking->sales_tax ?? '';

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


<div class="a4-wrap" >

  <div class="a4" id="print-invoice">

    <div class="top mb-5">
      <div class="brand-left">
        <div class="logo-box">
          <img src="{{ asset('img/logo-5.png') }}" alt="Logo" class="logo-img">
        </div>
        @php
    $parts = explode(' ', $admin->name, 2);
@endphp

<div class="brand-text">
    {{ strtoupper($parts[0]) }}<br>
    {{ strtoupper($parts[1] ?? '') }}
</div>
      </div>

      <div class="title-mid">@switch(strtolower($booking->status))
                            @case('booked')
                                BOOKING
                                @break
                        
                            @case('shift')
                                SHIFT
                                @break
                        
                            @case('canceled')
                                CANCELED
                                @break
                        @endswitch
                        </div>

      <div class="date-right">
        <div style="font-weight:700;">Date:</div>
        <div style="min-width:38mm;border-bottom:1px solid #222;height:4.6mm;position:relative;">
          <span class="val">{{ $booking->date ? \Carbon\Carbon::parse($booking->date)->format('d/m/Y') : '' }}</span>
        </div>
      </div>
    </div>

    <div class="rowline">
      <div class="field small">
        <div class="label">S.No.</div>
        <div class="line"><span class="val">{{ $booking->booking_no ?? '' }}</span></div>
      </div>
      <div class="field"></div>
    </div>

    <div class="rowline">
      <div class="field">
        <div class="label">Function date</div>
        <div class="line"><span class="val">{{ $booking->date_program ? \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') : '' }}</span></div>
      </div>

      <div class="field xs">
        <div class="label">Day</div>
        <div class="line"><span class="val">{{ $booking->day_program ?? '' }}</span></div>
      </div>

      <div class="field smaller">
            <div class="label"><span>
    Morning
    @if(($booking->service_type ?? '') == 'Morning')
        <span class="text-success fw-bold">✔</span>
    @endif
</span>
/
<span>
    Evening
    @if(($booking->service_type ?? '') == 'Evening')
        <span class="text-success fw-bold">✔</span>
    @endif
</span>
</div>
        </div>
    </div>

    <div class="rowline">
      <div class="field">
        <div class="label">Function Organizer Name</div>
        <div class="line"><span class="val">{{ strtoupper($booking->client_name) ?? 'N/A' }}</span></div>
      </div>
    </div>

    <div class="rowline">
      <div class="field">
        <div class="label">Function Organizer CNIC No.</div>
        <div class="line"><span class="val">{{ $booking->cnic ?? '' }}</span></div>
      </div>
    </div>

    <div class="rowline">
      <div class="field">
        <div class="label">Address.</div>
        <div class="line"><span class="val">{{ $booking->address ?? '' }}</span></div>
      </div>
    </div>

    <div class="rowline">
      <div class="field small">
        <div class="label">Tel. Res.</div>
        <div class="line"><span class="val">{{ $booking->tel_res ?? '' }}</span></div>
      </div>

      <div class="field small">
        <div class="label">Cell</div>
        <div class="line"><span class="val">{{ $booking->client_cell1 ?? '' }}</span></div>
      </div>

      <div class="field small">
        <div class="label">Office</div>
        <div class="line"><span class="val">{{ $booking->office ?? '' }}</span></div>
      </div>
    </div>

    <div class="rowline">
      <div class="field small">
        <div class="label">Number of Guests</div>
        <div class="line"><span class="val">{{ $booking->total_persons ?? '' }}</span></div>
      </div>

      <div class="field">
        <div class="label">Occasion</div>
        <div class="line"><span class="val">{{ $booking->type_program ?? '' }}</span></div>
      </div>
    </div>

    <div class="rowline">
      <div class="field">
        <div class="label">Hall</div>
        <div class="line"><span class="val hall-val">{{ $portionText }}</span></div>
      </div>
    </div>
    
    <div class="rowline">
      <div class="field">
        <div class="label">Function Type</div>
        <div class="line"><span class="val hall-val">{{ $booking->hall_type ?? '' }}</span></div>
      </div>
      
       <div class="field">
        <div class="label">Sound Operator</div>
        <div class="line"><span class="val hall-val">{{ $booking->sound_system ?? '' }}</span></div>
      </div>
    </div>
    
    @if(in_array(strtolower($booking->status), ['canceled', 'shift']))
        <div class="note">
            <b>Reason:</b>
            {{ strtolower($booking->status) === 'canceled' 
                ? $booking->cancel_reason 
                : $booking->shift_reason 
            }}
        </div>
    @endif


    <!-- Amounts -->
    <div class="amounts-wrap">
      <div class="row dropdown-row" style="margin:0;">
        <div class="col-2"></div>
        <div class="col-8" style="padding:0;">
          <table class="amounts">
            <tr>
              <td class="amt-label"><span>Banquet Rent</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format((float)($booking->total_charges ?? 0), 0) }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Add withholding tax</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($wht ?? 0, 0) }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Add Sales tax @ % (see note below)</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ $salesTax }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Cold Drink & Water Unlimited</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($daw ?? 0, 0) }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Other Services</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($others ?? 0, 0) }}</span></td>
            </tr>
             <tr>
              <td class="amt-label"><span>Discount</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($totaldiscount ?? 0, 0) }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Total</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($grandTotal ?? 0, 0) }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Less: Advance paid</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($adv ?? 0, 0) }}</span></td>
            </tr>
            <tr>
              <td class="amt-label"><span>Balance</span></td>
              <td class="amt-rs">Rs</td>
              <td class="amt-val"><span class="val">{{ number_format($balance ?? 0, 0) }}</span></td>
            </tr>
          </table>
        </div>
        <div class="col-2"></div>
      </div>
    </div>
    
    @if($invoiceFooter)

    {{-- HEADER --}}
    <div class="note">
        {!! $invoiceFooter->header !!}
    </div>

    {{-- BODY --}}
    {!! $invoiceFooter->body !!}

    {{-- FOOTER --}}
   
    <div class="agree">
      {!! $invoiceFooter->footer !!}
    </div>
    
    <div class="bottom">

    {{-- SIGNATURE OF MANAGER --}}
    <div class="sign">
        <div class="sline"></div>
        <div style="font-weight:900;">
            {!! $invoiceFooter->signature_manager !!}
        </div>
    </div>

    {{-- AC UNIT NOTE (CENTER) --}}
    <div class="ac-box">
        {!! $invoiceFooter->ac_unit_note !!}
    </div>

    {{-- SIGNATURE OF ORGANIZER --}}
    <div class="sign">
        <div class="sline"></div>
        <div style="font-weight:900;">
            {!! $invoiceFooter->signature_organizer !!}
        </div>
    </div>

</div>


@endif

  </div>
  
@php
    // Fetch grouped services
    $othersServices = $booking->services()->get();
    $drinkWaterServices = $booking->drink_and_water_services()->get();

    // Subtotals
    $sumOthers = 0;
    $hourQty = 0;
    foreach($othersServices as $s){
        $unit = (float)($s->unit_price ?? 0);
        $qty = (int)($s->quantity ?? 1);
        $persons = (int)($s->persons ?? 0);

        $unitLabelRaw = (string)optional($s->cardItem)->unit_label;
        $label = strtolower(trim($unitLabelRaw));

        $calc = str_contains($label, 'head') ? ($unit * $persons) : ($unit * $qty);
        $sumOthers += (float)($s->total ?? $calc);
        
        if($s->cardItem->unit_label == 'per hour'){
        $hourQty = $s->quantity;
        }
    }

    $sumDrinkWater = 0;
    foreach($drinkWaterServices as $s){
        $unit = (float)($s->unit_price ?? 0);
        $persons = (int)($s->persons ?? 0);

        $calc = $unit * $persons; // always per head
        $sumDrinkWater += (float)($s->total ?? $calc);
    }

    // Banquet + taxes
    $banquetRent = (float)($booking->total_charges ?? 0);
    $wht = (float)($booking->withholding_tax ?? 0);

    // Sales tax percent normalize
    $rawSalesTax = $booking->sales_tax ?? '';
    $salesTaxPercent = 0;
    if ($rawSalesTax !== null && $rawSalesTax !== '') {
        $t = trim((string)$rawSalesTax);
        $t = str_replace('%', '', $t);
        $salesTaxPercent = (float)$t;
    }

    $salesTaxBase = $banquetRent + $wht;
    $salesTaxAmount = ($salesTaxPercent > 0) ? (($salesTaxBase * $salesTaxPercent) / 100) : 0;

    // Final payable total
    $payableTotal = $banquetRent + $wht + $salesTaxAmount + $sumOthers + $sumDrinkWater;

    // Includes list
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
@php
            use Carbon\Carbon;
        
            if ($booking->service_type === 'Morning') {
                $startTime = Carbon::createFromFormat('h A', '1 PM');
                $endTime   = Carbon::createFromFormat('h A', '4 PM');
            } elseif ($booking->service_type === 'Evening') {
                $startTime = Carbon::createFromFormat('h A', '9 PM');
                $endTime   = Carbon::createFromFormat('h A', '12 AM');
            }
        
            // HourQty sirf end time me add hoga
            $finalEndTime = (clone $endTime)->addHours($hourQty);
        @endphp

<div class="service-page mt-2" id="print-services">
    <div class="service-head">
        <div class="service-brand">
            <div class="logo-box">
                <img src="{{ asset('img/logo-5.png') }}" alt="Logo" class="logo-img">
            </div>
            @php
    $parts = explode(' ', $admin->name, 2);
@endphp

<div class="brand-text">
    {{ strtoupper($parts[0]) }}<br>
    {{ strtoupper($parts[1] ?? '') }}
</div>
        </div>

        <div class="service-title">SERVICES</div>

        <div class="service-meta">
            <div><b>Booking #</b> {{ $booking->booking_no ?? '-' }}</div>
            <div><b>Date:</b> {{ $booking->date ? \Carbon\Carbon::parse($booking->date)->format('d/m/Y') : '-' }}</div>
        </div>
    </div>

    <div class="service-summary">
        <div class="sum-chip"><div class="k">Function Date</div><div class="v">{{ $booking->date_program ? \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') : '-' }}</div></div>
        <div class="sum-chip"><div class="k">Event</div><div class="v">{{ $booking->type_program ?? '-' }}</div></div>
        <div class="sum-chip"><div class="k">Guests</div><div class="v">{{ $booking->total_persons ?? '-' }}</div></div>
          <div class="sum-chip"><div class="k">Function Type</div><div class="v">{{ $booking->hall_type ?? '-' }}</div></div>
       <div class="sum-chip">
    <div class="k">Slot</div>
    <div class="v">
        <div>{{ ucfirst($booking->service_type) }}</div>
        <div class="v">
            
        
        Timing ( {{ $startTime->format('h A') }} - {{ $finalEndTime->format('h A') }} )

        </div>
    </div>
</div>

        <div class="sum-chip"><div class="k">Hall</div><div class="v">{{ $portionText }}</div></div>
      
       
    </div>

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

    <table class="service-table">
        <thead>
            <tr>
                <th style="width:7%">#</th>
                <th>Service</th>
                <th style="width:16%">Price</th>
                <th style="width:9%">Qty / Hours</th>
                <th style="width:10%">Persons</th>
                <th style="width:14%">Discount</th>
                <th style="width:16%">Line Total</th>
            </tr>
        </thead>
        <tbody>
            {{-- Drink & Water Services --}}
            @foreach($drinkWaterServices as $i => $service)
                @php
                    $unit = (float)($service->unit_price ?? 0);
                    $discount = (float)($service->discount ?? '-' );
                    $persons = (int)($service->persons ?? 0);

                  $pricingType = $service->pricing_type ?? 'flat';   // DEFINE FIRST

                $qty = (int)($service->quantity ?? 1);
                $persons = (int)($service->persons ?? 0);
                
                $calcTotal = $pricingType === 'per_head'
                    ? ($unit * $persons)
                    : ($unit * $qty);
                
                $lineTotal = (float)($service->total ?? $calcTotal);
                
                if ($pricingType === 'per_head') {
                    $qtyDisplay = '-';
                    $personsDisplay = $persons;
                    $unitLabel = 'Per Head';
                } else {
                    $qtyDisplay = $qty;
                    $personsDisplay = '-';
                    $unitLabel = 'Flat';
                }


                @endphp

                <tr>
                    <td class="t-center">{{ $i + 1 }}</td>
                    <td>{{ $service->service_title ?? optional($service->cardItem)->title ?? '-' }}</td>
                    <td class="t-left">Rs {{ number_format($unit, 0) }}{!! !empty($unitLabel) ? ' (' . $unitLabel . ')' : '' !!}</td>
                    <td class="t-center">{{ $qtyDisplay }}</td>
                    <td class="t-center">{{ $personsDisplay }}</td>
                    <td class="{{ isset($discount) && $discount > 0 ? 't-left ' : 't-center' }}">{{ isset($discount) && $discount > 0 ? 'Rs ' . number_format($discount, 0) : '-' }}</td>
                    <td class="t-right">Rs {{ number_format($lineTotal, 0) }}</td>
                </tr>
            @endforeach
            
            {{-- Others Services --}}
            @foreach($othersServices as $i => $service)
                @php
                    $unit = (float)($service->unit_price ?? 0);
                    $discount = (float)($service->discount ?? '-');
                    $qty = (int)($service->quantity ?? 1);
                    $persons = (int)($service->persons ?? 0);

                    $unitLabelRaw = (string)optional($service->cardItem)->unit_label;
                    $unitLabel = ucfirst(strtolower(trim($unitLabelRaw))); 
                    $label = strtolower(trim($unitLabelRaw));

                    $isPerHead = str_contains($label, 'head');
                    $calcTotal = $isPerHead ? ($unit * $persons) : ($unit * $qty);
                    $lineTotal = (float)($service->total ?? $calcTotal);

                    $qtyDisplay = $isPerHead ? '-' : $qty;
                    
                    $personsDisplay = $isPerHead ? $persons : '-';
                @endphp

                <tr>
                    <td class="t-center">{{ $i + 1 + count($drinkWaterServices) }}</td>
                    <td>{{ $service->service_title ?? optional($service->cardItem)->title  ?? '-' }}</td>
                    <td class="t-left">Rs {{ number_format($unit, 0) }}{!! !empty($unitLabel) ? ' (' . $unitLabel . ')' : '' !!}</td>
                    <td class="t-center">{{ $qtyDisplay }} {{ ($unitLabel && strtolower($unitLabel) == 'per hour' 
            ? ' Hr' 
            : ''
          )  }}</td>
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
                        Cold Drink & Water Unlimited <span style="font-weight:700;">Rs {{ number_format($sumDrinkWater, 0) }}</span> &nbsp; + &nbsp;
                        Other Services <span style="font-weight:700;">Rs {{ number_format($sumOthers, 0) }}</span>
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

    {{-- Notes --}}
    <!--<div class="service-note" style="margin-top:10px;">-->
    <!--    <b>Note:</b>-->
    <!--    <ul style="margin:6px 0 0 18px; padding:0;">-->
    <!--        <li><b>Per Head</b> = Price × Persons (Qty column shows “-”).</li>-->
    <!--        <li><b>Per Hour</b> = Price × Hours (shown in Qty column).</li>-->
    <!--        <li><b>Each / Flat</b> = Price × Quantity.</li>-->
    <!--        <li><b>Sales Tax Amount</b> = (Banquet Rent + Withholding Tax) × Sales Tax %.</li>-->
    <!--    </ul>-->
    <!--</div>-->
</div>

<div class="service-page mt-2" id="print-waiter">
    <div class="service-head">
        <div class="service-brand">
            <div class="logo-box">
                <img src="{{ asset('img/logo-5.png') }}" alt="Logo" class="logo-img">
            </div>
            @php
    $parts = explode(' ', $admin->name, 2);
@endphp

<div class="brand-text">
    {{ strtoupper($parts[0]) }}<br>
    {{ strtoupper($parts[1] ?? '') }}
</div>
        </div>

        <div class="service-title">WAITER SHEET</div>

        <div class="service-meta">
            <div><b>Booking #</b> {{ $booking->booking_no ?? '-' }}</div>
            <div><b>Date:</b> {{ $booking->date ? \Carbon\Carbon::parse($booking->date)->format('d/m/Y') : '-' }}</div>

        </div>
    </div>
    <div class="service-summary">
         <div class="sum-chip"><div class="k">Name</div><div class="v">{{ strtoupper($booking->client_name) ?? 'N/A' }}</div></div>
        <div class="sum-chip"><div class="k">Function Date</div><div class="v">{{ $booking->date_program ? \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') : '-' }}</div></div>
        <div class="sum-chip"><div class="k">Event</div><div class="v">{{ $booking->type_program ?? '-' }}</div></div>
        <div class="sum-chip"><div class="k">Guests</div><div class="v">{{ $booking->total_persons ?? '-' }}</div></div>
        <div class="sum-chip"><div class="k">Function Type</div><div class="v">{{ $booking->hall_type ?? '-' }}</div></div>
       
         
       <div class="sum-chip">
    <div class="k">Slot</div>
    <div class="v">
        <div>{{ ucfirst($booking->service_type) }}</div>
        
    </div>
</div>

        <div class="sum-chip"><div class="k">Timing</div><div class="v">{{ $startTime->format('h A') }} - {{ $finalEndTime->format('h A') }}</div></div>
        <div class="sum-chip"><div class="k">Hall</div><div class="v">{{ $portionText }}</div></div>
        
         @php
  $desc = trim((string)($booking->description ?? ''));
  
  $checklist = [
    ['label' => 'Washrooms cleaned (Ladies & Gents)', 'checked' => false],
    ['label' => 'Washroom floors dry & clean', 'checked' => false],
    ['label' => 'Soap dispensers filled', 'checked' => false],
    ['label' => 'Hand towels placed / paper towels available', 'checked' => false],
    ['label' => 'Air fresheners checked & working', 'checked' => false],

    ['label' => 'Hall floor cleaned & dry', 'checked' => false],
    ['label' => 'Tables clean & properly arranged', 'checked' => false],
    ['label' => 'Chairs & sofas clean', 'checked' => false],
    ['label' => 'Crockery, cutlery & glassware clean', 'checked' => false],
    ['label' => 'Buffet setup complete & clean', 'checked' => false],

    ['label' => 'Stage setup ready', 'checked' => false],
    ['label' => 'Guest table setup complete', 'checked' => false],
    ['label' => 'Entry & lobby area clean', 'checked' => false],
    ['label' => 'Dustbins placed with fresh plastic bags', 'checked' => false],

    ['label' => 'Lighting & AC checked', 'checked' => false],
    ['label' => 'Sound system tested', 'checked' => false],

    ['label' => 'Staff in proper uniform & grooming', 'checked' => false],
    ['label' => 'Hair caps, masks & gloves available for food service', 'checked' => false],
];

@endphp

@if($desc !== '')
  <div class="sum-chip"><div class="k"></div><div class="v">{{ $desc ?? '-' }}</div></div>
@endif
      
       
    </div>
    
    <div class="waiter-menu" style="border:1px solid #000; padding:12px; font-size:14.5px;">
    
    <div class="wm-title" style="font-size:17px; font-weight:700; text-align:center; margin-bottom:10px;">
        Event Readiness Checklist
    </div>

    <div class="wm-grid" style="display:flex; gap:20px;">
        
        {{-- LEFT COLUMN --}}
        <div class="wm-col" style="width:50%;">
            @for($i = 0; $i < 9; $i++)
                @if(isset($checklist[$i]))
                    <div class="wm-row" style="display:flex; align-items:flex-start; margin-bottom:7px;">
                        
                        <div class="wm-no" style="width:28px; font-size:14.5px;">
                            {{ $i + 1 }})
                        </div>
  
                        <div class="wm-line" style="display:flex; align-items:flex-start; gap:6px;">
                            
                            <span class="wm-text" style="font-size:14px; line-height:1.35;">
                                <input type="checkbox" style="
                               appearance:none;
                               -webkit-appearance:none;
                               width:16px;
                               height:16px;
                               border:1.5px solid #000;
                               margin-top:2px;
                               cursor:pointer;
                               ">
                                {{ $checklist[$i]['label'] }}
                            </span>
                        </div>
                    </div>
                @endif
            @endfor
        </div>

        {{-- RIGHT COLUMN --}}
        <div class="wm-col" style="width:50%;">
            @for($i = 9; $i < count($checklist); $i++)
                <div class="wm-row" style="display:flex; align-items:flex-start; margin-bottom:7px;">
                    
                    <div class="wm-no" style="width:28px; font-size:14.5px;">
                        {{ $i + 1 }})
                    </div>

                    <div class="wm-line" style="display:flex; align-items:flex-start; gap:6px;">
                       
                        <span class="wm-text" style="font-size:14.5px; line-height:1.35;">
                             <input type="checkbox" style="
                               appearance:none;
                               -webkit-appearance:none;
                               width:16px;
                               height:16px;
                               border:1.5px solid #000;
                               margin-top:2px;
                               cursor:pointer;
                               ">
                            {{ $checklist[$i]['label'] }}
                        </span>
                    </div>
                </div>
            @endfor
        </div>

    </div>

    <div class="wm-total" style="margin-top:10px; text-align:right; font-size:15px; font-weight:bold;">
    </div>

    <div style="margin-top:15px; display:flex; justify-content:space-between; font-size:14.5px;">
        <div><strong>Checked By (Head Waiter):</strong> __________</div>
        <div><strong>Time:</strong> __________</div>
    </div>

</div>



    {{--
@php
  // waiter sheet me 20 lines show karni hain (2 columns 1-10, 11-20)
  // is mai array pass krengy food ka wo auto utha lega jese $includes ka array hai
  $menuItems = [] ?? [];
  $left  = array_slice($menuItems, 0, 10);
  $right = array_slice($menuItems, 10, 10);
@endphp

<div class="waiter-menu">
  <div class="wm-title">Menu</div>

  <div class="wm-grid">
    <div class="wm-col">
      @for($i=0; $i < 10; $i++)
        <div class="wm-row">
          <div class="wm-no">{{ $i+1 }})</div>
          <div class="wm-line">
            <span class="wm-text">{{ $left[$i] ?? '' }}</span>
          </div>
        </div>
      @endfor
    </div>

    <div class="wm-col">
      @for($i=0; $i < 10; $i++)
        <div class="wm-row">
          <div class="wm-no">{{ $i+11 }})</div>
          <div class="wm-line">
            <span class="wm-text">{{ $right[$i] ?? '' }}</span>
          </div>
        </div>
      @endfor
    </div>
  </div>

  <div class="wm-total">
    <div>Total Food</div>
    <div>{{ count($menuItems) }}</div>
  </div>
</div>

@php
  $desc = trim((string)($booking->description ?? ''));
@endphp

@if($desc !== '')
  <div class="waiter-desc">
    <div class="wd-title">Description</div>
    <div class="wd-text">{{ $desc }}</div>
  </div>
@endif
--}}




<table class="service-table mt-2" style="font-size:14px; font-weight:400;">
        <thead>
            <tr>
                <th style="width:7%">#</th>
                <th>Service</th>
            </tr>
        </thead>
        <tbody>
            
                @php
                    $counter = 1;
                @endphp
                
                <tr>
                    <td class="t-center">{{ $counter++ }}</td>
                    <td>{{ $booking->hall_type }} <span class="text-success fw-bold">✔</span></td>
                </tr>
                @if($booking->sound_system === 'Yes')
                <tr>
                    <td class="t-center">{{ $counter++ }}</td>
                    <td>Sound System <span class="text-success fw-bold">✔</span></td>
                </tr>
                @endif
                
                {{-- Drink & Water Services --}}
                @foreach($drinkWaterServices as $service)
                <tr>
                    <td class="t-center">{{ $counter++ }}</td>
                    <td>{{ $service->service_title ? $service->cardItem->title : $service->service_title }} ( {{ $service->quantity }} {{ ($service->cardItem->unit_label && strtolower($service->cardItem->unit_label) == 'per hour' 
            ? ' Hr' 
            : ''
          )  }} )  <span class="text-success fw-bold">✔</span></td>
                </tr>
                @endforeach
                
                {{-- Others Services --}}
                @foreach($othersServices as $service)
                <tr>
                    <td class="t-center">{{ $counter++ }}</td>
                    <td>{{ $service->service_title ? $service->cardItem->title : $service->service_title }} ( {{ $service->quantity }} {{ ($service->cardItem->unit_label && strtolower($service->cardItem->unit_label) == 'per hour' 
            ? ' Hr' 
            : ''
          )  }} )  <span class="text-success fw-bold">✔</span></td>
                </tr>
                @endforeach
        </tbody>
    </table>
    @php
    $totalGuests = $booking->total_persons ?? 0;

    // Portions count
    $portionArray = json_decode($booking->portion, true);
    $portionCount = is_array($portionArray) ? count($portionArray) : 1;

    // Waiters calculation: 3 per 100 guests + extra for remaining
    $baseWaiters = floor($totalGuests / 100) * 3;
    $remainingGuests = $totalGuests % 100;
    $extraWaiter = ($remainingGuests > 0) ? ceil($remainingGuests / 50) : 0;
    $waitersCount = $baseWaiters + $extraWaiter;

    $headWaiterCount = $portionCount;
    $darbanCount = $portionCount;
    

    // Darban = 1 per portion
    $totalGuests = $booking->total_persons ?? 0;

    if ($totalGuests <= 200) {
        $valetCount = 3;
    } elseif ($totalGuests <= 300) {
        $valetCount = 4;
    } else {
        $valetCount = 4; // base valet for first 300+
        $remainingGuests = $totalGuests - 300;

        while ($remainingGuests > 0) {
            if ($remainingGuests >= 300) {
                $valetCount += 1; // +1 valet for each complete 300 block
                $remainingGuests -= 300;
            } else {
                break; // remaining < 300 → stop
            }
        }
    }

    $staffServices = [
        ['title' => 'Head Waiter', 'quantity' => $headWaiterCount, 'price' => 1000],
        ['title' => 'Waiter', 'quantity' => $waitersCount, 'price' => 600],
        ['title' => 'Valet', 'quantity' => $valetCount, 'price' => 300],
        ['title' => 'Darban', 'quantity' => $darbanCount, 'price' => 300],
    ];

    $totalAmount = 0;
    $totalStaff = [
        'Head Waiter' => 0,
        'Waiter' => 0,
        'Valet' => 0,
        'Darban' => 0,
    ];
@endphp


<div class="staff-services mt-2">
    <table class="service-table" style="font-size:14px; font-weight:400;">
        <thead>
            <tr>
                <th style="width:7%">#</th>
                <th>Staff / Service</th>
                <th>No. of Staff</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffServices as $index => $staff)
                @php
                    $amount = $staff['quantity'] * $staff['price'];
                    $totalAmount += $amount;
                    $totalStaff[$staff['title']] += $staff['quantity'];
                @endphp
                <tr>
                    <td class="t-center">{{ $index + 1 }}</td>
                    <td>{{ $staff['title'] }}</td>
                    <td class="t-center">{{ $staff['quantity'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!--<div class="staff-summary mt-2">-->
    <!--    <div><b>Total Head Waiters:</b> {{ $totalStaff['Head Waiter'] }}</div>-->
    <!--    <div><b>Total Waiters:</b> {{ $totalStaff['Waiter'] }}</div>-->
    <!--    <div><b>Total Valets:</b> {{ $totalStaff['Valet'] }}</div>-->
    <!--    <div><b>Total Darbans:</b> {{ $totalStaff['Darban'] }}</div>-->
    <!--</div>-->
</div>
</div>

<div class="service-page mt-2" id="print-accounts">

  {{-- HEADER --}}
  <div class="service-head">
    <div class="service-brand">
      <div class="logo-box">
        <img src="{{ asset('img/logo-5.png') }}" class="logo-img">
      </div>
       @php
    $parts = explode(' ', $admin->name, 2);
@endphp

<div class="brand-text">
    {{ strtoupper($parts[0]) }}<br>
    {{ strtoupper($parts[1] ?? '') }}
</div>
    </div>

    <div class="service-title">ACCOUNTS SHEET</div>

    <div class="service-meta">
      <div><b style="font-size:18px;">Booking #</b> <span style="font-size:18px;font-weight:bold">{{ $booking->booking_no }}</span></div>
      <div><b>Date:</b> {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
    </div>
  </div>

  {{-- FUNCTION DETAILS --}}
  <div class="service-summary">
    <div class="sum-chip"><div class="k">Organizer</div><div class="v">{{ $booking->client_name }}</div></div>
   <div class="sum-chip">
    <div class="k">Function Date</div>
    <div class="v">
        {{ \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y') }}
        <br>
        <small>{{ $booking->day_program ?? \Carbon\Carbon::parse($booking->date_program)->format('l') }}</small>
    </div>
</div>

    <div class="sum-chip"><div class="k">Slot</div><div class="v">{{ ucfirst($booking->service_type) }}</div></div>
    <div class="sum-chip"><div class="k">Timing</div><div class="v">{{ $startTime->format('h A') }} - {{ $finalEndTime->format('h A') }}</div></div>
    <div class="sum-chip"><div class="k">Guests</div><div class="v">{{ $booking->total_persons }}</div></div>
    <div class="sum-chip"><div class="k">Hall</div><div class="v">{{ $portionText }}</div></div>
    <div class="sum-chip"><div class="k">Occasion</div><div class="v">{{ $booking->type_program ?? 'Event not provided' }}</div></div>
    <div class="sum-chip"><div class="k">Function Type</div><div class="v">{{ $booking->hall_type }}</div></div>
    
  </div>

  {{-- ORIGINAL SERVICES TABLE --}}
  <h5 class="mt-3">Services Details</h5>
  <table class="service-table mt-1">
    <thead>
      <tr>
        <th>#</th>
        <th>Service</th>
        <th class="t-right">Amount (Rs)</th>
      </tr>
    </thead>
    <tbody>
      @php $i = 1; @endphp
      @foreach($drinkWaterServices as $service)
      <tr>
        <td class="t-center">{{ $i++ }}</td>
        <td>{{ $service->service_title ?? $service->cardItem->title }}</td>
        <td class="t-right">{{ number_format($service->total ?? ($service->unit_price * $service->persons),0) }}</td>
      </tr>
      @endforeach

      @foreach($othersServices as $service)
      <tr>
        <td class="t-center">{{ $i++ }}</td>
        <td>{{ $service->service_title ?? $service->cardItem->title }}</td>
        <td class="t-right">{{ number_format($service->total ?? 0,0) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  {{-- TOTALS TABLE --}}
  <h5 class="mt-4">Account Summary</h5>
  @php
    $banquetRent = (float) ($booking->total_charges ?? 0);
    $wht = (float) ($booking->withholding_tax ?? 0);
    $drinkWater = (float) ($booking->drink_and_water ?? 0);
    $others = (float) ($booking->others ?? 0);
    $advance = (float) ($booking->advance_paid ?? 0);
    $salesTaxPercent = !empty($booking->sales_tax) ? (float) str_replace('%','',$booking->sales_tax) : 0;
    $salesTaxAmount = (($banquetRent + $wht) * $salesTaxPercent) / 100;
    $grandTotal = $banquetRent + $wht + $salesTaxAmount + $drinkWater + $others;
    $balance = max($grandTotal - $advance, 0);
  @endphp

  <table class="service-table mt-1">
    <tbody>
      <tr>
        <td>Banquet Rent</td>
        <td class="t-right">{{ number_format($banquetRent,0) }}</td>
      </tr>

      {{-- Show WHT only if > 0 --}}
      @if($wht > 0)
      <tr>
        <td>Withholding Tax</td>
        <td class="t-right">{{ number_format($wht,0) }}</td>
      </tr>
      @endif

      {{-- Show Sales Tax only if > 0 --}}
      @if($salesTaxAmount > 0)
      <tr>
        <td>Sales Tax ({{ $salesTaxPercent }}%)</td>
        <td class="t-right">{{ number_format($salesTaxAmount,0) }}</td>
      </tr>
      @endif

      <tr>
        <td>Cold Drink & Water</td>
        <td class="t-right">{{ number_format($drinkWater,0) }}</td>
      </tr>
      <tr>
        <td>Other Services</td>
        <td class="t-right">{{ number_format($others,0) }}</td>
      </tr>
      <tr>
        <td><b>Grand Total</b></td>
        <td class="t-right"><b>{{ number_format($grandTotal,0) }}</b></td>
      </tr>
      <tr>
        <td>Advance Paid</td>
        <td class="t-right">{{ number_format($advance,0) }}</td>
      </tr>
      <tr>
        <td><b>Balance</b></td>
        <td class="t-right"><b>{{ number_format($balance,0) }}</b></td>
      </tr>
    </tbody>
  </table>

</div>
      <!-- PRINT BUTTON -->
      <!--<div class="top-actions noprint">-->
      <!--  <button type="button" class="btn btn btn-primary mt-2" onclick="window.print()">Print</button>-->
      <!--</div>-->
      
<div class="top-actions noprint mt-2">
  <button type="button" class="btn btn-warning mt-2"
    onclick="printSection('print-invoice','Booking Invoice','{{ $booking->booking_no ?? '' }}')">
    Print Booking Invoice
  </button>

  <button type="button" class="btn btn-success mt-2"
    onclick="printSection('print-services','Services','{{ $booking->booking_no ?? '' }}')">
    Print Services
  </button>

  <button type="button" class="btn btn-dark mt-2"
    onclick="printSection('print-waiter','Waiter Sheet','{{ $booking->booking_no ?? '' }}')">
    Print Waiter Sheet
  </button>
  
  <button type="button" class="btn btn-info mt-2"
  onclick="printSection('print-accounts','Accounts Sheet','{{ $booking->booking_no ?? '' }}')">
  Print Accounts
</button>


  <button type="button" class="btn btn-primary mt-2"
    onclick="printAllWithName('Booking Invoice - {{ $booking->booking_no ?? '' }}')">
    Print All
  </button>
</div>


      
</div>
<script>
function makeFileName(pageName, bookingNo) {
  const bn = (bookingNo || '').toString().trim();
  return bn ? `${pageName} - ${bn}` : pageName;
}

function printSection(sectionId, pageName = 'Print', bookingNo = '') {
  const section = document.getElementById(sectionId);
  if (!section) return;

  const fileName = makeFileName(pageName, bookingNo);

  const oldTitle = document.title; 
  document.title = fileName;

  const iframe = document.createElement('iframe');
  iframe.style.position = 'fixed';
  iframe.style.right = '0';
  iframe.style.bottom = '0';
  iframe.style.width = '0';
  iframe.style.height = '0';
  iframe.style.border = '0';

  document.body.appendChild(iframe);

  const doc = iframe.contentWindow.document;
  doc.open();
  doc.write(`
    <html>
      <head>
        <title>${fileName}</title>
        ${Array.from(document.querySelectorAll('style, link[rel="stylesheet"]'))
          .map(el => el.outerHTML).join('')}
      </head>
      <body>${section.outerHTML}</body>
    </html>
  `);
  doc.close();

  // wait for iframe to load so title is applied
  iframe.onload = function () {
    try {
      iframe.contentWindow.document.title = fileName;
    } catch(e) {}

    setTimeout(() => {
      iframe.contentWindow.focus();
      iframe.contentWindow.print();

      setTimeout(() => {
        document.body.removeChild(iframe);
        document.title = oldTitle;     // restore
      }, 800);

    }, 250);
  };
}

// Print All with custom filename
function printAllWithName(fileName) {
  const oldTitle = document.title;
  document.title = fileName;

  setTimeout(() => {
    window.print();
    setTimeout(() => document.title = oldTitle, 800);
  }, 200);
}
</script>

@endsection
