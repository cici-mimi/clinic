<base href="/public">

@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">
    <div class="container-fluid">

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light">
                <h5 class="fw-semibold text-center mb-4">📝 Update Prescription</h5>
            </div>
            <div class="card-body">
    <form action="{{ route('edit_prescription', $data->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Patient Name</label>
        <input value="{{ $data->patient_name }}" type="text" name="patient_name" class="form-control" placeholder="e.g. John Doe">
    </div>
    <div class="col-md-6">
        <label class="form-label">Birthdate</label>
        <input value="{{ $data->birthdate }}" type="date" name="birthdate" class="form-control" placeholder="e.g. 1990-01-01">
    </div>
    <div class="col-md-6">
        <label class="form-label">Medication</label>
        <input value="{{ $data->medication }}" type="text" name="medication" class="form-control" placeholder="e.g. Amoxicillin">
    </div>
    <div class="col-md-6">
        <label class="form-label">Strength</label>
        <input value="{{ $data->strength }}" type="text" name="strength" class="form-control" placeholder="e.g. 500mg">
    </div>
    <div class="col-md-6">
        <label class="form-label">Route</label>
        <input value="{{ $data->route }}" type="text" name="route" class="form-control" placeholder="e.g. Oral">
    </div>
    <div class="col-md-6">
        <label class="form-label">Amount</label>
        <input value="{{ $data->amount }}" type="text" name="amount" class="form-control" placeholder="e.g. 2 tablets">
    </div>
    <div class="col-md-6">
        <label class="form-label">Frequency</label>
        <input value="{{ $data->frequency }}" type="text" name="frequency" class="form-control" placeholder="e.g. Twice a day">
    </div>
    <div class="col-md-6">
        <label class="form-label">Reason</label>
        <input value="{{ $data->why }}" type="text" name="why" class="form-control" placeholder="e.g. Bacterial infection">
    </div>
    <div class="col-md-6">
        <label class="form-label">Start Date</label>
        <input value="{{ $data->start_date }}" type="date" name="start_date" class="form-control" placeholder="e.g. 2025-08-01">
    </div>
    <div class="col-md-6">
        <label class="form-label">End Date</label>
        <input value="{{ $data->end_date }}" type="date" name="end_date" class="form-control" placeholder="e.g. 2025-08-10">
    </div>
    <div class="col-md-12">
            <label class="form-label d-block mb-2">Status</label>
            <div class="btn-group w-100" role="group" aria-label="Prescription Status">
                <input type="radio" class="btn-check" name="status" id="statusActive{{ $data->id }}" value="active" checked>
                <label class="btn btn-outline-success" for="statusActive{{ $data->id }}">Active</label>

                <input type="radio" class="btn-check" name="status" id="statusCompleted{{ $data->id }}" value="completed">
                <label class="btn btn-outline-primary" for="statusCompleted{{ $data->id }}">Completed</label>

                <input type="radio" class="btn-check" name="status" id="statusCancelled{{ $data->id }}" value="cancelled">
                <label class="btn btn-outline-danger" for="statusCancelled{{ $data->id }}">Cancelled</label>
            </div>
</div>
        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
            <button value="Update Prescription" type="submit" class="btn btn-primary px-4">💾 Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">❌ Cancel</a>
        </div>
    </form>
</div>
        </div>

    </div>
</div>
@endsection