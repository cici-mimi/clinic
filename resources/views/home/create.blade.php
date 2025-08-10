<form action="{{ route('appointment.store') }}" method="POST">
    @csrf

    <label for="patient_name">Name:</label>
    <input type="text" name="patient_name" required>

    <label for="email">Email:</label>
    <input type="email" name="email" required>

    <label for="phone">Phone:</label>
    <input type="text" name="phone" required>

    <label for="appointment_date">Choose Date:</label>
    <input type="date" name="appointment_date" required>

    <label for="appointment_time">Choose Time:</label>
    <input type="time" name="appointment_time" required>

    <button type="submit">Confirm Appointment</button>
</form>