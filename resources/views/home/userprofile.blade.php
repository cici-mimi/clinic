<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">

  <!-- Bootstrap & MDB CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- Laravel public base path (placed after CDN links so they don’t break) -->
  <base href="/public">

  <title>Patient Profile</title>
  <style>
    body {
      background-color: #f0f8ff; /* Soft baby blue */
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .breadcrumb {
      background-color: #eaf4ff;
      border-radius: 12px;
      padding: 10px 16px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .card-header {
      background-color: #f9fbfd;
      font-weight: 600;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }

    .btn-custom {
      border-radius: 25px;
      font-size: 14px;
      padding: 10px 20px;
      transition: all 0.2s ease-in-out;
    }

    .btn-custom:hover {
      transform: translateY(-2px);
    }

    .list-group-item {
      border: none;
      padding: 12px 20px;
      font-size: 15px;
    }

    .list-group-item .badge {
      font-size: 14px;
      border-radius: 8px;
      padding: 6px 12px;
    }

    .section-header {
      font-size: 20px;
      font-weight: 600;
      color: #1a3c63;
    }

    .text-muted {
      color: #6c757d !important;
    }

    @media (max-width: 768px) {
      .col-lg-4, .col-lg-8 {
        flex: 0 0 100%;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <section>
    <div class="container py-5">
      <!-- Breadcrumb -->
      <div class="row">
        <div class="col">
          <nav aria-label="breadcrumb" class="bg-light rounded-3 p-3 mb-4">
            <ol class="breadcrumb mb-0">
              <li class="breadcrumb-item">
                <a href="{{route('mainhomepage')}}"><i class="fas fa-home me-1"></i> Home</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">
                <i class="fas fa-user me-1"></i> Patient Profile
              </li>
            </ol>
          </nav>
        </div>
      </div>

      <div class="row">
        <!-- Sidebar Actions -->
        <div class="col-lg-4">
          <div class="card mb-4">
            <div class="card-body text-center">
              <div class="d-flex justify-content-center mb-3 flex-wrap">
                <a href="{{ route('userprescriptions') }}" class="btn btn-success me-2 mb-2 btn-custom" data-bs-toggle="tooltip" title="View Prescriptions">
                  <i class="fas fa-file-medical me-1"></i> Prescriptions
                </a>
                <a href="{{ route('user_bookings') }}" class="btn btn-outline-success mb-2 btn-custom" data-bs-toggle="tooltip" title="View Medical Timeline">
                  <i class="fas fa-calendar-check me-1"></i> Medical Timeline
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Patient Info + Health Overview -->
        <div class="col-lg-8">
          <!-- Patient Info Card -->
          <div class="card mb-4">
            <div class="card-header">
              Patient Information
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-sm-3"><strong>Full Name</strong></div>
                <div class="col-sm-9 text-muted">
                  {{ Str::title($user->first_name) }} {{ Str::title($user->last_name) }}
                </div>
              </div>
              <hr>
              <div class="row mb-3">
                <div class="col-sm-3"><strong>Email</strong></div>
                <div class="col-sm-9 text-muted">{{ $user->email }}</div>
              </div>
              <hr>
              <div class="row mb-3">
                <div class="col-sm-3"><strong>Phone</strong></div>
                <div class="col-sm-9 text-muted">
                  {{ preg_match('/^0\d{10}$/', $user->phone) ? '+63' . substr($user->phone, 1) : $user->phone }} 
              </div>
              <hr>
              <div class="row mb-3">
                <div class="col-sm-3"><strong>Address</strong></div>
                <div class="col-sm-9 text-muted">{{$user->address ?? 'Not recorded' }}</div>
              </div>
              
            </div>
          </div>

          <!-- Health Overview Card -->
          <div class="card mb-4">
            <div class="card-body">
              <h5 class="section-header mb-4"><i class="fas fa-heartbeat me-2 text-danger"></i> Health Overview</h5>
              <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  Last Visit
                  <span class="badge bg-info">
                    {{-- {{ $user->last_login_at ? $user->last_login_at->format('M d, Y h:i A') : 'N/A' }} --}}
                </li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Bootstrap & MDB JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
</body>
</html>
