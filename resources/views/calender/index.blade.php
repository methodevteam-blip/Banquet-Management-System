@extends('layouts.app')

@section('title', 'Calendar')
@section('content')
<style>
  /* Calendar height */
  #calendar { width: 100%; height: 600px; }

  /* ===== Month View Styling ===== */
  .fc-dayGridMonth-view .fc-daygrid-event {
    border-radius: 6px;
    padding: 2px 6px;
    font-size: 11px;
    line-height: 1.15;
    /*margin: 2px 0;*/
    border: 0 !important;
  }

  .fc-dayGridMonth-view .fc-daygrid-event .fc-event-title {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-weight: 700;
    font-size: 10px;
  }
  
  .fc-day-today{
      background-color:#dfffe0 !important;
      font-weight:bold !important;
  }

  /* dot remove (agar kisi reason se list-item lag gaya to bhi dot na aaye) */
  .fc-dayGridMonth-view .fc-daygrid-event-dot {
    display: none !important;
  }

  /* event time hide (month view) */
  .fc-dayGridMonth-view .fc-event-time {
    display: none !important;
  }
  .card-title {
    padding: 10px 0 0 0;
  }
  .row {
    display: flex;
    align-items: stretch; /* dono columns same height */
}
.col-md-9, .col-md-3 {
    display: flex;
    flex-direction: column;
}
.col-md-9 .card, .col-md-3 .card {
    flex: 1; /* cards fill full column height */
}
#calendar {
    flex: 1; /* calendar stretch */
}

</style>
<div class="pagetitle">
    <h1>Event Calendar</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Event Calendar</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row">
        <!-- Calendar Column -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Event Calendar</h5>
                    <div class="mb-4">
                        <label for="searchDate" class="form-label">Search Event by Date:</label>
                       <small class="d-block mb-2" style="color: green; font-size: 12px;">Note: "/" will be added automatically</small>
                        <div class="input-group">
                            <input type="text" id="searchDate" class="form-control" placeholder="DD/MM/YYYY" maxlength="10" />
                            <button id="searchBtn" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
    <div class="card">
        <div class="card-body">

            <h5 class="card-title">Event Bookings</h5>

            <!-- Search Box -->
            <input type="text"
                   id="bookingSearch"
                   class="form-control mb-3"
                   placeholder="Search by Booking No, Date, Slot, Portion, Program...">

            <!-- Booking List -->
            <ul id="sideLabels"
                style="max-height: 665px; overflow-y: auto; padding-left: 0; list-style: none;">

                @foreach($bookings as $booking)
                    <li class="booking-item"
                        style="background-color: lightgray; padding: 10px; margin-bottom: 8px; border-radius: 6px;">

                        <!-- Top Row: Booking No + Buttons -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Booking No: {{ $booking->booking_no }}</strong>

                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                   class="btn btn-primary fw-bold text-decoration-none"
                                   target="_blank"
                                   title="View Invoice">
                                    <i class="bi bi-receipt"></i>
                                </a>

                                <a href="{{ route('admin.bookings.edit', $booking->id) }}"
                                   class="btn btn-warning fw-bold text-decoration-none"
                                   title="Edit Booking">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Booking Details -->
                        <strong>
                            {{ \Carbon\Carbon::parse($booking->date_program)->format('d/m/Y - l') }}
                        </strong><br>

                        <strong>Slot:</strong> {{ $booking->service_type }}<br>

                        <strong>Portion:</strong>
                        {{ is_array(json_decode($booking->portion, true))
                            ? implode(', ', json_decode($booking->portion, true))
                            : $booking->portion }}
                        <br>

                        <strong>Program Type:</strong> {{ $booking->type_program }}<br>

                        <strong>Total Persons:</strong> {{ $booking->total_persons }}
                    </li>
                @endforeach

            </ul>

        </div>
    </div>
</div>

    </div>
</section>

<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">

<!-- Optional: Adding some custom styling -->
<style>
    #calendar {
        width: 100%;
        height: 600px;
    }
</style>

<!-- Bootstrap Modal for showing event details -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="eventModalLabel">Event Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <strong>Booking No:</strong> <span id="eventNo"></span><br>
                <strong>Title:</strong> <span id="eventTitle"></span><br>
                <strong>Event Date:</strong> <span id="eventDate"></span><br>
                <strong>Description:</strong> <span id="eventDescription"></span><br>
                <strong>Total Charges:</strong> <span id="eventCharges"></span><br>
                <strong>Received Amount:</strong> <span id="eventReceived"></span><br>
                <strong>Due Amount:</strong> <span id="eventDue"></span>
            </div>

            <!-- FOOTER BUTTONS -->
            <div class="modal-footer justify-content-between">
                <div>
                    <a href="#" id="viewBookingBtn"
                       class="btn btn-sm btn-primary fw-bold"
                       target="_blank">
                        <i class="bi bi-receipt"></i> Invoice
                    </a>

                    <a href="#" id="editBookingBtn"
                       class="btn btn-sm btn-warning fw-bold">
                        <i class="bi bi-pencil-square"></i> Edit
                    </a>
                </div>

                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>

<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment-hijri@2.1.2/moment-hijri.js"></script>
<!-- Search Script -->
<script>
document.getElementById('bookingSearch').addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    let items = document.querySelectorAll('#sideLabels .booking-item');

    items.forEach(function (item) {
        let text = item.innerText.toLowerCase();
        item.style.display = text.includes(value) ? '' : 'none';
    });
});
</script>
<script>

document.getElementById('searchDate').addEventListener('input', function (e) {
    let value = e.target.value.replace(/[^0-9]/g, "");
    if (value.length > 2) value = value.slice(0, 2) + "/" + value.slice(2);
    if (value.length > 5) value = value.slice(0, 5) + "/" + value.slice(5);
    e.target.value = value;
});

