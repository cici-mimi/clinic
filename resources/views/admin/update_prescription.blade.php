<base href="/public">

@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">
  <div class="container-fluid">

    <div class="card shadow-sm border-0 mb-4" style="background-color: #e0f7ff;">
      <div class="card-header" style="background-color: #00509d;">
        <h5 class="fw-semibold text-center mb-0 text-white">Update Prescription</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('edit_prescription', $data->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Patient Name</label>
              <input value="{{ $data->patient_name }}" type="text" name="patient_name" class="form-control uniform-input" placeholder="Patient Name">
            </div>
            <div class="col-md-6">
              <label class="form-label">Birthdate</label>
              <input value="{{ $data->birthdate }}" type="date" name="birthdate" class="form-control uniform-input">
            </div>
            <div class="col-md-6">
              <label class="form-label">Medication</label>
              <input value="{{ $data->medication }}" type="text" name="medication" class="form-control uniform-input" placeholder="Medication">
            </div>
            <div class="col-md-6">
              <label class="form-label">Strength</label>
              <input value="{{ $data->strength }}" type="text" name="strength" class="form-control uniform-input" placeholder="Strength">
            </div>
            <div class="col-md-6">
              <label class="form-label">Route</label>
              <input value="{{ $data->route }}" type="text" name="route" class="form-control uniform-input" placeholder="Route">
            </div>
            <div class="col-md-6">
              <label class="form-label">Amount</label>
              <input value="{{ $data->amount }}" type="text" name="amount" class="form-control uniform-input" placeholder="Amount">
            </div>
            <div class="col-md-6">
              <label class="form-label">Frequency</label>
              <input value="{{ $data->frequency }}" type="text" name="frequency" class="form-control uniform-input" placeholder="Frequency">
            </div>
            <div class="col-md-6">
              <label class="form-label">Reason</label>
              <input value="{{ $data->why }}" type="text" name="why" class="form-control uniform-input" placeholder="Reason">
            </div>
            <div class="col-md-6">
              <label class="form-label">Start Date</label>
              <input value="{{ $data->start_date }}" type="date" name="start_date" class="form-control uniform-input">
            </div>
            <div class="col-md-6">
              <label class="form-label">End Date</label>
              <input value="{{ $data->end_date }}" type="date" name="end_date" class="form-control uniform-input">
            </div>
            <div class="col-md-12">
              <label class="form-label d-block mb-2">Prescription Status</label>
              <div class="btn-group w-100" role="group" aria-label="Prescription Status">
                <input type="radio" class="btn-check" name="status" id="statusActive{{ $data->id }}" value="active" {{ $data->status=='active' ? 'checked' : '' }}>
                <label class="btn btn-outline-success" for="statusActive{{ $data->id }}">Active</label>

                <input type="radio" class="btn-check" name="status" id="statusCompleted{{ $data->id }}" value="completed" {{ $data->status=='completed' ? 'checked' : '' }}>
                <label class="btn btn-outline-primary" for="statusCompleted{{ $data->id }}">Completed</label>

                <input type="radio" class="btn-check" name="status" id="statusCancelled{{ $data->id }}" value="cancelled" {{ $data->status=='cancelled' ? 'checked' : '' }}>
                <label class="btn btn-outline-danger" for="statusCancelled{{ $data->id }}">Cancelled</label>
              </div>
            </div>
          </div>

          <div class="mt-4 d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary px-4">Update</button>
            <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Cancel</a>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<style>
  .uniform-input {
    border-radius: 8px;
    border: 1px solid #d0e7f9;
    background-color: #f8fcff;
    height: 40px;
    padding: 0.5rem 0.75rem;
    font-size: 14px;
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
    font-size: 14px;
  }

  .card-header {
    background-color: #00509d !important;
    color: #ffffff;
    border-radius: 8px 8px 0 0;
  }

  .btn {
    border-radius: 8px;
    box-shadow: none;
  }

  .btn-primary {
    background-color: #00509d;
    border-color: #87cefa;
    color: #ffffff;
  }

  .btn-primary:hover {
    background-color: #004080;
  }

  .btn-secondary {
    background-color: #d3ebf9;
    border-color: #d3ebf9;
    color: #1a1a1a;
  }

  .btn-outline-success,
  .btn-outline-primary,
  .btn-outline-danger {
    border-radius: 8px;
    font-weight: 500;
  }
</style>
@endsection