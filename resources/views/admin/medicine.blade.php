<!DOCTYPE html>
<html>
<head> 
    <base href="/public">
    @include('admin.css')
    <style>
        /* Minimalist Baby Sky Blue Theme */
        body {
            background-color: #f0f8ff; /* soft baby blue */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1a1a1a;
        }

        .btn {
            border-radius: 8px;
            box-shadow: none;
        }

        .btn-primary {
            background-color: #00509d;
            border-color: #87cefa;
            color: #fff;
        }

        .btn-secondary {
            background-color: #00509d;
            border-color: #d3ebf9;
            color: #1a1a1a;
        }

        .btn-success {
            background-color: #00509d;
            border-color: #a0e7e5;
            color: #1a1a1a;
        }

        input.form-control, select.form-select {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #f8fcff;
            height: 40px;
        }

        input.form-control:focus, select.form-select:focus {
            border-color: #87cefa;
            background-color: #ffffff;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #a0a0a0;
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


        .modal-backdrop.show {
            background-color: rgba(240, 248, 255, 0.7); /* soft baby blue overlay */
        }

        .modal-content {
            background-color: #e0f7ff; /* modal baby blue */
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }

        .modal-header, .modal-footer {
            border-color: #c0e6f5;
        }

        .shadow-sm {
            box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
        }
        .table-primary {
            background-color: #00509d;
            color: #ffffff;
        }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <!-- Button to Open the Modal -->
                <div class="text-end mb-3">
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#medicineModal">
                        + Add New Medicine
                    </button>
                </div>

               <!-- Modal for Adding Medicine -->
<div class="modal fade" id="medicineModal" tabindex="-1" aria-labelledby="medicineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content custom-modal">
            <form action="{{ route('add_medicine') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="medicineModalLabel">Add New Medicine</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control uniform-input" placeholder="Medicine Name *" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="generic_name" class="form-control uniform-input" placeholder="Generic Name">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="description" class="form-control uniform-input" placeholder="Description">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="form" class="form-control uniform-input" placeholder="Form e.g. Tablet, Syrup">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="strength" class="form-control uniform-input" placeholder="Strength e.g. 500mg">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="route" class="form-control uniform-input" placeholder="Route e.g. Oral, IV">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="manufacturer" class="form-control uniform-input" placeholder="Manufacturer">
                        </div>
                        <div class="col-md-6">
                            <input type="number" step="0.01" name="price" class="form-control uniform-input" placeholder="Price (₱)" required>
                        </div>
                        <div class="col-md-6">
                            <input type="number" name="stock_quantity" class="form-control uniform-input" placeholder="Stock Quantity" required>
                        </div>
                        <div class="col-md-12">
                            <div class="btn-group w-100" role="group" aria-label="Medicine Status" >
                                <input type="radio" class="btn-check" name="status" id="statusActive" value="active" checked>
                                <label class="btn btn-outline-success" for="statusActive">Active</label>

                                <input type="radio" class="btn-check" name="status" id="statusInactive" value="inactive">
                                <label class="btn btn-outline-secondary" for="statusInactive">Inactive</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Modal background */
.custom-modal {
    background-color: #daecf7 !important; /* baby sky blue */
    border-radius: 12px !important;
    box-shadow: 0 5px 25px rgba(0,0,0,0.05) !important;
}

/* Modal header/footer border */
.custom-modal .modal-header,
.custom-modal .modal-footer {
    border-color: #c0e6f5 !important;
}

/* Inputs */
.uniform-input {
    height: 40px !important;
    border-radius: 8px !important;
    border: 1px solid #d0e7f9 !important;
    background-color: #f8fcff !important;
}

.uniform-input:focus {
    border-color: #87cefa !important;
    background-color: #ffffff !important;
    box-shadow: none !important;
}

.search-bar{
    border-radius: 8px !important;
    border: 1px solid #d0e7f9 !important;
    background-color: #f8fcff !important;
    height: 40px !important;
    width: 500px;
    justify-content: center;
    margin: auto;
    gap: 10px;
}   

</style>



                <!-- Search Form -->
                <form action="{{ route('medicine_search') }}" method="GET" class="mb-3">
                    <div class="input-group search-bar d-flex justify-content-center">
                        <input type="text" name="query" class="form-control" placeholder="Search medicine..." value="{{ request('query') }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                        @if(request('query'))
                            <a href="{{ route('medicine_list') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <!-- Medicine Table -->
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Generic Name</th>
                                <th>Description</th>
                                <th>Strength</th>
                                <th>Form</th>
                                <th>Route</th>
                                <th>Manufacturer</th>
                                <th>Price (₱)</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($med as $medicine)
                            <tr style="background-color: {{ $loop->even ? '#f0f8ff' : '#ffffff' }};">
                                <td>{{ $medicine->id }}</td>
                                <td>{{ $medicine->name }}</td>
                                <td>{{ $medicine->generic_name }}</td>
                                <td>{{ $medicine->description }}</td>
                                <td>{{ $medicine->strength }}</td>
                                <td>{{ $medicine->form }}</td>
                                <td>{{ $medicine->route }}</td>
                                <td>{{ $medicine->manufacturer }}</td>
                                <td>{{ number_format($medicine->price, 2) }}</td>
                                <td>{{ $medicine->stock_quantity }}</td>
                                <td>
                                    <span style="color: white;" class="badge px-3 py-2 fw-semibold 
                                        {{ $medicine->status=='active' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($medicine->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('update_medicine', $medicine->id) }}" class="btn btn-warning btn-sm">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-danger btn-sm" href="{{route('delete_medicine',$medicine->id)}}">Delete</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>  

        @include('admin.footer')
    </div>  

<!-- Bootstrap JS (v5) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
