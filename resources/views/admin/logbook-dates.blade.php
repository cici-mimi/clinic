<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('admin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logbook Dates</title>
    <style>
        body {
            background-color: #f0f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .table {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }
        .table th, .table td {
            border: none !important;
            vertical-align: middle;
        }
        .table thead {
            background-color: #00509d;
            color: #ffffff;
        }
        input.form-control {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #f8fcff;
            transition: none;
        }
        input.form-control:focus {
            border-color: #00509d;
            background-color: #ffffff;
            box-shadow: none;
        }
        .btn, .btn-custom {
            border-radius: 8px;
            box-shadow: none;
            transition: none;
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

        .search-btn {
        height: 38px;
        padding: 0 16px;
        font-size: 14px;
        border-radius: 6px;
        white-space: nowrap;
        }

    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

<div class="page-content">
    <div class="container-fluid py-4">
        <h2 class="mb-4">Logbook Date List</h2>

        <!-- Clean horizontal alignment with spacing -->
        <div class="d-flex justify-content-center mb-4">
        <form method="GET" action="{{ route('logbook-dates') }}" class="d-flex align-items-center" style="gap: 10px;">
            <input type="text" name="query" class="form-control search-bar" placeholder="Search date or weekday..." value="{{ request('query') }}">
            <button class="btn btn-primary search-btn" type="submit">Search</button>
            @if(request('query'))
            <a href="{{ route('logbook-dates') }}" class="btn btn-success search-btn">Reset</a>
            @endif
        </form>
        </div>


        <!-- Table -->
        <div class="table-responsive shadow-sm rounded mb-4">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>Date</th>
                        <th>Weekday</th>
                        <th>View Entries</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dates as $date)
                    <tr>
                        <td>
                            <input type="date" class="form-control form-control-sm editable-date"
                                value="{{ $date->date }}" data-id="{{ $date->id }}">
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm editable-weekday"
                                value="{{ $date->weekday }}" data-id="{{ $date->id }}">
                        </td>
                        <td>
                            <a href="{{ route('entries', $date->id) }}" class="btn btn-outline-primary btn-sm">View Entries</a>
                        </td>
                    </tr>
                    @endforeach

                    <!-- Add new date row -->
                    <tr id="addDateRow">
                        <td>
                            <input type="date" id="addDate" class="form-control form-control-sm" required>
                        </td>
                        <td>
                            <input type="text" id="addWeekday" class="form-control form-control-sm" placeholder="Weekday" required readonly>
                        </td>
                        <td>
                            <button id="submitDateBtn" class="btn btn-success btn-sm btn-custom">Add Date</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
<!-- Hidden form for AJAX submission -->
<form id="addDateForm" style="display:none;">
    <input type="hidden" name="date">
    <input type="hidden" name="weekday">
</form>
        </div>
    </div>
    @include('admin.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('addDate');
    const weekdayInput = document.getElementById('addWeekday');
    const submitBtn = document.getElementById('submitDateBtn');
    const hiddenForm = document.getElementById('addDateForm');

    dateInput.addEventListener('change', function () {
        const selectedDate = new Date(this.value);
        if (!isNaN(selectedDate)) {
            const weekdays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const weekdayName = weekdays[selectedDate.getDay()];
            weekdayInput.value = weekdayName;
        }
    });

    // AJAX to add new date
    submitBtn.addEventListener('click', function (e) {
        e.preventDefault();
        hiddenForm.querySelector('input[name="date"]').value = dateInput.value;
        hiddenForm.querySelector('input[name="weekday"]').value = weekdayInput.value;

        const formData = new FormData(hiddenForm);

        fetch('{{ route("storeDate") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Date added successfully!');
                location.reload();
            } else {
                alert('Failed to add date');
            }
        })
        .catch(err => alert('Failed to add date'));
    });

    // Inline editing for date field
    document.querySelectorAll('.editable-date').forEach(input => {
        input.addEventListener('change', function () {
            const id = this.dataset.id;
            const value = this.value;

            fetch(`/update-date/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ date: value })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log('Date updated');
                } else {
                    alert('Failed to update date');
                }
            })
            .catch(err => alert('Error updating date'));
        });
    });

    // Inline editing for weekday field
    document.querySelectorAll('.editable-weekday').forEach(input => {
        input.addEventListener('change', function () {
            const id = this.dataset.id;
            const value = this.value;

            fetch(`/update-weekday/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ weekday: value })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    console.log('Weekday updated');
                } else {
                    alert('Failed to update weekday');
                }
            })
            .catch(err => alert('Error updating weekday'));
        });
    });
});
</script>
</body>
</html>
