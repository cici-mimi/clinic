<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')
    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <!-- Button to Open the Modal -->
                <div class="text-end mb-3">
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#doctorModal">
                        💉 Add Doctor
                    </button>
                </div>

                <!-- Modal for Adding Vaccine -->
                <div class="modal fade" id="doctorModal" tabindex="-1" aria-labelledby="doctorModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-sm">
                            <form action="{{ route('add_doctor') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-semibold" id="vaccineModalLabel">💉 Add New Vaccine</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">

                                        <div class="col-md-6">
                                            <label class="form-label">Profile photo</label>
                                            <input type="file" name="photo" class="form-control"  required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">First name</label>
                                            <input type="text" name="first_name" class="form-control"  required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Last name</label>
                                            <input type="text" name="last_name" class="form-control" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Profile</label>
                                            <input type="text" name="profile" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="modal-footer bg-light">
                                    <button type="submit" class="btn btn-primary">💾 Save</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Vaccine Table -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center shadow-sm" style="font-size: 0.95rem;">
                        <thead class="table-dark">
                            <tr>
                                <th>Profile photo</th>
                                <th>First name</th>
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
                                    <img src="{{ asset('photo/' . $doc->photo) }}" width="80" height="80" style="object-fit: cover;">
                                </td>
                                <td>{{ $doc->first_name }}</td>
                                <td>{{ $doc->last_name }} </td>
                                <td>{{ $doc->profile }}</td>

                                <td>
                                    <a href="{{route('update_doctor',$doc->id)}}" class="btn btn-outline-primary btn-sm">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-sm btn-danger" href="{{route('delete_doctor',$doc->id)}}">Delete</a>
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
</body>
</html>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>