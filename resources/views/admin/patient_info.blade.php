@extends('layouts.admin')

@section('title', 'View Admin')

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Profile Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Created At</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $item)
                    <tr>
                        <td>
                            <img src="{{ asset('path/to/photos/' . $item->profile_photo) }}"
                                alt="Profile Photo"
                                style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>
                            <a href="{{ url('admin/patient/' . $item->id) }}" class="btn btn-success btn-sm">Edit</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- 🔽 Pagination Links -->
            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection