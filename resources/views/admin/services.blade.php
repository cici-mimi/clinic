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
        .btn-warning {
            background-color: #f4e1a0;
            border-color: #f4e1a0;
            color: #1a1a1a;
        }
        .btn-outline-success {
            border-color: #87cefa;
            color: #87cefa;
        }
        .btn-outline-secondary {
            border-color: #d3ebf9;
            color: #1a1a1a;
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

        /* Inputs */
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
        #serviceModal .modal-content {
            background-color: #e0f7ff;
        }
        #serviceModal .modal-header,
        #serviceModal .modal-footer {
            border-color: #c0e6f5;
        }

        /* Radio buttons */
        .btn-outline-success.active, .btn-outline-secondary.active {
            background-color: #a0e7e5;
            color: #1a1a1a;
            border-color: #a0e7e5;
        }

        /* Uniform input height */
        .uniform-input {
            height: 40px;
        }
        .uniform-input textarea {
            height: auto;
        }

        .shadow-sm {
            box-shadow: 0 2px 8px rgba(0,0,0,0.05) !important;
        }
        .rounded {
            border-radius: 12px !important;
        }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <!-- Button to Open Modal -->
                <div class="text-end mb-3">
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#serviceModal">
                        + Add New Service
                    </button>
                </div>

                <!-- Modal for Adding Service -->
                <div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content p-3">
                            <form action="{{ route('add_service') }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">🩺 Add Service</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="text" name="name" class="form-control uniform-input" placeholder="Service Name *" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="age_group" class="form-control uniform-input" placeholder="Age Group">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="number" step="0.01" name="price" class="form-control uniform-input" placeholder="Price (₱)" required>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="btn-group w-100" role="group">
                                                <input type="radio" class="btn-check" name="is_active" id="statusActive" value="1" checked>
                                                <label class="btn btn-outline-success btn-custom" for="statusActive">Active</label>

                                                <input type="radio" class="btn-check" name="is_active" id="statusInactive" value="0">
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
                <form action="{{ route('services_search') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="query" class="form-control uniform-input" placeholder="Search service..." value="{{ request('query') }}">
                        <button class="btn btn-outline-primary btn-custom" type="submit">Search</button>
                        @if(request('query'))
                            <a href="{{ route('services_list') }}" class="btn btn-secondary btn-custom">Reset</a>
                        @endif
                    </div>
                </form>

                <!-- Services Table -->
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Name</th>
                                <th>Age Group</th>
                                <th>Price (₱)</th>
                                <th>Status</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($service as $services)
                            <tr>
                                <td>{{ $services->name }}</td>
                                <td>{{ $services->age_group }}</td>
                                <td>{{ number_format($services->price, 2) }}</td>
                                <td>
                                    <span class="badge @if($services->is_active) bg-success @else bg-warning text-dark @endif">
                                        {{ $services->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{route('update_service',$services->id)}}" class="btn btn-outline-primary btn-sm btn-custom">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-sm btn-danger btn-custom" href="{{route('delete_service',$services->id)}}">Delete</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
