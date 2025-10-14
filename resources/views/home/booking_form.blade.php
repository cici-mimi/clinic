<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book Appointment</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #eef2f7;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      font-size: 1.1rem;
    }

    .booking-card {
      background-color: #ffffff;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
      padding: 50px;
      max-width: 1000px;
      margin: auto;
      min-height: 100vh;
      position: relative;
    }

    .back-arrow {
      position: absolute;
      top: 20px;
      left: 20px;
      font-size: 1.8rem;
      color: #007bff;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .back-arrow:hover {
      color: #0056b3;
    }

    .booking-card h2 {
      font-weight: 700;
      color: #007bff;
      margin-bottom: 40px;
      text-align: center;
      font-size: 2.4rem;
    }

    .form-label {
      font-weight: 600;
      font-size: 1.2rem;
    }

    .form-control {
      border-radius: 8px;
      font-size: 1.1rem;
      padding: 12px 16px;
    }

    .slot-label {
      padding: 10px 18px;
      border: 1px solid #007bff;
      border-radius: 5px;
      cursor: pointer;
      color: #007bff;
      transition: all 0.3s ease;
      user-select: none;
      display: inline-block;
      min-width: 120px;
      text-align: center;
      font-size: 1.05rem;
    }

    .slot-label:hover {
      background-color: #e6f0ff;
      border-color: #007bff;
    }

    .slot-option input[type="radio"] {
      display: none;
    }

    .slot-option input[type="radio"]:checked + .slot-label {
      background-color: #007bff;
      color: white;
      border-color: #0056b3;
    }

    .btn-success {
      width: 100%;
      padding: 14px;
      font-weight: 600;
      font-size: 1.2rem;
    }

    @media (max-width: 576px) {
      .booking-card {
        padding: 30px 20px;
      }

      .booking-card h2 {
        font-size: 2rem;
      }

      .back-arrow {
        font-size: 1.5rem;
        top: 15px;
        left: 15px;
      }
    }
  </style>
</head>
<body>

  <div class="container py-5">
    <div class="booking-card">
      <a href="{{ route('mainhomepage') }}" class="back-arrow">←</a>

      <h2>Book an Appointment</h2>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form action="{{ route('booking_store') }}" method="POST">
        @csrf

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control"
            @if(Auth::id())
            value="{{Auth::user()->first_name}}"
            @endif
            required>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" 
            @if(Auth::id())
            value="{{Auth::user()->last_name}}"
            @endif
            required>
          </div>

          <div class="col-md-4 mb-3">
            <label class="form-label">Sex</label>
            <select name="sex" class="form-control">
              <option value="">-- Select --</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label class="form-label">Birthday</label>
            <input type="date" name="birthday" class="form-control" placeholder="Birthday">
          </div>

          <div class="col-md-4 mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" placeholder="Age">
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Chief Complaint</label>
            <input type="text" name="chief_complaint" class="form-control" placeholder="Chief Complaint">
          </div>

          @php
            $formattedPhone = Auth::user()->phone ?? '';
            if (preg_match('/^0\d{10}$/', $formattedPhone)) {
                $formattedPhone = '+63' . substr($formattedPhone, 1);
            }
          @endphp

          <div class="col-md-6 mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="contact_number" class="form-control" value="{{ $formattedPhone }}" placeholder="Phone number">
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Address</label
            @if(Auth::id())
            value="{{Auth::user()->address}}"
            @endif>
            <input type="text" name="address" class="form-control">
          </div>

          <div class="col-md-12 mb-4">
            <label class="form-label fw-bold">Available Slot</label>
            @php
              $slotsByDate = $availableSlots->groupBy(function($slot) {
                return $slot->date->format('Y-m-d');
              });
            @endphp

            @foreach($slotsByDate as $date => $slots)
              <div class="mb-3">
                <h5 class="text-secondary">{{ \Carbon\Carbon::parse($date)->format('F j, Y (l)') }}</h5>
                <div>
                  @foreach($slots as $slot)
                    <div class="slot-option d-inline-block me-2 mb-2">
                      <input type="radio" id="slot-{{ $slot->id }}" name="available_slot_id" value="{{ $slot->id }}" required>
                      <label for="slot-{{ $slot->id }}" class="slot-label">
                        {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                      </label>
                    </div>
                  @endforeach
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <button type="submit" class="btn btn-success">Book Now</button>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const birthdayInput = document.querySelector('input[name="birthday"]');
      const ageInput = document.querySelector('input[name="age"]');

      birthdayInput.addEventListener('change', function () {
        const birthDate = new Date(this.value);
        const today = new Date();

        let age = today.getFullYear() - birthDate.getFullYear();
        const monthDiff = today.getMonth() - birthDate.getMonth();
        const dayDiff = today.getDate() - birthDate.getDate();

        if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
          age--;
        }

        ageInput.value = age > 0 ? age : '';
      });
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>