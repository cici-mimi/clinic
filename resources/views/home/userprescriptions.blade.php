<base href="/public">

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Prescriptions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f8ff; /* Soft baby blue */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            font-weight: 600;
            color: #1a3c63;
        }

        .container {
            max-width: 1000px;
        }

        .breadcrumb {
            background-color: #eaf4ff;
            border-radius: 12px;
            padding: 10px 16px;
        }

        .alert {
            border-radius: 12px;
            font-weight: 500;
        }

        .table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .table thead {
            background-color: #1a3c63;
            color: #fff;
        }

        .table th, .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }

        .badge {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-custom {
            border-radius: 25px;
            padding: 10px 22px;
            font-weight: 500;
            background-color: #1a3c63;
            color: #fff;
            border: none;
            transition: all 0.2s ease-in-out;
        }

        .btn-custom:hover {
            background-color: #274d7c;
        }
    </style>
</head>
<body>
<div class="container mt-5">

    <!-- Breadcrumb -->
    <div class="row">
        <div class="col">
            <nav aria-label="breadcrumb" class="bg-light rounded-3 p-3 mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('mainhomepage') }}"><i class="fas fa-home me-1"></i> Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('userprofile') }}"><i class="fas fa-user me-1"></i> Patient Profile</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-prescription-bottle-medical me-1"></i> Prescriptions
                    </li>
                </ol>
            </nav>

        </div>
    </div>

    <h2 class="mb-4 text-center"><i class="fas fa-prescription-bottle-medical me-2 text-primary"></i> My Prescriptions</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($prescriptions->isEmpty())
        <div class="alert alert-info text-center">
            You have no prescriptions at the moment.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Medication</th>
                        <th>Strength</th>
                        <th>Frequency</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prescriptions as $prescription)
                        <tr>
                            <td>{{ $prescription->medication }}</td>
                            <td>{{ $prescription->strength }}</td>
                            <td>{{ $prescription->frequency }}</td>
                            <td>{{ \Carbon\Carbon::parse($prescription->start_date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($prescription->end_date)->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-{{ 
                                    $prescription->status === 'active' ? 'success' : 
                                    ($prescription->status === 'completed' ? 'primary' : 'danger') 
                                }}">
                                    {{ ucfirst($prescription->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
