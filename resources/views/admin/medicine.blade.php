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
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#medicineModal">
                        + Add New Medicine
                    </button>
                </div>

                <!-- Modal for Adding Medicine -->
                <div class="modal fade" id="medicineModal" tabindex="-1" aria-labelledby="medicineModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-sm">
                            <form action="{{ route('add_medicine') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-semibold" id="medicineModalLabel">💊 Add New Medicine</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Medicine Name</label>
                                            <input type="text" name="name" class="form-control" placeholder="e.g. Paracetamol" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Generic Name</label>
                                            <input type="text" name="generic_name" class="form-control" placeholder="e.g. Acetaminophen">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Description</label>
                                            <input type="text" name="description" class="form-control" placeholder="Description">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Form</label>
                                            <input type="text" name="form" class="form-control" placeholder="e.g. Tablet, Syrup">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Strength</label>
                                            <input type="text" name="strength" class="form-control" placeholder="e.g. 500mg">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Route</label>
                                            <input type="text" name="route" class="form-control" placeholder="e.g. Oral, IV">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Manufacturer</label>
                                            <input type="text" name="manufacturer" class="form-control" placeholder="e.g. Pfizer">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Price (₱)</label>
                                            <input type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 25.00" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Stock Quantity</label>
                                            <input type="number" name="stock_quantity" class="form-control" placeholder="e.g. 100" required>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label d-block mb-2">Status</label>
                                            <div class="btn-group w-100" role="group" aria-label="Medicine Status">
                                                <input type="radio" class="btn-check" name="status" id="statusActive" value="active" checked>
                                                <label class="btn btn-outline-success" for="statusActive">Active</label>

                                                <input type="radio" class="btn-check" name="status" id="statusInactive" value="inactive">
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

                <form action="{{ route('medicine_search') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="query" class="form-control" placeholder="🔍 Search vaccine..." value="{{ request('query') }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                        @if(request('query'))
                            <a href="{{ route('medicine_list') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center shadow-sm" style="font-size: 0.95rem;">
                        <thead class="table-dark">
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
                            <tr>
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
                                <td>{{ ucfirst($medicine->status) }}</td>
                                <td>
                                    <!-- Edit buttons -->
                                    <a href="{{ route('update_medicine', $medicine->id) }}" class="btn btn-warning btn-sm">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-danger" href="{{route('delete_medicine',$medicine->id)}}">Delete</a>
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

<!-- Bootstrap JS (v5) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>