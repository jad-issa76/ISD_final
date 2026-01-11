<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | ISD_Final</title>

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
                  <h6 class="m-0">Create Account</h6>
                </div>

                <div class="card-content">
                  <div class="card-body">

                    {{-- Errors --}}
                    @if ($errors->any())
                      <div class="alert alert-danger">
                        <ul class="mb-0">
                          @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                          @endforeach
                        </ul>
                      </div>
                    @endif

                    {{-- Success --}}
                    @if (session('success'))
                      <div class="alert alert-success">
                        {{ session('success') }}
                      </div>
                    @endif

                    <form method="POST" action="{{ route('register-user') }}">
                      @csrf

                      <div class="form-group">
                        <input
                          type="text"
                          name="name"
                          class="form-control"
                          placeholder="User Name"
                          value="{{ old('name') }}"
                          required
                        >
                      </div>

                      <div class="form-group">
                        <input
                          type="email"
                          name="email"
                          class="form-control"
                          placeholder="Your Email Address"
                          value="{{ old('email') }}"
                          required
                        >
                      </div>

                      <div class="form-group">
                        <input
                          type="password"
                          name="password"
                          class="form-control"
                          placeholder="Enter Password"
                          required
                        >
                      </div>

                      <button type="submit" class="btn btn-primary btn-block">
                        Register
                      </button>
                    </form>

                    <p class="text-center mt-2 mb-0">
                      Already have an account?
                      <a href="{{ route('login') }}">Login</a>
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
