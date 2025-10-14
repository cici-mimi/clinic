<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Check Booking Status | Dr. Llagas Clinic</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Include Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom CSS -->
  <style>
    

  </style>
  @include('home.css')
</head>
<body>

  <!-- Header -->
@include('home.headerstart')

<!-- Booking Section -->
<section class="py-5 bg-light">
  <div class="container" style="max-width: 720px;">
    <div class="card p-5 shadow rounded-4 border-0">
      <h2 class="text-center mb-4 fs-1 text-primary">🔍 Check Your Booking Status</h2>

      <p class="text-center text-muted mb-4 fs-4">
        Enter your contact number to view your appointment details.
      </p>

      @if ($errors->any())
        <div class="alert alert-danger rounded-3">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="bookingForm" action="{{ route('check_booking') }}" method="POST">
        @csrf

        <div class="mb-4">
          <label for="contact_number" class="form-label fs-4 mb-2">
            Contact Number <span class="text-muted">(e.g. +639XX XXX XXXX)</span>
          </label>
          <input type="text" name="contact_number" id="contact_number"
                 class="form-control fs-4 py-3 rounded-3"
                 placeholder="Enter your registered number"
                 value="{{ old('contact_number') }}">
        </div>

        <div class="d-grid mt-4">
          <button type="button" class="btn btn-primary btn-lg rounded-pill"
                  data-bs-toggle="modal" data-bs-target="#confirmModal">
            Check Booking
          </button>
        </div>
      </form>


    </div>
  </div>
</section>

<!-- Modals -->
<!-- Note Modal -->
<div class="modal fade" id="noteModal" tabindex="-1" aria-labelledby="noteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title fw-bold fs-3" id="noteModalLabel">Important Note</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body fs-4">
        You can check your booking status here.  
        However, if you’re not signed up, you won’t be able to monitor your appointments.
      </div>
      <div class="modal-footer">
        <a href="{{ route('register') }}" class="btn btn-signup rounded-pill px-4" style="background-color: #fff; color: #e4e8ef; border: 2px solid #0d6efd;">
          Sign Up
        </a>
        <button type="button" class="btn btn-secondary rounded-pill px-4 d-inline-flex align-items-center gap-2" data-bs-dismiss="modal">
          Close
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Confirm Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmModalLabel">Confirm Booking Check</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to check your booking?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmBtn">Yes, Check</button>
      </div>
    </div>
  </div>
</div>


  <!-- Footer -->
  @include('home.footer')

  @include('home.js')
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Script -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      var noteModal = new bootstrap.Modal(document.getElementById('noteModal'));
      noteModal.show();
    });

    document.getElementById('confirmBtn').addEventListener('click', function () {
      document.getElementById('bookingForm').submit();
    });
  </script>

</body>
</html>