<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('admin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients</title>

    <style>
        body {
            background-color: #ffffff;
            font-family: 'Segoe UI', sans-serif;
        }

        h2 {
            color: #000000; /* Changed to black */
            font-weight: 600;
        }

        .table-primary {
            background-color: #00509d !important; /* Changed to a lighter gray */
            color: #ffffff;
        }

        /* Standardize button colors to Bootstrap defaults */
        .btn-success {
            background-color: #00509d;
            border-color: #00509d;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529; /* Black text for visibility */
        }

        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
        }

        .btn-outline-primary {
            border-color: #007BFF;
            color: #007BFF;
        }

        .btn-outline-primary:hover {
            background-color: #007BFF;
            color: white;
        }

        .modal-content {
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .modal-header {
            border-bottom: 1px solid #dee2e6;
        }

        .modal-title {
            color: #000000;
            font-weight: 500;
        }

        .btn-close {
            background-color: transparent;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            font-weight: 500;
        }

        .search-bar {
        width: 500px;
        height: 40px;
        border-radius: 8px;
        background-color: #ffffff;
        border: 1px solid #d0e7f9;
        padding: 0 12px;
        }

        .search-btn {
        height: 40px;
        padding: 0 16px;
        background-color: #00509d;
        color: #ffffff;
        font-size: 14px;
        border-radius: 8px;
        white-space: nowrap;
        }


        .modal-title {
        font-size: 1.25rem;
        color: #00509d;
        }

        .modal-body .form-label {
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
        }

        .modal-body .text-dark {
        font-size: 1rem;
        font-weight: 500;
        }

        .modal-content {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

    </style>
</head>
<body>
@include('admin.header')
@include('admin.sidebar')

<div class="page-content">
    <div class="container-fluid py-4">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPatientModal"> + Add Patient</button>
        </div>
        <hr>
        <br>
        <!-- Unified horizontal search bar and buttons -->
        <div class="d-flex justify-content-center mb-4">
        <form method="GET" action="{{ route('patientlist.index') }}" class="d-flex align-items-center" style="gap: 10px;">
            <input 
            type="text" 
            name="search" 
            class="form-control search-bar" 
            placeholder="Search patient by name..." 
            value="{{ request('search') }}"
            >
            <button type="submit" class="btn btn-outline-primary search-btn">Search</button>
            @if(request('search'))
            <a href="{{ route('patientlist.index') }}" class="btn btn-secondary search-btn">Reset</a>
            @endif
        </form>
        </div>

        <hr>
        <br>
        <div class="table-responsive shadow-sm rounded">
            <table class="table text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($patients as $patient)
                    <tr>
                        <td>{{ $patient->last_name }}, {{ $patient->first_name }}</td>
                        <td>{{ $patient->age }}</td>
                        <td>
                            <a href="{{ route('soap.index', $patient->id) }}" class="btn btn-outline-primary btn-sm">View SOAP</a>
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $patient->id }}">Details</button>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPatientModal{{ $patient->id }}">Edit</button>
                            <form action="{{ route('patientlist.destroy', $patient->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this patient?')">Delete</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editPatientModal{{ $patient->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="{{ route('patientlist.update', $patient->id) }}">
                                @csrf @method('PUT')
                                <div class="modal-content bg-white">
                                    <div class="modal-header bg-white">
                                        <h5 class="modal-title">Edit Patient</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" name="first_name" class="form-control mb-2" value="{{ $patient->first_name }}" placeholder="First Name" required>
                                        <input type="text" name="last_name" class="form-control mb-2" value="{{ $patient->last_name }}" placeholder="Last Name" required>
                                        <input type="number" name="age" class="form-control mb-2" value="{{ $patient->age }}" placeholder="Age">
                                        <input type="date" name="birthday" class="form-control mb-2" value="{{ $patient->birthday }}">
                                        <select name="sex" class="form-control mb-2">
                                            <option value="">—</option>
                                            <option value="Male" {{ $patient->sex == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ $patient->sex == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                        <input type="text" name="contact_number" class="form-control mb-2" value="{{ $patient->contact_number }}" placeholder="Contact Number">
                                        <textarea name="address" class="form-control" placeholder="Address">{{ $patient->address }}</textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="modal fade" id="detailsModal{{ $patient->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content bg-white rounded-3 shadow-sm">
                            <div class="modal-header border-bottom-0 pt-4 px-4">
                                <h5 class="modal-title fw-semibold text-primary">Patient Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body px-4 pb-4">
                                <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">First Name</label>
                                <div class="text-dark">{{ $patient->first_name }}</div>
                                </div>
                                <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Last Name</label>
                                <div class="text-dark">{{ $patient->last_name }}</div>
                                </div>
                                <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Birthday</label>
                                <div class="text-dark">
                                    {{ $patient->birthday ? \Carbon\Carbon::parse($patient->birthday)->format('F d, Y') : '—' }}
                                </div>
                                </div>
                                <div class="mb-3">
                                <label class="form-label text-muted fw-semibold"></label>
                                <div class="text-dark">{{ $patient->age ?? '—' }}</div>
                                </div>
                                <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Contact Number</label>
                                <div class="text-dark">{{ $patient->contact_number ?? '—' }}</div>
                                </div>
                                <div class="mb-3">
                                <label class="form-label text-muted fw-semibold">Address</label>
                                <div class="text-dark">{{ $patient->address ?? '—' }}</div>
                                </div>
                            </div>
                            <div class="modal-footer border-top-0 px-4 pb-4">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                        </div>
                    </div>
                    </div>
                @empty
                    <tr><td colspan="3" class="text-muted">No patients found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addPatientModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('patientlist.store') }}">
            @csrf
            <div class="modal-content bg-white">
                <div class="modal-header bg-white">
                    <h5 class="modal-title">Add New Patient</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required>
                    <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required>
                    <input type="number" name="age" class="form-control mb-2" placeholder="Age">
                    <input type="date" name="birthday" class="form-control mb-2">
                    <select name="sex" class="form-control mb-2">
                        <option value="">—</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <input type="text" name="contact_number" class="form-control mb-2" placeholder="Contact Number">
                    <textarea name="address" class="form-control" placeholder="Address"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Add Patient</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

@include('admin.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>