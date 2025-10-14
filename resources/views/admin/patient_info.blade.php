<!DOCTYPE html>
<html>
<head> 
    <base href="/public">
    @include('admin.css')

    <style>
        /* Minimalist Baby Blue Theme - No Hover Effects */
        body {
            background-color: #f0f8ff; /* soft baby blue background */
            color: #1a1a1a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .btn {
            border-radius: 8px;
            box-shadow: none;
            transition: none;
        }

        .btn-primary {
            background-color: #87cefa; /* baby blue */
            border-color: #87cefa;
            color: #fff;
        }

        .btn-secondary {
            background-color: #d3ebf9;
            border-color: #d3ebf9;
            color: #1a1a1a;
        }

        .btn-success {
            background-color: #00509d;
            border-color: #a0e7e5;
            color: #ffffff;
        }

        .btn-outline-primary {
            background-color: #00509d;
            border-color: #87cefa;
            color: #ffffff;
        }

        .table {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }

        .table th, .table td {
            border: none !important;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: transparent; /* remove hover effect */
        }

        .table-primary {
            background-color: #00509d !important;
            color: #f8f8f8;
        }

        .badge.bg-success {
            background-color: #00509d !important;
            color: #ffffff;
        }

        .badge.bg-warning {
            background-color: #f0f8ff !important;
            color: #1a1a1a;
        }

        .badge.bg-danger {
            background-color: #f4b6b6 !important;
            color: #1a1a1a;
        }

        input.form-control, select.form-select, textarea.form-control {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #f8fcff;
            transition: none;
            width: 500px;
            padding: 8px 12px;
        }

        input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
            border-color: #87cefa;
            box-shadow: none;
            background-color: #ffffff;
        }

        .form-control::placeholder {
            color: #a0a0a0;
        }

        .shadow-sm {
            box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
        }

        .rounded {
            border-radius: 12px !important;
        }

        .page-header h4, .page-header h5 {
            font-weight: 600;
            color: #ffffff;
        }

        /* Modal Theme */
        .modal-backdrop.show {
            background-color: rgba(240, 248, 255, 0.7); /* soft baby blue overlay */
        }

        .modal-content {
            background-color: #ffffff; /* default modal background */
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }

        .modal-header, .modal-footer {
            border-color: #e0e0e0;
            background-color: #00509d; 
            color: #ffffff;
        }

        .modal-header .btn-close {
            filter: invert(0.3); /* lighter close button */
        }

        /* Add Booking Modal Specific Background */
        #addBookingModal .modal-content {
            background-color: #f6f7f8; /* soft baby blue */
        }

        #addBookingModal .modal-header,
        #addBookingModal .modal-footer {
            border-color: #fdfeff;
        }

    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <!-- Add Booking Button -->
                <div class="mb-4 text-end">
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addBookingModal">
                        + Add Booking
                    </button>
                </div>

             <!-- Add Booking Modal --> 
                <div class="modal fade" id="addBookingModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered"> <!-- modal-lg for good width -->
                        <div class="modal-content p-3"> <!-- reduced padding for compactness -->
                            <div class="modal-header">
                                <h4 class="modal-title fw-bold">Add New Booking</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('store_booking') }}" method="POST">
                                    @csrf
                                    @if(auth()->user() && auth()->user()->is_admin)
                                        <input type="hidden" name="user_id" value="{{ $dat->id }}">
                                    @endif

                                    <!-- Name Fields -->
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-6">
                                            <input type="text" name="first_name" class="form-control uniform-input" placeholder="First Name *" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="last_name" class="form-control uniform-input" placeholder="Last Name *" required>
                                        </div>
                                    </div>
                                    <br>

                                    <!-- Gender & Age -->
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-6">
                                            <select name="sex" class="form-select uniform-input" required>
                                                <option value="" disabled selected>Gender</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" name="age" class="form-control uniform-input" placeholder="Age" min="0">
                                        </div>
                                    </div>
                                    <br>

                                    <!-- Birthday -->      
                                    
                                        <div class="mb-1">
                                            <label class="form-label fw-bold">Birthday* </label>
                                        </div>
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-4">
                                                <select name="birth_month" class="form-select uniform-input w-100" required>
                                                    <option value="" disabled selected>Month</option>
                                                    @for($m=1; $m<=12; $m++)
                                                        <option value="{{ $m }}">{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <select name="birth_day" class="form-select uniform-input w-100" required>
                                                    <option value="" disabled selected>Day</option>
                                                    @for($d=1; $d<=31; $d++)
                                                        <option value="{{ $d }}">{{ $d }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <select name="birth_year" class="form-select uniform-input w-100" required>
                                                    <option value="" disabled selected>Year</option>
                                                    @for($y=date('Y'); $y>=1900; $y--)
                                                        <option value="{{ $y }}">{{ $y }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>
                                        <br>

                                        <!-- Contact & Address -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-6">
                                                <input type="text" name="contact_number" class="form-control uniform-input" placeholder="Contact Number">
                                            </div>
                                            <div class="col-md-6">
                                                <textarea name="address" class="form-control uniform-input" rows="2" placeholder="Address"></textarea>
                                            </div>
                                        </div>

                                        <hr class="my-2">
                                        <br>

                                        <!-- Slot & Status -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-6">
                                                <select name="available_slot_id" class="form-select uniform-input w-100" required>
                                                    <option value="" disabled selected>Choose a slot</option>
                                                    @foreach($availableSlots as $slot)
                                                        <option value="{{ $slot->id }}">
                                                            {{ $slot->date->format('Y-m-d') }} — {{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }} to {{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <select name="status" class="form-select uniform-input" required>
                                                    <option value="pending" selected>Pending</option>
                                                    <option value="approved">Approved</option>
                                                    <option value="canceled">Canceled</option>
                                                </select>
                                            </div>
                                        </div>
                                        <br>
                                        <hr class="my-2">

                                        {{-- Chief complaint --}}
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-6">
                                                <input type="text" step="0.01" name="chief_complaint" class="form-control uniform-input" placeholder="Chief Complaint">
                                            </div>
                                            
                                        </div>

                                        <!-- Height & Weight -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-md-6">
                                                <input type="number" step="0.01" name="height" class="form-control uniform-input" placeholder="Height (cm)">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="number" step="0.01" name="weight" class="form-control uniform-input" placeholder="Weight (kg)">
                                            </div>
                                        </div>
                                        <br>
                                        <!-- Findings -->
                                        <div class="row g-2 mb-2">
                                            <div class="col-12">
                                                <textarea name="findings" class="form-control uniform-input" rows="3" placeholder="Findings"></textarea>
                                            </div>
                                        </div>

                                        <!-- Modal Footer -->
                                        <div class="modal-footer mt-2">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Add Booking</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Custom CSS for uniform input height -->
                    <style>
                        .uniform-input {
                            height: 40px; /* All inputs same height */
                        }
                        .uniform-input textarea {
                            height: auto; /* Let textarea expand a bit for rows */
                        }
                        .modal-lg .modal-content {
                            max-width: 900px; /* Slightly narrower modal for compact look */
                        }
                    </style>

                <!-- Search Bar -->
                <div class="mb-4 d-flex justify-content-center">
                    <form action="{{ route('patient_info') }}" method="GET" class="d-flex" role="search">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search by patient name..." value="{{ request('search') }}">
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                </div>
                
                <!-- Booking Table -->
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Patient Name</th>
                                <th>Sex</th>
                                <th>Birthday</th>
                                <th>Age</th>
                                <th>Contact</th>
                                <th>Chief Complaint</th>
                                <th>Slot Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->first_name }} {{ $booking->last_name }}</td>
                                <td>{{ $booking->sex ?? '-' }}</td>
                                <td>{{ $booking->birthday ? $booking->birthday->format('Y-m-d') : '-' }}</td>
                                <td>{{ $booking->age ?? '-' }}</td>
                                <td>{{ $booking->contact_number ?? '-' }}</td>
                                <td>{{ $booking->chief_complaint ?? '-' }}</td>
                                <td>{{ optional($booking->availableSlot->date)->format('Y-m-d') ?? '-' }}</td>
                                <td>{{ $booking->availableSlot ? \Carbon\Carbon::parse($booking->availableSlot->start_time)->format('g:i A') : '-'}}</td> 
                                <td>{{ $booking->availableSlot ? \Carbon\Carbon::parse($booking->availableSlot->end_time)->format('g:i A') : '-' }}</td>                             
                                <td>
                                    <span class="badge 
                                        @if($booking->status == 'approved') bg-success 
                                        @elseif($booking->status == 'canceled') bg-danger 
                                        @else bg-warning text-dark @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column gap-2 align-items-center py-2">
                                        <a href="{{ route('edit_booking', $booking->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <a onclick="return confirm('Are you sure to delete this?');" href="{{ route('delete_booking', $booking->id) }}" class="btn btn-sm btn-outline-primary">🗑</a>
                                    </div>
                                </td>
                            
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">No bookings found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        @include('admin.footer')
    </div>  

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
