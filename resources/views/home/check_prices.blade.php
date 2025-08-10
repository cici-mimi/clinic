<!doctype html>
<html class="no-js" lang="zxx">
<head>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background-color: #f5f7fa;
      padding-top: 2rem;
    }

    main {
      background-color: #ffffff;
      padding: 2rem;
      border-radius: 0.75rem;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    .table-container {
      max-height: 400px;
      overflow-y: auto;
      border-radius: 0.5rem;
      margin-bottom: 2rem;
    }

    thead th {
      position: sticky;
      top: 0;
      background-color: #002d72;
      color: #fff;
      font-size: 1.1rem;
      z-index: 2;
      padding: 1rem;
    }

    table td, table th {
      white-space: nowrap;
      text-overflow: ellipsis;
      overflow: hidden;
      padding: 0.75rem 1rem;
      font-size: 1rem;
    }

    .card {
      border-radius: 0.5rem;
    }

    h3 {
      margin-bottom: 1rem;
      color: #002d72;
    }

    @media (min-width: 992px) {
      .col-lg-6 {
        flex: 0 0 48%;
        max-width: 48%;
      }

      .row.justify-content-center {
        gap: 4%;
      }
    }
  </style>

  @include('home.css')
</head>
<body>
  <!-- ? Preloader Start -->
  @include('home.preloader')
  <!-- Preloader End -->

  <header>
    @include('home.headerstart')
  </header>

  <main>
    <div class="container">
      <div class="row justify-content-center">
        <!-- Services Table (Left) -->
        <div class="col-lg-6 mb-4">
          <h3>Services</h3>
          <div class="card shadow">
            <div class="card-body p-0">
              <div class="table-container">
                <table class="table table-striped mb-0">
                  <thead>
                    <tr>
                      <th scope="col">Service Name</th>
                      <th scope="col">Price</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    @foreach ($service as $services)
                    <tr>
                      <td>{{ $services->name }}</td>
                      <td>₱{{ number_format($services->price, 2) }}</td>
                    </tr>
                    @endforeach

                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Vaccines Table (Right) -->
        <div class="col-lg-6 mb-4">
          <h3>Vaccines</h3>
          <div class="card shadow">
            <div class="card-body p-0">
              <div class="table-container">
                <table class="table table-striped mb-0">
                  <thead>
                    <tr>
                      <th scope="col">Vaccine Name</th>
                      <th scope="col">Manufacturer</th>
                      <th scope="col">Price</th>
                    </tr>
                  </thead>
                  <tbody>'
                    @foreach ($data as $vac_prize)
                    <td>{{ $vac_prize->name }}</td>
                    <td>{{ $vac_prize->manufacturer }}</td>
                    <td>{{ $vac_prize->price }}</td>
                        
                    @endforeach
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!--? Footer Start-->
    @include('home.footer')
    <!-- Footer End-->
  </main>

  <!-- Scroll Up -->
  @include('home.scrollup')

  <!-- JS here -->
  @include('home.js')

  <!-- Bootstrap JS (optional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>