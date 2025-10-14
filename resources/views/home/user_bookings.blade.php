<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Booking History</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & MDB CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
        .card-body {
            font-size: 15px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <!-- Breadcrumb -->
        <div class="row mb-4">
            <div class="col">
                <nav aria-label="breadcrumb" class="bg-light rounded-3 p-3 mb-4">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('mainhomepage') }}"><i class="fas fa-home me-1"></i> Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('userprofile') }}"><i class="fas fa-user me-1"></i> Patient Profile</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <i class="fas fa-calendar-check me-1"></i> Booking History
                        </li>
                    </ol>
                </nav>

            </div>
        </div>

        <h2 class="mb-4">📅 My Booking History</h2>

        @forelse($bookings as $booking)
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">
                        {{ $booking->availableSlot->date->format('Y-m-d') }} |
                        {{ \Carbon\Carbon::parse($booking->availableSlot->start_time)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($booking->availableSlot->end_time)->format('H:i') }}
                    </h5>
                    <p>Status:
                        <span class="badge bg-{{ $booking->status == 'approved' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </p>
                    <p>Findings: {{ $booking->findings ?? 'N/A' }}</p>
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                You have no bookings yet.
            </div>
        @endforelse
    </div>

    <!-- Bootstrap & MDB JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
</body>
</html>
