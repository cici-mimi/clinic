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

                <!-- Page Title -->
                <h4 class="fw-bold mb-4">🩺 Add New Service</h4>

                <!-- Add Service Form -->
                <form action="{{ route('edit_service',$service->id)}}" method="POST" class="bg-light p-4 rounded shadow-sm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Service Name</label>
                            <input value="{{$service->name}}" type="text" name="name" class="form-control" placeholder="e.g. Well-Baby Checkup" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Age Group</label>
                            <input value="{{$service->age_group}}" type="text" name="age_group" class="form-control" placeholder="e.g. Infant, Toddler">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Price (₱)</label>
                            <input value="{{$service->price}}" type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 500.00" required>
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

                    <!-- Form Buttons -->
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">💾 Save</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">❌ Cancel</a>
                    </div>
                </form>

            </div>
        </div>  

        @include('admin.footer')
    </div>  
</body>
</html>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>