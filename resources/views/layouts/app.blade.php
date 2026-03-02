<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>@yield('title') - Banquet Management</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/simple-datatables/style.css') }}" rel="stylesheet">
  <!-- Add this to your head tag for Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />

  <!-- Add this before the closing body tag for Select2 JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


  <!-- Template Main CSS File -->
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>
<style>
    /* ===== Header Booking Search ===== */
.booking-search{
  position: relative;
  margin-left: 16px;
}

.booking-search-group{
  align-items: center;
}

.booking-search-icon{
  background: #fff;
  border-right: 0;
  color: #6c757d;
  padding: 6px 10px;
  border-top-left-radius: 10px;
  border-bottom-left-radius: 10px;
}

.booking-search-input{
  border-left: 0;
  border-top-right-radius: 10px;
  border-bottom-right-radius: 10px;
  padding: 8px 12px;
  min-width: 380px;
  box-shadow: 0 6px 16px rgba(0,0,0,.06);
}

.booking-search-input:focus{
  box-shadow: 0 8px 18px rgba(13,110,253,.12);
}

/* dropdown */
.booking-search-dd{
  display: none;
  width: 100%;
  max-height: 260px;
  overflow-y: auto;
  margin-top: 6px;
  border: 0;
  border-radius: 12px;
  padding: 6px;
  box-shadow: 0 12px 28px rgba(0,0,0,.12);
}

.booking-search-dd .dropdown-item{
  border-radius: 10px;
  padding: 10px 10px;
  font-size: 13px;
}

.booking-search-dd .dropdown-item strong{
  font-weight: 700;
}

.booking-search-dd .dropdown-item:hover{
  background: rgba(13,110,253,.08);
}

/* responsive */
@media (max-width: 1200px){
  .booking-search-input{ min-width: 280px; }
}

@media (max-width: 768px){
  .booking-search{ display: none; }
}

</style>
<body>
  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
      <a href="#" class="logo d-flex align-items-center">
        <img src="{{ asset('img/logo-5.png') }}" alt="">
        <!-- <span class="d-none d-lg-block">FOUNDATION</span> -->
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

     <div class="search-bar booking-search">
      <div class="input-group input-group-sm booking-search-group">
        <span class="input-group-text booking-search-icon">
          <i class="bi bi-search"></i>
        </span>
    
        <input type="text" id="invoiceSearch"
          class="form-control booking-search-input"
          placeholder="Search Invoice # or Party Name"
          autocomplete="off"
        />
      </div>
    
      <ul id="searchResults" class="dropdown-menu booking-search-dd"></ul>
    </div>


    <!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
            <li class="nav-item">
                <a class="nav-link nav-icon"
                   href="{{ route('admin.bookings.create') }}"
                   title="Add Booking">
                    <i class="bi bi-calendar-plus"></i>
                </a>
            </li>

        <!-- Notifications and Messages -->
         @include('partials.notifications') 
        <!-- include('partials.messages') -->
        @include('partials.profile')
      </ul>
    </nav><!-- End Icons Navigation -->
  </header><!-- End Header -->

  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">
    @include('partials.sidebar')
  </aside><!-- End Sidebar-->

  <!-- ======= Main Content ======= -->
  <main id="main" class="main">
    @yield('content')
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Methologik Pvt Ltd</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      Designed by <a href="https://methologik.com/" target="_blank">Methologik Pvt Ltd</a>
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script>
$(function () {

    const $input   = $('#invoiceSearch');
    const $results = $('#searchResults');
    const searchUrl = "{{ route('getBookedSearch') }}";
    const showBase  = "{{ url('/admin/bookings') }}"; // /admin/bookings/{id}

    let timer = null;

    function hideDropdown(){
        $results.hide().empty();
    }

    $input.on('keyup', function () {
        const query = $(this).val().trim();

        clearTimeout(timer);

        if (query.length < 2) {
            hideDropdown();
            return;
        }

        // debounce (typing smooth)
        timer = setTimeout(function () {
            $.ajax({
              url: searchUrl,
              type: "POST",
              data: { query: query, _token: $('meta[name="csrf-token"]').attr('content') },
              success: function(res){ 

                    if (!Array.isArray(res) || res.length === 0) {
                        $results.html('<li class="dropdown-item py-1 text-muted">No results found</li>').show();
                        return;
                    }

                    let html = '';
                    res.forEach(b => {
                        const bookingNo = b.booking_no ?? '';
                        const name = (b.client_name ?? '').toUpperCase();
                       const statusRaw = (b.status ?? '');
                        const statusLower = statusRaw.toLowerCase();
                        
                        let statusClass = 'text-primary';
                        let statusText = statusLower; // default display text
                        
                        if (statusLower === 'booked') {
                            statusClass = 'text-primary';
                            statusText = 'Confirmed'; // change display text here
                        } else if (statusLower === 'canceled') {
                            statusClass = 'text-danger';
                        } else if (statusLower === 'shift') {
                            statusClass = 'text-warning';
                        }
                        html += `
                        <li class="px-2 py-1">
                            <div class="fw-semibold text-dark small">
                                ${bookingNo} - ${name}
                            </div>
                    
                            <div class="d-flex gap-1 mt-1">
                    
                                <a href="${showBase}/${b.id}/edit"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-primary">
                                   Update
                                </a>
                    
                                <a href="${showBase}/${b.id}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-success">
                                   Print
                                </a>
                                
                               <p class="${statusClass} fw-bold mb-0 text-uppercase">
    ${statusText}
</p>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        `;
                    });
                    $results.html(html).show();
                },
                error: function () {
                    $results.html('<li class="dropdown-item py-1 text-danger">Search failed</li>').show();
                }
            });
        }, 250);
    });

    // hide when click outside
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#invoiceSearch, #searchResults').length) {
            hideDropdown();
        }
    });

    // Optional: ESC to close
    $input.on('keydown', function(e){
        if (e.key === 'Escape') hideDropdown();
    });

});
</script>

  <script>
      $(document).ready(function() {
        $('input').on('focus', function() {
            $(this).removeClass('is-invalid');
            const errorDiv = $(this).next('.invalid-feedback');
            if (errorDiv.length) {
                errorDiv.hide();
            }
        });
    });
  </script>
  <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>

  <script src="{{ asset('js/main.js') }}"></script>
</body>

</html>
