<!DOCTYPE html>
<html>
<head> 
    <base href="/public">
    @include('admin.css')
    <style>
        /* Minimalist Baby Blue Theme */
        body {
            background-color: #f0f8ff;
            color: #1a1a1a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Buttons */
        .btn, .btn-custom {
            border-radius: 8px;
            box-shadow: none;
            transition: none;
        }
        .btn-primary {
            background-color: #87cefa;
            border-color: #87cefa;
            color: #fff;
        }
        .btn-secondary {
            background-color: #d3ebf9;
            border-color: #d3ebf9;
            color: #1a1a1a;
        }
        .btn-success {
            background-color: #a0e7e5;
            border-color: #a0e7e5;
            color: #1a1a1a;
        }
        .btn-outline-primary {
            border-color: #87cefa;
            color: #87cefa;
        }

        /* Table */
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
        .table-hover tbody tr:hover {
            background-color: transparent;
        }
        .table thead {
            background-color: #cceeff;
            color: #1a1a1a;
        }

        /* Inputs & Textareas */
        input.form-control, select.form-select, textarea.form-control {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #f8fcff;
            transition: none;
        }
        input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
            border-color: #87cefa;
            box-shadow: none;
            background-color: #ffffff;
        }
        .form-control::placeholder {
            color: #a0a0a0;
        }

        /* Modal */
        .modal-content {
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }
        .modal-header, .modal-footer {
            border-color: #e0e0e0;
        }
        .modal-header .btn-close {
            filter: invert(0.3);
        }
        #vaccineModal .modal-content {
            background-color: #e0f7ff;
        }
        #vaccineModal .modal-header,
        #vaccineModal .modal-footer {
            border-color: #c0e6f5;
        }

        /* Radio buttons */
        .btn-outline-success, .btn-outline-secondary {
            border-radius: 8px;
        }
        .btn-outline-success.active, .btn-outline-secondary.active {
            background-color: #a0e7e5;
            color: #1a1a1a;
            border-color: #a0e7e5;
        }

        .shadow-sm {
            box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
        }
        .rounded {
            border-radius: 12px !important;
        }

        /* Uniform input height */
        .uniform-input {
            height: 40px;
        }
        .uniform-input textarea {
            height: auto;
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
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#vaccineModal">
                        Add New Vaccine
                    </button>
                </div>

                <!-- Modal for Adding Vaccine -->
                <div class="modal fade" id="vaccineModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content p-3">
                            <form action="{{ route('add_vaccine') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">💉 Add New Vaccine</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6"><input type="text" name="name" class="form-control uniform-input" placeholder="Vaccine Name *" required></div>
                                        <div class="col-md-6"><input type="text" name="manufacturer" class="form-control uniform-input" placeholder="Manufacturer"></div>
                                        <div class="col-md-6"><input type="text" name="disease_targeted" class="form-control uniform-input" placeholder="Disease Targeted"></div>
                                        <div class="col-md-6"><input type="number" name="dose_count" class="form-control uniform-input" placeholder="Dose Count"></div>
                                        <div class="col-md-6"><input type="number" name="interval_days" class="form-control uniform-input" placeholder="Interval Between Doses (days)"></div>
                                        <div class="col-md-6"><input type="text" name="age_group" class="form-control uniform-input" placeholder="Age Group"></div>
                                        <div class="col-md-6"><input type="text" name="route" class="form-control uniform-input" placeholder="Route"></div>
                                        <div class="col-md-6"><input type="text" name="form" class="form-control uniform-input" placeholder="Form"></div>
                                        <div class="col-md-6"><input type="date" name="expiry_date" class="form-control uniform-input"></div>
                                        <div class="col-md-6"><input type="text" name="batch_number" class="form-control uniform-input" placeholder="Batch Number"></div>
                                        <div class="col-md-6"><input type="number" step="0.01" name="price" class="form-control uniform-input" placeholder="Price (₱)"></div>
                                        <div class="col-md-6"><input type="number" name="stock_quantity" class="form-control uniform-input" placeholder="Stock Quantity"></div>
                                        <div class="col-md-12"><textarea name="side_effects" class="form-control uniform-input" rows="2" placeholder="Side Effects"></textarea></div>
                                        <div class="col-md-12">
                                            <div class="btn-group w-100" role="group">
                                                <input type="radio" class="btn-check" name="status" id="statusActive" value="active" checked>
                                                <label class="btn btn-outline-success btn-custom" for="statusActive">Active</label>
                                                <input type="radio" class="btn-check" name="status" id="statusInactive" value="inactive">
                                                <label class="btn btn-outline-secondary btn-custom" for="statusInactive">Inactive</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary btn-custom">Save</button>
                                    <button type="button" class="btn btn-secondary btn-custom" data-bs-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Search Form -->
                <form action="{{ route('vaccine_search') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="query" class="form-control uniform-input" placeholder="Search vaccine..." value="{{ request('query') }}">
                        <button class="btn btn-outline-primary btn-custom" type="submit">Search</button>
                        @if(request('query'))
                            <a href="{{ route('vaccine_list') }}" class="btn btn-secondary btn-custom">Reset</a>
                        @endif
                    </div>
                </form>

                <!-- Vaccine Table -->
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Name</th>
                                <th>Disease</th>
                                <th>Doses</th>
                                <th>Interval</th>
                                <th>Age Group</th>
                                <th>Form</th>
                                <th>Expiry Date</th>
                                <th>Route</th>
                                <th>Manufacturer</th>
                                <th>Price (₱)</th>
                                <th>Stock</th>
                                <th>Side effects</th>
                                <th>Status</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vac as $vaccines)
                            <tr>
                                <td>{{ $vaccines->name }}</td>
                                <td>{{ $vaccines->disease_targeted }}</td>
                                <td>{{ $vaccines->dose_count }}</td>
                                <td>{{ $vaccines->interval_days }}</td>
                                <td>{{ $vaccines->age_group }}</td>
                                <td>{{ $vaccines->form }}</td>
                                <td>{{ \Carbon\Carbon::parse($vaccines->expiry_date)->format('Y-m-d') }}</td>
                                <td>{{ $vaccines->route }}</td>
                                <td>{{ $vaccines->manufacturer }}</td>
                                <td>{{ number_format($vaccines->price, 2) }}</td>
                                <td>{{ $vaccines->stock_quantity }}</td>
                                <td>{{ $vaccines->side_effects }}</td>
                                <td>{{ ucfirst($vaccines->status) }}</td>
                                <td><a href="{{ route('update_vaccine', $vaccines->id) }}" class="btn btn-outline-primary btn-sm btn-custom">Update</a></td>
                                <td><a onclick="return confirm('Are you sure to delete this?');" class="btn btn-sm btn-danger btn-custom" href="{{route('vaccine_delete',$vaccines->id)}}">Delete</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>  
        
        @include('admin.footer')
    </div>  
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>
