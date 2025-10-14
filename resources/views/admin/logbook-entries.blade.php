<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('admin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logbook Entries</title>
    <style>
        body {
            background-color: #ffffff; /* Main background set to white */
            color: #1a1a1a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Cards */
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: none;
            background-color: #ffffff; /* Card background */
        }
        .card-header {
            background-color: #00509d; /* Light gray for the header */
            font-weight: 600;
        }

        /* Table */
        .table {
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }
        .table th, .table td {
            vertical-align: middle;
            border: none !important;
        }
        .table thead {
            background-color: #00509d; /* Light gray for table header */
            color: #ffffff;
        }
        .table-hover tbody tr:hover {
            background-color: #f0f0f0; /* Very light gray on hover */
        }

        /* Editable cells */
        td.editable {
            cursor: pointer;
            background-color: #ffffff;
        }
        td.editable:focus {
            outline: 2px solid #87cefa;
            background-color: #ffffff;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-size: 0.875rem;
            padding: 0.4rem 0.75rem;
        }
        .btn-primary { background-color: #00509d; border-color: #87cefa; color: #fff; }
        .btn-secondary { background-color: #e9ecef; border-color: #e9ecef; color: #1a1a1a; }
        .btn-success { background-color: #a0e7e5; border-color: #a0e7e5; color: #1a1a1a; }
        .btn-danger { background-color: #f28b82; border-color: #f28b82; color: #fff; }

        /* Inputs */
        input.form-control {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #ffffff;
        }
        input.form-control:focus {
            border-color: #87cefa;
            box-shadow: none;
            background-color: #ffffff;
        }

        .uniform-input { height: 40px; }

        #successMsg {
            font-weight: 500;
        }
        
        /* Specific table styles for white background */
        #logbookTable {
            background-color: #ffffff;
        }
        #logbookTable tbody tr {
            background-color: #ffffff;
        }
        #logbookTable tbody tr:hover {
            background-color: #f0f0f0 !important;
        }

        .btn-outline-primary {
            border-color: #00509d;
            color: #ffffff;
            background-color: #00509d;
            border-radius: 8px;
        }
        .btn-outline-primary:hover {
            background-color: #00509d;
            color: #fff;
        }

        .search-bar {
  width: 500px;
  height: 40px;
  border-radius: 8px;
  background-color: #ffffff;
  border: 1px solid #d0e7f9;
  padding: 0 12px;
}

.search-btn {
  height: 40px;
  padding: 0 16px;
  font-size: 14px;
  border-radius: 8px;
  white-space: nowrap;
}


</style>
</head>
<body>
@include('admin.header')
@include('admin.sidebar')

<div class="page-content">
    <div class="container-fluid py-4">

        <h2 class="mb-4 fw-bold" style="color: #cceeff">Log Entries for {{ $logDate->date }} ({{ $logDate->weekday }})</h2>

        <div id="successMsg" class="alert alert-success" style="display:none;"></div>
        <div class="d-flex justify-content-center mb-4">
  <form action="{{ route('entries', $logDate->id) }}" method="GET" class="d-flex align-items-center" style="gap: 10px;">
    <input 
      type="text" 
      name="search" 
      class="form-control search-bar" 
      placeholder="Search by first name, last name, or age..." 
      value="{{ request('search') }}"
    >
    <button type="submit" class="btn btn-outline-primary search-btn">Search</button>
    @if(request('search'))
      <a href="{{ route('entries', $logDate->id) }}" class="btn btn-secondary search-btn">Reset</a>
    @endif
  </form>
</div>


        <div class="card mb-4 shadow-sm rounded">
            <div class="card-header bg-white fw-bold">Add New Entry</div>
            <div class="card-body">
                <form id="addEntryForm" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">First Name</label>
                        <input type="text" name="first_name" class="form-control uniform-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Last Name</label>
                        <input type="text" name="last_name" class="form-control uniform-input" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Age</label>
                        <input type="number" name="age" class="form-control uniform-input" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control uniform-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Address</label>
                        <input type="text" name="address" class="form-control uniform-input">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">Save Entry</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered align-middle text-center" id="logbookTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Age</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                        <tr data-id="{{ $log->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td class="editable" contenteditable="true" data-field="first_name">{{ ucfirst( $log->first_name) }}</td>
                            <td class="editable" contenteditable="true" data-field="last_name">{{ ucfirst($log->last_name) }}</td>
                            <td class="editable" contenteditable="true" data-field="age">{{ $log->age }}</td>
                            <td class="editable" contenteditable="true" data-field="phone_number">{{ $log->phone_number ?? 'N/A' }}</td>
                            <td class="editable" contenteditable="true" data-field="address">{{ $log->address ?? 'N/A' }}</td>
                            <td>
                                <button class="btn btn-success btn-sm saveBtn">Save</button>
                                <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No entries yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('logbook-dates') }}" class="btn btn-secondary mt-3">Back to Date List</a>
    </div>

    @include('admin.footer')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const table = document.getElementById('logbookTable');
        const successMsg = document.getElementById('successMsg');

        document.getElementById('addEntryForm').addEventListener('submit', function(e){
            e.preventDefault();
            const formData = new FormData(this);

            fetch('{{ route("storeEntry", $logDate->date) }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                body: formData
            }).then(res => res.json())
            .then(data => {
                if(data.success){
                    const tbody = table.querySelector('tbody');
                    const newRow = tbody.insertRow();
                    newRow.dataset.id = data.log.id;

                    // Clear "No entries" message if it exists
                    if (tbody.querySelector('tr td[colspan="5"]')) {
                        tbody.innerHTML = '';
                    }

                    newRow.innerHTML = `
                        <td>${tbody.querySelectorAll('tr').length}</td>
                        <td class="editable" contenteditable="true" data-field="first_name">${data.log.first_name}</td>
                        <td class="editable" contenteditable="true" data-field="last_name">${data.log.last_name}</td>
                        <td class="editable" contenteditable="true" data-field="age">${data.log.age}</td>
                        <td>
                            <button class="btn btn-success btn-sm saveBtn">Save</button>
                            <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                        </td>
                    `;
                    
                    attachRowEvents(newRow);
                    successMsg.style.display = 'block';
                    successMsg.innerText = 'Entry added successfully!';
                    setTimeout(() => successMsg.style.display = 'none', 3000);
                    this.reset();
                }
            }).catch(err => {
                alert('Failed to save entry. Please try again.');
                console.error(err);
            });
        });

        function attachRowEvents(tr){
            // Save inline edit
            tr.querySelector('.saveBtn').addEventListener('click', function() {
                const id = tr.dataset.id;
                const fields = {};
                tr.querySelectorAll('.editable').forEach(td => {
                    fields[td.dataset.field] = td.textContent;
                });
                
                // Add validation for 'age'
                if (fields.age && isNaN(parseInt(fields.age))) {
                    alert('Age must be a number.');
                    return;
                }

                fetch(`/logbooks/{{ $logDate->date }}/update-entry/${id}`, {
                    method: 'POST',
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}','Content-Type':'application/json'},
                    body: JSON.stringify(fields)
                }).then(res => res.json())
                .then(data => {
                    if(data.success){
                        successMsg.style.display = 'block';
                        successMsg.innerText = 'Entry updated!';
                        setTimeout(() => successMsg.style.display = 'none', 3000);
                    }
                }).catch(err => {
                    alert('Failed to update entry.');
                    console.error(err);
                });
            });

            // Delete entry
            tr.querySelector('.deleteBtn').addEventListener('click', function(){
                if(!confirm('Delete this entry?')) return;
                const id = tr.dataset.id;
                fetch(`/logbooks/{{ $logDate->date }}/delete-entry/${id}`, {
                    method: 'DELETE',
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
                }).then(res => res.json())
                .then(data => {
                    if(data.success){
                        tr.remove();
                        const rows = table.querySelectorAll('tbody tr');
                        rows.forEach((row, i) => {
                            row.querySelector('td:first-child').innerText = i + 1;
                        });
                        if (rows.length === 0) {
                            const newRow = table.querySelector('tbody').insertRow();
                            newRow.innerHTML = '<td colspan="5" class="text-center">No entries yet</td>';
                        }
                    }
                }).catch(err => {
                    alert('Failed to delete entry.');
                    console.error(err);
                });
            });
        }

        // Attach events to existing rows
        document.querySelectorAll('#logbookTable tbody tr').forEach(attachRowEvents);
    });
</script>
</body>
</html>