<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Register - Event Flow</title>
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
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="assets/img/logo.png" alt="">
                  <span class="d-none d-lg-block">Banquet Management</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    <h5 class="card-title text-center pb-0 fs-4">Create an Account</h5>
                    <p class="text-center small">Enter your personal details to create account</p>
                  </div>
        
                @if($errors->any())
                    <div class="alert alert-danger small alert-dismissible fade show" role="alert">
                        @foreach($errors->all() as $error)
                        {{ $error }}
                        @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                  <form class="row g-3 needs-validation" action="{{ route('admin.register') }}" method="POST" novalidate>
                    @csrf
                    <div class="col-12">
                      <label for="yourName" class="form-label">Name</label>
                    <div class="input-group has-validation">
                      <span class="input-group-text" id="inputGroupPrepend">
                            <i class="bi bi-person"></i>
                        </span>
                      <input type="text" name="name" class="form-control" id="yourName" required>
                      <div class="invalid-feedback">Please, enter your name!</div>
                    </div>
                    </div>

                    <div class="col-12">
                      <label for="yourEmail" class="form-label">Email</label>
                      <div class="input-group has-validation">
    <span class="input-group-text" id="inputGroupPrepend">
        <i class="bi bi-envelope"></i> <!-- Email icon -->
    </span>
                      <input type="email" name="email" class="form-control" id="yourEmail" required>
                      <div class="invalid-feedback">Please enter a valid Email adddress!</div>
                    </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPhone" class="form-label">Phone No</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text" id="inputGroupPrepend"><i class="bi bi-telephone"></i></span>
                        <input type="text" name="phone" class="form-control" id="yourPhone" required>
                        <div class="invalid-feedback">Please choose a phone no.</div>
                      </div>
                    </div>

                    <div class="col-12">
                    <label for="yourPassword" class="form-label">Password</label>
                    <div class="input-group has-validation">
                    <span class="input-group-text" id="inputGroupPrepend">
                        <i class="bi bi-eye-slash" id="togglePassword"></i> 
                    </span>
                    <input type="password" name="password" class="form-control" id="yourPassword" required>
                    <div class="invalid-feedback">Please enter your password!</div>
                </div>
                </div>

                <div class="col-12">
                    <label for="yourCPassword" class="form-label">Confirm Password</label>
                    <div class="input-group has-validation">
                    <span class="input-group-text" id="inputGroupPrepend">
                        <i class="bi bi-eye-slash" id="togglePassword1"></i>
                    </span>
                    <input type="password" name="password_confirmation" class="form-control" id="yourCPassword" required>
                    <div class="invalid-feedback" id="password-match-error">Passwords do not match!</div>
                    </div>
                </div>

                    <div class="col-12">
                      <div class="form-check">
                        <input class="form-check-input" name="terms" type="checkbox" value="" id="acceptTerms" required>
                        <label class="form-check-label" for="acceptTerms">I agree and accept the <a href="#">terms and conditions</a></label>
                        <div class="invalid-feedback">You must agree before submitting.</div>
                      </div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Create Account</button>
                    </div>
                    <div class="col-12">
                      <p class="small mb-0">Already have an account? <a href="{{ route('admin.login') }}">Log-in</a></p>
                    </div>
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
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script src="{{ asset('js/main.js') }}"></script>
  <script type="text/javascript">
      document.getElementById('yourCPassword').addEventListener('input', function () {
    var password = document.getElementById('yourPassword').value;
    var confirmPassword = document.getElementById('yourCPassword').value;
    var confirmPasswordField = document.getElementById('yourCPassword');
    var errorMessage = document.getElementById('password-match-error');

    if (password !== confirmPassword) {
        confirmPasswordField.classList.add('is-invalid');
        errorMessage.classList.remove('d-none');
      
    } else {
        confirmPasswordField.classList.remove('is-invalid');
        errorMessage.classList.add('d-none');
        
    }
});


document.getElementById('togglePassword').addEventListener('click', function (e) {
    const passwordInput = document.getElementById('yourPassword');
    const icon = e.target;

    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
});

document.getElementById('togglePassword1').addEventListener('click', function (e) {
    const passwordInput = document.getElementById('yourCPassword');
    const icon = e.target;

    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordInput.setAttribute('type', type);

    icon.classList.toggle('bi-eye');
    icon.classList.toggle('bi-eye-slash');
});

document.querySelector("form").addEventListener("submit", function(event) {
    event.preventDefault();
       Swal.fire({
        title: "Registration Not Allowed!",
        text: "Admin does not allow user registration.",
        icon: "error", 
        confirmButtonText: "OK"
    });

});

  </script>

</body>

</html>