@extends('layouts.app')

@section('content')
<h2>Manage Available Appointment Slots</h2>

@if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('admin.availabilities.store') }}" method="POST">
    @csrf
    <input type="date" name="date" required>
    <input type="time" name="time" required>
    <button type="submit">Add Slot</button>
</form>

<hr>

<h3>Current Slots:</h3>
<ul>
@foreach($availabilities as $slot)
    <li>{{ $slot->date }} at {{ $slot->time }}</li>
@endforeach
</ul>
@endsection