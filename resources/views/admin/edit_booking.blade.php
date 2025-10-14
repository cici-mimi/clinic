<base href="/public">

@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <br>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Errors found:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('update_booking', $booking->id) }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
            <input type="text" name="first_name" id="first_name" class="form-control" 
                   value="{{ old('first_name', $booking->first_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
            <input type="text" name="last_name" id="last_name" class="form-control" 
                   value="{{ old('last_name', $booking->last_name) }}" required>
        </div>

        <div class="mb-3">
            <label for="sex" class="form-label">Sex</label>
            <input type="text" name="sex" id="sex" class="form-control" 
                   value="{{ old('sex', $booking->sex) }}">
        </div>

        <div class="mb-3">
            <label for="birthday" class="form-label">Birthday</label>
            <input type="date" name="birthday" id="birthday" class="form-control" 
                   value="{{ old('birthday', optional($booking->birthday)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input type="number" name="age" id="age" class="form-control" 
                   value="{{ old('age', $booking->age) }}">
        </div>

        <div class="mb-3">
            <label for="contact_number" class="form-label">Contact Number</label>
            <input type="text" name="contact_number" id="contact_number" class="form-control" 
                   value="{{ old('contact_number', $booking->contact_number) }}">
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <textarea name="address" id="address" class="form-control" rows="3">{{ old('address', $booking->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
            <select name="status" id="status" class="form-control" required>
                <option value="pending" {{ old('status', $booking->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ old('status', $booking->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="canceled" {{ old('status', $booking->status) == 'canceled' ? 'selected' : '' }}>Canceled</option>
            </select>
        </div>

        <hr>
        <br>
        <h4>Admin Only Fields</h4>

        <div class="mb-3">
            <label for="height" class="form-label">Height (cm)</label>
            <input type="number" step="0.01" name="height" id="height" class="form-control" 
                   value="{{ old('height', $booking->height) }}">
        </div>

        <div class="mb-3">
            <label for="weight" class="form-label">Weight (kg)</label>
            <input type="number" step="0.01" name="weight" id="weight" class="form-control" 
                   value="{{ old('weight', $booking->weight) }}">
        </div>

        <div class="mb-3">
            <label for="Chief Complaint">Chief Complaint</label>
            <input name="chief_complaint" id="chief_complaint" class="form-control" rows="4">{{ old('findings', $booking->chief_complaint) }}</input>
        </div>

        <div class="mb-3">
            <label for="findings" class="form-label">Findings</label>
            <textarea name="findings" id="findings" class="form-control" rows="4">{{ old('findings', $booking->findings) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('patient_info') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<style>
        textarea.form-control {
            height: auto;
            min-height: 100px;
        }
        label {
            font-weight: 600;
        }
        .btn, .btn-custom {
            border-radius: 8px;
            box-shadow: none;
            transition: none;
        }
        .btn-primary {
            background-color: #004080;
            border-color: #87cefa;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #6c757d;
            color: #ffffff;
        }
        .btn:focus, .btn-custom:focus {
            box-shadow: none;
        }

        .btn:active, .btn-custom:active {
            box-shadow: none;
        }
        .btn:disabled, .btn-custom:disabled {
            opacity: 0.65;
            box-shadow: none;
        }
        .rounded {
            border-radius: 12px !important;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #f8fcff;
            transition: none;
        }
        .form-control:focus {
            border-color: #00509d;
            background-color: #ffffff;
            box-shadow: none;
        }
        .shadow-sm {
            box-shadow: 0 2px 8px rgb(233, 229, 229) !important;
        }

</style>
@endsection
