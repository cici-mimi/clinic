<!-- Include Bootstrap CSS & JS if not already included -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 w-100" style="max-width: 700px;">
        <a href="{{ route('mainhomepage') }}" class="text-decoration-none mb-3 d-inline-block">← Back</a>
        <h2 class="text-center mb-4">Booking Details</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered">
                <tr>
                    <th>Name</th>
                    <td>{{ $booking->first_name }} {{ $booking->last_name }}</td>
                </tr>
                <tr>
                    <th>Sex</th>
                    <td>{{ ucfirst($booking->sex ?? 'N/A') }}</td>
                </tr>
                <tr>
                    <th>Birthday</th>
                    <td>{{ $booking->birthday ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Age</th>
                    <td>{{ $booking->age ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Contact Number</th>
                    <td>{{ $booking->contact_number ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Address</th>
                    <td>{{ $booking->address ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Appointment Slot</th>
                    <td>
                        {{ $booking->availableSlot->date->format('F j, Y') }} |
                        {{ \Carbon\Carbon::parse($booking->availableSlot->start_time)->format('H:i') }} -
                        {{ \Carbon\Carbon::parse($booking->availableSlot->end_time)->format('H:i') }}
                    </td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($booking->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($booking->status === 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Canceled</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('booking_form') }}" class="btn btn-primary">Book Another Appointment</a>
        </div>
    </div>
</div>
