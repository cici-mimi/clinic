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
                <h3 class="mb-4"> Update Medicine</h3>

                <form action="{{ route('edit_medicine', $data->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow-sm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Medicine Name</label>
                            <input value="{{ $data->name }}" type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Generic Name</label>
                            <input value="{{ $data->generic_name }}" type="text" name="generic_name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Description</label>
                            <input value="{{ $data->description }}" type="text" name="description" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Form</label>
                            <input value="{{ $data->form }}" type="text" name="form" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Strength</label>
                            <input value="{{ $data->strength }}" type="text" name="strength" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Route</label>
                            <input value="{{ $data->route }}" type="text" name="route" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Manufacturer</label>
                            <input value="{{ $data->manufacturer }}" type="text" name="manufacturer" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (₱)</label>
                            <input value="{{ $data->price }}" type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stock Quantity</label>
                            <input value="{{ $data->stock_quantity }}" type="number" name="stock_quantity" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label d-block mb-2">Status</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="status" id="statusActive" value="active" {{ $data->status === 'active' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success" for="statusActive">Active</label>

                                <input type="radio" class="btn-check" name="status" id="statusInactive" value="inactive" {{ $data->status === 'inactive' ? 'checked' : '' }}>
                                <label class="btn btn-outline-secondary" for="statusInactive">Inactive</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button value="Update Prescription" type="submit" class="btn btn-primary px-4">Update</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        @include('admin.footer')
    </div>

    <style>
        .btn-primary {
            background-color: #004080;
            border-color: #4e73df;
            margin-right: 10px;
        }

        .btn-primary:hover {
            background-color: #003366;
            border-color: #2e59d9;
        }
    </style>

</body>
</html>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>