<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('admin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAP History - {{ $patient->first_name }} {{ $patient->last_name }}</title>

    <style>
        .btn-success {
            background-color: #00509d;
            border-color: #ffffff;
            color: #fff;
        }

        
        .table {
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: none;
        }

        .table th {
            border: none !important;
            vertical-align: middle;
            background-color: #00509d;
            color: #ffffff;
        }
    </style>
</head>
<body>
@include('admin.header')
@include('admin.sidebar')

<div class="page-content">
    <div class="container-fluid py-4">
        <h2 class="mb-3">SOAP Notes for {{  Str::upper($patient->first_name . ' ' . $patient->last_name) }}</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('soap.create', $patient->id) }}" class="btn btn-success">+ Add SOAP Note</a>
        </div>

        @if($notes->isEmpty())
            <p class="text-muted">No SOAP notes found for this patient.</p>
        @else
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Date</th>
                            <th>Subjective</th>
                            <th>Objective</th>
                            <th>Assessment</th>
                            <th>Plan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($notes as $note)
                        <tr>
                            <td>{{ $note->created_at->format('Y-m-d') }}</td>
                            <td>{{ Str::limit($note->subjective, 50) }}</td>
                            <td>{{ Str::limit($note->objective, 50) }}</td>
                            <td>{{ Str::limit($note->assessment, 50) }}</td>
                            <td>{{ Str::limit($note->plan, 50) }}</td>
                            <td>
                                <a href="{{ route('soap.edit', [$patient->id, $note->id]) }}" class="btn btn-warning btn-sm">✏ Edit</a>
                                <form action="{{ route('soap.destroy', [$patient->id, $note->id]) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this note?')">🗑 Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@include('admin.footer')
</body>
</html>