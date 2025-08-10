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
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#vaccineModal">
                        💉 Add New Vaccine
                    </button>
                </div>

                <!-- Modal for Adding Vaccine -->
                <div class="modal fade" id="vaccineModal" tabindex="-1" aria-labelledby="vaccineModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content border-0 shadow-sm">
                            <form action="{{ route('add_vaccine') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-semibold" id="vaccineModalLabel">💉 Add New Vaccine</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Vaccine Name</label>
                                            <input type="text" name="name" class="form-control" placeholder="e.g. COVIDShield" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Manufacturer</label>
                                            <input type="text" name="manufacturer" class="form-control" placeholder="e.g. AstraZeneca">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Disease Targeted</label>
                                            <input type="text" name="disease_targeted" class="form-control" placeholder="e.g. COVID-19">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Dose Count</label>
                                            <input type="number" name="dose_count" class="form-control" placeholder="e.g. 2">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Interval Between Doses (days)</label>
                                            <input type="number" name="interval_days" class="form-control" placeholder="e.g. 21">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Age Group</label>
                                            <input type="text" name="age_group" class="form-control" placeholder="e.g. 12+">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Route</label>
                                            <input type="text" name="route" class="form-control" placeholder="e.g. IM, Oral">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Form</label>
                                            <input type="text" name="form" class="form-control" placeholder="e.g. Liquid">
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label class="form-label">Expiry Date</label>
                                            <input type="date" name="expiry_date" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Batch Number</label>
                                            <input type="text" name="batch_number" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Price (₱)</label>
                                            <input type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 150.00">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Stock Quantity</label>
                                            <input type="number" name="stock_quantity" class="form-control" placeholder="e.g. 500">
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <label class="form-label">Side Effects</label>
                                            <textarea name="side_effects" class="form-control" rows="2" placeholder="e.g. Fever, fatigue"></textarea>
                                        </div>
                                        
                                        <div class="col-md-12">
                                            <label class="form-label d-block mb-2">Status</label>
                                            <div class="btn-group w-100" role="group" aria-label="Vaccine Status">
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
                
                <!-- Search Form -->
                <form action="{{ route('vaccine_search') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="query" class="form-control" placeholder="🔍 Search vaccine..." value="{{ request('query') }}">
                        <button class="btn btn-primary" type="submit">Search</button>
                        @if(request('query'))
                            <a href="{{ route('vaccine_list') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>

                <!-- Vaccine Table -->
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center shadow-sm" style="font-size: 0.95rem;">
                        <thead class="table-dark">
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
                                <td>{{ $vaccines->interval_days }}</td> <!-- FIXED: now shows interval -->
                                <td>{{ $vaccines->age_group }}</td> <!-- FIXED: now shows correct age group -->
                                <td>{{ $vaccines->form }}</td>
                                <td>{{ \Carbon\Carbon::parse($vaccines->expiry_date)->format('Y-m-d') }}</td>
                                <td>{{ $vaccines->route }}</td>
                                <td>{{ $vaccines->manufacturer }}</td>
                                <td>{{ number_format($vaccines->price, 2) }}</td>
                                <td>{{ $vaccines->stock_quantity }}</td>
                                <td>{{ $vaccines->side_effects }}</td>
                                <td>{{ ucfirst($vaccines->status) }}</td>
                                <td>
                                    <a href="{{ route('update_vaccine', $vaccines->id) }}" class="btn btn-outline-primary btn-sm">Update</a>
                                </td>
                                <td>
                                    <a onclick="return confirm('Are you sure to delete this?');" class="btn btn-sm btn-danger" href="{{route('vaccine_delete',$vaccines->id)}}">Delete</a>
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