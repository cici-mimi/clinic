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
                <h2 class="mb-4">💉 Add New Doctor</h2>

                <form action="{{ route('edit_doctor',$doctor->id) }}" method="POST" enctype="multipart/form-data" class="bg-light p-4 rounded shadow-sm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Profile photo</label>
                            <input type="file" name="photo" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">First name</label>
                            <input type="text" name="first_name" class="form-control" required>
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

                    <div class="mt-4 d-flex justify-content-start gap-2">
                        <button type="submit" class="btn btn-primary">💾 Save</button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">❌ Cancel</a>
                    </div>
                </form>
            </div>
        </div>

        @include('admin.footer')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>