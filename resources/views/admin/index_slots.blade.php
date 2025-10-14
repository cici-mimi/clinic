<!DOCTYPE html>
<html>
<head>
    <base href="/public">
    @include('admin.css')

    <style>
        /* Baby Blue Minimalist Theme */
        body {
            background-color: #f0f8ff; /* soft baby blue */
            color: #1a1a1a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .btn {
            border-radius: 8px;
            box-shadow: none;
            transition: none;
        }

        .btn-primary {
            background-color: #00509d;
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

        .btn-danger {
            background-color: #f28b82;
            border-color: #f28b82;
            color: #fff;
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
            background-color: transparent;
        }

        .table-primary {
            background-color: #00509d!important;
            color: #f6f3f3;
        }

        .badge.bg-success {
            background-color: #a0e7e5 !important;
            color: #1a1a1a;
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
            border: 1px solid #b0e0ff;
            background-color: #d3f0ff;
            height: 40px;
        }

        input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
            border-color: #1ca7e5;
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

        .modal-backdrop.show {
            background-color: rgba(240, 248, 255, 0.7);
        }

        .modal-content {
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
            background-color: #ffffff !important; /* Made the modal content white */
        }

        .modal-header {
            background-color: #ffffff !important; /* Made the modal header white */
            border-bottom: 1px solid #e9ecef; /* Added a subtle border */
        }

        .uniform-input {
            height: 40px;
        }

        .uniform-input textarea {
            height: auto;
        }

        .modal-md .modal-content {
            max-width: 600px;
        }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <div class="mb-4 text-end">
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#slotModal">
                        Add Slot
                    </button>
                </div>

                <div class="modal fade" id="slotModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content p-3">
                            <div class="modal-header">
                                <h4 class="modal-title fw-bold">Create New Slot</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('store_slots') }}" method="POST">
                                    @csrf
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-6">
                                            <input type="date" name="date" class="form-control uniform-input" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="time" name="start_time" class="form-control uniform-input" required>
                                            <small class="text-muted">Start Time</small>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-6">
                                            <input type="time" name="end_time" class="form-control uniform-input" required>
                                            <small class="text-muted">End Time</small>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" name="max_bookings" class="form-control uniform-input" min="1" value="1" required>
                                            <small class="text-muted">Max Bookings</small>
                                        </div>
                                    </div>
                                    <div class="modal-footer mt-2">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary"> Save</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive shadow-sm rounded mt-3">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Max Bookings</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($slots as $slot)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($slot->date)->format('Y-m-d') }}</td>
                                <td>{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}</td>
                                <td>{{ $slot->max_bookings }}</td>
                                <td>{{ optional($slot->created_at)->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editSlotModal-{{ $slot->id }}">Edit</button>
                                    <a onclick="return confirm('Are you sure to delete this?');" href="{{ route('delete_slot', $slot->id) }}" class="btn btn-sm btn-danger">Delete</a>

                                    <div class="modal fade" id="editSlotModal-{{ $slot->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-md modal-dialog-centered">
                                            <div class="modal-content p-3">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Slot</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('slot_update', $slot->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="row g-2 mb-2">
                                                            <div class="col-md-6">
                                                                <input type="date" name="date" class="form-control uniform-input" value="{{ $slot->date->format('Y-m-d') }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="time" name="start_time" class="form-control uniform-input" value="{{ $slot->start_time }}" required>
                                                                <small class="text-muted">Start Time</small>
                                                            </div>
                                                        </div>
                                                        <div class="row g-2 mb-2">
                                                            <div class="col-md-6">
                                                                <input type="time" name="end_time" class="form-control uniform-input" value="{{ $slot->end_time }}" required>
                                                                <small class="text-muted">End Time</small>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <input type="number" name="max_bookings" class="form-control uniform-input" min="1" value="{{ $slot->max_bookings }}" required>
                                                                <small class="text-muted">Max Bookings</small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer mt-2">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary"> Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No slots available.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

    @include('admin.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>