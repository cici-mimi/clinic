<!DOCTYPE html>
<html lang="en">
<head>
    <base href="/public">
    @include('admin.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit SOAP - {{ $patient->first_name }} {{ $patient->last_name }}</title>

    <style>
        .btn-primary {
            background-color: #00509d;
            border-color: #87cefa;
            color: #ffffff;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            color: #ffffff;
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #d0e7f9;
            background-color: #f8fcff;
            transition: none;
        }
        .form-control:focus {
            border-color: #00509d;
            background-color: #ffffff;
            box-shadow: none;
        }
        .shadow-sm {
            box-shadow: 0 2px 8px rgb(233, 229, 229) !important;
        }
        textarea.form-control {
            height: auto;
            min-height: 100px;
        }
        label {
            font-weight: 600;
        }
        .btn, .btn-custom {
            border-radius: 8px;
            box-shadow: none;
            transition: none;
        }
        .btn-primary:hover {
            background-color: #004080;
            border-color: #87cefa;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #6c757d;
            color: #ffffff;
        }
        .btn:focus, .btn-custom:focus {
            box-shadow: none;
        }

        .btn:active, .btn-custom:active {
            box-shadow: none;
        }
        .btn:disabled, .btn-custom:disabled {
            opacity: 0.65;
            box-shadow: none;
        }
        .rounded {
            border-radius: 12px !important;
        }
    </Style>    
</head>
<body>
@include('admin.header')
@include('admin.sidebar')

<div class="page-content">
    <div class="container-fluid py-4">
        <h2 class="mb-3">Edit SOAP Note for {{ $patient->first_name }} {{ $patient->last_name }}</h2>

        <form method="POST" action="{{ route('soap.update', [$patient->id, $soap->id]) }}">
            @csrf @method('PUT')

            @foreach(['subjective', 'objective', 'assessment', 'plan'] as $field)
                <div class="mb-3">
                    <label class="form-label text-capitalize">{{ $field }}</label>
                    <textarea name="{{ $field }}" class="form-control" rows="3">{{ old($field, $soap->$field) }}</textarea>
                    @error($field)
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach

            <button type="submit" class="btn btn-primary"> Update SOAP</button>
            <a href="{{ route('soap.index', $patient->id) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

@include('admin.footer')
</body>
</html>