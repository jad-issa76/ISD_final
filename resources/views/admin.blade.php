<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="{{ asset('app-assets/css/vendors.css') }}">
  <link rel="stylesheet" href="{{ asset('app-assets/css/app.css') }}">
</head>

<body style="background:#f5f5f5">

<div class="container" style="margin-top:60px; max-width:900px;">
  <div class="card shadow-sm">
    <div class="card-header text-center">
      <h3 class="mb-0">Admin Dashboard</h3>
      <small class="text-muted">Manage pharmacies and medicines</small>
    </div>

    <div class="card-body">
      <div class="row">

        <!-- PHARMACIES -->
        <div class="col-md-6 mb-3">
          <a class="btn btn-primary btn-block"
             href="{{ route('pharmacies.index') }}">
            View Pharmacies
          </a>
        </div>

        <div class="col-md-6 mb-3">
          <a class="btn btn-success btn-block"
             href="{{ route('pharmacies.create') }}">
            Add Pharmacy
          </a>
        </div>

        <!-- MEDICINES -->
        <div class="col-md-6 mb-3">
          <a class="btn btn-primary btn-block"
             href="{{ route('medicines.index') }}">
            View Medicines
          </a>
        </div>

        <div class="col-md-6 mb-3">
          <a class="btn btn-success btn-block"
             href="{{ route('medicines.create') }}">
            Add Medicine
          </a>
        </div>

      </div>

      <hr>

      <!-- LOGOUT -->
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger btn-block" type="submit">
          Logout
        </button>
      </form>

    </div>
  </div>
</div>

</body>
</html>
