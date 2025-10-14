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
        <div class="mb-4">
            <h4 class="fw-semibold">Update Vaccine</h4>
        </div>

        <!-- Vaccine Form -->
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-body">
                <form action="{{ route('edit_vaccine',$data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Vaccine Name</label>
                            <input value="{{$data->name}}" type="text" name="name" class="form-control" placeholder="e.g. COVIDShield" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Manufacturer</label>
                            <input value="{{$data->manufacturer}}" type="text" name="manufacturer" class="form-control" placeholder="e.g. AstraZeneca">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Disease Targeted</label>
                            <input value="{{$data->disease_targeted}}" type="text" name="disease_targeted" class="form-control" placeholder="e.g. COVID-19">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Dose Count</label>
                            <input value="{{$data->dose_count}}" type="number" name="dose_count" class="form-control" placeholder="e.g. 2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Interval Between Doses (days)</label>
                            <input value="{{$data->interval_days}}" type="number" name="interval_days" class="form-control" placeholder="e.g. 21">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Age Group</label>
                            <input value="{{$data->age_group}}" type="text" name="age_group" class="form-control" placeholder="e.g. 12+">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Route</label>
                            <input value="{{$data->route}}" type="text" name="route" class="form-control" placeholder="e.g. IM, Oral">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Form</label>
                            <input value="{{$data->form}}" type="text" name="form" class="form-control" placeholder="e.g. Liquid">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Storage Temperature</label>
                            <input value="{{$data->storage_temp}}" type="text" name="storage_temp" class="form-control" placeholder="e.g. 2–8°C">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expiry Date</label>
                            <input value="{{$data->expiry_date}}" type="date" name="expiry_date" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Batch Number</label>
                            <input value="{{$data->batch_number}}" type="text" name="batch_number" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (₱)</label>
                            <input value="{{$data->price}}" type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 150.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stock Quantity</label>
                            <input value="{{$data->stock_quantity}}" type="number" name="stock_quantity" class="form-control" placeholder="e.g. 500">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Side Effects</label>
                            <textarea value="{{$data->side_effects}}" name="side_effects" class="form-control" rows="2" placeholder="e.g. Fever, fatigue"></textarea>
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

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
        
        @include('admin.footer')
    </div>  
</body>
</html>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>