<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">

  <title>Medication Guide</title>

  <link rel="apple-touch-icon" href="{{ asset('app-assets/images/ico/apple-icon-120.png') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('app-assets/images/ico/favicon.ico') }}">

  <link href="https://fonts.googleapis.com/css?family=Open+Sans|Quicksand" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/vendors.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/app.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/menu/menu-types/vertical-overlay-menu.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/css/core/colors/palette-gradient.css') }}">
</head>

<body class="vertical-layout vertical-overlay-menu 2-columns menu-expanded fixed-navbar"
style="background-image: url({{ asset('main1.jpg') }}); background-size: cover;">

<h1 style="text-align:center;font-size:60px;font-weight:bold;font-style:oblique;">
  MEDICATION GUIDE
</h1>

<div class="app-content content">
  <div class="content-wrapper">
    <div class="content-body">

      <section>
        <div class="row">
          <div class="col-12">
            <div class="card">

              <div class="card-header" style="background-color:#35c4ba;">
                <h4 class="card-title text-white">MEDICATION GUIDE</h4>
              </div>

              <div class="card-content" style="background-color:#4ecfc6;">
                <div class="card-body">

                  <p class="text-muted">
                    This website helps you find medicines available in Saida with their prices and pharmacies.
                  </p>

                  {{-- SEARCH FORM --}}
                  <form method="GET" action="{{ route('medicine.search') }}">

                    <fieldset class="form-group">
                      <small class="text-muted">
                        Example: <i>Panadol</i>
                      </small>
                      <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Enter medicine name"
                        value="{{ $q ?? '' }}"
                        required
                      >
                    </fieldset>

                    <fieldset class="form-group">
                      <button type="submit" class="btn btn-success btn-block">
                        SEARCH
                      </button>
                    </fieldset>

                  </form>

                  {{-- RESULTS --}}
                  @if(isset($results))
                    <hr>

                    @if($results->count() == 0)
                      <p class="text-danger"><b>No medicine found.</b></p>
                    @else
                      <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                          <tr>
                            <th>Medicine</th>
                            <th>Pharmacy</th>
                            <th>Price</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($results as $row)
                            <tr>
                              <td>{{ $row->medicine }}</td>
                              <td>{{ $row->pharmacy }}</td>
                              <td>{{ $row->price }}</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    @endif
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

<script src="{{ asset('app-assets/vendors/js/vendors.min.js') }}"></script>
<script src="{{ asset('app-assets/js/core/app-menu.js') }}"></script>
<script src="{{ asset('app-assets/js/core/app.js') }}"></script>

</body>
</html>
