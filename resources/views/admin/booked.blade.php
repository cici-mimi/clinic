@extends('layouts.app')

@section('content')
<h2>Booked Appointments</h2>

@if($appointments->isEmpty())
    <p>No appointments booked yet.</p>
@else
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $apt)
                <tr>
                    <td>{{ $apt->patient_name }}</td>
                    <td>{{ $apt->email }}</td>
                    <td>{{ $apt->phone }}</td>
                    <td>{{ $apt->appointment_date }}</td>
                    <td>{{ $apt->appointment_time }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
@endsection