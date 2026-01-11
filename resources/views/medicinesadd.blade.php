<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="author" content="PIXINVENT">
  <title>Add Medicine | Medication Guide</title>

  <link rel="apple-touch-icon" href="{{asset('app-assets/images/ico/apple-icon-120.png')}}">
  <link rel="shortcut icon" type="image/x-icon" href="{{asset('app-assets/images/ico/favicon.ico')}}">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700" rel="stylesheet">
  <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css" rel="stylesheet">

  <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/vendors.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/app.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/core/menu/menu-types/vertical-overlay-menu.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('app-assets/css/core/colors/palette-gradient.css')}}">
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/style.css')}}">
</head>

<body class="vertical-layout vertical-overlay-menu 2-columns menu-expanded fixed-navbar"
data-open="click" data-menu="vertical-overlay-menu" data-col="2-columns">

  <!-- TOP NAV -->
  <nav style="background-color:green!Important" class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-dark bg-primary navbar-shadow navbar-brand-center">
    <div class="navbar-wrapper">
      <div class="navbar-header">
        <ul class="nav navbar-nav flex-row">
          <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
          <li class="nav-item">
            <a class="navbar-brand" href="{{ url('/user') }}">
              <img class="brand-logo" alt="logo" src="{{asset('app-assets/images/logo/logo.png')}}">
              <h3 class="brand-text">Medication Guide</h3>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- SIDE MENU -->
  <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow menu-border" data-scroll-to-active="true">
    <div class="main-menu-content">
      <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">

        <li class="nav-item">
          <a href="#"><i class="la la-calendar"></i><span class="menu-title">PHARMACIES</span></a>
          <ul class="menu-content">
            <li><a class="menu-item" href="{{ route('pharmacies.index') }}">LIST</a></li>
            <li><a class="menu-item" href="{{ route('pharmacies.create') }}">ADD</a></li>
          </ul>
        </li>

        <li class="nav-item active">
          <a href="#"><i class="la la-code-fork"></i><span class="menu-title">MEDICINES</span></a>
          <ul class="menu-content">
            <li><a class="menu-item" href="{{ route('medicines.index') }}">LIST</a></li>
            <li><a class="menu-item" href="{{ route('medicines.create') }}">ADD</a></li>
          </ul>
        </li>

      </ul>
    </div>
  </div>

  <!-- CONTENT -->
  <div class="app-content content">
    <div class="content-wrapper">
      <div class="content-body">

        <section id="html">
          <div class="row">
            <div class="col-12">
              <div class="card">

                <div class="card-header">
                  <h4 class="card-title">ADD MEDICINE</h4>
                </div>

                <div class="card-content collpase show">
                  <div class="card-body card-dashboard">

                    @if ($errors->any())
                      <div class="alert alert-danger">
                        <ul class="mb-0">
                          @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                          @endforeach
                        </ul>
                      </div>
                    @endif

                    @if($pharmacies->count() == 0)
                      <div class="alert alert-warning">
                        No pharmacies found. Please add a pharmacy first.
                      </div>
                    @else
                      <form method="POST" action="{{ route('medicines.store') }}">
                        @csrf

                        <fieldset class="form-group">
                          <small class="text-muted">Example: <i>Panadol</i></small>
                          <input type="text" name="name" class="form-control" placeholder="Medicine Name" value="{{ old('name') }}" required>
                        </fieldset>

                        <fieldset class="form-group">
                          <small class="text-muted">Example: <i>5.00</i></small>
                          <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="{{ old('price') }}" required>
                        </fieldset>

                        <fieldset class="form-group">
                          <small class="text-muted">Select Pharmacy</small>
                          <select name="pharmacy_id" class="form-control" required>
                            <option value="" disabled selected>-- Choose pharmacy --</option>
                            @foreach($pharmacies as $p)
                              <option value="{{ $p->id }}" {{ old('pharmacy_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                              </option>
                            @endforeach
                          </select>
                        </fieldset>

                        <button type="submit" class="btn btn-success btn-block">
                          SAVE
                        </button>
                      </form>
                    @endif

                  </div>
                </div>

              </div>
            </div>
          </div>
        </section>

      </div>
    </div>
  </div>

  <footer class="footer footer-static footer-light navbar-border navbar-shadow"></footer>

  <script src="{{asset('app-assets/vendors/js/vendors.min.js')}}" type="text/javascript"></script>
  <script src="{{asset('app-assets/js/core/app-menu.js')}}" type="text/javascript"></script>
  <script src="{{asset('app-assets/js/core/app.js')}}" type="text/javascript"></script>
  <script src="{{asset('app-assets/js/scripts/customizer.js')}}" type="text/javascript"></script>
</body>
</html>
