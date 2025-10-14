<base href="/public">

@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">
    <div class="container-fluid">

        <div class="text-center mb-3">
            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#prescriptionModal">
                Add Prescription
            </button>
        </div>

        <!-- Prescription Modal -->
                   <div class="modal fade" id="prescriptionModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content p-4 bg-white rounded-3 shadow-sm">
                        <form action="{{ route('add_prescription') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id">

                            <div class="modal-header border-bottom-0">
                            <h5 class="modal-title fw-semibold text-primary">Add Prescription for:</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                <label class="form-label">Patient's Name</label>
                                <input type="text" name="patient_name" class="form-control uniform-input" placeholder="Patient's Name">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Birthdate</label>
                                <input type="date" name="birthdate" class="form-control uniform-input">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Medication</label>
                                <input type="text" name="medication" class="form-control uniform-input" placeholder="e.g. Ibuprofen">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Strength</label>
                                <input type="text" name="strength" class="form-control uniform-input" placeholder="e.g. 200mg">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Route</label>
                                <input type="text" name="route" class="form-control uniform-input" placeholder="e.g. Oral">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Amount</label>
                                <input type="text" name="amount" class="form-control uniform-input" placeholder="e.g. 2 tablets">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Frequency</label>
                                <input type="text" name="frequency" class="form-control uniform-input" placeholder="e.g. Twice a day">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Reason</label>
                                <input type="text" name="why" class="form-control uniform-input" placeholder="e.g. Pain relief">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control uniform-input">
                                </div>

                                <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control uniform-input">
                                </div>

                                <div class="col-12">
                                <label class="form-label d-block mb-2">Prescription Status</label>
                                <div class="btn-group w-100" role="group" aria-label="Prescription Status">
                                    <input type="radio" class="btn-check" name="status" id="statusActive" value="active" checked>
                                    <label class="btn btn-outline-success" for="statusActive">Active</label>

                                    <input type="radio" class="btn-check" name="status" id="statusCompleted" value="completed">
                                    <label class="btn btn-outline-primary" for="statusCompleted">Completed</label>

                                    <input type="radio" class="btn-check" name="status" id="statusCancelled" value="cancelled">
                                    <label class="btn btn-outline-danger" for="statusCancelled">Cancelled</label>
                                </div>
                                </div>
                            </div>
                            </div>

                            <div class="modal-footer border-top-0">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </form>
                        </div>
                    </div>
                    </div>

        <!-- Search Form -->
        <form action="{{ route('patient_prescription_search') }}" method="GET" class="mb-3">
            <div class="input-group d-flex align-items-center" style="gap: 10px;">
                <input type="text" name="query" class="form-control search-bar" placeholder="Search patient..." value="{{ request('query') }}">
                <button class="btn btn-primary">Search</button>
                @if(request('query'))
                    <a href="{{ route('prescription_list') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <!-- Prescriptions Table -->
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered align-middle text-center" style="font-size: 0.95rem;">
                <thead class="table-primary">
                    <tr>
                        <th>Patient Name</th>
                        <th>Birthdate</th>
                        <th>Medication</th>
                        <th>Strength</th>
                        <th>Route</th>
                        <th>Amount</th>
                        <th>Frequency</th>
                        <th>Reason</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Update</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $index => $dax)
                    <tr> <!-- baby blue stripe -->
                        <td>{{ ucwords(strtolower($dax->patient_name)) }}</td>
                        <td>{{ $dax->birthdate }}</td>
                        <td>{{ $dax->medication }}</td>
                        <td>{{ $dax->strength }}</td>
                        <td>{{ $dax->route }}</td>
                        <td>{{ $dax->amount }}</td>
                        <td>{{ $dax->frequency }}</td>
                        <td>{{ $dax->why }}</td>
                        <td>{{ $dax->start_date }}</td>
                        <td>{{ $dax->end_date }}</td>

                        <td>
                            <span class="badge px-3 py-2 fw-semibold text-white
                                @if($dax->status == 'active') bg-success 
                                @elseif($dax->status == 'completed') bg-primary 
                                @elseif($dax->status == 'cancelled') bg-danger 
                                @else bg-secondary 
                                @endif"
                                style="font-size: 0.9rem;">
                                {{ ucfirst($dax->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('update_prescription', $dax->id) }}" class="btn btn-warning btn-sm shadow-sm">Update</a>
                        </td>

                        <td>
                            <a onclick="return confirm('Are you sure to delete this?');" href="{{ route('delete_prescription', $dax->id) }}" class="btn btn-danger btn-sm shadow-sm">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination can go here -->
        
    </div>
</div>

<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .search-bar {
        border-radius: 6px;
        background-color: #f8fcff;
        border: 1px solid #d0e7f9;
        padding: 0 12px;
    }
    .search-bar:focus {
        border-color: #00509d;
        background-color: #ffffff;
        box-shadow: none;
    }
    .table-primary {
        background-color: #00509d;
        color: #ffffff;
    }
    .btn-primary {
        background-color: #00509d;
        border-color: #87cefa;
        color: #ffffff;
    }
    .input-group {
        width: 500px;
        justify-content: center;
        margin-left: auto;
        margin-right: auto;
    }

    .modal-content {
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
    background-color: #ffffff;
    }

    .uniform-input {
    border-radius: 8px;
    border: 1px solid #d0e7f9;
    background-color: #f8fcff;
    height: 40px;
    transition: none;
    }

    .uniform-input:focus {
    border-color: #87cefa;
    background-color: #ffffff;
    box-shadow: none;
    }

    .form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.25rem;
    }

    .btn {
    border-radius: 8px;
    }

    .btn-primary {
    background-color: #00509d;
    border-color: #87cefa;
    color: #ffffff;
    }

    .btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
    color: #ffffff;
    }

    .btn-outline-success {
    border-color: #a0e7e5;
    color: #00509d;
    }

    .btn-outline-primary {
    border-color: #87cefa;
    color: #87cefa;
    }

    .btn-outline-danger {
    border-color: #ff4d4d;
    color: #ff4d4d;
    }
</style>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
