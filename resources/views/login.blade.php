<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | ISD_Final</title>
  <link rel="stylesheet" href="{{ asset('app-assets/css/vendors.css') }}">
  <link rel="stylesheet" href="{{ asset('app-assets/css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('app-assets/css/pages/login-register.css') }}">
</head>
<body class="vertical-layout vertical-menu 1-column blank-page">

  <div class="app-content content">
    <div class="content-wrapper">
      <div class="content-body">
        <section class="flexbox-container">
          <div class="col-12 d-flex align-items-center justify-content-center">
            <div class="col-md-4 col-10 box-shadow-2 p-0">
              <div class="card px-2 py-2 m-0">
                <div class="card-header border-0 text-center">
                  <h6>Login</h6>
                </div>
                <div class="card-content">
                  <div class="card-body">

                    <!-- Show errors -->
                    @if ($errors->any())
                        <div style="color:red;">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Show success -->
                    @if (session('success'))
                        <div style="color:green;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form method="POST" action="{{ route('login-user') }}" class="form-horizontal">
  @csrf

  <fieldset class="form-group position-relative has-icon-left">
    <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    <div class="form-control-position">
      <i class="feather icon-user"></i>
    </div>
  </fieldset>

  <fieldset class="form-group position-relative has-icon-left">
    <input type="password" name="password" class="form-control" placeholder="Password" required>
    <div class="form-control-position">
      <i class="feather icon-lock"></i>
    </div>
  </fieldset>

  <button type="submit" class="btn btn-primary btn-block">
    Login
  </button>
</form>



                    <p class="text-center">
                        Don't have an account? <a href="{{ route('register') }}">Register</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</body>
</html>
