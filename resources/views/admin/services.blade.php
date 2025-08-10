<!DOCTYPE html>
<html>
<head> 
    <base href="/public">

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
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#serviceModal">
                        + Add New Service
                    </button>
                </div>

                <!-- Modal for Adding Service -->
                <div class="modal fade" id="serviceModal" tabindex="-1" aria-labelledby="serviceModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-sm">
                            <form action="{{ route('add_service') }}" method="POST">
                                @csrf
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-semibold" id="serviceModalLabel">🩺 Add Service</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Service Name</label>
                                            <input type="text" name="name" class="form-control" placeholder="e.g. Well-Baby Checkup" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Age Group</label>
                                            <input type="text" name="age_group" class="form-control" placeholder="e.g. Infant, Toddler">
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label class="form-label">Price (₱)</label>
                                            <input type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 500.00" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label d-block mb-2">Status</label>
                                            <div class="btn-group w-100" role="group" aria-label="Service Status">
                                                <input type="radio" class="btn-check" name="is_active" id="statusActive" value="1" checked>
                                                <label class="btn btn-outline-success" for="statusActive">Active</label>

                                                <input type="radio" class="btn-check" name="is_active" id="statusInactive" value="0">
                                                <label class="btn btn-outline-secondary" for="statusInactive">Inactive</label>
                                            </div>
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

                <form action="{{ route('services_search') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="query" class="form-control" placeholder="🔍 Search vaccine..." value="{{ request('query') }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                        @if(request('query'))
                            <a href="{{ route('services_list') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <!-- Services Table -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center shadow-sm" style="font-size: 0.95rem;">
                        <thead class="table-dark">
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
                                <td>{{ $services->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <a href="{{route('update_service',$services->id)}}" class="btn btn-warning btn-sm">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-danger btn-sm" href="{{route('delete_service',$services->id)}}">Delete</a>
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