document.addEventListener('DOMContentLoaded', function () {

    /* ================= Islamic Events ================= */
    const islamicEvents = {
        '1-10':  'عید الفطر',
        '10-12': 'عید الاضحی',
        '12-3':  'عید میلاد النبی ﷺ',
        '10-1':  'یومِ عاشورہ',
        '27-7':  'شبِ معراج',
        '15-8':  'شبِ برات',
        '27-9':  'شبِ قدر'
    };

    const hijriMonthsUrdu = {
        'Muharram': 'محرم',
        'Safar': 'صفر',
        'Rabiʿ al-Awwal': 'ربیع الاول',
        'Rabiʿ al-Thani': 'ربیع الثانی',
        'Jumada al-Ula': 'جمادی الاول',
        'Jumada al-Thaniyah': 'جمادی الثانی',
        'Rajab': 'رجب',
        'Shaʿban': 'شعبان',
        'Ramadan': 'رمضان',
        'Shawwal': 'شوال',
        'Dhu al-Qiʿdah': 'ذوالقعدہ',
        'Dhu al-Hijjah': 'ذوالحجہ'
    };

    var calendarEl = document.getElementById('calendar');

    var events = @json($events).map(function(event) {
        event.backgroundColor = (event.paid_status === 'paid') ? '#4154f1' : 'red';
        event.borderColor     = (event.paid_status === 'paid') ? '#4154f1' : 'red';
        return event;
    });

    var calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        /* Gregorian + Hijri title */
        titleFormat: function (arg) {
            let g = moment(arg.start).format('MMMM YYYY');
            let h = moment(arg.start).format('iMMMM iYYYY');
            return g + ' | ' + h;
        },

        displayEventTime: false,
        eventDisplay: 'list-item',

        events: events,

        /* ================= Hijri Date + Islamic Events ================= */
        dayCellDidMount: function(info) {

            let m = moment(info.date);

            let hijriDay   = m.format('iD');
            let hijriMonthEn = m.format('iMMMM');
            let hijriMonthUr = hijriMonthsUrdu[hijriMonthEn] ?? hijriMonthEn;

            let hijriKey = hijriDay + '-' + m.format('iM');
            let eventName = islamicEvents[hijriKey];

            let hijriText = hijriDay;

            if (hijriDay === '1') {
                hijriText = hijriDay + ' ' + hijriMonthUr;
            }

            let hijriEl = document.createElement('div');
            hijriEl.style.fontSize = '10px';
            hijriEl.style.textAlign = 'right';

            if (eventName) {
                hijriEl.innerHTML = `
                    <div style="color:red;font-weight:bold">${hijriText}</div>
                    <div style="color:red;font-size:10px;font-weight:bold">${eventName}</div>
                `;
                // info.el.style.backgroundColor = '#ffcccc';
            } else {
                hijriEl.innerHTML = `<span style="color:#198754">${hijriText}</span>`;
            }

            let top = info.el.querySelector('.fc-daygrid-day-top');
            if (top) top.appendChild(hijriEl);
        },

        eventDidMount: function(info){
            if(info.view.type === 'dayGridMonth'){
                info.el.style.background = 'transparent';
                info.el.style.border = 'none';
                info.el.style.padding = '0';
                info.el.style.color =
                    (info.event.extendedProps.paid_status === 'paid')
                        ? '#4154f1'
                        : 'red';
            }
        },

        eventClick: function(info) {
            document.getElementById('eventNo').innerText = info.event.extendedProps.bookingNo;
            document.getElementById('eventTitle').innerText = info.event.title;
            document.getElementById('eventDate').innerText = info.event.start.toLocaleDateString('en-GB');
            document.getElementById('eventDescription').innerText = info.event.extendedProps.description;
            document.getElementById('eventCharges').innerText = info.event.extendedProps.charges;
            document.getElementById('eventReceived').innerText = info.event.extendedProps.received;
            document.getElementById('eventDue').innerText = info.event.extendedProps.due;

            document.getElementById('viewBookingBtn').href = '/admin/bookings/' + info.event.id;
            document.getElementById('editBookingBtn').href = '/admin/bookings/' + info.event.id + '/edit';

            new bootstrap.Modal(document.getElementById('eventModal')).show();
        }
    });

    calendar.render();

    /* ================= Search Date ================= */
    document.getElementById('searchBtn').addEventListener('click', function () {
    
        let selectedDate = document.getElementById('searchDate').value.trim();
        let regex = /^\d{2}\/\d{2}\/\d{4}$/;
    
        // Format check
        if (!regex.test(selectedDate)) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Format!',
                text: 'Please enter the date in DD/MM/YYYY format.'
            });
            return;
        }
    
        // Split and convert to numbers
        let [day, month, year] = selectedDate.split('/').map(Number);
        let d = new Date(year, month - 1, day);
    
        // Validity check
        if (d.getFullYear() !== year || (d.getMonth() + 1) !== month || d.getDate() !== day) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Date!',
                text: 'The date you entered does not exist.'
            });
            return;
        }
    
        // Go to the date in the calendar
        calendar.gotoDate(d);
    
        // Reset previous highlights
        document.querySelectorAll('.fc-daygrid-day').forEach(el => {
            el.style.backgroundColor = '';
            el.style.fontWeight = '';
        });
    
        // Format target for day highlight
        let target = `${year}-${String(month).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
    
        // Highlight the day
        setTimeout(() => {
            document.querySelectorAll(`[data-date="${target}"]`).forEach(c => {
                c.style.backgroundColor = '#dfffe0';
                c.style.fontWeight = 'bold';
            });
        }, 400);
    
    });

});
</script>
@endsection
