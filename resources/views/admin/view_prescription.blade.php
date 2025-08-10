<base href="/public">

@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">
    <div class="container-fluid">

        <!-- ✅ Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- ✅ View Prescription Button Above Table -->
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('prescriptions', $presc[0]->id ?? 1) }}" class="btn btn-outline-success">
                📋 View Prescription
            </a>
        </div>

        <form action="{{ route('user_prescription_search') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="🔍 Search vaccine..." value="{{ request('query') }}">
                <button class="btn btn-primary" type="submit">Search</button>
                @if(request('query'))
                    <a href="{{ route('prescription_list') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Edit</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @foreach($presc as $dat)
                    <tr>
                        <td>{{ $dat->name }}</td>
                        <td>
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#prescriptionModal{{ $dat->id }}">
                                Add Prescription
                            </button>
                        </td>
                        
                    </tr>

                    <!-- Modal for this patient -->
                    <div class="modal fade" id="prescriptionModal{{ $dat->id }}" tabindex="-1" aria-labelledby="prescriptionModalLabel{{ $dat->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content border-0 shadow-sm">
                                <form action="{{ route('add_prescription', $dat->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="modal-header bg-light">
                                        <h5 class="modal-title fw-semibold" id="prescriptionModalLabel{{ $dat->id }}">📝 Add Prescription for {{ $dat->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Patient's Name</label>
                                                <input type="text" name="patient_name" class="form-control" value="{{ $dat->name }}" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Birthdate</label>
                                                <input type="date" name="birthdate" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Medication</label>
                                                <input type="text" name="medication" class="form-control" placeholder="e.g. Ibuprofen">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Strength</label>
                                                <input type="text" name="strength" class="form-control" placeholder="e.g. 200mg">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Route</label>
                                                <input type="text" name="route" class="form-control" placeholder="e.g. Oral">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Amount</label>
                                                <input type="text" name="amount" class="form-control" placeholder="e.g. 2 tablets">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Frequency</label>
                                                <input type="text" name="frequency" class="form-control" placeholder="e.g. Twice a day">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Reason</label>
                                                <input type="text" name="why" class="form-control" placeholder="e.g. Pain relief">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Start Date</label>
                                                <input type="date" name="start_date" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">End Date</label>
                                                <input type="date" name="end_date" class="form-control">
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label d-block mb-2">Status</label>
                                                <div class="btn-group w-100" role="group" aria-label="Prescription Status">
                                                    <input type="radio" class="btn-check" name="status" id="statusActive{{ $dat->id }}" value="active" checked>
                                                    <label class="btn btn-outline-success" for="statusActive{{ $dat->id }}">Active</label>
                                                    <input type="radio" class="btn-check" name="status" id="statusCompleted{{ $dat->id }}" value="completed">
                                                    <label class="btn btn-outline-primary" for="statusCompleted{{ $dat->id }}">Completed</label>

                                                    <input type="radio" class="btn-check" name="status" id="statusCancelled{{ $dat->id }}" value="cancelled">
                                                    <label class="btn btn-outline-danger" for="statusCancelled{{ $dat->id }}">Cancelled</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer bg-light">
                                        <button type="submit" class="btn btn-primary">💾 Save</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Close</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

<!-- Bootstrap JS (v5) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>