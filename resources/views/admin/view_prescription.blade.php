<base href="/public">

@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">
  <div class="container-fluid">

    <!-- Success Message -->
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(isset($warning))
    <div class="alert alert-warning alert-dismissible fade show mt-3" role="alert">
      {{ $warning }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
    <!-- View Prescription Button -->
    <div class="d-flex justify-content-end mb-3">
      <a href="{{ route('prescriptions', $presc[0]->id ?? 1) }}" class="btn btn-success shadow-sm">
        View Prescription
      </a>
    </div>

  
    <!-- Search Form -->
    <div class="d-flex justify-content-center mb-4">
      <form action="{{ route('user_prescription_search') }}" method="GET" class="d-flex align-items-center" style="gap: 10px;">
        <input type="text" name="query" class="form-control search-bar" placeholder="Search patient..." value="{{ request('query') }}">
        <button type="submit" class="btn btn-primary search-btn">Search</button>
        @if(request('query'))
          <a href="{{ route('prescription_list') }}" class="btn btn-secondary search-btn">Reset</a>
        @endif
      </form>
    </div>
    <!-- Prescriptions Table -->
    <div class="table-responsive shadow-sm rounded">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-primary">
          <tr>
            <th>Name</th>
            <th class="text-center">Edit</th>
          </tr>
        </thead>
        <tbody>
          @foreach($presc as $dat)
          @if($dat->first_name && $dat->last_name)
              <tr>
                <td>{{ ucwords($dat->first_name) }} {{ ucfirst($dat->last_name) }}</td>
                <td class="text-center">
                  <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#prescriptionModal{{ $dat->id }}">
                    Add Prescription
                  </button>
                </td>
              </tr>

          <!-- Prescription Modal -->
          <div class="modal fade" id="prescriptionModal{{ $dat->id }}" tabindex="-1" aria-labelledby="prescriptionLabel{{ $dat->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content p-3" style="background-color:#d2e5f0;">
                <form action="{{ route('add_prescription', $dat->id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="user_id" value="{{ $dat->id }}">

                  <div class="modal-header border-0">
                    <h5 class="modal-title fw-semibold" id="prescriptionLabel{{ $dat->id }}">
                      Add Prescription for {{ $dat->first_name }} {{ $dat->last_name }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>

                  <div class="modal-body">
                    <div class="row g-3">
                      <!-- Patient Info -->
                      <div class="col-md-12">
                        <label class="form-label">Patient Name</label>
                        <input type="text" name="patient_name" class="form-control uniform-input" value="{{ $dat->first_name }} {{ $dat->last_name }}" readonly>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label">Birthdate</label>
                        <input type="date" name="birthdate" class="form-control uniform-input">
                      </div>

                      <!-- Medication Details -->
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

                      <div class="col-md-12">
                        <label class="form-label">Reason</label>
                        <input type="text" name="why" class="form-control uniform-input" placeholder="e.g. Pain relief">
                      </div>

                      <!-- Duration -->
                      <div class="col-md-6">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control uniform-input">
                      </div>

                      <div class="col-md-6">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control uniform-input">
                      </div>

                      <!-- Status -->
                      <div class="col-md-12">
                        <label class="form-label d-block mb-2">Prescription Status</label>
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

                  <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
          @endif
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
</div>

<style>
  body {
    background-color: #f0f8ff;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
    box-shadow: none;
    background-color: #ffffff;
  }
  .modal-content {
    border-radius: 12px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.05);
  }
  .btn {
    border-radius: 8px;
  }
  .table {
    background-color: #ffffff;
    border-radius: 12px;
    border: none;
  }
  .table th, .table td {
    border: none !important;
    vertical-align: middle;
  }
  .form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 0.25rem;
  }

  .table thead {
    background-color: #00509d;
    color: #ffffff;
  }
  .btn-primary {
    background-color: #00509d;
    border-color: #87cefa;
    color: #ffffff;
  }
  .btn-success {
    background-color:#00509d;
    border-color: #a0e7e5;
    color: #ffffff;
  }
  .btn-outline-primary {
    border-color: #87cefa;
    color: #87cefa;
  }
  .btn-outline-success {
    border-color: #a0e7e5;
    color: #00509d;
  }
  .btn-outline-danger {
    border-color: #ff4d4d;
    color: #ff4d4d;
  }
  .shadow-sm {
    box-shadow: 0 2px 8px rgb(233, 229, 229) !important;
  }
  .rounded {
    border-radius: 12px !important;
  }
  .search-bar {
    width: 500px;
    height: 38px;
    border-radius: 6px;
    background-color: #f8fcff;
    border: 1px solid #d0e7f9;
    padding: 0 12px;
  }

</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection