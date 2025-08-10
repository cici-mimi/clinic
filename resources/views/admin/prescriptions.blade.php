<base href="/public">
@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">


    <div class="container-fluid">
        <form action="{{ route('patient_prescription_search') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="🔍 Search vaccine..." value="{{ request('query') }}">
                <button class="btn btn-primary" type="submit">Search</button>
                @if(request('query'))
                    <a href="{{ route('prescription_list') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center shadow-sm" style="font-size: 0.95rem;">
                <thead class="table-dark">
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
                    <tr style="background-color: {{ $index % 2 == 0 ? '#f9f9f9' : '#ffffff' }};">
                        <td>{{ $dax->patient_name }}</td>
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
                            <a href="{{route('update_prescription',$dax->id)}}" class="btn btn-sm btn-warning">Update</a>
                        </td>

                        <td>
                            <a onclick="return confirm('Are you sure to delete this?');" href="{{route('delete_prescription',$dax->id)}}" class="btn btn-sm btn-danger">Delete</a>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination -->

        </div>
    </div>
</div>
@endsection