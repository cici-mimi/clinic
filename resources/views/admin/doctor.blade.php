<!DOCTYPE html>
<html>
<head>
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
        #doctorModal .modal-content {
            background-color: #e0f7ff;
        }
        #doctorModal .modal-header,
        #doctorModal .modal-footer {
            border-color: #c0e6f5;
        }

        /* Uniform input height */
        .uniform-input {
            height: 40px;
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
                    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#doctorModal">
                         Add Doctor
                    </button>
                </div>

                <!-- Modal for Adding Doctor -->
                <div class="modal fade" id="doctorModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content p-3">
                            <form action="{{ route('add_doctor') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Add Doctor</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="file" name="photo" class="form-control uniform-input" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="first_name" class="form-control uniform-input" placeholder="First Name *" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="last_name" class="form-control uniform-input" placeholder="Last Name *" required>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" name="profile" class="form-control uniform-input" placeholder="Profile">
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

                <!-- Doctors Table -->
                <div class="table-responsive shadow-sm rounded">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Profile Photo</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Profile</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                             @foreach ($doctor as $doc)
                            <tr>
                                <td>
                                    <img src="{{ asset('photo/' . $doc->photo) }}" width="80" height="80" style="object-fit: cover; border-radius:8px;">
                                </td>
                                <td>{{ $doc->first_name }}</td>
                                <td>{{ $doc->last_name }}</td>
                                <td>{{ $doc->profile }}</td>
                                <td>
                                    <a href="{{route('update_doctor',$doc->id)}}" class="btn btn-outline-primary btn-sm btn-custom">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-sm btn-danger btn-custom" href="{{route('delete_doctor',$doc->id)}}">Delete</a>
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
