<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login - Event Flow</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('img/favicon.png') }}" rel="icon">
  <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/simple-datatables/style.css') }}" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

  <main>
      
      <!-- Lead Modal -->
<div class="modal fade" id="leadModal" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Quick Details to Continue</h5>

      </div>

      <div class="modal-body">
        <form id="leadForm">
          @csrf

          <div class="mb-3">
            <label class="form-label">Your Name</label>
           <input type="text" class="form-control" id="lead_name" required minlength="3">

            <small class="text-danger d-none" id="err_name"></small>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
           <input type="text" class="form-control" id="lead_phone"
       pattern="[0-9]{10,15}" required>

            <small class="text-danger d-none" id="err_phone"></small>
          </div>

          <div class="mb-3">
            <label class="form-label">Banquet Details</label>
            <textarea class="form-control" id="lead_details" rows="3"></textarea>
            <small class="text-danger d-none" id="err_details"></small>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            Continue to Login
          </button>

        </form>
      </div>

    </div>
  </div>
</div>

    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
               <a href="{{ url('index.html') }}" class="logo d-flex align-items-center w-auto">
    <img src="{{ asset('img/logo-5.png') }}" alt="Banquet Management Logo">
    
</a>

              </div><!-- End Logo -->
              
              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                      <h5 class="card-title text-center pb-0 fs-4">Banquet Management</h5>
                   
                    <p class="text-center small">Enter your email & password to login</p>
                  </div>
            @if(session('error'))
            <div class="alert alert-danger small alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
                  <form class="row g-3 needs-validation" action="{{ route('admin.login') }}" method="POST" novalidate>
                     @csrf
                    <div class="col-12">
                      <label for="email" class="form-label">Email</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend">
        <i class="bi bi-envelope"></i>
    </span>
                        <input type="email" name="email" class="form-control" id="email" required>
                        <div class="invalid-feedback">Please enter your email.</div>
                      </div>
                    </div>

                    <div class="col-12">
                  <label for="yourPassword" class="form-label">Password</label>
                  <div class="input-group has-validation">
                    <span class="input-group-text" id="togglePassword">
                      <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                    </span>
                    <input type="password" name="password" class="form-control" id="yourPassword" required>
                    <div class="invalid-feedback">Please enter your password!</div>
                  </div>
                </div>

                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="true" id="rememberMe">
                        <label class="form-check-label" for="rememberMe">Remember me</label>
                      </div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                    </div>
                    
                    <div class="alert alert-info mt-3">
    <strong>Demo Login Credentials</strong>
    <hr>
    <p class="mb-1"><b>Email:</b> admin@gmail.com</p>
    <p class="mb-0"><b>Password:</b> 12345678</p>
</div>

                    <!--<div class="col-12">-->
                    <!--  <p class="small mb-0">Don't have account? <a href="{{ route('admin.register') }}">Create an account</a></p>-->
                    <!--</div>-->
                  </form>

                </div>
              </div>
            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="{{ asset('vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>

  <script src="{{ asset('js/main.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('yourPassword');
    const togglePasswordIcon = document.getElementById('togglePasswordIcon');

    togglePassword.addEventListener('click', function() {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);

        togglePasswordIcon.classList.toggle('bi-eye');
        togglePasswordIcon.classList.toggle('bi-eye-slash');
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    @if(!session('login_lead_done'))
        new bootstrap.Modal(document.getElementById('leadModal')).show();
    @endif

    $('#leadForm').submit(function(e){
        e.preventDefault();

        $('.text-danger').addClass('d-none');

        $.ajax({
           url: "/admin/login-lead",


            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                name: $('#lead_name').val(),
                phone: $('#lead_phone').val(),
                banquet_details: $('#lead_details').val()
            },
            success: function(res){
                Swal.fire({
                    toast:true,
                    position:'top-end',
                    icon:'success',
                    title: res.message,
                    showConfirmButton:false,
                    timer:2500
                });

                bootstrap.Modal.getInstance(
                    document.getElementById('leadModal')
                ).hide();
            },
            error: function(xhr){
                let errors = xhr.responseJSON.errors;
                if(errors.name){
                    $('#err_name').text(errors.name[0]).removeClass('d-none');
                }
                if(errors.phone){
                    $('#err_phone').text(errors.phone[0]).removeClass('d-none');
                }
                if(errors.banquet_details){
                    $('#err_details').text(errors.banquet_details[0]).removeClass('d-none');
                }
            }
        });
    });

});
</script>


</body>

</html>